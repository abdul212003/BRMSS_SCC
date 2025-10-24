<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\BudgetRequestModel;
use App\Models\BudgetModel; 
use App\Models\TransactionHistoryModel;
use App\Models\TransmittalModel;
use App\Models\TransmittalRequest; 
use Livewire\WithPagination;
use Illuminate\Support\Facades\Mail;
use App\Mail\BudgetApproved;
use App\Mail\BudgetRejected;
use Illuminate\Support\Facades\DB;

class ManageRequest extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $selectedRequest;
    public $showViewModal = false;
    public $showActionModal = false;
    public $actionType = '';
    public $processingId = null;
    
    public function viewRequest($request_id)
    {
        $this->selectedRequest = BudgetRequestModel::findOrFail($request_id);
        $this->showViewModal = true;
    }

    public function approveRequest($request_id)
    {
        $this->processingId = $request_id;
        $this->actionType = 'approve';
        $this->showActionModal = true;
    }

    public function rejectRequest($request_id)
    {
        $this->processingId = $request_id;
        $this->actionType = 'reject';
        $this->showActionModal = true;
    }

    public function confirmAction()
    {
        try {
            DB::beginTransaction();

            $request = BudgetRequestModel::findOrFail($this->processingId);
            $newStatus = $this->actionType === 'approve' ? 'approved' : 'rejected';

            // Check if sufficient budget exists before approving
            if ($newStatus === 'approved') {
                $this->checkBudgetAvailability($request);
            }

            // Update the budget request status
            $request->update(['status' => $newStatus]);

            // Update or create transaction history record
            $this->updateTransactionHistory($request, $newStatus);

            // If approved, add to transmittal
            if ($newStatus === 'approved') {
                $this->addToTransmittal($request);
                $this->deductFromBudget($request);
            }

            // Send email
            if (!empty($request->email)) {
                try {
                    $mailable = $newStatus === 'approved'
                        ? new BudgetApproved($request)
                        : new BudgetRejected($request);

                    Mail::to($request->email)->queue($mailable);
                } catch (\Exception $emailException) {
                    \Log::error('Email sending failed: ' . $emailException->getMessage());
                }
            }

            DB::commit();

            $this->reset(['showActionModal', 'processingId', 'selectedRequest']);
            session()->flash('success', "Request {$newStatus} successfully!" . ($newStatus === 'approved' ? ' Added to transmittal.' : ''));

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            DB::rollBack();
            session()->flash('error', 'Request not found.');
        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Failed to process request: ' . $e->getMessage());
            \Log::error('Request processing error: ' . $e->getMessage());
        }
    }

    private function addToTransmittal($budgetRequest)
    {
        // Get or create today's transmittal
        $today = now()->format('Y-m-d');
        $transmittal = TransmittalModel::whereDate('transmittal_date', $today)->first();

        if (!$transmittal) {
            $transmittal = TransmittalModel::create([
                'transmittal_number' => TransmittalModel::generateTransmittalNumber(),
                'transmittal_date' => $today,
                'prepared_by' => Auth::user()->name,
                'total_amount' => 0,
                'request_count' => 0
            ]);
        }

        // Add request to transmittal
        TransmittalRequest::create([
            'transmittal_id' => $transmittal->id,
            'request_id' => $budgetRequest->request_id
        ]);

        // Update transmittal totals
        $transmittal->update([
            'total_amount' => $transmittal->budgetRequests()->sum('total'),
            'request_count' => $transmittal->budgetRequests()->count()
        ]);

        // Update the budget request with transmittal_id
        $budgetRequest->update(['transmittal_id' => $transmittal->id]);
    }

    private function updateTransactionHistory($budgetRequest, $newStatus)
    {
        // Find existing transaction history record for this request
        $existingHistory = TransactionHistoryModel::where('request_id', $budgetRequest->request_id)->first();

        if ($existingHistory) {
            // Update the existing record
            $existingHistory->update([
                'status' => $newStatus,
                'notes' => $this->actionType === 'approve' ? 'Request approved by admin and added to transmittal' : 'Request rejected by admin',
                'updated_at' => now()
            ]);
        } else {
            // Create new transaction history record if none exists
            TransactionHistoryModel::create([
                'request_id' => $budgetRequest->request_id,
                'department' => $budgetRequest->department,
                'requested_by' => $budgetRequest->requested_by,
                'payee' => $budgetRequest->payee,
                'particulars' => $budgetRequest->particulars,
                'amount' => $budgetRequest->amount,
                'total' => $budgetRequest->total,
                'transaction_type' => $budgetRequest->transaction_type,
                'transaction_purpose' => $budgetRequest->transaction_purpose,
                'status' => $newStatus,
                'date' => $budgetRequest->date,
                'notes' => $this->actionType === 'approve' ? 'Request approved by admin and added to transmittal' : 'Request rejected by admin'
            ]);
        }
    }

    private function checkBudgetAvailability($budgetRequest)
    {
        $departmentBudget = BudgetModel::where('department', $budgetRequest->department)->first();

        if (!$departmentBudget) {
            throw new \Exception("No budget allocation found for department: {$budgetRequest->department}");
        }

        $amount = $budgetRequest->total;
        $sourceOfFund = $budgetRequest->source_of_fund;

        $fundMapping = [
            'Asset/Furniture & Fixture' => 'asset',
            'Office/Instructional supplies' => 'office_supply',
            'Postage & Communication' => 'postage',
            'Printing' => 'printing',
            'Representation' => 'reservation',
            'Student Development' => 'student_dev',
            'Faculty Development' => 'faculty_dev',
            'SEM & Training' => 'sem_training',
            'Institutional Membership' => 'institutional_mem',
            'Community Extension' => 'community_extension',
        ];

        if (!array_key_exists($sourceOfFund, $fundMapping)) {
            throw new \Exception("Invalid source of fund: {$sourceOfFund}");
        }

        $budgetColumn = $fundMapping[$sourceOfFund];
        $currentBudget = $departmentBudget->{$budgetColumn};

        if ($currentBudget < $amount) {
            throw new \Exception("Insufficient budget in {$sourceOfFund}. Available: ₱" . number_format($currentBudget, 2) . ", Required: ₱" . number_format($amount, 2));
        }
    }

    private function deductFromBudget($budgetRequest)
    {
        $departmentBudget = BudgetModel::where('department', $budgetRequest->department)->first();

        if (!$departmentBudget) {
            throw new \Exception("No budget found for department: {$budgetRequest->department}");
        }

        $amount = $budgetRequest->total;
        $sourceOfFund = $budgetRequest->source_of_fund;

        $fundMapping = [
            'Asset/Furniture & Fixture' => 'asset',
            'Office/Instructional supplies' => 'office_supply',
            'Postage & Communication' => 'postage',
            'Printing' => 'printing',
            'Representation' => 'reservation',
            'Student Development' => 'student_dev',
            'Faculty Development' => 'faculty_dev',
            'SEM & Training' => 'sem_training',
            'Institutional Membership' => 'institutional_mem',
            'Community Extension' => 'community_extension',
        ];

        if (!array_key_exists($sourceOfFund, $fundMapping)) {
            throw new \Exception("Invalid source of fund: {$sourceOfFund}");
        }

        $budgetColumn = $fundMapping[$sourceOfFund];

        // Deduct from specific fund and total
        $departmentBudget->{$budgetColumn} = $departmentBudget->{$budgetColumn} - $amount;
        $departmentBudget->total = $departmentBudget->total - $amount;
        
        $departmentBudget->save();
    }

    public function getRemainingBudget($department, $fundType = null)
    {
        $budget = BudgetModel::where('department', $department)->first();
        
        if (!$budget) {
            return 0;
        }

        if ($fundType) {
            $fundMapping = [
                'Asset/Furniture & Fixture' => 'asset',
                'Office/Instructional supplies' => 'office_supply',
                'Postage & Communication' => 'postage',
                'Printing' => 'printing',
                'Representation' => 'reservation',
                'Student Development' => 'student_dev',
                'Faculty Development' => 'faculty_dev',
                'SEM & Training' => 'sem_training',
                'Institutional Membership' => 'institutional_mem',
                'Community Extension' => 'community_extension',
            ];
            
            $column = $fundMapping[$fundType] ?? null;
            return $column ? $budget->{$column} : 0;
        }

        return $budget->total;
    }

    public function closeModals()
    {
        $this->showViewModal = false;
        $this->showActionModal = false;
        $this->selectedRequest = null;
        $this->processingId = null;
    }

    public function render()
    {
        if (Auth::user()->role === 'admin') {
            $requests = BudgetRequestModel::orderBy('date', 'desc')
                ->paginate(10);

            return view('livewire.admin.manage-request', compact('requests'))->layout('layouts.admin');
        }

        abort(403); 
    }
}
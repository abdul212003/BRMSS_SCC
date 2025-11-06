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
use Illuminate\Support\Collection;

class ManageRequest extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    // Properties for search and filter
    public $search = '';
    public $statusFilter = '';
    public $departmentFilter = '';
    public $dateRangeFilter = '';
    public $startDate = '';
    public $endDate = '';
    public $sortField = 'date';
    public $sortDirection = 'desc';

    // Existing properties
    public $selectedRequest;
    public $showViewModal = false;
    public $showActionModal = false;
    public $actionType = '';
    public $processingId = null;

    // Computed property for active filters
    public function getHasActiveFiltersProperty()
    {
        return !empty($this->search) || 
               !empty($this->statusFilter) || 
               !empty($this->departmentFilter) || 
               !empty($this->dateRangeFilter);
    }

    // Get unique departments for filter dropdown
    public function getDepartmentsProperty(): Collection
    {
        return BudgetRequestModel::distinct()
            ->whereNotNull('department')
            ->where('department', '!=', '')
            ->pluck('department')
            ->sort();
    }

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

    // Search and Filter methods
    public function clearSearch()
    {
        $this->search = '';
    }

    public function clearAllFilters()
    {
        $this->search = '';
        $this->statusFilter = '';
        $this->departmentFilter = '';
        $this->dateRangeFilter = '';
        $this->startDate = '';
        $this->endDate = '';
        $this->sortField = 'date';
        $this->sortDirection = 'desc';
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    // Updated lifecycle hooks for filters
    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function updatedDepartmentFilter()
    {
        $this->resetPage();
    }

    public function updatedDateRangeFilter()
    {
        $this->resetPage();
        // Reset custom dates when changing range type
        if ($this->dateRangeFilter !== 'custom') {
            $this->startDate = '';
            $this->endDate = '';
        }
    }

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    // Apply date range filter
    private function applyDateRangeFilter($query)
    {
        $now = now();

        switch ($this->dateRangeFilter) {
            case 'today':
                $query->whereDate('date', $now->toDateString());
                break;
            case 'yesterday':
                $query->whereDate('date', $now->subDay()->toDateString());
                break;
            case 'this_week':
                $query->whereBetween('date', [
                    $now->startOfWeek()->toDateString(),
                    $now->endOfWeek()->toDateString()
                ]);
                break;
            case 'last_week':
                $query->whereBetween('date', [
                    $now->subWeek()->startOfWeek()->toDateString(),
                    $now->subWeek()->endOfWeek()->toDateString()
                ]);
                break;
            case 'this_month':
                $query->whereBetween('date', [
                    $now->startOfMonth()->toDateString(),
                    $now->endOfMonth()->toDateString()
                ]);
                break;
            case 'last_month':
                $query->whereBetween('date', [
                    $now->subMonth()->startOfMonth()->toDateString(),
                    $now->subMonth()->endOfMonth()->toDateString()
                ]);
                break;
            case 'custom':
                if ($this->startDate) {
                    $query->whereDate('date', '>=', $this->startDate);
                }
                if ($this->endDate) {
                    $query->whereDate('date', '<=', $this->endDate);
                }
                break;
        }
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
        // Get or create today's UNPRINTED transmittal only
        $today = now()->format('Y-m-d');
        
        $transmittal = TransmittalModel::whereDate('transmittal_date', $today)
            ->where(function($query) {
                $query->where('is_printed', false)
                    ->orWhereNull('is_printed');
            })
            ->first();

        if (!$transmittal) {
            $transmittal = TransmittalModel::create([
                'transmittal_date' => $today,
                'prepared_by' => Auth::user()->name,
                'total_amount' => 0,
                'request_count' => 0,
                'is_printed' => false,
                'printed_at' => null,
                'unprinted_request_count' => 0,
                'printed_request_count' => 0
            ]);
        }

        // Add request to transmittal
        TransmittalRequest::create([
            'transmittal_id' => $transmittal->id,
            'request_id' => $budgetRequest->request_id
        ]);

        // Update transmittal totals
        $requestCount = $transmittal->budgetRequests()->count();
        $totalAmount = $transmittal->budgetRequests()->sum('total');
        
        $transmittal->update([
            'total_amount' => $totalAmount,
            'request_count' => $requestCount,
            'unprinted_request_count' => $requestCount,
            'is_printed' => false
        ]);

        // Update the budget request with transmittal_id
        $budgetRequest->update(['transmittal_id' => $transmittal->id]);
    }

    private function updateTransactionHistory($budgetRequest, $newStatus)
    {
        $existingHistory = TransactionHistoryModel::where('request_id', $budgetRequest->request_id)->first();

        if ($existingHistory) {
            $existingHistory->update([
                'status' => $newStatus,
                'notes' => $this->actionType === 'approve' ? 'Request approved by admin and added to transmittal' : 'Request rejected by admin',
                'updated_at' => now()
            ]);
        } else {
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
        if (Auth::user()->role == 'admin') {
            $query = BudgetRequestModel::query();

            // Apply search filter
            if (!empty($this->search)) {
                $query->where(function ($q) {
                    $q->where('request_id', 'like', '%' . $this->search . '%')
                      ->orWhere('requested_by', 'like', '%' . $this->search . '%')
                      ->orWhere('department', 'like', '%' . $this->search . '%')
                      ->orWhere('particulars', 'like', '%' . $this->search . '%')
                      ->orWhere('source_of_fund', 'like', '%' . $this->search . '%');
                });
            }

            // Apply status filter
            if (!empty($this->statusFilter)) {
                if ($this->statusFilter === 'pending') {
                    $query->where(function ($q) {
                        $q->where('status', 'pending')->orWhereNull('status');
                    });
                } else {
                    $query->where('status', $this->statusFilter);
                }
            }

            // Apply department filter
            if (!empty($this->departmentFilter)) {
                $query->where('department', $this->departmentFilter);
            }

            // Apply date range filter
            if (!empty($this->dateRangeFilter)) {
                $this->applyDateRangeFilter($query);
            }

            // Apply sorting
            $query->orderBy($this->sortField, $this->sortDirection);

            $requests = $query->paginate(10);
            $departments = $this->departments;

            return view('livewire.admin.manage-request', compact('requests', 'departments'))->layout('layouts.admin');
        }

        abort(403); 
    }
}
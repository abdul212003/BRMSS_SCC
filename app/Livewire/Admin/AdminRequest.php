<?php

namespace App\Livewire\Admin;

use DB;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\BudgetRequestModel; 
use App\Models\TransactionHistoryModel;

class AdminRequest extends Component
{
    public $date;
    public $email;
    public $department;
    public $requested_by;
    public $source_of_fund;
    public $unit_head;
    public $division_head;
    public $payee;
    public $quantity;
    public $unit;
    public $particulars;
    public $unit_cost;
    public $amount;
    public $total;
    public $transaction_type;
    public $transaction_purpose;
   
    public $items = [];
    public $editingRequestId = null;

    public function mount()
    {
        // Initialize with one empty item
        $this->items = [
            ['quantity' => '', 'unit' => '', 'particulars' => '', 'unit_cost' => '', 'amount' => '']
        ];

       // Automatically fill user info
        $user = Auth::user();
        $this->email = $user->email;
        $this->requested_by = $user->name ?? $user->username ?? 'Unknown User';
        
        // For admin, don't auto-fill department (let them select)
        // For other users, use their department
        if ($user->role !== 'admin') {
            $this->department = $user->department ?? 'N/A';
        }
    }

    public function render()
    {
        if(Auth::user()->role=='admin' || Auth::user()->role == 'staff' || Auth::user()->role == 'dean' || Auth::user()->role == 'executive')
        {
            $getRequest = BudgetRequestModel::orderBy('request_id', 'desc')->get();
            return view('livewire.admin.admin-request', [
                'getRequest' => $getRequest
            ])->layout('layouts.admin');
        }
        else
        {
            abort(403);
        }
    }

    public function addItem()
    {
        $this->items[] = ['quantity' => '', 'unit' => '', 'particulars' => '', 'unit_cost' => '', 'amount' => ''];
    }

    public function removeItem($index)
    {
        if (count($this->items) > 1) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
            $this->calculateTotal();
        }
    }

    public function updatedItems($value, $key)
    {
        // Parse the key to get index and field
        $parts = explode('.', $key);
        if (count($parts) === 2) {
            $index = $parts[0];
            $field = $parts[1];
            
            if ($field === 'quantity' || $field === 'unit_cost') {
                $this->calculateItemAmount($index);
            }
        }
    }

    public function calculateItemAmount($index)
    {
        if (isset($this->items[$index])) {
            $quantity = floatval($this->items[$index]['quantity']) ?: 0;
            $unit_cost = floatval($this->items[$index]['unit_cost']) ?: 0;
            $this->items[$index]['amount'] = $quantity * $unit_cost;
            $this->calculateTotal();
        }
    }

    public function calculateTotal()
    {
        $this->total = 0;
        foreach ($this->items as $item) {
            $this->total += floatval($item['amount']) ?: 0;
        }
    }

    public function updatedTransactionType()
    {
        // If no transaction type is selected, clear all purposes
        if (empty($this->transaction_type)) {
            $this->transaction_purpose = '';
        }
    }

    public function save()
    {
        $this->validate([
            'date' => 'required|date',
            'source_of_fund' => 'required|string',
            'department' => 'required|string',
            'unit_head' => 'required|string',
            'division_head' => 'required|string',
            'payee' => 'required|string',
            'items.*.quantity' => 'required|numeric|min:0',
            'items.*.unit' => 'required|string',
            'items.*.particulars' => 'required|string',
            'items.*.unit_cost' => 'required|numeric|min:0',
            'transaction_type' => 'required|string',
            'transaction_purpose' => 'required|string',
        ]);

        DB::transaction(function () {
            $budgetRequest = BudgetRequestModel::create([
                'date' => $this->date,
                'email' => $this->email,
                'department' => $this->department,
                'requested_by' => $this->requested_by,
                'source_of_fund' => $this->source_of_fund,
                'unit_head' => $this->unit_head,
                'division_head' => $this->division_head,
                'payee' => $this->payee,
                'quantity' => $this->items[0]['quantity'],
                'unit' => $this->items[0]['unit'],
                'particulars' => $this->items[0]['particulars'],
                'unit_cost' => $this->items[0]['unit_cost'],
                'amount' => $this->items[0]['amount'],
                'total' => $this->total,
                'transaction_type' => $this->transaction_type,
                'transaction_purpose' => $this->transaction_purpose,
                'status' => 'pending',
                'items_json' => json_encode($this->items) // Store all items as JSON
            ]);

            // Create initial transaction history record
            TransactionHistoryModel::create([
                'request_id' => $budgetRequest->request_id,
                'department' => $this->department,
                'requested_by' => $this->requested_by,
                'payee' => $this->payee,
                'particulars' => $this->formatParticulars($this->items),
                'source_of_fund' => $this->source_of_fund,
                'unit_head' => $this->unit_head,
                'division_head' => $this->division_head,
                'quantity' => $this->items[0]['quantity'],
                'unit' => $this->items[0]['unit'],
                'unit_cost' => $this->items[0]['unit_cost'],
                'amount' => $this->items[0]['amount'],
                'total' => $this->total,
                'transaction_type' => $this->transaction_type,
                'transaction_purpose' => $this->transaction_purpose,
                'status' => 'pending', // Initial status
                'date' => $this->date,
                'notes' => 'Request submitted',
                'items_json' => json_encode($this->items) // Store all items as JSON
            ]);
        });

        $this->resetForm();
        session()->flash('success', 'Request submitted successfully!');
    }

       // Format all items into a single string for particulars
    private function formatParticulars($items)
    {
        $particulars = [];
        foreach ($items as $index => $item) {
            $particulars[] = ($index + 1) . '. ' . $item['particulars'] . ' (' . $item['quantity'] . ' ' . $item['unit'] . ' @ ' . number_format($item['unit_cost'], 2) . ')';
        }
        return implode('; ', $particulars);
    }

    // New method to update request status
    public function updateStatus($requestId, $newStatus)
    {
        DB::transaction(function () use ($requestId, $newStatus) {
            // Update the budget request status
            $budgetRequest = BudgetRequestModel::find($requestId);
            $oldStatus = $budgetRequest->status;
            $budgetRequest->update(['status' => $newStatus]);

            // Get items from JSON or use default single item structure
            $items = [];
            if (!empty($budgetRequest->items_json)) {
                $items = json_decode($budgetRequest->items_json, true);
            } else {
                // Fallback to single item structure
                $items = [[
                    'quantity' => $budgetRequest->quantity,
                    'unit' => $budgetRequest->unit,
                    'particulars' => $budgetRequest->particulars,
                    'unit_cost' => $budgetRequest->unit_cost,
                    'amount' => $budgetRequest->amount
                ]];
            }


            // Create a new transaction history record with the updated status
            TransactionHistoryModel::create([
                'request_id' => $requestId,
                'department' => $budgetRequest->department,
                'requested_by' => $budgetRequest->requested_by,
                'payee' => $budgetRequest->payee,
                'particulars' => $this->formatParticulars($items),
                'source_of_fund' => $budgetRequest->source_of_fund,
                'unit_head' => $budgetRequest->unit_head,
                'division_head' => $budgetRequest->division_head,
                'quantity' => $budgetRequest->quantity,
                'unit' => $budgetRequest->unit,
                'unit_cost' => $budgetRequest->unit_cost,
                'amount' => $budgetRequest->amount,
                'total' => $budgetRequest->total,
                'transaction_type' => $budgetRequest->transaction_type,
                'transaction_purpose' => $budgetRequest->transaction_purpose,
                'status' => $newStatus, // Updated status
                'date' => $budgetRequest->date,
                'notes' => "Status changed from {$oldStatus} to {$newStatus}",
                'items_json' => json_encode($items)
            ]);
        });

        session()->flash('success', "Request status updated to {$newStatus} successfully!");
    }

    // Method to get transaction history for a specific request
    public function getTransactionHistory($requestId)
    {
        return TransactionHistoryModel::where('request_id', $requestId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

     // Method to get items from JSON for a specific request
    public function getRequestItems($requestId)
    {
        $budgetRequest = BudgetRequestModel::find($requestId);
        if ($budgetRequest && !empty($budgetRequest->items_json)) {
            return json_decode($budgetRequest->items_json, true);
        }
        
        // Fallback to single item structure
        return [[
            'quantity' => $budgetRequest->quantity ?? '',
            'unit' => $budgetRequest->unit ?? '',
            'particulars' => $budgetRequest->particulars ?? '',
            'unit_cost' => $budgetRequest->unit_cost ?? '',
            'amount' => $budgetRequest->amount ?? ''
        ]];
    }

    private function resetForm()
    {
        $user = Auth::user();

        $this->date = '';
        $this->email = $user->email;
        $this->department = ($user->role == 'admin') ? '' : ($user->department ?? 'N/A');
        $this->requested_by = $user->name ?? $user->username ?? 'Unknown User';
        $this->source_of_fund = '';
        $this->unit_head = '';
        $this->division_head = '';
        $this->payee = '';
        $this->items = [
            ['quantity' => '', 'unit' => '', 'particulars' => '', 'unit_cost' => '', 'amount' => '']
        ];
        $this->total = 0;
        $this->transaction_type = '';
        $this->transaction_purpose = '';
        $this->editingRequestId = null;
    }
}
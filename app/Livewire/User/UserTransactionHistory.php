<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\TransactionHistoryModel;
use Livewire\WithPagination;

class UserTransactionHistory extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';
    public $showPrintModal = false;
    public $selectedTransaction = null;

    public function render()
    {
        if(Auth::user()->role=='admin' || Auth::user()->role=='staff' || Auth::user()->role=='dean' || Auth::user()->role == 'executive')
        {
            // Get user's department
            $userDepartment = Auth::user()->department;
            
            // Build query based on user role and department
            $query = TransactionHistoryModel::with('budgetRequest')
                ->when(Auth::user()->role !== 'admin', function($q) use ($userDepartment) {
                    // For non-admin users, show only their department's transactions
                    return $q->where('department', $userDepartment);
                })
                ->when($this->search, function($q) {
                    return $q->where(function($query) {
                        $query->where('particulars', 'like', '%'.$this->search.'%')
                              ->orWhere('payee', 'like', '%'.$this->search.'%')
                              ->orWhere('requested_by', 'like', '%'.$this->search.'%')
                              ->orWhere('request_id', 'like', '%'.$this->search.'%');
                    });
                })
                ->when($this->statusFilter, function($q) {
                    return $q->where('status', $this->statusFilter);
                })
                ->orderBy('created_at', 'desc');

            $transactions = $query->paginate(10);

            return view('livewire.user.user-transaction-history', [
                'transactions' => $transactions
            ])->layout('layouts.admin');
        }     
        else
        {
            abort(403);
        }
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->statusFilter = '';
    }

    public function printTransaction($history_id)
    {
        $this->selectedTransaction = TransactionHistoryModel::with('budgetRequest')->findOrFail($history_id);
        $this->showPrintModal = true;
    }

    public function closePrintModal()
    {
        $this->showPrintModal = false;
        $this->selectedTransaction = null;
    }

    /**
     * Get formatted items for display
     */
    public function getFormattedItems($transaction)
    {
        // Check if we have items_json with multiple items
        if (!empty($transaction->items_json)) {
            $items = json_decode($transaction->items_json, true);
            if (is_array($items) && count($items) > 0) {
                return $items;
            }
        }
        
        // Fallback to single item structure
        return [[
            'quantity' => $transaction->quantity,
            'unit' => $transaction->unit,
            'particulars' => $transaction->particulars,
            'unit_cost' => $transaction->unit_cost,
            'amount' => $transaction->amount
        ]];
    }

    /**
     * Calculate total from items
     */
    public function calculateItemsTotal($items)
    {
        if (is_array($items)) {
            return array_sum(array_column($items, 'amount'));
        }
        return 0;
    }
}
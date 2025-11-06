<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\TransmittalModel;
use App\Models\BudgetRequestModel;

class TransmittalOfRequest extends Component
{
    public $unprintedTransmittals; // For first table
    public $printedTransmittals;   // For printable table
    public $selectedTransmittal;
    public $showTransmittalModal = false;
    public $id;

    // Search and Filter properties
    public $search = '';
    public $filterStatus = 'all'; // all, unprinted, printed
    // public $filterDateFrom = '';
    // public $filterDateTo = '';
    public $sortBy = 'date_desc'; // date_desc, date_asc, amount_desc, amount_asc

    public function mount()
    {
        $this->loadTransmittals();
    }

    public function deleteTransmittals($id)
    {
        TransmittalModel::findOrFail($id)->delete();
        $this->loadTransmittals(); // Reload after delete
    }

    public function updatedSearch()
    {
        $this->loadTransmittals();
    }

    public function updatedFilterStatus()
    {
        $this->loadTransmittals();
    }

    // public function updatedFilterDateFrom()
    // {
    //     $this->loadTransmittals();
    // }

    // public function updatedFilterDateTo()
    // {
    //     $this->loadTransmittals();
    // }

    public function updatedSortBy()
    {
        $this->loadTransmittals();
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->filterDateFrom = '';
        $this->filterDateTo = '';
        $this->sortBy = 'date_desc';
        $this->loadTransmittals();
    }

    public function loadTransmittals()
    {
        // Base query with search
        $baseQuery = TransmittalModel::with('budgetRequests')
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('transmittal_number', 'like', '%' . $this->search . '%')
                      ->orWhere('prepared_by', 'like', '%' . $this->search . '%');
                });
            });
            // ->when($this->filterDateFrom, function($query) {
            //     $query->whereDate('transmittal_date', '>=', $this->filterDateFrom);
            // })
            // ->when($this->filterDateTo, function($query) {
            //     $query->whereDate('transmittal_date', '<=', $this->filterDateTo);
            // });

        // Apply sorting
        $baseQuery = $this->applySorting($baseQuery);

        // Get unprinted transmittals
        if ($this->filterStatus === 'all' || $this->filterStatus === 'unprinted') {
            $this->unprintedTransmittals = (clone $baseQuery)
                ->where(function($query) {
                    $query->where('is_printed', false)
                          ->orWhereNull('is_printed');
                })
                ->get();
        } else {
            $this->unprintedTransmittals = collect();
        }

        // Get printed transmittals
        if ($this->filterStatus === 'all' || $this->filterStatus === 'printed') {
            $this->printedTransmittals = (clone $baseQuery)
                ->where('is_printed', true)
                ->whereNotNull('printed_at')
                ->get();
        } else {
            $this->printedTransmittals = collect();
        }
    }

    private function applySorting($query)
    {
        switch ($this->sortBy) {
            case 'date_asc':
                return $query->orderBy('transmittal_date', 'asc')
                            ->orderBy('created_at', 'asc');
            case 'amount_desc':
                return $query->orderBy('total_amount', 'desc');
            case 'amount_asc':
                return $query->orderBy('total_amount', 'asc');
            case 'date_desc':
            default:
                return $query->orderBy('transmittal_date', 'desc')
                            ->orderBy('created_at', 'desc');
        }
    }

    public function viewTransmittal($transmittalId)
    {
        $this->selectedTransmittal = TransmittalModel::with('budgetRequests')->find($transmittalId);
        $this->showTransmittalModal = true;
    }

    public function printTransmittal($transmittalId)
    {
        // Mark transmittal as printed
        $transmittal = TransmittalModel::with('budgetRequests')->find($transmittalId);
        
        if ($transmittal) {
            // Count the current unprinted requests
            $unprintedCount = $transmittal->unprinted_request_count ?? 0;
            
            // Update transmittal status - ensure it's marked as printed
            $transmittal->is_printed = true; // Explicitly set to true
            $transmittal->printed_at = now(); // Set print timestamp
            
            // Move all unprinted count to printed count
            $transmittal->printed_request_count = ($transmittal->printed_request_count ?? 0) + $unprintedCount;
            $transmittal->unprinted_request_count = 0; // Reset unprinted count
            
            $transmittal->save();
            
            // Also update all related budget requests to mark as printed
            $transmittal->budgetRequests()->update([
                'is_printed' => true,
                'printed_at' => now()
            ]);
        }

        $this->selectedTransmittal = TransmittalModel::with('budgetRequests')->find($transmittalId);
        $this->dispatch('print-transmittal', transmittalId: $transmittalId);
        
        // Reload transmittals to reflect new order
        $this->loadTransmittals();
    }

    public function closeModal()
    {
        $this->showTransmittalModal = false;
        $this->selectedTransmittal = null;
        
        // Reload transmittals when closing modal to ensure fresh data
        $this->loadTransmittals();
    }

    public function render()
    {
        if (Auth::user()->role == 'admin') {
            return view('livewire.admin.transmittal-of-request')->layout('layouts.admin');
        } else {
            abort(403);
        }
    }
}
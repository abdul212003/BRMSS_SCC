<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\TransmittalModel;
use App\Models\BudgetRequestModel;

class TransmittalOfRequest extends Component
{
    public $transmittals;
    public $selectedTransmittal;
    public $showTransmittalModal = false;

    public function mount()
    {
        $this->loadTransmittals();
    }

    public function loadTransmittals()
    {
        $this->transmittals = TransmittalModel::with('budgetRequests')
            ->orderBy('transmittal_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function viewTransmittal($transmittalId)
    {
        $this->selectedTransmittal = TransmittalModel::with('budgetRequests')->find($transmittalId);
        $this->showTransmittalModal = true;
    }

    public function printTransmittal($transmittalId)
    {
        $this->selectedTransmittal = TransmittalModel::with('budgetRequests')->find($transmittalId);
        $this->dispatch('print-transmittal');
    }

    public function closeModal()
    {
        $this->showTransmittalModal = false;
        $this->selectedTransmittal = null;
    }

    public function render()
    {
        if (Auth::user()->role === 'admin') {
            return view('livewire.admin.transmittal-of-request')->layout('layouts.admin');
        } else {
            abort(403);
        }
    }
}
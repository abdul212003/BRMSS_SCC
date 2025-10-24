<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\BudgetHistoriesModel;

class Budget extends Component
{
    public $budgetHistories = [];
    public $selectedDepartment = '';
    public $selectedSchoolYear = '';
    public $departments = [];
    public $schoolYears = [];

    public function mount()
    {
        $this->loadFilters();
        $this->loadBudgetHistories();
    }

    public function loadFilters()
    {
        // Fixed: Use distinct() without parameters and select the column
        $this->departments = BudgetHistoriesModel::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department')
            ->toArray();

        $this->schoolYears = BudgetHistoriesModel::select('school_year')
            ->distinct()
            ->orderBy('school_year', 'desc')
            ->pluck('school_year')
            ->toArray();
    }

    public function loadBudgetHistories()
    {
        $query = BudgetHistoriesModel::orderBy('department');

        if ($this->selectedDepartment) {
            $query->where('department', $this->selectedDepartment);
        }

        if ($this->selectedSchoolYear) {
            $query->where('school_year', $this->selectedSchoolYear);
        }

        $this->budgetHistories = $query->get();
    }

    public function updatedSelectedDepartment()
    {
        $this->loadBudgetHistories();
    }

    public function updatedSelectedSchoolYear()
    {
        $this->loadBudgetHistories();
    }

    public function clearFilters()
    {
        $this->selectedDepartment = '';
        $this->selectedSchoolYear = '';
        $this->loadBudgetHistories();
    }

    public function formatCurrency($value)
    {
        return number_format($value ?? 0, 2);
    }

    public function calculateTotalBudget()
    {
        return $this->budgetHistories->sum('total');
    }

    public function render()
    {  
        if(Auth::user()->role == 'admin') {
            return view('livewire.admin.budget')->layout('layouts.admin');
        } else {
            abort(403);
        }
    }
}
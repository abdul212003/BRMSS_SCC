<?php
namespace App\Livewire\Admin;


use App\Models\BudgetModel;
use Livewire\Component;
use DB;
use Illuminate\Support\Facades\Auth;


class AcademicGB extends Component
{

    public $role;
    public $budgets = [];


    public function mount()
    {
        // Load existing budgets
        $this->loadBudgets();
    }

    public function loadBudgets()
    {
        $this->budgets = BudgetModel::all()->keyBy('Department')->toArray();
    }


    public function render()
    {
        if (Auth::user()->role === 'admin')
        {
                    
            return view('livewire.admin.academic-g-b')->layout('layouts.admin');
         }
        else
         {
            abort(403);
        }
    }
}



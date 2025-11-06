<?php

namespace App\Livewire\Admin;

use DB;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\BudgetModel;
use App\Models\BudgetHistoriesModel;

class GeneralBR extends Component
{
    public $department, $school_year, $asset, $office_supply, $postage, $printing, 
           $reservation, $student_dev, $faculty_dev, $sem_training, $institutional_mem, 
           $community_extension, $total;

    public $original_department, $original_school_year;

    public $budgets = [];
    public $showModal = false;
    public $isEditMode = false;

    // Approved budget totals
    public $approvedTotals = [
        'set_budget' => 0,
        'asset' => 0,
        'office' => 0,
        'postage' => 0,
        'printing' => 0,
        'representation' => 0,
        'student' => 0,
        'faculty' => 0,
        'sem' => 0,
        'institutional' => 0,
        'community' => 0,
        'total' => 0
    ];

    public function mount()
    {
        $this->loadBudgets();
        $this->loadApprovedBudget();
    }

    public function loadApprovedBudget()
    {
        $this->approvedTotals = [
            'set_budget' => BudgetModel::sum('total'),
            'asset' => BudgetModel::sum('asset'),
            'office' => BudgetModel::sum('office_supply'),
            'postage' => BudgetModel::sum('postage'),
            'printing' => BudgetModel::sum('printing'),
            'representation' => BudgetModel::sum('reservation'),
            'student' => BudgetModel::sum('student_dev'),
            'faculty' => BudgetModel::sum('faculty_dev'),
            'sem' => BudgetModel::sum('sem_training'),
            'institutional' => BudgetModel::sum('institutional_mem'),
            'community' => BudgetModel::sum('community_extension'),
            'total' => BudgetModel::sum('total')
        ];
    }

    public function loadBudgets()
    {
        $this->budgets = BudgetModel::all()->keyBy('department')->toArray();
    }

    public function openSetBudgetModal()
    {
        $this->resetForm();
        $this->isEditMode = false;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->department = '';
        $this->school_year = '';
        $this->original_department = '';
        $this->original_school_year = '';
        $this->asset = 0;
        $this->office_supply = 0;
        $this->postage = 0;
        $this->printing = 0;
        $this->reservation = 0;
        $this->student_dev = 0;
        $this->faculty_dev = 0;
        $this->sem_training = 0;
        $this->institutional_mem = 0;
        $this->community_extension = 0;
        $this->total = 0;
    }

    public function updated($property)
    {
        $budgetFields = ['asset', 'office_supply', 'postage', 'printing', 'reservation', 
                        'student_dev', 'faculty_dev', 'sem_training', 'institutional_mem', 'community_extension'];

        if (in_array($property, $budgetFields)) {
            $this->calculateTotal();
        }
    }

    public function calculateTotal()
    {
        $this->total = (
            (float)($this->asset ?? 0) + 
            (float)($this->office_supply ?? 0) + 
            (float)($this->postage ?? 0) + 
            (float)($this->printing ?? 0) + 
            (float)($this->reservation ?? 0) + 
            (float)($this->student_dev ?? 0) + 
            (float)($this->faculty_dev ?? 0) + 
            (float)($this->sem_training ?? 0) + 
            (float)($this->institutional_mem ?? 0) + 
            (float)($this->community_extension ?? 0)
        );
    }

    public function CreateBudget()
    {
        $this->validate([
            'department' => 'required',
            'school_year' => 'required|string',
            'asset' => 'nullable|numeric|min:0',
            'office_supply' => 'nullable|numeric|min:0',
            'postage' => 'nullable|numeric|min:0',
            'printing' => 'nullable|numeric|min:0',
            'reservation' => 'nullable|numeric|min:0',
            'student_dev' => 'nullable|numeric|min:0',
            'faculty_dev' => 'nullable|numeric|min:0',
            'sem_training' => 'nullable|numeric|min:0',
            'institutional_mem' => 'nullable|numeric|min:0',
            'community_extension' => 'nullable|numeric|min:0',
        ]);

        $this->calculateTotal();

        // Check if budget already exists for this department and school year
        $existingBudget = BudgetModel::where('department', $this->department)
            ->where('school_year', $this->school_year)
            ->first();

        if ($existingBudget) {
            // UPDATE EXISTING BUDGET instead of creating new one
            $oldValues = $existingBudget->toArray();

            $existingBudget->update([
                'asset' => $this->asset ?? 0,
                'office_supply' => $this->office_supply ?? 0,
                'postage' => $this->postage ?? 0,
                'printing' => $this->printing ?? 0,
                'reservation' => $this->reservation ?? 0,
                'student_dev' => $this->student_dev ?? 0,
                'faculty_dev' => $this->faculty_dev ?? 0,
                'sem_training' => $this->sem_training ?? 0,
                'institutional_mem' => $this->institutional_mem ?? 0,
                'community_extension' => $this->community_extension ?? 0,
                'total' => $this->total ?? 0,
            ]);

            // Update budget history for UPDATE
            $this->updateBudgetHistory('update', $oldValues);

            session()->flash('message', 'Budget updated successfully!');
        } else {
            // Create new budget only if it doesn't exist
            $budget = BudgetModel::create([
                'department' => $this->department,
                'school_year' => $this->school_year,
                'asset' => $this->asset ?? 0,
                'office_supply' => $this->office_supply ?? 0,
                'postage' => $this->postage ?? 0,
                'printing' => $this->printing ?? 0,
                'reservation' => $this->reservation ?? 0,
                'student_dev' => $this->student_dev ?? 0,
                'faculty_dev' => $this->faculty_dev ?? 0,
                'sem_training' => $this->sem_training ?? 0,
                'institutional_mem' => $this->institutional_mem ?? 0,
                'community_extension' => $this->community_extension ?? 0,
                'total' => $this->total ?? 0,
            ]);

            // Update budget history for CREATE
            $this->updateBudgetHistory('create');

            session()->flash('message', 'Budget created successfully!');
        }

        $this->loadBudgets();
        $this->loadApprovedBudget();
        $this->closeModal();
    }

    public function UpdateBudget()
    {
        $this->validate([
            'department' => 'required',
            'school_year' => 'required|string',
            'asset' => 'nullable|numeric|min:0',
            'office_supply' => 'nullable|numeric|min:0',
            'postage' => 'nullable|numeric|min:0',
            'printing' => 'nullable|numeric|min:0',
            'reservation' => 'nullable|numeric|min:0',
            'student_dev' => 'nullable|numeric|min:0',
            'faculty_dev' => 'nullable|numeric|min:0',
            'sem_training' => 'nullable|numeric|min:0',
            'institutional_mem' => 'nullable|numeric|min:0',
            'community_extension' => 'nullable|numeric|min:0',
        ]);

        $this->calculateTotal();

        // Find the budget using original values
        $budget = BudgetModel::where('department', $this->original_department)
            ->where('school_year', $this->original_school_year)
            ->first();

        if (!$budget) {
            session()->flash('error', 'No existing budget found for this department and school year!');
            return;
        }

        // Store old values for history before updating
        $oldValues = $budget->toArray();

        $budget->update([
            'department' => $this->department,
            'school_year' => $this->school_year,
            'asset' => $this->asset ?? 0,
            'office_supply' => $this->office_supply ?? 0,
            'postage' => $this->postage ?? 0,
            'printing' => $this->printing ?? 0,
            'reservation' => $this->reservation ?? 0,
            'student_dev' => $this->student_dev ?? 0,
            'faculty_dev' => $this->faculty_dev ?? 0,
            'sem_training' => $this->sem_training ?? 0,
            'institutional_mem' => $this->institutional_mem ?? 0,
            'community_extension' => $this->community_extension ?? 0,
            'total' => $this->total ?? 0,
        ]);

        // Update budget history for UPDATE
        $this->updateBudgetHistory('update', $oldValues);

        session()->flash('message', 'Budget updated successfully!');
        $this->loadBudgets();
        $this->loadApprovedBudget();
        $this->closeModal();
    }

    private function updateBudgetHistory($action = 'create', $oldValues = [])
    {
        $historyData = [
            'department' => $this->department,
            'school_year' => $this->school_year,
            'asset' => $this->asset ?? 0,
            'office_supply' => $this->office_supply ?? 0,
            'postage' => $this->postage ?? 0,
            'printing' => $this->printing ?? 0,
            'reservation' => $this->reservation ?? 0,
            'student_dev' => $this->student_dev ?? 0,
            'faculty_dev' => $this->faculty_dev ?? 0,
            'sem_training' => $this->sem_training ?? 0,
            'institutional_mem' => $this->institutional_mem ?? 0,
            'community_extension' => $this->community_extension ?? 0,
            'total' => $this->total ?? 0,
            'action_type' => $action,
            'changed_by' => Auth::id(),
            'changed_at' => now(),
        ];

        // For updates, store the old values
        if ($action === 'update' && !empty($oldValues)) {
            $historyData['previous_values'] = json_encode($oldValues);
        }

        // Find existing history record and UPDATE it instead of creating new one
        $history = BudgetHistoriesModel::where('department', $this->department)
            ->where('school_year', $this->school_year)
            ->first();

        if ($history) {
            // Update existing record
            $history->update($historyData);
        } else {
            // Create new record only if it doesn't exist
            BudgetHistoriesModel::create($historyData);
        }
    }

    public function editBudget($department, $school_year = null)
    {
        $budget = BudgetModel::where('department', $department)
            ->when($school_year, fn($q) => $q->where('school_year', $school_year))
            ->first();

        if ($budget) {
            $this->department = $budget->department;
            $this->school_year = $budget->school_year;
            $this->asset = $budget->asset;
            $this->office_supply = $budget->office_supply;
            $this->postage = $budget->postage;
            $this->printing = $budget->printing;
            $this->reservation = $budget->reservation;
            $this->student_dev = $budget->student_dev;
            $this->faculty_dev = $budget->faculty_dev;
            $this->sem_training = $budget->sem_training;
            $this->institutional_mem = $budget->institutional_mem;
            $this->community_extension = $budget->community_extension;
            $this->total = $budget->total;
            
            $this->isEditMode = true;
            $this->showModal = true;
            
            $this->original_department = $department;
            $this->original_school_year = $school_year ?? $budget->school_year;
        } else {
            session()->flash('error', 'Budget not found for this department and school year!');
        }
    }

    public function getDepartmentBudget($department)
    {
        return $this->budgets[$department] ?? null;
    }

    public function formatCurrency($value)
    {
        return number_format($value ?? 0, 2);
    }

    public function calculateDivisionTotals($divisionDepartments)
    {
        $totals = [
            'set_budget' => 0,
            'asset' => 0,
            'office' => 0,
            'postage' => 0,
            'printing' => 0,
            'representation' => 0,
            'student' => 0,
            'faculty' => 0,
            'sem' => 0,
            'institutional' => 0,
            'community' => 0,
            'total' => 0
        ];

        foreach ($divisionDepartments as $dept) {
            $budget = $this->getDepartmentBudget($dept);
            if ($budget) {
                $totals['set_budget'] += $budget['total'] ?? 0;
                $totals['asset'] += $budget['asset'] ?? 0;
                $totals['office'] += $budget['office_supply'] ?? 0;
                $totals['postage'] += $budget['postage'] ?? 0;
                $totals['printing'] += $budget['printing'] ?? 0;
                $totals['representation'] += $budget['reservation'] ?? 0;
                $totals['student'] += $budget['student_dev'] ?? 0;
                $totals['faculty'] += $budget['faculty_dev'] ?? 0;
                $totals['sem'] += $budget['sem_training'] ?? 0;
                $totals['institutional'] += $budget['institutional_mem'] ?? 0;
                $totals['community'] += $budget['community_extension'] ?? 0;
                $totals['total'] += $budget['total'] ?? 0;
            }
        }

        return $totals;
    }

    public function clearTable()
    {
        BudgetModel::query()->delete();
        // Don't delete budget histories when clearing the table
        $this->loadBudgets();
        $this->loadApprovedBudget();
        session()->flash('message', 'Budget table has been cleared successfully.');
    }

    public function render()
    {
        if (Auth::user()->role == 'admin') {             
            return view('livewire.admin.general-b-r')->layout('layouts.admin');
        } else {
            abort(403);
        }
    }
}
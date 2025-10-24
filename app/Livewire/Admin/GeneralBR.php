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

    // Properties for balance calculation
    public $overall_budget = 0;
    public $allocated_budget = 0;
    public $remaining_budget = 0;

    // Approved budget totals (these should come from your approved budget source)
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
        // $this->calculateOverallBalance();
        $this->loadApprovedBudget(); // Load approved budget totals
    }

    public function loadApprovedBudget()
    {
        // Calculate approved budget as the sum of ALL budgets across all school years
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
        // $this->calculateOverallBalance();
    }

    // public function calculateOverallBalance()
    // {
    //     // Calculate total allocated budget from all departments
    //     $this->allocated_budget = BudgetModel::sum('total');
        
    //     // Calculate overall budget from sum of all category totals
    //     // This should use your approved budget, not the sum of allocated categories
    //     $this->overall_budget = $this->approvedTotals['total'];
        
    //     // Calculate remaining budget
    //     $this->remaining_budget = $this->overall_budget - $this->allocated_budget;
    // }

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
        $this->asset = null;
        $this->office_supply = null;
        $this->postage = null;
        $this->printing = null;
        $this->reservation = null;
        $this->student_dev = null;
        $this->faculty_dev = null;
        $this->sem_training = null;
        $this->institutional_mem = null;
        $this->community_extension = null;
        $this->total = null;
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
            session()->flash('error', 'A budget for this department and school year already exists!');
            return;
        }

        // Check if total allocated budget exceeds overall approved budget
        $currentAllocated = BudgetModel::sum('total');
        $newTotalAllocated = $currentAllocated + $this->total;
        
        // if ($newTotalAllocated > $this->approvedTotals['total']) {
        //     session()->flash('error', 'Total allocated budget would exceed the overall approved budget!');
        //     return;
        // }

        // Create new budget
        BudgetModel::create([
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

        // Update budget history
        $this->updateBudgetHistory();

        session()->flash('message', 'Budget created successfully!');
        $this->loadBudgets();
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
        $budget = BudgetModel::where('department', $this->original_department ?? $this->department)
            ->where('school_year', $this->original_school_year ?? $this->school_year)
            ->first();

        if (!$budget) {
            session()->flash('error', 'No existing budget found for this department and school year!');
            return;
        }

        // Check if department/school_year combination already exists (for another record)
        if ($this->department !== $this->original_department || $this->school_year !== $this->original_school_year) {
            $existing = BudgetModel::where('department', $this->department)
                ->where('school_year', $this->school_year)
                ->first();

            if ($existing) {
                session()->flash('error', 'A budget for this department and school year already exists!');
                return;
            }
        }

        // Check if total allocated budget exceeds overall approved budget
        $currentAllocated = BudgetModel::sum('total');
        $currentBudgetTotal = $budget->total;
        $newTotalAllocated = $currentAllocated - $currentBudgetTotal + $this->total;
        
        if ($newTotalAllocated > $this->approvedTotals['total']) {
            session()->flash('error', 'Total allocated budget would exceed the overall approved budget!');
            return;
        }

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

        // Update budget history
        $this->updateBudgetHistory();

        session()->flash('message', 'Budget updated successfully!');
        $this->loadBudgets();
        $this->closeModal();
    }

    private function updateBudgetHistory()
    {
        $historyData = [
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
        ];

        $history = BudgetHistoriesModel::where('department', $this->department)->first();

        if ($history) {
            $history->update($historyData);
        } else {
            BudgetHistoriesModel::create(array_merge(['department' => $this->department], $historyData));
        }
    }

    public function editBudget($department, $school_year = null)
    {
        $budget = BudgetModel::where('department', $department)
            ->when($school_year, fn($q) => $q->where('school_year', $school_year))
            ->first();

        if ($budget) {
            $this->fill($budget->toArray());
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

    // Calculate balance based on approved budget minus allocated amounts
    public function calculateBalanceTotals()
    {
        // Get actual allocated amounts from database
        $allocatedAmounts = [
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

        // Calculate balance (approved - allocated)
        $balance = [];
        foreach ($this->approvedTotals as $key => $approved) {
            $allocated = $allocatedAmounts[$key] ?? 0;
            $balance[$key] = $approved - $allocated;
        }

        return $balance;
    }

    public function clearTable()
    {
        BudgetModel::query()->delete();
        BudgetHistoriesModel::query()->delete();
        $this->loadBudgets();
        session()->flash('message', 'Budget table has been cleared successfully.');
    }

    public function render()
    {
        if (Auth::user()->role === 'admin') {             
            return view('livewire.admin.general-b-r')->layout('layouts.admin');
        } else {
            abort(403);
        }
    }
}
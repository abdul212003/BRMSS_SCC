<?php

namespace App\Livewire\Department;

use App\Models\BudgetModel;
use Livewire\Component;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;

class GeneralBudget extends Component
{
    public $selectedDepartment = 'all';
    public $selectedYear = '2023-2024';
    
    public $budgets = [];
    public $totalBudget = 0;
    public $totalDisbursed = 0;
    public $remainingBalance = 0;
    public $utilizationRate = 0;
    
    public $budgetTotals = [];
    public $disbursementTotals = [];

    protected $queryString = [
        'selectedDepartment' => ['except' => 'all'],
        'selectedYear' => ['except' => '2023-2024']
    ];

    public function mount()
    {
        $this->loadBudgetData();
        $this->calculateSummary();
        $this->calculateTotals();
    }

    public function updatedSelectedDepartment()
    {
        $this->refreshData();
    }

    public function updatedSelectedYear()
    {
        $this->refreshData();
    }

    public function exportToExcel()
    {
        $fileName = 'Budget_Allocation_' . 
                    ($this->selectedDepartment !== 'all' ? $this->selectedDepartment . '_' : '') .
                    str_replace('-', '_', $this->selectedYear) . '_' .
                    date('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            // UTF-8 BOM for proper Excel encoding
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Title
            fputcsv($file, ['BUDGET ALLOCATION ANALYTICS DASHBOARD']);
            fputcsv($file, []);
            
            // Filter Information
            fputcsv($file, ['Filter Information']);
            fputcsv($file, ['Department:', $this->selectedDepartment === 'all' ? 'All Departments' : $this->selectedDepartment]);
            fputcsv($file, ['School Year:', $this->selectedYear]);
            fputcsv($file, ['Generated:', date('F d, Y h:i A')]);
            fputcsv($file, []);
            
            // Summary Statistics
            fputcsv($file, ['SUMMARY']);
            fputcsv($file, ['Total Budget', 'Total Disbursed', 'Remaining Balance', 'Utilization Rate']);
            fputcsv($file, [
                '₱' . number_format($this->totalBudget, 2),
                '₱' . number_format($this->totalDisbursed, 2),
                '₱' . number_format($this->remainingBalance, 2),
                number_format($this->utilizationRate, 1) . '%'
            ]);
            fputcsv($file, []);
            
            // Column Headers
            fputcsv($file, [
                'Department',
                'School Year',
                'Budget Details',
                'Asset/Furniture & Fixture',
                'Office/Instructional Supplies',
                'Postage & Communication',
                'Printing',
                'Representation',
                'Student Development',
                'Faculty Development',
                'SEM & Training',
                'Institutional Membership',
                'Community Extension',
                'Total'
            ]);
            
            // Approved Budget Totals
            fputcsv($file, [
                'APPROVED BUDGET',
                '',
                '',
                '₱' . number_format($this->budgetTotals['asset'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['office_supply'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['postage'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['printing'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['reservation'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['student_dev'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['faculty_dev'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['sem_training'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['institutional_mem'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['community_extension'] ?? 0, 2),
                '₱' . number_format($this->budgetTotals['total'] ?? 0, 2)
            ]);
            
            fputcsv($file, []);
            
            // Budget Details
            if (count($this->budgets) > 0) {
                foreach ($this->budgets as $budget) {
                    fputcsv($file, [
                        $budget->department,
                        $budget->school_year,
                        'Allocated Budget',
                        '₱' . number_format($budget->asset, 2),
                        '₱' . number_format($budget->office_supply, 2),
                        '₱' . number_format($budget->postage, 2),
                        '₱' . number_format($budget->printing, 2),
                        '₱' . number_format($budget->reservation, 2),
                        '₱' . number_format($budget->student_dev, 2),
                        '₱' . number_format($budget->faculty_dev, 2),
                        '₱' . number_format($budget->sem_training, 2),
                        '₱' . number_format($budget->institutional_mem, 2),
                        '₱' . number_format($budget->community_extension, 2),
                        '₱' . number_format($budget->total, 2)
                    ]);
                }
            } else {
                fputcsv($file, ['No budget data available for the selected criteria']);
            }
            
            fputcsv($file, []);
            
            // Total Disbursement
            fputcsv($file, [
                'TOTAL DISBURSEMENT',
                '',
                '',
                '₱' . number_format($this->disbursementTotals['asset'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['office_supply'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['postage'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['printing'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['reservation'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['student_dev'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['faculty_dev'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['sem_training'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['institutional_mem'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['community_extension'] ?? 0, 2),
                '₱' . number_format($this->disbursementTotals['total'] ?? 0, 2)
            ]);
            
            // Balance
            fputcsv($file, [
                'BALANCE',
                '',
                '',
                '₱' . number_format(($this->budgetTotals['asset'] ?? 0) - ($this->disbursementTotals['asset'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['office_supply'] ?? 0) - ($this->disbursementTotals['office_supply'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['postage'] ?? 0) - ($this->disbursementTotals['postage'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['printing'] ?? 0) - ($this->disbursementTotals['printing'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['reservation'] ?? 0) - ($this->disbursementTotals['reservation'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['student_dev'] ?? 0) - ($this->disbursementTotals['student_dev'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['faculty_dev'] ?? 0) - ($this->disbursementTotals['faculty_dev'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['sem_training'] ?? 0) - ($this->disbursementTotals['sem_training'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['institutional_mem'] ?? 0) - ($this->disbursementTotals['institutional_mem'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['community_extension'] ?? 0) - ($this->disbursementTotals['community_extension'] ?? 0), 2),
                '₱' . number_format(($this->budgetTotals['total'] ?? 0) - ($this->disbursementTotals['total'] ?? 0), 2)
            ]);
            
            fputcsv($file, []);
            fputcsv($file, ['End of Report']);
            
            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function loadBudgetData()
    {
        $query = BudgetModel::query();

        if ($this->selectedDepartment !== 'all') {
            $query->where('department', $this->selectedDepartment);
        }
        
        $query->where('school_year', $this->selectedYear);
        
        $this->budgets = $query->get();
    }

    private function calculateSummary()
    {
        $this->totalBudget = $this->budgets->sum('total');
        
        // Get actual disbursed amount from database
        $this->totalDisbursed = $this->budgets->sum('total_disbursed');
        
        $this->remainingBalance = $this->totalBudget - $this->totalDisbursed;
        $this->utilizationRate = $this->totalBudget > 0 ? 
            ($this->totalDisbursed / $this->totalBudget) * 100 : 0;
    }

    private function calculateTotals()
    {
        $this->budgetTotals = $this->getBudgetTotals();
        $this->disbursementTotals = $this->getDisbursementTotals();
    }

    public function getDepartmentsProperty()
    {
        return BudgetModel::distinct()->pluck('department')->toArray();
    }

    public function getSchoolYearsProperty()
    {
        return BudgetModel::distinct()->orderBy('school_year', 'desc')->pluck('school_year')->toArray();
    }

    public function getBudgetTotals()
    {
        if ($this->budgets->isEmpty()) {
            return [
                'asset' => 0,
                'office_supply' => 0,
                'postage' => 0,
                'printing' => 0,
                'reservation' => 0,
                'student_dev' => 0,
                'faculty_dev' => 0,
                'sem_training' => 0,
                'institutional_mem' => 0,
                'community_extension' => 0,
                'total' => 0,
            ];
        }

        return [
            'asset' => $this->budgets->sum('asset'),
            'office_supply' => $this->budgets->sum('office_supply'),
            'postage' => $this->budgets->sum('postage'),
            'printing' => $this->budgets->sum('printing'),
            'reservation' => $this->budgets->sum('reservation'),
            'student_dev' => $this->budgets->sum('student_dev'),
            'faculty_dev' => $this->budgets->sum('faculty_dev'),
            'sem_training' => $this->budgets->sum('sem_training'),
            'institutional_mem' => $this->budgets->sum('institutional_mem'),
            'community_extension' => $this->budgets->sum('community_extension'),
            'total' => $this->budgets->sum('total'),
        ];
    }

    public function getDisbursementTotals()
    {
        if ($this->budgets->isEmpty()) {
            return [
                'asset' => 0,
                'office_supply' => 0,
                'postage' => 0,
                'printing' => 0,
                'reservation' => 0,
                'student_dev' => 0,
                'faculty_dev' => 0,
                'sem_training' => 0,
                'institutional_mem' => 0,
                'community_extension' => 0,
                'total' => 0,
            ];
        }

        // Get actual disbursement data from database columns
        return [
            'asset' => $this->budgets->sum('asset_disbursed'),
            'office_supply' => $this->budgets->sum('office_supply_disbursed'),
            'postage' => $this->budgets->sum('postage_disbursed'),
            'printing' => $this->budgets->sum('printing_disbursed'),
            'reservation' => $this->budgets->sum('reservation_disbursed'),
            'student_dev' => $this->budgets->sum('student_dev_disbursed'),
            'faculty_dev' => $this->budgets->sum('faculty_dev_disbursed'),
            'sem_training' => $this->budgets->sum('sem_training_disbursed'),
            'institutional_mem' => $this->budgets->sum('institutional_mem_disbursed'),
            'community_extension' => $this->budgets->sum('community_extension_disbursed'),
            'total' => $this->budgets->sum('total_disbursed'),
        ];
    }

    public function refreshData()
    {
        $this->loadBudgetData();
        $this->calculateSummary();
        $this->calculateTotals();
        
        // Dispatch event with data payload
        $this->dispatch('chartsUpdated', [
            'budgetTotals' => $this->budgetTotals,
            'disbursementTotals' => $this->disbursementTotals
        ]);
    }

    public function render()
    {
        if (Auth::user()->role == 'admin') {
            return view('livewire.department.general-budget', [
                'budgets' => $this->budgets,
                'departments' => $this->departments,
                'schoolYears' => $this->schoolYears,
                'budgetTotals' => $this->budgetTotals,
                'disbursementTotals' => $this->disbursementTotals,
            ])->layout('layouts.admin');
        } else {
            abort(403);
        }
    }
}
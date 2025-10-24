<?php

namespace App\Livewire\Department;

use Livewire\Component;
use App\Models\BudgetModel;
use App\Models\BudgetRequestModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BFSU extends Component
{
    public $department = 'BFSU';
    public $school_year = '';
    public $report_type = 'annual';
    public $report_month = '';
    public $report_year = '';

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
{
    $currentYear = date('Y');
    $nextYear = $currentYear + 1;
    $defaultSchoolYear = "{$currentYear}-{$nextYear}";

    // ✅ Try to get the latest BFSU budget from the database
    $latestBudgetYear = BudgetModel::where('department', 'BFSU')
        ->orderByDesc('school_year')
        ->value('school_year');

    // If a budget year exists in DB, use that instead of guessing
    if ($latestBudgetYear) {
        $this->school_year = trim($latestBudgetYear);
        $this->report_year = trim($latestBudgetYear);
    } else {
        // Fallback if no data found
        $this->school_year = $defaultSchoolYear;
        $this->report_year = $defaultSchoolYear;
    }

    $this->report_month = date('m');
}


    public function updated($property)
    {
        if ($property === 'report_type') {
            $this->report_month = '';
        }
        
        if ($property === 'school_year') {
            if ($this->school_year) {
                $this->report_year = $this->school_year;
            } else {
                $currentYear = date('Y');
                $nextYear = $currentYear + 1;
                $this->report_year = "{$currentYear}-{$nextYear}";
            }
            $this->report_month = '';
        }
    }

    public function render()
    {
        return view('livewire.department.b-f-s-u', [
            'disbursements' => $this->getDisbursements(),
            'disbursementTotals' => $this->getDisbursementTotals(),
            'months' => $this->getMonths(),
            'years' => $this->getYears(),
            'budget' => $this->getBFSUBudget(),
            'remainingBalances' => $this->getRemainingBalances(),
            'school_years' => $this->getSchoolYears()
        ])->layout('layouts.admin');
    }

    public function getBFSUBudget()
    {
        if (!$this->school_year) {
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
                'school_year' => 'N/A',
            ];
        }

        // Try exact match first
        $budget = BudgetModel::where('department', 'BFSU')
            ->where('school_year', $this->school_year)
            ->orderByDesc('budget_id')
            ->first();

        // If no exact match, try with trimmed comparison
        if (!$budget) {
            $budget = BudgetModel::where('department', 'BFSU')
                ->whereRaw('TRIM(school_year) = ?', [trim($this->school_year)])
                ->orderByDesc('budget_id')
                ->first();
        }

        if ($budget) {
            return [
                'asset' => (float) $budget->asset,
                'office_supply' => (float) $budget->office_supply,
                'postage' => (float) $budget->postage,
                'printing' => (float) $budget->printing,
                'reservation' => (float) $budget->reservation,
                'student_dev' => (float) $budget->student_dev,
                'faculty_dev' => (float) $budget->faculty_dev,
                'sem_training' => (float) $budget->sem_training,
                'institutional_mem' => (float) $budget->institutional_mem,
                'community_extension' => (float) $budget->community_extension,
                'total' => (float) $budget->total,
                'school_year' => $budget->school_year,
            ];
        }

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
            'school_year' => $this->school_year,
        ];
    }

    public function getDisbursements()
    {
        $query = BudgetRequestModel::where('department', 'BFSU')
            ->where('status', 'approved');

        // Apply monthly filter if report type is monthly
        if ($this->report_type === 'monthly' && $this->report_month && $this->report_year) {
            $yearParts = explode('-', $this->report_year);
            $startYear = isset($yearParts[0]) ? $yearParts[0] : $this->report_year;
            
            $query->whereYear('date', $startYear)
                  ->whereMonth('date', $this->report_month);
        }

        // Apply annual filter if report type is annual
        if ($this->report_type === 'annual' && $this->report_year) {
            $yearParts = explode('-', $this->report_year);
            $startYear = isset($yearParts[0]) ? $yearParts[0] : $this->report_year;
            
            $query->whereYear('date', $startYear);
        }

        $disbursements = $query->orderBy('date', 'desc')->get();

        // If school year is selected, filter by derived school year from date
        if ($this->school_year) {
            $disbursements = $disbursements->filter(function ($disbursement) {
                $disbursementSchoolYear = $this->getSchoolYearFromDate($disbursement->date);
                return $disbursementSchoolYear === $this->school_year;
            });
        }

        return $disbursements;
    }

    public function getDisbursementTotals()
    {
        $disbursements = $this->getDisbursements();
        $totals = [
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

        foreach ($disbursements as $disbursement) {
            $amount = (float) $disbursement->total;
            $source = $disbursement->source_of_fund;

            $categoryMapping = [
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

            if (isset($categoryMapping[$source])) {
                $category = $categoryMapping[$source];
                $totals[$category] += $amount;
                $totals['total'] += $amount;
            }
        }

        return $totals;
    }

    public function getRemainingBalances()
    {
        $budget = $this->getBFSUBudget();
        $disbursements = $this->getDisbursementTotals();

        return [
            'asset' => $budget['asset'] - $disbursements['asset'],
            'office_supply' => $budget['office_supply'] - $disbursements['office_supply'],
            'postage' => $budget['postage'] - $disbursements['postage'],
            'printing' => $budget['printing'] - $disbursements['printing'],
            'reservation' => $budget['reservation'] - $disbursements['reservation'],
            'student_dev' => $budget['student_dev'] - $disbursements['student_dev'],
            'faculty_dev' => $budget['faculty_dev'] - $disbursements['faculty_dev'],
            'sem_training' => $budget['sem_training'] - $disbursements['sem_training'],
            'institutional_mem' => $budget['institutional_mem'] - $disbursements['institutional_mem'],
            'community_extension' => $budget['community_extension'] - $disbursements['community_extension'],
            'total' => $budget['total'] - $disbursements['total'],
        ];
    }

    public function formatCurrency($amount)
    {
        return number_format((float) $amount, 2);
    }

    public function getSchoolYears()
    {
        // Get school years from BudgetModel
        $budgetYears = BudgetModel::where('department', 'BFSU')
            ->distinct()
            ->orderBy('school_year', 'desc')
            ->pluck('school_year')
            ->toArray();

        // Get school years from BudgetRequestModel dates
        $requestDates = BudgetRequestModel::where('department', 'BFSU')
            ->where('status', 'approved')
            ->distinct()
            ->orderBy('date', 'desc')
            ->pluck('date')
            ->toArray();

        $requestYears = [];
        foreach ($requestDates as $date) {
            $schoolYear = $this->getSchoolYearFromDate($date);
            if ($schoolYear && !in_array($schoolYear, $requestYears)) {
                $requestYears[] = $schoolYear;
            }
        }

        // Merge and remove duplicates
        $allYears = array_unique(array_merge($budgetYears, $requestYears));
        
        // If no years found in database, provide current year as default
        if (empty($allYears)) {
            $currentYear = date('Y');
            $nextYear = $currentYear + 1;
            $allYears = ["{$currentYear}-{$nextYear}"];
        }

        // Sort descending
        rsort($allYears);

        return $allYears;
    }

    /**
     * Derive school year from date
     * Assumes school year runs from August to July
     */
    private function getSchoolYearFromDate($date)
    {
        if (!$date) return null;

        $year = date('Y', strtotime($date));
        $month = date('m', strtotime($date));

        // If month is August (8) or later, it's the start of the school year
        if ($month >= 8) {
            $nextYear = $year + 1;
            return "{$year}-{$nextYear}";
        } else {
            // If month is January-July, it's the second half of the previous school year
            $prevYear = $year - 1;
            return "{$prevYear}-{$year}";
        }
    }

    public function getMonths()
    {
        return [
            '01' => 'January',
            '02' => 'February',
            '03' => 'March',
            '04' => 'April',
            '05' => 'May',
            '06' => 'June',
            '07' => 'July',
            '08' => 'August',
            '09' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December',
        ];
    }

    public function getYears()
    {
        $currentYear = date('Y');
        $years = [];
        
        // Generate past, current, and future school years
        for ($i = -5; $i <= 10; $i++) {
            $startYear = $currentYear + $i;
            $endYear = $startYear + 1;
            $schoolYear = "{$startYear}-{$endYear}";
            $years[$schoolYear] = $schoolYear;
        }
        
        return $years;
    }

    public function generatePDF()
    {
        if (!$this->school_year) {
            session()->flash('error', 'Please select a School Year to generate the report.');
            return;
        }

        $budget = $this->getBFSUBudget();
        $disbursements = $this->getDisbursements();
        $disbursementTotals = $this->getDisbursementTotals();
        $remainingBalances = $this->getRemainingBalances();

        if ($this->report_type === 'monthly') {
            if (!$this->report_month) {
                session()->flash('error', 'Please select a month for the monthly report.');
                return;
            }
            $monthName = $this->getMonths()[$this->report_month] ?? 'Unknown';
            $reportTitle = "BFSU Budget Report - {$monthName} {$this->report_year} (School Year: {$this->school_year})";
            $filename = "bfsu-budget-report-{$this->school_year}-{$this->report_month}.pdf";
        } else {
            $reportTitle = "BFSU Annual Budget Report - School Year {$this->school_year}";
            $filename = "bfsu-annual-budget-report-{$this->school_year}.pdf";
        }

        $data = [
            'report_title' => $reportTitle,
            'report_type' => $this->report_type,
            'report_month' => $this->report_month,
            'report_year' => $this->report_year,
            'school_year' => $this->school_year,
            'budget' => $budget,
            'disbursements' => $disbursements,
            'disbursementTotals' => $disbursementTotals,
            'remainingBalances' => $remainingBalances,
            'months' => $this->getMonths(),
        ];

        try {
            $pdf = Pdf::loadView('pdf.bfsu-budget-report', $data)
                    ->setPaper('a4', 'landscape')
                    ->setOption('defaultFont', 'Arial');

            return response()->streamDownload(
                function () use ($pdf) {
                    echo $pdf->output();
                },
                $filename
            );
        } catch (\Exception $e) {
            Log::error('PDF Generation Error: ' . $e->getMessage());
            session()->flash('error', 'Failed to generate PDF. Please try again.');
            return;
        }
    }
}
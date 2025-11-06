<?php

namespace App\Livewire\Department;

use Livewire\Component;
use App\Models\BudgetModel;
use App\Models\BudgetRequestModel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BookStore extends Component
{
    public $department = 'BOOKSTORE';
    public $school_year = '';
    public $report_type = 'annual'; // 'monthly' or 'annual'
    public $report_month = '';
    public $report_year = '';
    public $asset = 0;
    public $office_supply = 0;
    public $postage = 0;
    public $printing = 0;
    public $reservation = 0;
    public $student_dev = 0;
    public $faculty_dev = 0;
    public $sem_training = 0;
    public $institutional_mem = 0;
    public $community_extension = 0;
    public $total = 0;

    protected $listeners = ['refreshComponent' => '$refresh'];

    public function mount()
    {
        // Set default report year to current school year format
        $currentYear = date('Y');
        $nextYear = $currentYear + 1;
        $this->report_year = "{$currentYear}-{$nextYear}";
        $this->report_month = date('m');
    }

    public function updated($property)
    {
        // Reset month when report type changes
        if ($property === 'report_type') {
            $this->report_month = '';
        }
        
        // Reset filters when school year changes
        if ($property === 'school_year') {
            // If a school year is selected, set report_year to the selected school year
            if ($this->school_year) {
                $this->report_year = $this->school_year;
            } else {
                // If no school year selected, use current school year format
                $currentYear = date('Y');
                $nextYear = $currentYear + 1;
                $this->report_year = "{$currentYear}-{$nextYear}";
            }
            $this->report_month = '';
        }
    }

    public function render()
    {
        if(Auth::user()->role == 'executive'|| Auth::user()->role == 'admin')
        {
            return view('livewire.department.book-store', [
            'disbursements' => $this->getDisbursements(),
            'disbursementTotals' => $this->getDisbursementTotals(),
            'months' => $this->getMonths(),
            'years' => $this->getYears()
            ])->layout('layouts.admin');
        }
        else
        {
            abort(403);
        }
    }

    public function getBOOKSTOREBudget()
    {
        $query = BudgetModel::where('department', 'BOOKSTORE');

        if ($this->school_year) {
            $query->where('school_year', $this->school_year);
        }
        
        $budget = $query->first();
        
        if ($budget) {
            return [
                'asset' => $budget->asset,
                'office_supply' => $budget->office_supply,
                'postage' => $budget->postage,
                'printing' => $budget->printing,
                'reservation' => $budget->reservation,
                'student_dev' => $budget->student_dev,
                'faculty_dev' => $budget->faculty_dev,
                'sem_training' => $budget->sem_training,
                'institutional_mem' => $budget->institutional_mem,
                'community_extension' => $budget->community_extension,
                'total' => $budget->total,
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
            'school_year' => $this->school_year ?: 'N/A',
        ];
    }

    /**
     * Get approved requests (disbursements) for BOOKSTORE department
     */
    public function getDisbursements()
    {
        $query = BudgetRequestModel::where('department', 'BOOKSTORE')
            ->where('status', 'approved');

        // if ($this->school_year) {
        //     $query->where('school_year', $this->school_year);
        // }

        // Apply monthly filter if report type is monthly
        if ($this->report_type === 'monthly' && $this->report_month && $this->report_year) {
            // Extract the starting year from the school year string (e.g., "2025-2026" -> 2025)
            $startYear = explode('-', $this->report_year)[0];
            $query->whereYear('date', $startYear)
                ->whereMonth('date', $this->report_month);
        }

        // Apply annual filter if report type is annual and year is selected
        if ($this->report_type === 'annual' && $this->report_year) {
            // Extract the starting year from the school year string
            $startYear = explode('-', $this->report_year)[0];
            $query->whereYear('date', $startYear);
        }

        return $query->orderBy('date', 'desc')->get();
    }

    /**
     * Calculate total disbursements per category
     */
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
            $amount = $disbursement->total;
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

    /**
     * Calculate remaining balance per category
     */
    public function getRemainingBalances()
    {
        $budget = $this->getBOOKSTOREBudget();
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
        return number_format($amount, 2);
    }

    public function calculateTotal()
    {
        $this->total = 
            $this->asset +
            $this->office_supply +
            $this->postage +
            $this->printing +
            $this->reservation +
            $this->student_dev +
            $this->faculty_dev +
            $this->sem_training +
            $this->institutional_mem +
            $this->community_extension;
    }

    /**
     * Get available school years for filter - use exactly as stored in database
     */
    public function getSchoolYears()
    {
        return BudgetModel::where('department', 'BOOKSTORE')
            ->distinct()
            ->orderBy('school_year', 'desc')
            ->pluck('school_year')
            ->toArray();
    }

    /**
     * Get months for monthly report
     */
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

    /**
     * Get years for reports - current school year and all future school years
     */
    public function getYears()
    {
        $currentYear = date('Y');
        $years = [];
        
        // Generate current school year and future school years in "2025-2026" format
        for ($i = 0; $i <= 200; $i++) {
            $startYear = $currentYear + $i;
            $endYear = $startYear + 1;
            $schoolYear = "{$startYear}-{$endYear}";
            $years[$schoolYear] = $schoolYear;
        }
        
        return $years;
    }

    /**
     * Generate PDF Report
     */
    public function generatePDF()
    {
        $budget = $this->getBOOKSTOREBudget();
        $disbursements = $this->getDisbursements();
        $disbursementTotals = $this->getDisbursementTotals();
        $remainingBalances = $this->getRemainingBalances();

        // Determine report title and filename with school year
        if ($this->school_year) {
            if ($this->report_type === 'monthly') {
                $monthName = $this->getMonths()[$this->report_month] ?? 'Unknown';
                $reportTitle = "BOOKSTORE Budget Report - {$monthName} {$this->report_year} (School Year: {$this->school_year})";
                $filename = "bookstore-budget-report-{$this->school_year}-{$this->report_month}-{$this->report_year}.pdf";
            } else {
                $reportTitle = "BOOKSTORE Annual Budget Report - School Year {$this->school_year}";
                $filename = "bookstore-annual-budget-report-{$this->school_year}.pdf";
            }
        } else {
            if ($this->report_type === 'monthly') {
                $monthName = $this->getMonths()[$this->report_month] ?? 'Unknown';
                $reportTitle = "BOOKSTORE Budget Report - {$monthName} {$this->report_year}";
                $filename = "bookstore-budget-report-{$this->report_month}-{$this->report_year}.pdf";
            } else {
                $reportTitle = "BOOKSTORE Annual Budget Report - {$this->report_year}";
                $filename = "bookstore-annual-budget-report-{$this->report_year}.pdf";
            }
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

        $pdf = Pdf::loadView('pdf.department-budget-report', $data)
                  ->setPaper('a4', 'landscape')
                  ->setOption('defaultFont', 'Arial');

        return response()->streamDownload(
            function () use ($pdf) {
                echo $pdf->output();
            },
            $filename
        );
    }
}
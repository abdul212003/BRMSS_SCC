<?php

namespace App\Livewire\Department;

use Livewire\Component;
use App\Models\BudgetModel;
use App\Models\BudgetRequestModel;

class SCollegian extends Component
{
    public $department = 'S COLLEGIAN';
    public $school_year = '';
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

    public function render()
    {
        return view('livewire.department.s-collegian', [
            'disbursements' => $this->getDisbursements(),
            'disbursementTotals' => $this->getDisbursementTotals()
        ])->layout('layouts.admin');
    }

    public function getSCOLLEGIANBudget()
    {
        $budget = BudgetModel::where('department', 'S COLLEGIAN')->first();
        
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
                'total' => $budget->total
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
            'total' => 0
        ];
    }

    /**
     * Get approved requests (disbursements) for S COLLEGIAN department
     */
    public function getDisbursements()
    {
        return BudgetRequestModel::where('department', 'S COLLEGIAN')
            ->where('status', 'approved')
            ->orderBy('date', 'desc')
            ->get();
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
            'total' => 0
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
        $budget = $this->getSCOLLEGIANBudget();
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
            'total' => $budget['total'] - $disbursements['total']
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
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetModel extends Model
{
    protected $table = 'budgets';
    protected $primaryKey = 'budget_id';
    protected $fillable = [
        'department',
        'school_year',
        'asset',
        'office_supply',
        'postage',
        'printing',
        'reservation',
        'student_dev',
        'faculty_dev',
        'sem_training',
        'institutional_mem',
        'community_extension',
        'total',
    ];

    protected $casts = [
        'asset' => 'float',
        'office_supply' => 'float',
        'postage' => 'float',
        'printing' => 'float',
        'reservation' => 'float',
        'student_dev' => 'float',
        'faculty_dev' => 'float',
        'sem_training' => 'float',
        'institutional_mem' => 'float',
        'community_extension' => 'float',
        'total' => 'float',
    ];
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetHistoriesModel extends Model
{
    protected $table = 'budget_histories';

    protected $primaryKey = 'id';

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
}

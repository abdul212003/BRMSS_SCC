<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetRequestModel extends Model
{
    protected $table = 'budget_request'; 

    protected $primaryKey = 'request_id';

    protected $fillable = [
        'date',
        // 'name',
        'email',
        'department',
        'requested_by',
        'source_of_fund',
        'unit_head',
        'division_head',
        'payee',
        // 'number',
        'quantity',
        'unit',
        'particulars',
        'unit_cost',
        'amount',
        'total',
        'transaction_type',
        'transaction_purpose',
        'status',
        'transmittal_id',
        'items_json',
    ];
    
    protected $casts = [
     'total' => 'float',
     'items_json' => 'array',
    ];

    public function transmittal()
    {
        return $this->belongsTo(TransmittalModel::class);
    }

    public function transactionHistories()
    {
        return $this->hasMany(TransactionHistoryModel::class, 'request_id');
    }
}

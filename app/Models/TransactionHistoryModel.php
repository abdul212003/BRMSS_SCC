<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\BudgetRequestModel;

class TransactionHistoryModel extends Model
{
    protected $table = 'transaction_history';

    protected $primaryKey = 'history_id';

    protected $fillable = [
        'request_id',
        'department',
        'requested_by',
        'payee',
        'particulars',
        'amount',
        'total',
        'transaction_type',
        'transaction_purpose',
        'status',
        'date'
    ];

     public function budgetRequest()
    {
        return $this->belongsTo(BudgetRequestModel::class, 'request_id', 'request_id');
    }
}

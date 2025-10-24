<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TransmittalModel extends Model
{
    protected $table = 'transmittals';

    protected $primaryKey = 'id';

    protected $fillable = [
        'transmittal_number',
        'transmittal_date',
        'prepared_by',
        'notes',
        'total_amount',
        'request_count',
    ];

    protected $casts = [
        'transmittal_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    public function budgetRequests(): BelongsToMany
    {
        return $this->belongsToMany(BudgetRequestModel::class, 'transmittal_requests', 'transmittal_id',
        'request_id' );
    }

    public function transmittalRequests(): HasMany
    {
        return $this->hasMany(TransmittalRequest::class,'transmittal_id');
    }

     // Generate automatic transmittal number
    public static function generateTransmittalNumber()
    {
        $date = now()->format('Ymd');
        $lastTransmittal = self::where('transmittal_number', 'like', "TR-{$date}-%")->latest()->first();
        
        $sequence = $lastTransmittal ? (int)str_replace("TR-{$date}-", "", $lastTransmittal->transmittal_number) + 1 : 1;
        
        return "TR-{$date}-" . str_pad($sequence, 3, '0', STR_PAD_LEFT);
    }
}

class TransmittalRequest extends Model
{
    protected $table = 'transmittal_requests';

    protected $fillable = ['transmittal_id', 'request_id'];

    protected $primaryKey = 'transmittal_request_id';
    
    public function transmittal()
    {
        return $this->belongsTo(TransmittalModel::class,'transmittal_id');
    }
    
    public function budgetRequest()
    {
        return $this->belongsTo(BudgetRequestModel::class, 'request_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TransmittalModel extends Model
{
    use HasFactory;

    protected $table = 'transmittals';

    protected $primaryKey = 'id';

    protected $fillable = [
        'transmittal_number',
        'transmittal_date',
        'prepared_by',
        'notes',
        'total_amount',
        // 'request_count',
        'unprinted_request_count',
        'printed_request_count', 
        'is_printed',
        'printed_at',
    ];

    protected $casts = [
        'transmittal_date' => 'date',
        'total_amount' => 'decimal:2',
        'is_printed' => 'boolean',
        'printed_at' => 'datetime',
    ];

     protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->transmittal_number)) {
                $model->transmittal_number = self::generateTransmittalNumber();
            }

            // Ensure other defaults are handled safely
            if (empty($model->prepared_by) && auth()->check()) {
                $model->prepared_by = auth()->user()->name;
            }

            if (empty($model->transmittal_date)) {
                $model->transmittal_date = now();
            }
        });
    }


    public function budgetRequests(): BelongsToMany
    {
        return $this->belongsToMany(BudgetRequestModel::class, 'transmittal_requests', 'transmittal_id',
        'request_id' );
    }

    public function transmittalRequests(): HasMany
    {
        return $this->hasMany(TransmittalRequest::class,'transmittal_id');
    }

    /**
     * Get total request count (printed + unprinted)
     */
    public function getTotalRequestCountAttribute()
    {
        return ($this->unprinted_request_count ?? 0) + ($this->printed_request_count ?? 0);
    }

    /**
     * Update the request counts based on current budget requests
     */
    public function updateRequestCounts()
    {
        $unprintedCount = $this->budgetRequests()->where('is_printed', false)->count();
        $printedCount = $this->budgetRequests()->where('is_printed', true)->count();

        $this->update([
            'unprinted_request_count' => $unprintedCount,
            'printed_request_count' => $printedCount,
        ]);
    }

     // Generate automatic transmittal number
    public static function generateTransmittalNumber()
    {
        $date = now()->format('Ymd');

        // Fetch last transmittal for the same date, ordered by transmittal_number
        $lastTransmittal = self::where('transmittal_number', 'like', "TR-{$date}-%")
            ->orderByDesc('transmittal_number')
            ->first();

        // Extract and increment the sequence number
        $sequence = 1;
        if ($lastTransmittal) {
            $lastNumber = (int) str_replace("TR-{$date}-", "", $lastTransmittal->transmittal_number);
            $sequence = $lastNumber + 1;
        }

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

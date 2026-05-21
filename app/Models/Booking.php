<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'service_id',
        'user_id',
        'tiedName',
        'tiedAddress',
        'start_at',
        'appointment_date',
        'end_at',
        'status',
        'payment_status',
        'currentBasePrice_per_sqm',
        'sqm',
        'total_price',
        'notes',
        'is_seen'
    ];

    // Cast the timing strings to Carbon instances automatically
    protected $casts = [
        'start_at'         => 'datetime',
        'appointment_date' => 'datetime',
        'end_at'           => 'datetime',
    ];

    /**
     * Get the transactions for the booking.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the user who made the booking.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the service attached to the booking.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'couple_names',
        'contact_email',
        'contact_phone',
        'event_date',
        'location',
        'package_name',
        'total_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_amount' => 'decimal:2',
    ];

    protected $appends = ['amount_paid', 'balance'];

    public function payments(): HasMany
    {
        return $this->hasMany(BookingPayment::class);
    }

    protected function amountPaid(): Attribute
    {
        return Attribute::get(
            fn (): string => number_format(
                (float) $this->payments()->sum('amount'),
                2,
                '.',
                '',
            ),
        );
    }

    protected function balance(): Attribute
    {
        return Attribute::get(
            fn (): string => number_format(
                max(0, (float) $this->total_amount - (float) $this->amount_paid),
                2,
                '.',
                '',
            ),
        );
    }
}

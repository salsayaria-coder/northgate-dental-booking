<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    /**
     * The services patients can book. The booking form, the validation
     * rules and the admin panel all read from this single list so they
     * can never drift out of sync.
     */
    public const SERVICES = [
        'Checkups & Cleaning',
        'Fillings',
        'Teeth Whitening',
        'Root Canal',
        'Braces & Aligners',
        'Emergency Care',
    ];

    /**
     * The lifecycle of an appointment. New bookings start as "pending";
     * staff move them forward (or cancel) from the admin panel.
     */
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    /**
     * Clinic opening hours keyed by ISO weekday (1 = Monday ... 7 = Sunday).
     * Sunday is absent because the clinic is closed that day.
     */
    public const OPENING_HOURS = [
        1 => ['08:00', '18:00'], // Monday
        2 => ['08:00', '18:00'], // Tuesday
        3 => ['08:00', '18:00'], // Wednesday
        4 => ['08:00', '18:00'], // Thursday
        5 => ['08:00', '18:00'], // Friday
        6 => ['09:00', '14:00'], // Saturday
    ];

    protected $fillable = [
        'name',
        'email',
        'phone',
        'service',
        'preferred_date',
        'preferred_time',
        'message',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;

class AppointmentController extends Controller
{
    /**
     * Handle a booking submitted from the public landing page.
     *
     * Validation lives in StoreAppointmentRequest; on failure Laravel
     * redirects back automatically with errors + old input preserved.
     */
    public function store(StoreAppointmentRequest $request): RedirectResponse
    {
        $appointment = Appointment::create($request->validated());

        // Later: queue a confirmation email / staff notification here, e.g.
        // Mail::to($appointment->email)->queue(new AppointmentReceived($appointment));

        return redirect(url('/').'#book')->with(
            'booking_confirmed',
            "Thanks, {$appointment->name}! We've received your request for "
            ."{$appointment->service} on {$appointment->preferred_date->format('D, M j')} "
            ."at {$appointment->preferred_time}. We'll call you shortly to confirm.",
        );
    }
}

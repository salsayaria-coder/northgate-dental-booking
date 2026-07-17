<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AppointmentSeeder extends Seeder
{
    /**
     * A handful of believable demo bookings so the admin panel has
     * something to show on first run. Dates are relative to "today"
     * so the data never looks stale.
     */
    public function run(): void
    {
        $demo = [
            ['Maya Thompson', 'maya.thompson@example.com', '+1 (555) 301-2214', 'Checkups & Cleaning', 1, '09:30', 'First visit — slight sensitivity on the lower left side.', 'pending'],
            ['Daniel Okafor', 'd.okafor@example.com', '+1 (555) 887-4409', 'Teeth Whitening', 2, '14:00', null, 'confirmed'],
            ['Sofia Ramirez', 'sofia.r@example.com', '+1 (555) 662-9081', 'Emergency Care', 0, '11:00', 'Chipped a front tooth this morning, quite a lot of pain.', 'confirmed'],
            ['James Whitfield', 'jwhitfield@example.com', '+1 (555) 774-2136', 'Root Canal', 4, '10:00', 'Referred by Dr. Patel.', 'pending'],
            ['Amira Haddad', 'amira.haddad@example.com', '+1 (555) 518-6650', 'Braces & Aligners', 6, '13:30', 'Consultation for clear aligners.', 'pending'],
            ['Peter Lindqvist', 'p.lindqvist@example.com', '+1 (555) 209-8837', 'Fillings', -3, '15:30', null, 'completed'],
        ];

        foreach ($demo as [$name, $email, $phone, $service, $daysFromNow, $time, $message, $status]) {
            $date = Carbon::today()->addDays($daysFromNow);

            // Keep seeded dates off Sundays so demo data respects clinic hours.
            if ($date->isSunday()) {
                $date->addDay();
            }

            Appointment::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'service' => $service,
                'preferred_date' => $date,
                'preferred_time' => $time,
                'message' => $message,
                'status' => $status,
            ]);
        }
    }
}

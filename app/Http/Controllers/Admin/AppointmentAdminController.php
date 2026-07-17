<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Staff-facing appointment management. All routes using this controller
 * sit behind the "auth" middleware (see routes/web.php).
 */
class AppointmentAdminController extends Controller
{
    /**
     * Dashboard: status counts + all appointments, newest first.
     */
    public function index(): View
    {
        return view('admin.appointments.index', [
            'appointments' => Appointment::latest()->paginate(15),
            'counts' => [
                'total' => Appointment::count(),
                'pending' => Appointment::where('status', 'pending')->count(),
                'confirmed' => Appointment::where('status', 'confirmed')->count(),
                'completed' => Appointment::where('status', 'completed')->count(),
            ],
        ]);
    }

    /**
     * Update a single appointment's status (pending → confirmed → …).
     */
    public function updateStatus(Request $request, Appointment $appointment): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Appointment::STATUSES)],
        ]);

        $appointment->update($validated);

        return back()->with('status_updated', "Appointment for {$appointment->name} marked as {$appointment->status}.");
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $appointment->delete();

        return back()->with('status_updated', "Appointment for {$appointment->name} deleted.");
    }
}

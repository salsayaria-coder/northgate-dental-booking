{{--
    Admin dashboard: status summary + all appointments, newest first.
    Uses the Breeze app layout; the whole /admin area is auth-protected.
--}}
<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-bold leading-tight text-slate-800">Appointments</h1>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        {{-- Flash after status change / delete --}}
        @if (session('status_updated'))
            <div class="rounded-xl border border-primary-200 bg-primary-50 px-4 py-3 text-sm font-semibold text-primary-900"
                role="status">
                {{ session('status_updated') }}
            </div>
        @endif

        {{-- Count summary --}}
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ([
                ['Total', $counts['total'], 'bg-slate-100 text-slate-700'],
                ['Pending', $counts['pending'], 'bg-amber-100 text-amber-800'],
                ['Confirmed', $counts['confirmed'], 'bg-primary-100 text-primary-800'],
                ['Completed', $counts['completed'], 'bg-emerald-100 text-emerald-800'],
            ] as [$label, $count, $chip])
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">{{ $label }}</p>
                    <p class="mt-1 inline-flex rounded-lg px-2.5 py-0.5 text-2xl font-extrabold {{ $chip }}">
                        {{ $count }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Appointments table (scrolls horizontally on small screens) --}}
        <div class="overflow-x-auto rounded-2xl border border-slate-100 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th scope="col" class="px-4 py-3">Patient</th>
                        <th scope="col" class="px-4 py-3">Service</th>
                        <th scope="col" class="px-4 py-3">Date & time</th>
                        <th scope="col" class="px-4 py-3">Phone</th>
                        <th scope="col" class="px-4 py-3">Status</th>
                        <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($appointments as $appointment)
                        <tr class="align-top hover:bg-slate-50/60">
                            <td class="px-4 py-3">
                                <p class="font-bold text-slate-900">{{ $appointment->name }}</p>
                                <p class="text-xs text-slate-500">{{ $appointment->email }}</p>
                                @if ($appointment->message)
                                    <p class="mt-1 max-w-56 text-xs italic text-slate-500" title="{{ $appointment->message }}">
                                        “{{ \Illuminate\Support\Str::limit($appointment->message, 60) }}”
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $appointment->service }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">
                                {{ $appointment->preferred_date->format('D, M j Y') }}<br>
                                <span class="text-xs text-slate-500">
                                    {{ \Carbon\Carbon::parse($appointment->preferred_time)->format('g:i a') }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $appointment->phone) }}"
                                    class="text-primary-700 hover:underline">{{ $appointment->phone }}</a>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = [
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'confirmed' => 'bg-primary-100 text-primary-800',
                                        'completed' => 'bg-emerald-100 text-emerald-800',
                                        'cancelled' => 'bg-slate-100 text-slate-500',
                                    ][$appointment->status];
                                @endphp
                                <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold capitalize {{ $badge }}">
                                    {{ $appointment->status }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    {{-- Status change: select auto-submits --}}
                                    <form method="POST"
                                        action="{{ route('admin.appointments.status', $appointment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <label class="sr-only"
                                            for="status-{{ $appointment->id }}">Change status for {{ $appointment->name }}</label>
                                        <select id="status-{{ $appointment->id }}" name="status"
                                            onchange="this.form.submit()"
                                            class="rounded-lg border-slate-200 py-1.5 pe-8 text-xs font-semibold focus:border-primary-500 focus:ring-primary-500">
                                            @foreach (\App\Models\Appointment::STATUSES as $status)
                                                <option value="{{ $status }}" @selected($appointment->status === $status)>
                                                    {{ ucfirst($status) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('admin.appointments.destroy', $appointment) }}"
                                        onsubmit="return confirm('Delete the appointment for {{ $appointment->name }}? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="rounded-lg px-2.5 py-1.5 text-xs font-bold text-red-600 transition hover:bg-red-50"
                                            aria-label="Delete appointment for {{ $appointment->name }}">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-500">
                                No appointments yet — they'll appear here as soon as someone books.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $appointments->links() }}
    </div>
</x-app-layout>

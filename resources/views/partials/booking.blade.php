{{--
    Booking form. Posts to AppointmentController@store; validation rules
    live in StoreAppointmentRequest. Old input is preserved on errors and
    a flash message is shown on success.
--}}
<section id="book" class="mx-auto max-w-6xl scroll-mt-24 px-4 py-20 sm:px-6">
    <div class="mx-auto max-w-2xl">
        <div class="text-center">
            <h2 class="font-display text-3xl tracking-tight text-slate-900 sm:text-4xl">Book your appointment</h2>
            <p class="mt-3 text-lg text-slate-600">
                Pick a time that suits you — we'll call to confirm within one working day.
            </p>
        </div>

        {{-- Success flash --}}
        @if (session('booking_confirmed'))
            <div class="mt-8 flex items-start gap-3 rounded-2xl border border-primary-200 bg-primary-50 p-5 text-primary-900"
                role="status">
                <x-icon name="check-circle" class="mt-0.5 h-6 w-6 shrink-0 text-primary-600" />
                <p class="font-semibold">{{ session('booking_confirmed') }}</p>
            </div>
        @endif

        {{-- Validation error summary --}}
        @if ($errors->any())
            <div class="mt-8 rounded-2xl border border-red-200 bg-red-50 p-5 text-red-800" role="alert">
                <p class="font-bold">Please fix the following before submitting:</p>
                <ul class="mt-2 list-inside list-disc text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('appointments.store') }}"
            class="mt-8 grid gap-5 rounded-3xl border border-slate-100 bg-white p-6 shadow-sm sm:grid-cols-2 sm:p-8">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-bold text-slate-800">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name"
                    aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                    @if ($errors->has('name')) aria-describedby="name-error" @endif
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('name')])>
                @error('name')
                    <p id="name-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-bold text-slate-800">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    @if ($errors->has('email')) aria-describedby="email-error" @endif
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('email')])>
                @error('email')
                    <p id="email-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="mb-1.5 block text-sm font-bold text-slate-800">Phone</label>
                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required autocomplete="tel"
                    placeholder="+1 (555) 000-0000" aria-invalid="{{ $errors->has('phone') ? 'true' : 'false' }}"
                    @if ($errors->has('phone')) aria-describedby="phone-error" @endif
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('phone')])>
                @error('phone')
                    <p id="phone-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="service" class="mb-1.5 block text-sm font-bold text-slate-800">Service</label>
                <select id="service" name="service" required
                    aria-invalid="{{ $errors->has('service') ? 'true' : 'false' }}"
                    @if ($errors->has('service')) aria-describedby="service-error" @endif
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('service')])>
                    <option value="" disabled @selected(!old('service'))>Choose a service…</option>
                    @foreach (\App\Models\Appointment::SERVICES as $service)
                        <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                    @endforeach
                </select>
                @error('service')
                    <p id="service-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="preferred_date" class="mb-1.5 block text-sm font-bold text-slate-800">Preferred date</label>
                <input type="date" id="preferred_date" name="preferred_date" value="{{ old('preferred_date') }}"
                    required min="{{ now()->toDateString() }}"
                    aria-invalid="{{ $errors->has('preferred_date') ? 'true' : 'false' }}"
                    @if ($errors->has('preferred_date')) aria-describedby="preferred-date-error" @endif
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('preferred_date')])>
                @error('preferred_date')
                    <p id="preferred-date-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="preferred_time" class="mb-1.5 block text-sm font-bold text-slate-800">Preferred time</label>
                <input type="time" id="preferred_time" name="preferred_time" value="{{ old('preferred_time') }}"
                    required step="1800" aria-invalid="{{ $errors->has('preferred_time') ? 'true' : 'false' }}"
                    aria-describedby="time-hint{{ $errors->has('preferred_time') ? ' preferred-time-error' : '' }}"
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('preferred_time')])>
                <p id="time-hint" class="mt-1 text-xs text-slate-500">Mon–Fri 8:00–18:00 · Sat 9:00–14:00 · closed Sun</p>
                @error('preferred_time')
                    <p id="preferred-time-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <label for="message" class="mb-1.5 block text-sm font-bold text-slate-800">
                    Anything we should know? <span class="font-normal text-slate-500">(optional)</span>
                </label>
                <textarea id="message" name="message" rows="3"
                    aria-invalid="{{ $errors->has('message') ? 'true' : 'false' }}"
                    @if ($errors->has('message')) aria-describedby="message-error" @endif
                    placeholder="e.g. sensitive teeth, dental anxiety, insurance questions…"
                    @class(['w-full rounded-xl border-slate-300 focus:border-primary-500 focus:ring-primary-500', 'border-red-400' => $errors->has('message')])>{{ old('message') }}</textarea>
                @error('message')
                    <p id="message-error" class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="sm:col-span-2">
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-accent-500 px-7 py-3.5 text-base font-bold text-slate-900 shadow-md shadow-accent-500/20 transition hover:bg-accent-400 sm:w-auto">
                    <x-icon name="calendar" class="h-5 w-5" /> Request appointment
                </button>
                <p class="mt-3 text-xs text-slate-500">
                    Submitting a request doesn't lock in the slot — we'll confirm by phone.
                </p>
            </div>
        </form>
    </div>
</section>

{{-- Dentists. Initials stand in for photos — no external images. --}}
@php
    $dentists = [
        ['EM', 'Dr. Elena Marsh', 'General & Cosmetic Dentistry', 'Known for turning nervous patients into regulars.'],
        ['OH', 'Dr. Omar Haddad', 'Orthodontics', 'Straightens smiles with braces and clear aligners.'],
        ['PN', 'Dr. Priya Nair', 'Endodontics', 'Makes root canals genuinely uneventful.'],
    ];
@endphp

<section id="dentists" class="bg-white py-20">
    <div class="mx-auto max-w-6xl px-4 sm:px-6">
        <div class="max-w-2xl">
            <h2 class="font-display text-3xl tracking-tight text-slate-900 sm:text-4xl">Meet your dentists</h2>
            <p class="mt-3 text-lg text-slate-600">Experienced, friendly, and honest about what you do — and don't — need.</p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-3">
            @foreach ($dentists as [$initials, $name, $specialty, $line])
                <article class="rounded-2xl border border-slate-100 bg-slate-50 p-6 text-center shadow-sm">
                    {{-- Photo placeholder --}}
                    <span
                        class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-primary-100 to-primary-300 font-display text-2xl text-primary-800"
                        aria-hidden="true">{{ $initials }}</span>
                    <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $name }}</h3>
                    <p class="text-sm font-semibold text-primary-600">{{ $specialty }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ $line }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

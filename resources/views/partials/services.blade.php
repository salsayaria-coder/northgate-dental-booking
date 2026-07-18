{{-- Services grid. Keep titles in sync with Appointment::SERVICES. --}}
@php
    $services = [
        ['sparkles', 'Checkups & Cleaning', 'Thorough, gentle hygiene visits that keep small problems small.'],
        ['shield-check', 'Fillings', 'Tooth-colored fillings that blend in and last for years.'],
        ['sun', 'Teeth Whitening', 'Safe, even whitening — noticeably brighter in a single visit.'],
        ['activity', 'Root Canal', 'Modern, comfortable root canal treatment that saves your tooth.'],
        ['smile', 'Braces & Aligners', 'Discreet aligners and braces for confident, straighter smiles.'],
        ['zap', 'Emergency Care', 'In pain? Same-day emergency slots, every day we\'re open.'],
    ];
@endphp

<section id="services" class="mx-auto max-w-6xl px-4 py-20 sm:px-6">
    <div class="max-w-2xl">
        <h2 class="font-display text-3xl tracking-tight text-slate-900 sm:text-4xl">Everything your smile needs</h2>
        <p class="mt-3 text-lg text-slate-600">Six core treatments, one calm and friendly team.</p>
    </div>

    <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($services as [$icon, $title, $blurb])
            <article
                class="rounded-2xl border border-slate-200/70 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg motion-reduce:transform-none">
                <span
                    class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-primary-600 to-primary-400 text-white">
                    <x-icon :name="$icon" />
                </span>
                <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $title }}</h3>
                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">{{ $blurb }}</p>
            </article>
        @endforeach
    </div>
</section>

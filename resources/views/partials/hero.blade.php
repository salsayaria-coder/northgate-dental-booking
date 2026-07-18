{{-- Hero: deep teal field with soft aqua/amber glows behind a serif headline. --}}
<section class="relative overflow-hidden bg-primary-950 text-white">
    {{-- Ambient glows (decorative) --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0">
        <div class="absolute -top-32 left-1/2 h-96 w-[42rem] -translate-x-1/3 rounded-full bg-primary-600/40 blur-3xl"></div>
        <div class="absolute -bottom-40 -left-24 h-80 w-[30rem] rounded-full bg-accent-500/10 blur-3xl"></div>
    </div>

    <div class="relative mx-auto max-w-6xl px-4 py-24 sm:px-6 sm:py-32">
        <div class="max-w-2xl">
            <p
                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-1.5 text-xs font-bold uppercase tracking-wider text-primary-100">
                <x-icon name="heart-pulse" class="h-4 w-4 text-accent-400" /> Welcoming new patients
            </p>
            <h1 class="mt-6 font-display text-4xl leading-tight tracking-tight sm:text-6xl sm:leading-[1.1]">
                Dentistry that actually puts you <span class="text-accent-400">at&nbsp;ease</span>.
            </h1>
            <p class="mt-6 max-w-xl text-lg leading-relaxed text-primary-100/90">
                From routine checkups to same-day emergencies, our team takes the time to explain, reassure and
                treat you gently — so visiting the dentist stops being something you dread.
            </p>
            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a href="#book"
                    class="inline-flex items-center justify-center gap-2 rounded-full bg-accent-500 px-7 py-3.5 text-base font-bold text-slate-900 shadow-lg shadow-accent-500/25 transition hover:bg-accent-400">
                    <x-icon name="calendar" class="h-5 w-5" /> Book Appointment
                </a>
                <a href="tel:+15552401180"
                    class="inline-flex items-center justify-center gap-2 rounded-full border border-white/20 px-7 py-3.5 text-base font-bold text-white transition hover:bg-white/10">
                    <x-icon name="phone" class="h-5 w-5" /> Call us
                </a>
            </div>
            <p class="mt-8 flex items-center gap-2 text-sm text-primary-200">
                <x-icon name="clock" class="h-4 w-4 text-accent-400" />
                Open Mon–Fri 8am–6pm · Sat 9am–2pm · same-day emergency slots
            </p>
        </div>
    </div>
</section>

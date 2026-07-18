{{-- Why choose us + testimonials --}}
<section id="about" class="relative overflow-hidden bg-primary-950 py-20 text-white">
    {{-- Ambient glow (decorative) --}}
    <div aria-hidden="true"
        class="pointer-events-none absolute -top-32 right-0 h-80 w-[36rem] rounded-full bg-primary-600/25 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
        <h2 class="font-display text-3xl tracking-tight sm:text-4xl">Why patients choose Northgate</h2>

        <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $points = [
                    ['zap', 'Same-day emergencies', 'In pain today? We keep slots free every day for urgent care.'],
                    ['heart-pulse', 'Gentle by design', 'Numbing that works, honest pacing, and no lectures — ever.'],
                    ['sparkles', 'Modern equipment', 'Digital X-rays and 3D scans mean faster, more precise visits.'],
                    ['circle-dollar-sign', 'Transparent pricing', 'A clear written quote before any treatment begins.'],
                ];
            @endphp
            @foreach ($points as [$icon, $title, $blurb])
                <div>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/10 bg-white/5 text-primary-200">
                        <x-icon :name="$icon" class="h-5 w-5" />
                    </span>
                    <h3 class="mt-3 font-bold">{{ $title }}</h3>
                    <p class="mt-1 text-sm leading-relaxed text-primary-200">{{ $blurb }}</p>
                </div>
            @endforeach
        </div>

        {{-- Testimonials --}}
        <div class="mt-16 grid gap-5 md:grid-cols-3">
            @php
                $quotes = [
                    ['I put off the dentist for six years. One visit here and I honestly don\'t know what I was afraid of.', 'Rachel B.'],
                    ['Chipped a tooth on a Saturday morning — they saw me at noon and fixed it by one. Incredible.', 'Marcus D.'],
                    ['They talked my 7-year-old through every step. She now asks when she gets to go back.', 'Lena K.'],
                ];
            @endphp
            @foreach ($quotes as [$quote, $name])
                <figure class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                    <div class="flex gap-1 text-accent-400" role="img" aria-label="5 out of 5 stars">
                        @for ($i = 0; $i < 5; $i++)
                            <x-icon name="star" class="h-4 w-4 fill-current" />
                        @endfor
                    </div>
                    <blockquote class="mt-3 text-sm leading-relaxed text-primary-50">“{{ $quote }}”</blockquote>
                    <figcaption class="mt-3 text-sm font-bold text-primary-200">{{ $name }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

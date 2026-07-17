<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description"
        content="Northgate Dental — gentle, modern dentistry in Riverside. Checkups, whitening, braces and same-day emergency care. Book an appointment online.">
    <title>{{ $title ?? 'Northgate Dental — Gentle, modern dentistry in Riverside' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 font-sans text-slate-700 antialiased">
    {{-- Sticky header with anchor navigation --}}
    <header class="sticky top-0 z-40 border-b border-slate-100 bg-white/90 backdrop-blur"
        x-data="{ open: false }">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="Northgate Dental home">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-600 text-white">
                    <x-icon name="smile" class="h-5 w-5" />
                </span>
                <span class="text-lg font-extrabold tracking-tight text-slate-900">Northgate<span
                        class="text-primary-600">Dental</span></span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-semibold md:flex" aria-label="Main">
                <a href="#services" class="transition hover:text-primary-600">Services</a>
                <a href="#dentists" class="transition hover:text-primary-600">Dentists</a>
                <a href="#about" class="transition hover:text-primary-600">About</a>
                <a href="#contact" class="transition hover:text-primary-600">Contact</a>
            </nav>

            <div class="flex items-center gap-2">
                <a href="#book"
                    class="hidden rounded-full bg-accent-500 px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-accent-600 sm:inline-flex">
                    Book Appointment
                </a>
                {{-- Mobile menu toggle --}}
                <button type="button" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 md:hidden"
                    @click="open = !open" :aria-expanded="open" aria-controls="mobile-nav"
                    aria-label="Toggle navigation menu">
                    <x-icon name="menu" x-show="!open" />
                    <x-icon name="x" x-show="open" x-cloak style="display: none" />
                </button>
            </div>
        </div>

        {{-- Mobile nav --}}
        <nav id="mobile-nav" class="border-t border-slate-100 bg-white px-4 py-3 md:hidden" x-show="open"
            @click="open = false" x-cloak style="display: none" aria-label="Mobile">
            <div class="flex flex-col gap-1 text-sm font-semibold">
                <a href="#services" class="rounded-lg px-3 py-2.5 hover:bg-primary-50">Services</a>
                <a href="#dentists" class="rounded-lg px-3 py-2.5 hover:bg-primary-50">Dentists</a>
                <a href="#about" class="rounded-lg px-3 py-2.5 hover:bg-primary-50">About</a>
                <a href="#contact" class="rounded-lg px-3 py-2.5 hover:bg-primary-50">Contact</a>
                <a href="#book"
                    class="mt-2 rounded-full bg-accent-500 px-5 py-2.5 text-center font-bold text-white">Book
                    Appointment</a>
            </div>
        </nav>
    </header>

    <main>
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="bg-primary-950 text-primary-100">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-3">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="Northgate Dental home">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-600 text-white">
                        <x-icon name="smile" class="h-5 w-5" />
                    </span>
                    <span class="text-lg font-extrabold text-white">Northgate<span
                            class="text-primary-300">Dental</span></span>
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-primary-200">
                    Gentle, modern dentistry for the whole family — right here in Riverside.
                </p>
            </div>

            <nav aria-label="Footer">
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Quick links</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="#services" class="hover:text-white">Services</a></li>
                    <li><a href="#dentists" class="hover:text-white">Our dentists</a></li>
                    <li><a href="#book" class="hover:text-white">Book an appointment</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Staff login</a></li>
                </ul>
            </nav>

            <div>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Find us</h2>
                <ul class="mt-4 space-y-2 text-sm">
                    <li class="flex items-start gap-2">
                        <x-icon name="map-pin" class="mt-0.5 h-4 w-4 shrink-0" />48 Northgate Avenue, Riverside
                    </li>
                    <li class="flex items-start gap-2">
                        <x-icon name="phone" class="mt-0.5 h-4 w-4 shrink-0" />
                        <a href="tel:+15552401180" class="hover:text-white">+1 (555) 240-1180</a>
                    </li>
                </ul>
                {{-- Social placeholders --}}
                <div class="mt-5 flex gap-3" aria-label="Social media (placeholders)">
                    @foreach (['Facebook' => 'f', 'Instagram' => 'ig', 'X' => 'x'] as $network => $label)
                        <a href="#" aria-label="{{ $network }} (placeholder)"
                            class="flex h-9 w-9 items-center justify-center rounded-full bg-primary-800 text-xs font-bold uppercase text-primary-100 transition hover:bg-primary-700">{{ $label }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="border-t border-primary-900 py-5 text-center text-xs text-primary-300">
            © {{ date('Y') }} Northgate Dental. Fictional clinic — portfolio demo project.
        </div>
    </footer>
</body>

</html>

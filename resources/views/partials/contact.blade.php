{{-- Contact: address, hours, phone, map placeholder --}}
<section id="contact" class="bg-white py-20">
    <div class="mx-auto grid max-w-6xl gap-10 px-4 sm:px-6 lg:grid-cols-2">
        <div>
            <h2 class="font-display text-3xl tracking-tight text-slate-900 sm:text-4xl">Come say hello</h2>
            <p class="mt-3 text-lg text-slate-600">Street parking out front, and we're two minutes from Riverside station.</p>

            <ul class="mt-8 space-y-5">
                <li class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                        <x-icon name="map-pin" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-900">Address</h3>
                        <p class="text-slate-600">48 Northgate Avenue, Riverside</p>
                    </div>
                </li>
                <li class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                        <x-icon name="clock" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-900">Opening hours</h3>
                        <p class="text-slate-600">Mon–Fri 8:00am–6:00pm<br>Sat 9:00am–2:00pm<br>Sun closed</p>
                    </div>
                </li>
                <li class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                        <x-icon name="phone" class="h-5 w-5" />
                    </span>
                    <div>
                        <h3 class="font-bold text-slate-900">Phone</h3>
                        <a href="tel:+15552401180" class="font-semibold text-primary-700 hover:underline">+1 (555) 240-1180</a>
                    </div>
                </li>
            </ul>
        </div>

        {{-- Styled map placeholder (no external embeds in this demo) --}}
        <div class="flex min-h-72 items-center justify-center rounded-3xl border-2 border-dashed border-primary-200 bg-primary-50"
            role="img" aria-label="Map placeholder showing the clinic location at 48 Northgate Avenue">
            <div class="text-center">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-primary-600 shadow-sm">
                    <x-icon name="map-pin" class="h-7 w-7" />
                </span>
                <p class="mt-3 font-bold text-primary-800">48 Northgate Avenue</p>
                <p class="text-sm text-primary-600">Interactive map coming soon</p>
            </div>
        </div>
    </div>
</section>

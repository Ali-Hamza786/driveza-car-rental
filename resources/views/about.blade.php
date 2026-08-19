<x-guest-layout title="About Us">
    <x-page-header title="About Us" caption="Your trusted partner on every journey"
        sub-title="At DriveZA, we make car rental simple, reliable, and convenient,helping you find the right vehicle for every journey." />

    {{-- =========================================================
        COMPANY INTRODUCTION
    ========================================================== --}}
    <section class="bg-white py-16 dark:bg-slate-900 sm:py-20">

        <div class="mx-auto grid max-w-7xl items-center gap-12 px-6 lg:grid-cols-2 lg:gap-16 lg:px-8">

            {{-- Image --}}
            <div class="overflow-hidden rounded-3xl">

                <img src="https://imagedelivery.net/xaKlCos5cTg_1RWzIu_h-A/6c041f16-4cb5-46af-c2aa-57452660db00/public"
                    alt="DriveRZA vehicles" class="h-[360px] w-full object-cover sm:h-[460px]">

            </div>


            {{-- Content --}}
            <div>

                <p class="text-sm font-bold uppercase tracking-wider text-primary-600 dark:text-primary-400">
                    Who We Are
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                    Making every rental simple and stress-free
                </h2>

                <div class="mt-6 space-y-5 text-base leading-7 text-slate-600 dark:text-slate-400">

                    <p>
                        DriveRZA is a modern car rental and mobility service
                        focused on making it easier for people to find and
                        book reliable vehicles.
                    </p>

                    <p>
                        Whether you're planning a short trip, a family
                        journey, or need a vehicle for longer-term use,
                        our goal is to provide a convenient rental experience
                        with clear information and straightforward booking.
                    </p>

                    <p>
                        We believe renting a car shouldn't be complicated.
                        That's why we focus on dependable vehicles,
                        transparent pricing, and an easy-to-use booking
                        experience.
                    </p>

                </div>


                {{-- CTA --}}
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">

                    <a href="{{ route('car-list') }}"
                        class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-primary-700">
                        Explore Our Cars
                    </a>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
        WHY CHOOSE US
    ========================================================== --}}
    <section class="bg-slate-50 py-16 dark:bg-slate-950 sm:py-20">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- Section heading --}}
            <div class="mx-auto max-w-2xl text-center">

                <p class="text-sm font-bold uppercase tracking-wider text-primary-600 dark:text-primary-400">
                    Why DriveRZA
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                    Built around your journey
                </h2>

                <p class="mt-4 text-slate-600 dark:text-slate-400">
                    We focus on the things that make renting a car
                    convenient and dependable.
                </p>

            </div>


            {{-- Features --}}
            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                {{-- Feature 1 --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">

                    <div
                        class="flex size-12 items-center justify-center rounded-xl bg-primary-100 text-primary-600 dark:bg-primary-950 dark:text-primary-400">

                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>

                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                        Reliable Vehicles
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                        Choose from a selection of vehicles designed to
                        keep your journey comfortable and dependable.
                    </p>

                </div>


                {{-- Feature 2 --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">

                    <div
                        class="flex size-12 items-center justify-center rounded-xl bg-primary-100 text-primary-600 dark:bg-primary-950 dark:text-primary-400">

                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6l4 2m5-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>

                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                        Easy Booking
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                        Find your preferred car, select your dates, and
                        submit your booking request in just a few steps.
                    </p>

                </div>


                {{-- Feature 3 --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">

                    <div
                        class="flex size-12 items-center justify-center rounded-xl bg-primary-100 text-primary-600 dark:bg-primary-950 dark:text-primary-400">

                        <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m9-9H3" />
                        </svg>

                    </div>

                    <h3 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">
                        Flexible Options
                    </h3>

                    <p class="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">
                        From everyday cars to larger vehicles, find an
                        option that fits your plans and requirements.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
        FINAL CTA
    ========================================================== --}}
    <section class="bg-slate-50 py-16 dark:bg-slate-900 sm:py-20">

        <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-4xl">
                Ready to start your journey?
            </h2>

            <p class="mx-auto mt-4 max-w-2xl text-slate-600 dark:text-slate-400">
                Explore our vehicles and find the right car for your
                next trip.
            </p>

            <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">

                <a href="{{ route('car-list') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-primary-700">
                    Browse Cars
                </a>

                <a href="{{ route('booking') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-6 py-3.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                    Book a Car
                </a>

            </div>

        </div>
    </section>

</x-guest-layout>

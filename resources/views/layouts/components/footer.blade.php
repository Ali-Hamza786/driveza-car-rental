<footer class="border-t border-slate-200 bg-slate-950 text-slate-300 dark:border-neutral-700">

    <div class="mx-auto grid max-w-7xl gap-10 px-6 py-14 sm:grid-cols-2 lg:grid-cols-3 lg:px-8">

        {{-- Brand --}}
        <div>
            <x-logo />

            <p class="mt-5 max-w-xs text-sm leading-6 text-slate-400">
                Reliable vehicles, transparent pricing, and an easy
                booking experience for every journey.
            </p>
        </div>


        {{-- Quick Links --}}
        <div>
            <h3 class="font-semibold text-white">
                Quick Links
            </h3>

            <div class="mt-4 space-y-3 text-sm">
                <a href="{{ route('car-list') }}" class="block transition hover:text-primary-400">
                    Cars
                </a>

                <a href="{{ route('booking') }}" class="block transition hover:text-primary-400">
                    Book a Car
                </a>

                <a href="{{ route('about') }}" class="block transition hover:text-primary-400">
                    About Us
                </a>


            </div>
        </div>



        {{-- Contact --}}
        <div>
            <h3 class="font-semibold text-white">
                Contact
            </h3>

            <div class="mt-4 space-y-3 text-sm text-slate-400">
                <p>+92 310 6820272</p>
                <p>ali.hamza3108@driveza.com</p>
                <p>Pakistan</p>
            </div>
        </div>

    </div>


    <div class="border-t border-white/10">
        <div
            class="mx-auto flex max-w-7xl flex-col gap-3 px-6 py-6 text-sm text-slate-500 sm:flex-row sm:items-center sm:justify-between lg:px-8">

            <p>
                © {{ date('Y') }} DriveZA. All rights reserved.
            </p>

            <div class="flex gap-5">
                {{-- Facebook --}}
                <a href="#" class="text-slate-400 transition hover:text-primary-400" aria-label="Facebook">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M13.5 8H16V4.5C15.5 4.4 14.3 4.3 13 4.3c-2.8 0-4.7 1.7-4.7 4.9V12H5v4h3.3v8h4.1v-8H15l.4-4h-3v-2.5c0-1.1.3-1.5 1.1-1.5Z" />
                    </svg>
                </a>

                {{-- Instagram --}}
                <a href="#" class="text-slate-400 transition hover:text-primary-400" aria-label="Instagram">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="5" />
                        <circle cx="12" cy="12" r="4" />
                        <circle cx="17.5" cy="6.5" r="0.7" fill="currentColor" stroke="none" />
                    </svg>
                </a>

                {{-- X / Twitter --}}
                <a href="#" class="text-slate-400 transition hover:text-primary-400" aria-label="X">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M18.2 3H21l-6.1 7 7.2 11h-5.6l-4.4-6.7L6.3 21H3.5l6.5-7.5L3 3h5.7l4 6.1L18.2 3Zm-1 16h1.6L7.4 4.9H5.7L17.2 19Z" />
                    </svg>
                </a>

                {{-- LinkedIn --}}
                <a href="#" class="text-slate-400 transition hover:text-primary-400" aria-label="LinkedIn">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M5.2 3.5A2.2 2.2 0 1 1 5.2 8a2.2 2.2 0 0 1 0-4.5ZM3.5 9.5h3.4V21H3.5V9.5Zm5.5 0h3.3v1.6h.1c.5-.9 1.7-2 3.6-2 3.8 0 4.5 2.5 4.5 5.8V21h-3.4v-5.4c0-1.3 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21H9V9.5Z" />
                    </svg>
                </a>
            </div>

        </div>
    </div>

</footer>

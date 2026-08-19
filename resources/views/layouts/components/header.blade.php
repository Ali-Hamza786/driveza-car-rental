<header class="border-b border-slate-100 bg-white dark:border-neutral-700 dark:bg-neutral-800">

    <nav class="mx-auto flex h-20 max-w-7xl items-center justify-between px-6 lg:px-8">

        <x-logo />


        {{-- =================================================
            DESKTOP NAVIGATION
        ================================================== --}}
        <div class="hidden items-center gap-8 md:flex">

            <a href="{{ route('home') }}"
                class="text-sm font-medium transition hover:text-primary-600
                {{ route('home') === url()->current() ? 'text-primary-600' : 'text-slate-600 dark:text-slate-200' }}">
                Home
            </a>

            <a href="{{ route('car-list') }}"
                class="text-sm font-medium transition hover:text-primary-600
                {{ route('car-list') === url()->current() ? 'text-primary-600' : 'text-slate-600 dark:text-slate-200' }}">
                Cars
            </a>

            <a href="{{ route('booking') }}"
                class="text-sm font-medium transition hover:text-primary-600
                {{ route('booking') === url()->current() ? 'text-primary-600' : 'text-slate-600 dark:text-slate-200' }}">
                Car Booking
            </a>

            <a href="{{ route('about') }}"
                class="text-sm font-medium transition hover:text-primary-600
                {{ route('about') === url()->current() ? 'text-primary-600' : 'text-slate-600 dark:text-slate-200' }}">
                About Us
            </a>

        </div>


        {{-- =================================================
            RIGHT SIDE
        ================================================== --}}
        <div class="flex items-center gap-3">

            <x-bladewind.theme-switcher />


            {{-- =============================================
                DESKTOP ACCOUNT
            ============================================== --}}
            @auth

                <details class="relative hidden md:block">

                    <summary
                        class="flex cursor-pointer list-none items-center gap-2 rounded-xl px-2 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-neutral-700">

                        <span
                            class="flex size-8 items-center justify-center rounded-full bg-primary-100 text-xs font-bold text-primary-700 dark:bg-primary-500/10 dark:text-primary-400">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>

                        <span>
                            {{ auth()->user()->name }}
                        </span>

                        <svg class="size-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor">

                            <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7" />

                        </svg>

                    </summary>


                    {{-- Account dropdown --}}
                    <div
                        class="absolute right-0 z-50 mt-2 w-56 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg dark:border-neutral-700 dark:bg-neutral-800">

                        <div class="border-b border-slate-100 px-4 py-3 dark:border-neutral-700">

                            <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {{ auth()->user()->name }}
                            </p>

                            <p class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">
                                {{ auth()->user()->email }}
                            </p>

                        </div>


                        <div class="p-1.5">

                            <a href="{{ route('my-account') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-300 dark:hover:bg-neutral-700 dark:hover:text-primary-400">

                                My Account

                            </a>

                            @if (request()->user()->isAdmin())
                                <a href="{{ route('my-cars.index') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-300 dark:hover:bg-neutral-700 dark:hover:text-primary-400">

                                My Cars

                            </a>
                            @endif


                            <form action="{{ route('logout') }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-red-600 dark:text-slate-300 dark:hover:bg-neutral-700 dark:hover:text-red-400">

                                    Logout

                                </button>

                            </form>

                        </div>

                    </div>

                </details>
            @else
                {{-- Desktop Login --}}
                <a href="{{ route('login') }}"
                    class="hidden text-sm font-semibold text-slate-600 transition hover:text-primary-600 dark:text-slate-200 md:inline-flex">
                    Login
                </a>

            @endauth


            {{-- Desktop Book Now --}}
            <a href="{{ route('booking') }}"
                class="hidden rounded-xl bg-primary-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-700 md:inline-flex">
                Book Now
            </a>


            {{-- =============================================
                MOBILE MENU BUTTON
            ============================================== --}}
            <button type="button" onclick="document.getElementById('mobile-menu').showModal()"
                class="flex size-10 items-center justify-center rounded-xl text-slate-600 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-700 md:hidden"
                aria-label="Open menu">

                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />

                </svg>

            </button>

        </div>

    </nav>
</header>


{{-- =========================================================
    MOBILE MENU
========================================================= --}}
<dialog id="mobile-menu"
    class="m-0 h-full max-h-none w-full max-w-none bg-white p-0 backdrop:bg-black/50 dark:bg-neutral-900 md:hidden">

    <div class="flex min-h-full flex-col">

        {{-- Mobile Header --}}
        <div class="flex h-20 items-center justify-between border-b border-slate-200 px-6 dark:border-neutral-700">

            <x-logo />

            <button type="button" onclick="document.getElementById('mobile-menu').close()"
                class="flex size-10 items-center justify-center rounded-xl text-slate-600 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800"
                aria-label="Close menu">

                <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">

                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />

                </svg>

            </button>

        </div>


        {{-- Mobile Navigation --}}
        <div class="flex-1 px-6 py-8">

            <nav class="space-y-2">

                <a href="{{ route('home') }}"
                    class="block rounded-xl px-4 py-3 text-base font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    Home
                </a>

                <a href="{{ route('car-list') }}"
                    class="block rounded-xl px-4 py-3 text-base font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    Cars
                </a>

                <a href="{{ route('booking') }}"
                    class="block rounded-xl px-4 py-3 text-base font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    Car Booking
                </a>

                <a href="{{ route('about') }}"
                    class="block rounded-xl px-4 py-3 text-base font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    About Us
                </a>

            </nav>


            {{-- Account --}}
            <div class="my-6 border-t border-slate-200 dark:border-neutral-700"></div>

            @auth

                <div class="mb-4 flex items-center gap-3 px-4">

                    <span
                        class="flex size-10 items-center justify-center rounded-full bg-primary-100 text-sm font-bold text-primary-700 dark:bg-primary-500/10 dark:text-primary-400">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>

                    <div class="min-w-0">

                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-slate-100">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                </div>

                <a href="{{ route('my-account') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    My Account
                </a>

                @if (request()->user()->isAdmin())
                    <a href="{{ route('my-cars.index') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    My Cars
                </a>
                @endif


                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                        class="mt-1 flex w-full rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-red-600 dark:text-slate-200 dark:hover:bg-neutral-800 dark:hover:text-red-400">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="mt-1 block rounded-xl px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-100 hover:text-primary-600 dark:text-slate-200 dark:hover:bg-neutral-800">
                    Create an Account
                </a>

            @endauth

        </div>


        {{-- Mobile Bottom CTA --}}
        <div class="border-t border-slate-200 p-6 dark:border-neutral-700">

            <a href="{{ route('booking') }}"
                class="flex w-full items-center justify-center rounded-xl bg-primary-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-primary-700">
                Book Now
            </a>

        </div>

    </div>

</dialog>

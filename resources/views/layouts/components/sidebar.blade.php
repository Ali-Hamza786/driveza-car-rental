<div x-data="{ sidebarIsOpen: false }" class="relative flex w-full flex-col md:flex-row">
    <!-- This allows screen readers to skip the sidebar and go directly to the main content. -->
    <a class="sr-only" href="#main-content">skip to the main content</a>

    <!-- dark overlay for when the sidebar is open on smaller screens  -->
    <div x-cloak x-show="sidebarIsOpen" class="fixed inset-0 z-20 bg-dark-700/10 backdrop-blur-xs md:hidden"
        aria-hidden="true" x-on:click="sidebarIsOpen = false"></div>

    <nav x-cloak
        class="fixed left-0 z-20 flex h-svh w-60 shrink-0 flex-col border-r border-neutral-300 bg-neutral-50 p-4 transition-transform duration-300 md:w-64 md:translate-x-0 md:relative dark:border-neutral-700 dark:bg-neutral-900"
        x-bind:class="sidebarIsOpen ? 'translate-x-0' : '-translate-x-60'" aria-label="sidebar navigation">
        <!-- logo  -->
        <a href="{{ url('') }}" class="ml-2 w-fit text-2xl font-bold text-secondary-700 dark:text-dark-300">
            <span class="sr-only">homepage</span>
            <x-logo />
        </a>

        <!-- sidebar links  -->
        <div class="flex flex-col gap-2 overflow-y-auto pb-6 pt-4">
            <x-nav-link link="{{ route('my-cars.index') }}" :is-active="route('my-cars.index') === url()->current()">
                My Cars
            </x-nav-link>

            <x-nav-link link="{{ route('history') }}" :is-active="route('history') === url()->current()">
                Booking History
            </x-nav-link>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex w-full cursor-pointer items-center rounded-sm gap-2 px-2 py-1.5 text-sm font-medium text-neutral-600 dark:text-neutral-300 underline-offset-2 focus-visible:underline focus:outline-hidden dark:hover:bg-white/5 hover:bg-black/5">
                    Log Out
                </button>
            </form>
        </div>
    </nav>

    <!-- top navbar & main content  -->
    <div class="h-svh w-full overflow-y-auto">
        <!-- top navbar  -->
        <nav class="sticky top-0 z-10 flex items-center md:justify-between border-b border-gray-200 bg-neutral-50 p-4 dark:border-neutral-700 dark:bg-neutral-900"
            aria-label="top navibation bar">

            <!-- sidebar toggle button for small screens  -->
            <button type="button" class="md:hidden inline-block text-neutral-600 dark:text-neutral-300"
                x-on:click="sidebarIsOpen = true">
                <x-icons.bars-3 class="size-5" />
                <span class="sr-only">sidebar toggle</span>
            </button>


            <h1 class="text-3xl pl-2 text-neutral-600 dark:text-neutral-300">{{ $title ?? null }}</h1>
            <div class="ml-auto">
                <x-bladewind::theme-switcher />
            </div>


        </nav>
        <!-- main content  -->
        <div id="main-content" class="p-4">
            <div class="overflow-y-auto px-4">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>

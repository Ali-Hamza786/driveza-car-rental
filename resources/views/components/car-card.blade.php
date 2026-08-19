@props(['id', 'name', 'category', 'price', 'image', 'fuel', 'seats', 'transmission'])

<article
    class="group overflow-hidden rounded-2xl border border-slate-200 dark:border-neutral-800 bg-white dark:bg-black shadow-sm transition hover:-translate-y-1 hover:shadow-xl">

    <div class="relative overflow-hidden">
        <img src="/{{ $image }}" alt="{{ $name }}"
            class="h-52 w-full object-cover transition duration-500 group-hover:scale-105">

        <span
            class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-xs font-semibold text-primary-700 shadow-sm">
            {{ $category }}
        </span>
    </div>


    <div class="p-5">

        <h3 class="text-lg font-bold text-slate-900 dark:text-white">
            {{ $name }}
        </h3>

        <p class="mt-2 text-xl font-bold text-primary-600">
            PKR {{ $price }}
            <span class="text-xs font-normal text-slate-500 dark:text-neutral-400">
                / day
            </span>
        </p>


        <div
            class="mt-4 grid grid-cols-3 gap-2 border-y border-slate-100 dark:border-neutral-700 dark:text-neutral-400 py-4 text-xs text-slate-500">

            <div class="flex flex-col items-center gap-1">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19a3 3 0 1 0-6 0m9-8a6 6 0 1 0-12 0" />
                </svg>
                {{ $seats }} Seats
            </div>

            <div class="flex flex-col items-center gap-1">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19a3 3 0 1 0-6 0m9-8a6 6 0 1 0-12 0" />
                </svg>
                @if ($transmission === 'a')
                    Automatic
                @else
                    Manual
                @endif
            </div>

            <div class="flex flex-col items-center gap-1">
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 3v18m6-15H9a3 3 0 1 0 0 6h6a3 3 0 1 1 0 6H6" />
                </svg>
                {{ $fuel }}
            </div>

        </div>


        <a href="{{ route('car-detail', ['car' => $id]) }}"
            class="mt-4 flex w-full items-center justify-center rounded-xl border border-primary-200 dark:border-neutral-700 dark:text-neutral-100 px-4 py-2.5 text-sm font-semibold text-primary-600 transition hover:bg-primary-600 hover:text-white">
            View Details
        </a>

    </div>
</article>

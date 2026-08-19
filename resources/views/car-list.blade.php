<x-guest-layout title="Cars">

    <x-page-header title="Explore Our Fleet" caption="Choose Your Ride"
        sub-title="Discover a range of reliable vehicles and find the perfect car for your next journey." />

    {{-- Main Listing --}}
    <section class="bg-white py-12 dark:bg-slate-950">

        <div class="mx-auto grid max-w-7xl gap-8 px-6 lg:grid-cols-[260px_1fr] lg:px-8">

            {{-- =================================================
            SIDEBAR
        ================================================== --}}
            <aside>

                <form action="#" method="GET"
                    class="sticky top-6 space-y-7 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-700 dark:bg-slate-900">

                    {{-- Search --}}
                    <div>

                        <label for="search" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Search Cars
                        </label>

                        <div class="relative mt-2">

                            <svg class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-slate-400 dark:text-slate-500"
                                fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-4.35-4.35m2.35-5.65a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />
                            </svg>

                            <input id="search" type="search" name="search" value="{{ request('search') }}"
                                placeholder="Search car..."
                                class="block w-full rounded-xl border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:border-primary-500 dark:focus:ring-primary-500">

                        </div>

                    </div>


                    {{-- Divider --}}
                    <div class="border-t border-slate-100 dark:border-slate-700"></div>


                    {{-- Price --}}
                    <div>

                        <div class="flex items-center justify-between">

                            <label for="price" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                Price per day
                            </label>

                            <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">
                                PKR
                                <span id="price-value">
                                    {{ request('rate', $prices->max_rate) }}
                                </span>
                            </span>

                        </div>

                        <input id="price" type="range" name="rate" min="{{ $prices->min_rate }}"
                            max="{{ $prices->max_rate }}" step="500"
                            value="{{ request('rate', $prices->max_rate) }}" class="mt-5 w-full accent-primary-600"
                            oninput="document.getElementById('price-value').textContent = Number(this.value).toLocaleString()">

                        <div class="mt-2 flex justify-between text-xs text-slate-400 dark:text-slate-500">
                            <span>PKR {{ $prices->min_rate }}</span>
                            <span>PKR {{ $prices->max_rate }}</span>
                        </div>

                    </div>


                    {{-- Divider --}}
                    <div class="border-t border-slate-100 dark:border-slate-700"></div>


                    {{-- Car Type --}}
                    <div>

                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Car Type
                        </h3>

                        <div class="mt-4 space-y-3">

                            @foreach ($carType::cases() as $case)
                                <label class="flex cursor-pointer items-center gap-3">

                                    <input type="radio" name="car_type" value="{{ $case->value }}"
                                        @checked(request('car_type') == $case->value)
                                        class="size-4 border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:ring-offset-slate-900 rounded-full">

                                    <span class="text-sm text-slate-600 dark:text-slate-300">
                                        {{ $case->name }}
                                    </span>

                                </label>
                            @endforeach

                        </div>

                    </div>


                    {{-- Divider --}}
                    <div class="border-t border-slate-100 dark:border-slate-700"></div>


                    {{-- Fuel Type --}}
                    <div>

                        <h3 class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Fuel Type
                        </h3>

                        <div class="mt-4 space-y-3">

                            @foreach ($fuelType::cases() as $case)
                                <label class="flex cursor-pointer items-center gap-3">

                                    <input type="checkbox" name="fuel_type[]" value="{{ $case->value }}"
                                        @checked(in_array($case->value, request('fuel_type', [])))
                                        class="size-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:ring-offset-slate-900">

                                    <span class="text-sm text-slate-600 dark:text-slate-300">
                                        {{ $case->name }}
                                    </span>

                                </label>
                            @endforeach

                        </div>

                    </div>


                    {{-- Buttons --}}
                    <div class="space-y-2 pt-2">

                        <button type="submit"
                            class="w-full rounded-xl bg-primary-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-primary-700">
                            Apply Filters
                        </button>

                        <a href="{{ route('car-list') }}"
                            class="flex w-full items-center justify-center rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:text-slate-300 dark:hover:bg-slate-800">
                            Clear Filters
                        </a>

                    </div>

                </form>

            </aside>


            {{-- =================================================
            CAR RESULTS
        ================================================== --}}
            <div>

                {{-- =================================================
                4 → 2 → 1 GRID
            ================================================== --}}
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">

                    @forelse ($cars as $car)
                        <x-car-card :id="$car->id" :name="$car->name" :category="$carType::getLabel($car->car_type)" :price="$car->rate"
                            :image="$car->image" :fuel="$fuelType::getLabel($car->fuel_type)" :seats="$car->seats" :transmission="$car->transmission" />
                    @empty
                        <div
                            class="col-span-full rounded-2xl border border-dashed border-slate-300 px-6 py-16 text-center dark:border-slate-700">

                            <div
                                class="mx-auto flex size-14 items-center justify-center rounded-full bg-primary-50 text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">

                                <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                    stroke="currentColor">

                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M9.75 9.75h.008v.008H9.75V9.75Zm4.5 0h.008v.008h-.008V9.75ZM9 14.25c.75.5 1.5.75 3 .75s2.25-.25 3-.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />

                                </svg>

                            </div>

                            <h2 class="mt-4 font-semibold text-slate-900 dark:text-slate-100">
                                No cars found
                            </h2>

                            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                Try changing your search or filters.
                            </p>

                        </div>
                    @endforelse

                </div>


                {{-- Pagination --}}
                {{-- @if ($cars instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="mt-8">
                    {{ $cars->links() }}
                </div>
            @endif --}}

            </div>

        </div>

    </section>

</x-guest-layout>

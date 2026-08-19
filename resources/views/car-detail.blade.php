<x-guest-layout>
    <x-page-header title="Toyota Corolla" caption="Car Details"
        sub-title="Explore the features, specifications, and rental details of this vehicle before booking your next ride." />

    <section class="bg-white py-12 dark:bg-slate-950">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- =================================================
            CAR OVERVIEW
        ================================================== --}}
            <div class="grid gap-8 lg:grid-cols-[1.4fr_1fr]">

                {{-- Car Image --}}
                <div
                    class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 dark:border-slate-700 dark:bg-slate-900">

                    <div class="w-full">
                        <img src="/{{ $car->image }}" alt="{{ $car->name }}" class="size-full object-cover">
                    </div>

                </div>


                {{-- Car Information --}}
                <div class="flex flex-col">

                    {{-- Type --}}
                    <div class="flex items-center gap-3">

                        <span
                            class="rounded-full bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-600 dark:bg-primary-500/10 dark:text-primary-400">
                            {{ $carType::getLabel($car->car_type) }}
                        </span>

                        <span class="text-sm text-slate-500 dark:text-slate-400">
                            @if ($car->is_returned)
                                Available
                            @else
                                Not Available
                            @endif
                        </span>

                    </div>


                    {{-- Name --}}
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 dark:text-slate-100 sm:text-4xl">
                        {{ $car->name }}
                    </h1>


                    {{-- Price --}}
                    <div
                        class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-slate-700 dark:bg-slate-900">

                        <p class="text-sm text-slate-500 dark:text-slate-400">
                            Rental price
                        </p>

                        <div class="mt-1 flex items-end gap-2">

                            <span class="text-3xl font-bold text-slate-900 dark:text-slate-100">
                                PKR {{ $car->rate }}
                            </span>

                            <span class="pb-1 text-sm text-slate-500 dark:text-slate-400">
                                / day
                            </span>

                        </div>

                    </div>


                    {{-- Quick Specs --}}
                    <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-2">

                        {{-- Transmission --}}
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">

                            <div class="text-xs font-medium text-slate-400 dark:text-slate-500">
                                Transmission
                            </div>

                            <div class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                @if ($car->transmission === 'a')
                                    Automatic
                                @else
                                    Manual
                                @endif
                            </div>

                        </div>


                        {{-- Fuel --}}
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">

                            <div class="text-xs font-medium text-slate-400 dark:text-slate-500">
                                Fuel Type
                            </div>

                            <div class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {{ $fuelType::getLabel($car->fuel_type) }}
                            </div>

                        </div>


                        {{-- Seats --}}
                        <div class="rounded-xl border border-slate-200 p-4 dark:border-slate-700">

                            <div class="text-xs font-medium text-slate-400 dark:text-slate-500">
                                Seats
                            </div>

                            <div class="mt-1 text-sm font-semibold text-slate-900 dark:text-slate-100">
                                {{ $car->seats }} Seats
                            </div>

                        </div>

                    </div>


                    @if ($car->is_returned)
                        {{-- Booking Button --}}
                        <div class="mt-6">

                            <a href="{{ route('booking', ['car' => $car->name]) }}"
                                class="flex w-full items-center justify-center rounded-xl bg-primary-600 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-primary-700">
                                Book This Car
                            </a>

                        </div>
                    @endif

                </div>

            </div>

            @if (!$car->is_returned && request()->user()?->isAdmin())
                <div
                    class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800 mt-8">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Rental Details
                        </h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Information about the current rental.
                        </p>
                    </div>

                    <div
                        class="mt-5 grid grid-cols-4 gap-4 border-t border-gray-200 pt-4 dark:border-gray-700 text-gray-500 dark:text-gray-400">
                        <section>
                            <br />
                            <strong class="dark:text-white">{{ $renter->user->name }}</strong>
                        </section>
                        <section>
                            <strong class="dark:text-white">Pick</strong>
                            <p>{{ $renter->pick_date }}</p>
                        </section>
                        <section>
                            <strong class="dark:text-white">Return</strong>
                            <p>{{ $renter->return_date }}</p>
                        </section>
                        <section>
                            <strong class="dark:text-white">Rent</strong>
                            <p>PKR {{ $renter->amount }}</p>
                        </section>

                    </div>
                </div>
            @endif
        </div>

    </section>
</x-guest-layout>

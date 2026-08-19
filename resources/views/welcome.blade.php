<x-guest-layout title="DriveRZA - Car Rental & Mobility">
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-slate-100 dark:bg-slate-950">
        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:px-8 lg:py-28">

            <div>
                <span
                    class="inline-flex items-center rounded-full bg-primary-100 px-4 py-1.5 text-sm font-semibold text-primary-700">
                    Reliable rides. Better journeys.
                </span>

                <h1 class="mt-6 max-w-2xl text-5xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-6xl">
                    Drive your journey
                    <span class="text-primary-600">your way.</span>
                </h1>

                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-600 dark:text-gray-400">
                    Rent well-maintained cars at transparent prices and enjoy
                    a simple, convenient booking experience wherever your
                    journey takes you.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('car-list') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-primary-600/20 transition hover:bg-primary-700">
                        Browse Cars

                        <x-icons.arrow-right class="size-5" />
                    </a>

                    <a href="{{ route('booking') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-primary-200 bg-white px-6 py-3.5 text-sm font-semibold text-primary-700 transition hover:bg-primary-50">
                        Book a Car

                        <x-icons.cart class="size-5" />
                    </a>
                </div>

                {{-- Trust points --}}
                <div
                    class="mt-10 grid max-w-xl grid-cols-3 gap-6 border-t border-slate-200 dark:border-neutral-700 pt-8">
                    <div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">50+</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">Cars available</p>
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">24/7</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">Customer support</p>
                    </div>

                    <div>
                        <p class="text-2xl font-bold text-slate-900 dark:text-white">4.9/5</p>
                        <p class="mt-1 text-sm text-slate-500 dark:text-gray-400">Customer rating</p>
                    </div>
                </div>
            </div>

            {{-- Hero car --}}
            <div class="relative">
                <div class="absolute -inset-5 rounded-[3rem] bg-primary-200/40 blur-3xl"></div>

                <div class="relative overflow-hidden rounded-[2rem] bg-white shadow-2xl ring-1 ring-slate-200">
                    <img src="{{ $hero_car->image }}" alt="DriveRZA rental car"
                        class="h-[420px] w-full object-cover lg:h-[520px]">

                    <div class="absolute inset-x-5 bottom-5 rounded-2xl bg-white/95 p-5 shadow-xl backdrop-blur">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-slate-500">
                                    Starting from
                                </p>

                                <p class="mt-1 text-2xl font-bold text-slate-900">
                                    PKR {{ $hero_car->rate }}
                                    <span class="text-sm font-normal text-slate-500">/ day</span>
                                </p>
                            </div>

                            <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                @if ($hero_car->is_returned)
                                    Available
                                @else
                                    Not Available
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    {{-- Company Introduction --}}
    <section class="bg-white dark:bg-slate-900 py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:px-8">

            <div class="overflow-hidden rounded-3xl">
                <img src="{{ asset('assets/company.jpg') }}" alt="DriveRZA vehicles"
                    class="h-[460px] w-full object-cover">
            </div>

            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-primary-600">
                    Who we are
                </p>

                <h2 class="mt-3 text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
                    Your trusted
                    <span class="text-primary-600">car rental partner</span>
                </h2>

                <p class="mt-6 leading-7 text-slate-600 dark:text-slate-400">
                    At DriveRZA, we believe renting a car should be simple,
                    transparent, and stress-free. That's why we provide
                    reliable vehicles, flexible rental options, and an
                    easy online booking experience.
                </p>

                <div class="mt-8 space-y-4">

                    @foreach (['Well-maintained and reliable vehicles', 'Transparent and competitive pricing', 'Simple online booking process', 'Flexible rental options'] as $feature)
                        <div class="flex items-center gap-3">
                            <span
                                class="flex size-6 shrink-0 items-center justify-center rounded-full bg-primary-100 text-primary-600">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="3"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                </svg>
                            </span>

                            <span class="text-sm font-medium text-slate-700 dark:text-neutral-300">
                                {{ $feature }}
                            </span>
                        </div>
                    @endforeach

                </div>

                <a href="{{ route('about') }}"
                    class="mt-8 inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700">
                    Learn more about us

                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>

        </div>
    </section>


    {{-- Featured Cars --}}
    <section class="bg-slate-50 py-20 dark:bg-slate-950">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-sm font-bold uppercase tracking-wider text-primary-600">
                        Featured cars
                    </p>

                    <h2 class="mt-2 text-4xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Find your perfect ride
                    </h2>

                    <p class="mt-3 max-w-xl text-slate-600 dark:text-neutral-400">
                        Choose from our selection of comfortable and
                        reliable vehicles.
                    </p>
                </div>

                <a href="{{ route('car-list') }}"
                    class="inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700">
                    View all cars

                    <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>


            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                @php
                    $cars = [
                        [
                            'name' => 'Toyota Corolla',
                            'category' => 'Economy',
                            'price' => '7,500',
                            'image' => 'hero-car.png',
                            'fuel' => 'Petrol',
                            'seats' => 5,
                            'transmission' => 'Automatic',
                        ],
                        [
                            'name' => 'Honda Civic',
                            'category' => 'Sedan',
                            'price' => '9,500',
                            'image' => 'cars/civic.jpg',
                            'fuel' => 'Petrol',
                            'seats' => 5,
                            'transmission' => 'Automatic',
                        ],
                        [
                            'name' => 'Toyota Fortuner',
                            'category' => 'SUV',
                            'price' => '16,000',
                            'image' => 'cars/fortuner.jpg',
                            'fuel' => 'Diesel',
                            'seats' => 7,
                            'transmission' => 'Automatic',
                        ],
                        [
                            'name' => 'Mercedes E-Class',
                            'category' => 'Luxury',
                            'price' => '22,000',
                            'image' => 'cars/mercedes.jpg',
                            'fuel' => 'Petrol',
                            'seats' => 5,
                            'transmission' => 'Automatic',
                        ],
                    ];
                @endphp


                @foreach ($featured_cars as $car)
                    <x-car-card :id="$car->id" :name="$car['name']" :category="$carType::getLabel($car['car_type'])" :price="$car['price']"
                        :image="$car['image']" :fuel="$fuelType::getLabel($car['fuel_type'])" :seats="$car['seats']" :transmission="$car['transmission']" />
                @endforeach

            </div>

        </div>
    </section>


    {{-- Why Choose Us --}}
    <section class="bg-white py-20 dark:bg-slate-900">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="mx-auto max-w-2xl text-center">
                <p class="text-sm font-bold uppercase tracking-wider text-primary-600">
                    Why choose us
                </p>

                <h2 class="mt-2 text-4xl font-bold text-slate-900 dark:text-slate-100">
                    Everything you need for a better rental
                </h2>
            </div>


            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                @foreach ([['title' => 'Wide Range of Cars', 'text' => 'Choose from economy cars to premium SUVs.'], ['title' => 'Best Prices', 'text' => 'Competitive rates with transparent pricing.'], ['title' => 'Safe & Reliable', 'text' => 'Our vehicles are maintained and ready to go.'], ['title' => 'Easy Booking', 'text' => 'Book your car quickly with a simple process.']] as $item)
                    <div
                        class="rounded-2xl border border-slate-200 dark:border-slate-800 dark:bg-slate-950 bg-white  p-6 transition hover:border-primary-200 hover:shadow-lg">

                        <div
                            class="flex size-12 items-center justify-center rounded-xl bg-primary-100 text-primary-600 dark:bg-primary-950 dark:text-primary-400">
                            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 font-bold text-slate-900 dark:text-white">
                            {{ $item['title'] }}
                        </h3>

                        <p class="mt-2 text-sm leading-6 text-slate-500 dark:text-slate-400">
                            {{ $item['text'] }}
                        </p>

                    </div>
                @endforeach

            </div>

        </div>
    </section>


    {{-- CTA --}}
    <section class="px-6 py-12 lg:px-8">
        <div
            class="mx-auto max-w-7xl overflow-hidden rounded-3xl bg-primary-600 px-8 py-12 shadow-xl sm:px-12 lg:flex lg:items-center lg:justify-between">

            <div>
                <h2 class="text-3xl font-bold text-white">
                    Ready to hit the road?
                </h2>

                <p class="mt-2 max-w-xl text-primary-100">
                    Choose your car, pick your dates, and start your journey
                    with DriveRZA.
                </p>
            </div>

            <div class="mt-8 flex flex-wrap gap-3 lg:mt-0">

                <a href="{{ route('car-list') }}"
                    class="rounded-xl bg-white px-6 py-3 font-semibold text-primary-700 transition hover:bg-primary-50">
                    Browse Cars
                </a>

                <a href="{{ route('booking') }}"
                    class="rounded-xl border border-white/30 bg-primary-700 px-6 py-3 font-semibold text-white transition hover:bg-primary-800">
                    Book Now
                </a>

            </div>

        </div>
    </section>

</x-guest-layout>

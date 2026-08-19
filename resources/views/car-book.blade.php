<x-guest-layout title="Car Booking">

    <x-page-header title="Car Booking" caption="Book your next ride"
        sub-title="Choose your car, select your rental dates, and provide your details to submit a booking request." />


    {{-- Booking --}}
    <section class="bg-white dark:bg-neutral-900 py-16">
        
        <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-3 lg:px-8">
            <x-notification />


            {{-- =========================
                BOOKING FORM
            ========================== --}}
            <div class="lg:col-span-3">

                <form action="{{ route('booking') }}" method="POST"
                    class="rounded-3xl border border-slate-200 bg-white dark:border-neutral-700 dark:bg-neutral-800 p-6 shadow-sm sm:p-8">

                    @csrf


                    {{-- Rental Details --}}
                    <div>

                        <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                            Rental details
                        </h2>

                        <p class="mt-1 text-sm text-slate-500 dark:text-neutral-300">
                            Tell us when and which car you want to rent.
                        </p>

                    </div>


                    <div class="mt-6 grid gap-5 sm:grid-cols-2">

                        {{-- Car --}}
                        <div class="sm:col-span-2">

                            <label for="car_id" class="text-sm font-semibold text-slate-700 dark:text-neutral-300">
                                Select Car
                            </label>

                            <Select id="car_id" name="car_id"
                                class="mt-2 block w-full rounded-xl border-slate-300 dark:border-neutral-500 dark:text-neutral-200 px-4 py-3 text-sm shadow-sm outline-none transition focus:border-primary-500 focus:ring-primary-500"
                                required>
                                @forelse ($cars as $car)
                                    <option value="{{ $car->id }}" @selected(request('car') == $car->name)>{{ $car->name }}</option>
                                @empty
                                    
                                @endforelse
                            </Select>

                            @error('car_id')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>


                        {{-- Pickup --}}
                        <div>
                            <label for="pickup_date" class="text-sm font-semibold text-slate-700 dark:text-neutral-400">
                                Pickup Date
                            </label>

                            <input id="pickup_date" name="pickup_date" type="date" value="{{ old('pickup_date') }}"
                                min="{{ now()->toDateString() }}"
                                class="mt-2 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none dark:border-neutral-500 dark:text-neutral-200 transition focus:border-primary-500 focus:ring-primary-500"
                                required>

                            @error('pickup_date')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Return --}}
                        <div>
                            <label for="return_date" class="text-sm font-semibold text-slate-700 dark:text-neutral-400">
                                Return Date
                            </label>

                            <input id="return_date" name="return_date" type="date" value="{{ old('return_date') }}"
                                min="{{ now()->toDateString() }}"
                                class="mt-2 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none dark:border-neutral-500 dark:text-neutral-200 transition focus:border-primary-500 focus:ring-primary-500"
                                required>

                            @error('return_date')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                    </div>


                    {{-- Submit --}}
                    <div class="mt-8 border-t border-slate-200 dark:border-neutral-700 pt-6">

                        <button type="submit"
                            class="w-full cursor-pointer rounded-xl bg-primary-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-primary-600/20 transition hover:bg-primary-700 sm:w-auto">
                            Submit Booking Request
                        </button>

                    </div>

                </form>

            </div>


        </div>

    </section>

</x-guest-layout>

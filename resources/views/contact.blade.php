<x-guest-layout title="Contact Us">
    <x-page-header title="Contact Us" caption="We're here to help"
        sub-title="Have a question about our cars, rental options, or your booking? Get in touch with our team and we'll be happy to help." />

    <section class="bg-white py-16 dark:bg-neutral-900">

        <div class="mx-auto grid max-w-7xl gap-10 px-6 lg:grid-cols-3 lg:px-8">
            {{-- Form --}}
            <div class="lg:col-span-3 max-auto">
                {{-- Contact Form --}}
                <div class="rounded-3xl border border-slate-200 bg-white dark:bg-neutral-800 dark:border-neutral-700 p-6 shadow-sm sm:p-8">

                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">
                            Send us a message
                        </h2>

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-100">
                            Fill out the form below and our team will get back to you shortly.
                        </p>
                    </div>


                    <form action="{{ route('contact') }}" method="POST" class="mt-8 space-y-6">

                        @csrf

                        {{-- Name + Email --}}
                        <div class="grid gap-6 sm:grid-cols-2">

                            {{-- Name --}}
                            <div>
                                <label for="name" class="text-sm font-semibold text-slate-700 dark:text-neutral-200">
                                    Full Name
                                </label>

                                <input id="name" name="name" type="text" value="{{ old('name') }}"
                                    placeholder="Enter your name"
                                    class="mt-2 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-neutral-200 dark:text-neutral-200 focus:border-primary-500 focus:ring-primary-500"
                                    required>

                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>


                            {{-- Email --}}
                            <div>
                                <label for="email" class="text-sm font-semibold text-slate-700 dark:text-neutral-200">
                                    Email Address
                                </label>

                                <input id="email" name="email" type="email" value="{{ old('email') }}"
                                    placeholder="you@example.com"
                                    class="mt-2 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-neutral-200 dark:text-neutral-200 focus:border-primary-500 focus:ring-primary-500"
                                    required>

                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>


                        {{-- Phone + Subject --}}
                        <div class="grid gap-6 sm:grid-cols-2">

                            {{-- Phone --}}
                            <div>
                                <label for="phone" class="text-sm font-semibold text-slate-700 dark:text-neutral-200">
                                    Phone Number
                                </label>

                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}"
                                    placeholder="+92 300 1234567"
                                    class="mt-2 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-neutral-200 dark:text-neutral-200 focus:border-primary-500 focus:ring-primary-500"
                                    required>

                                @error('phone')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>


                            {{-- Subject --}}
                            <div>
                                <label for="subject" class="text-sm font-semibold text-slate-700 dark:text-neutral-200">
                                    Subject
                                </label>

                                <select id="subject" name="subject"
                                    class="mt-2 block w-full rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 dark:placeholder:text-neutral-200 dark:text-neutral-200 focus:border-primary-500 focus:ring-primary-500"
                                    required>
                                    <option value="">
                                        Select a subject
                                    </option>

                                    <option value="car_rental" @selected(old('subject') === 'car_rental')>
                                        Car Rental
                                    </option>

                                    <option value="booking" @selected(old('subject') === 'booking')>
                                        Booking Inquiry
                                    </option>

                                    <option value="availability" @selected(old('subject') === 'availability')>
                                        Car Availability
                                    </option>

                                    <option value="general" @selected(old('subject') === 'general')>
                                        General Inquiry
                                    </option>

                                </select>

                                @error('subject')
                                    <p class="mt-1 text-sm text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                        </div>


                        {{-- Message --}}
                        <div>
                            <label for="message" class="text-sm font-semibold text-slate-700 dark:text-neutral-200">
                                Message
                            </label>

                            <textarea id="message" name="message" rows="6" placeholder="How can we help you?"
                                class="mt-2 block w-full resize-none rounded-xl border-slate-300 px-4 py-3 text-sm shadow-sm outline-none placeholder:text-slate-400 dark:placeholder:text-neutral-200 dark:text-neutral-200 transition focus:border-primary-500 focus:ring-primary-500"
                                required>{{ old('message') }}</textarea>

                            @error('message')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>


                        {{-- Submit --}}
                        <div class="flex justify-end">

                            <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-primary-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-primary-600/20 transition hover:bg-primary-700">
                                Send Message

                                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="m4.5 19.5 15-7.5-15-7.5 3 7.5-3 7.5ZM7.5 12h12" />
                                </svg>
                            </button>

                        </div>

                    </form>

                </div>
            </div>

        </div>

    </section>
</x-guest-layout>

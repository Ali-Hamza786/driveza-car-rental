<x-guest-layout title="Register">
    <x-page-header title="Create Your Account" caption="Join us and get moving"
        sub-title="Create your account to book cars, manage your reservations, and enjoy a smoother rental experience." />

    <section class="bg-white py-16 dark:bg-slate-950">

        <div class="mx-auto max-w-lg px-6 lg:px-8">

            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-700 dark:bg-slate-900">

                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">
                        Create an account
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Fill in your details to get started.
                    </p>
                </div>

                <form action="{{ route('register') }}" method="POST" class="space-y-5">

                    @csrf

                    {{-- Name --}}
                    <div>
                        <label for="name" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Full Name
                        </label>

                        <input id="name" type="text" name="name" value="{{ old('name') }}"
                            autocomplete="name" placeholder="John Doe" required
                            class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">

                        @error('name')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Email Address
                        </label>

                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                            autocomplete="email" placeholder="you@example.com" required
                            class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">

                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Phone --}}
                    <div>
                        <label for="phone" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Phone Number
                        </label>

                        <input id="phone" placeholder="03210000000" type="tel" name="phone" value="{{ old('phone') }}"
                            autocomplete="tel" placeholder="+92 300 1234567" required
                            class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">

                        @error('phone')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Password
                        </label>

                        <input id="password" type="password" name="password" autocomplete="new-password"
                            placeholder="Create a password" required
                            class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">

                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Confirm Password --}}
                    <div>
                        <label for="password_confirmation"
                            class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                            Confirm Password
                        </label>

                        <input id="password_confirmation" type="password" name="password_confirmation"
                            autocomplete="new-password" placeholder="Confirm your password" required
                            class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full rounded-xl bg-primary-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                        Create Account
                    </button>

                </form>

                {{-- Login --}}
                <div class="mt-6 border-t border-slate-100 pt-6 text-center dark:border-slate-700">

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Already have an account?
                        <a href="{{ route('login') }}"
                            class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                            Sign in
                        </a>
                    </p>

                </div>

            </div>

        </div>

    </section>
</x-guest-layout>

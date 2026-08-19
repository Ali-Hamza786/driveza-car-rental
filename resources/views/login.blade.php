<x-guest-layout title="Login">

    <x-page-header title="Welcome Back" caption="Sign in to your account"
        sub-title="Access your bookings, manage your profile, and get back on the road with ease." />

    <section class="bg-white py-16 dark:bg-slate-950">

        <div class="mx-auto max-w-lg px-6 lg:px-8">

            <div
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8 dark:border-slate-700 dark:bg-slate-900">

                <div class="mb-6">
                    <h2 class="text-xl font-semibold text-slate-900 dark:text-slate-100">
                        Sign in
                    </h2>

                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                        Enter your credentials to continue.
                    </p>
                </div>

                <form action="{{ route('login') }}" method="POST" class="space-y-5">

                    @csrf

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

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between">

                            <label for="password" class="text-sm font-semibold text-slate-900 dark:text-slate-100">
                                Password
                            </label>

                        </div>

                        <input id="password" type="password" name="password" autocomplete="current-password"
                            placeholder="Enter your password" required
                            class="mt-2 block w-full rounded-xl border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none placeholder:text-slate-400 focus:border-primary-500 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">

                        @error('password')
                            <p class="mt-1.5 text-sm text-red-600 dark:text-red-400">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember --}}
                    <label class="flex cursor-pointer items-center gap-3">

                        <input type="checkbox" name="remember"
                            class="size-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500 dark:border-slate-600 dark:bg-slate-800 dark:ring-offset-slate-900">

                        <span class="text-sm text-slate-600 dark:text-slate-300">
                            Remember me
                        </span>

                    </label>

                    {{-- Submit --}}
                    <button type="submit"
                        class="w-full rounded-xl bg-primary-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                        Sign In
                    </button>

                </form>

                {{-- Register --}}
                <div class="mt-6 border-t border-slate-100 pt-6 text-center dark:border-slate-700">

                    <p class="text-sm text-slate-500 dark:text-slate-400">
                        Don't have an account?
                        <a href="{{ route('register') }}"
                            class="font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400 dark:hover:text-primary-300">
                            Create an account
                        </a>
                    </p>

                </div>

            </div>

        </div>

    </section>
</x-guest-layout>

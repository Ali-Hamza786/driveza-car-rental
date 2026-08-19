<x-guest-layout title="My Account">

    <x-page-header title="My Account" caption="Manage your account"
        sub-title="Update your profile information, manage your preferences, and keep your account details up to date." />

        {{ implode(', ', $errors->updateProfileInformation->all()) }}

    <div class="bg-white py-16 dark:bg-slate-900 sm:py-20">

        <div class="mx-auto max-w-3xl">
            <x-bladewind.card>
                <form action="{{ route('user-profile-information.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div>
                        <x-bladewind.input name="name" label="Name" required max="255"
                            value="{{ old('name', auth()->user()->name) }}" />
                        @error('name')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="my-8 flex flex-col">
                        <label class="dark:text-gray-400">Email</label>
                        <label class="dark:text-gray-400">{{ auth()->user()->email }}</label>
                    </div>

                    <div>
                        <x-bladewind.input name="phone" label="Phone"
                            value="{{ old('phone', auth()->user()->phone) }}" required />
                        @error('phone')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-bladewind.button can_submit>Update</x-bladewind.button>
                </form>
            </x-bladewind.card>
        </div>

    </div>

</x-guest-layout>

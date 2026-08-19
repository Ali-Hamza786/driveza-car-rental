@if (session()->has('success'))
    <x-bladewind.alert type="success" class="my-2">
        {{ Session()->pull('success') }}
    </x-bladewind.alert>
@endif

@if (session()->has('error'))
    <x-bladewind.alert type="error" class="my-2">
        {{ Session()->pull('error') }}
    </x-bladewind.alert>
@endif
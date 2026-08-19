<x-app-layout title="Add Car">
    <x-bladewind.card>
        <form action="{{ route('my-cars.update', ['my_car' => $car->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col md:flex-row justify-between gap-4">
                <div class="w-full">
                    <x-bladewind.input value="{{ old('name', $car->name) }}" name="name" max="255"
                        label="Name of Car/Model" required />
                    @error('name')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    <x-bladewind.input value="{{ old('rate', $car->rate) }}" name="rate" numeric label="Rate Per day"
                        required />
                    @error('rate')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-between gap-4 flex-col md:flex-row">
                <div class="w-full">
                    <x-bladewind.input value="{{ old('seats', $car->seats) }}" name="seats" numeric label="Seats"
                        required />
                    @error('seats')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    <x-bladewind.select label="Transmission"
                        selectedValue="{{ old('transmission', $car->transmission) }}" name="transmission"
                        :data="[['label' => 'Automatic', 'value' => 'a'], ['label' => 'Manual', 'value' => 'm']]" />
                    @error('transmission')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-between gap-4 mb-2 items-end flex-col md:flex-row">
                <div class="w-full">
                    <x-bladewind.select label="Fuel Type" selectedValue="{{ old('fuel_type', $car->fuel_type->value) }}"
                        name="fuel_type" :data="$fuelTypes" />
                    @error('fuel_type')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    <x-bladewind.select label="Car Type" selectedValue="{{ old('car_type', $car->car_type->value) }}"
                        name="car_type" :data="$carTypes" />
                    @error('car_type')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-between gap-4">
                <div class="w-full">
                    <x-bladewind.input type="file" accept="image/*" name="image" label="Image" />
                    @error('image')
                        <p class="text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="w-full">
                    @if (old('is_featured', $car->is_featured))
                        <input type="hidden" value="0" name="is_featured" />
                        <x-bladewind.checkbox label="Featured" name="is_featured" value="1" checked required />
                    @else
                        <input type="hidden" value="0" name="is_featured" />
                        <x-bladewind.checkbox label="Featured" name="is_featured" value="1" required />
                    @endif
                </div>
            </div>

            <img src='/{{ $car->image }}' class="size-32 mb-4 rounded object-cover" />

            <x-bladewind.button can-submit>Save</x-bladewind.button>
        </form>
    </x-bladewind.card>
</x-app-layout>

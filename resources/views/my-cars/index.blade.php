<x-app-layout title="My Cars">
    <x-bladewind.button tag="a" class="mb-4" href="{{ route('my-cars.create') }}">Add</x-bladewind.button>
    <x-notification />
    <x-bladewind.card>
        <x-bladewind.table>
            <x-slot:header>
                <th>{{-- image --}}</th>
                <th>Name</th>
                <th>Seats</th>
                <th>Transmission</th>
                <th>Fuel Type</th>
                <th>Car Type</th>
                <th>Rate Per day</th>
                <th></th>
            </x-slot:header>

            @forelse ($cars as $car)
                <tr>
                    <td><img src="/{{ $car->image }}" class="size-10 object-cover" /></td>
                    <td>{{ $car->name }}</td>
                    <td>{{ $car->seats }} Seats</td>
                    <td>
                        @if ($car->transmission === 'a')
                            Automatic
                        @else
                            Manual
                        @endif
                    </td>
                    <td>
                        {{ $fuelTypes::getLabel($car->fuel_type) }}
                    </td>
                    <td>
                        {{ $carTypes::getLabel($car->car_type) }}
                    </td>
                    <td>{{ $car->rate }}</td>
                    <td>
                        <div class="flex gap-2">
                            <x-bladewind.button tag="a" href="{{ route('my-cars.edit', ['my_car' => $car->id]) }}"
                                size="tiny">Edit</x-bladewind.button>
                            <form action="{{ route('my-cars.destroy', ['my_car' => $car->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <x-bladewind.button color="red" can_submit size="tiny">Remove</x-bladewind.button>
                            </form>

                            @if (!$car->is_returned)
                                <form action="{{ route('my-cars.return', ['id' => $car->id]) }}" method="POST">
                                    @csrf
                                    <x-bladewind.button color="green" can_submit
                                        size="tiny">Returned</x-bladewind.button>
                                </form>
                            @endif

                        </div>
                    </td>
                </tr>
            @empty
            @endforelse
        </x-bladewind.table>
    </x-bladewind.card>
</x-app-layout>

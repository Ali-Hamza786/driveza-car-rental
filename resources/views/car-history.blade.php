<x-app-layout title="Booking History">
    <x-bladewind.card>
        <x-bladewind.table>
            <x-slot:header>
                <th>Car Model</th>
                <th>User</th>
                <th>From</th>
                <th>To</th>
                <th>Amount</th>
            </x-slot:header>
            @forelse ($records as $record)
                <tr>
                    <td>{{ $record->car->name }}</td>
                    <td>{{ $record->user->name }}</td>
                    <td>{{ $record->pick_date }}</td>
                    <td>{{ $record->return_date }}</td>
                    <td>{{ $record->amount }}</td>
                </tr>
            @empty
            @endforelse
        </x-bladewind.table>
    </x-bladewind.card>
</x-app-layout>

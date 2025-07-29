<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tiket Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container mx-auto p-6">

                @if ($bookings->isEmpty())
                    <p class="text-gray-500">Kamu belum melakukan booking apapun.</p>
                @else
                    <div class="grid gap-4">
                        @foreach ($bookings as $booking)
                            <div class="border p-4 rounded shadow">
                                <h2 class="text-xl font-semibold">
                                    {{ $booking->flight->airline }} - {{ $booking->flight->flight_code }}
                                </h2>
                                <p><strong>Nama Penumpang :</strong> {{ $booking->passenger_name }}</p>

                                <p><strong>Dari :</strong> {{ $booking->flight->fromAirport->name }} -
                                    {{ $booking->flight->fromAirport->city }}
                                    ({{ $booking->flight->fromAirport->code }})
                                </p>
                                <p><strong>Ke :</strong> {{ $booking->flight->toAirport->name }} -
                                    {{ $booking->flight->toAirport->city }} ({{ $booking->flight->toAirport->code }})
                                </p>

                                <p><strong>Tanggal Berangkat :</strong>
                                    {{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d F Y') }}
                                </p>
                                <p>
                                    <strong>Jam Berangkat :</strong>
                                    {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('h:i A') }}
                                </p>

                                <p><strong>Tanggal Tiba :</strong>
                                    {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->translatedFormat('d F Y') }}
                                </p>
                                <p>
                                    <strong>Jam Tiba :</strong>
                                    {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('h:i A') }}
                                </p>

                                <p><strong>Seat :</strong>
                                    {{ $booking->seat_number }}
                                </p>

                                <p><strong>Status :</strong>
                                    <span
                                        class="@if ($booking->status == 'confirmed') text-green-600 @elseif($booking->status == 'cancelled') text-red-600 @else text-yellow-600 @endif">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

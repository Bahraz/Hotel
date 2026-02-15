@php
use Carbon\Carbon;

@endphp
@extends('layouts.app')
@section('content')
    <section class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
        <div class="container mx-auto px-6 max-w-7xl">

            <h2 class="text-3xl font-semibold text-sky-900 mb-6 text-center">
                Moje rezerwacje
            </h2>

            @if ($reservations->isEmpty())
                <div class="bg-white rounded-xl shadow p-8 text-center text-slate-600">
                    Nie masz jeszcze żadnych rezerwacji.
                </div>
            @else
                <div class="overflow-x-auto bg-white rounded-xl shadow">
                    <table class="w-full border-collapse">
                        <thead class="bg-sky-900 text-white text-sm">
                            <tr>
                                <th class="px-6 py-4 text-left">Numer rezerwacji</th>
                                <th class="px-6 py-4 text-left">Rezerwacja</th>
                                <th class="px-6 py-4 text-left">Od</th>
                                <th class="px-6 py-4 text-left">Do</th>
                                <th class="px-6 py-4 text-left">Cena</th>
                                <th class="px-6 py-4 text-left">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($reservations as $reservation)
                                @php
                                    $days = Carbon::parse($reservation->date_start)
                                        ->diffInDays(Carbon::parse($reservation->date_end));

                                    $total = collect($reservation->rooms)
                                        ->sum(fn ($room) => $room->price_per_night * $days);
                                @endphp

                                <tr class="border-b last:border-none hover:bg-slate-50">

                                    <td class="px-6 py-4">
                                        Rezerwacja #{{ $reservation->reservation_id }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <ul class="list-disc list-inside text-sm space-y-1">
                                            @foreach ($reservation->rooms as $room)
                                                <li>
                                                    Pokój {{ $room->room_id }}
                                                    — {{ $room->number_of_beds }} łóżka,
                                                    {{ number_format($room->price_per_night, 2) }} zł / noc
                                                </li>
                                            @endforeach
                                        </ul>
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ Carbon::parse($reservation->date_start)->format('d.m.Y') }}
                                    </td>

                                    <td class="px-6 py-4">
                                        {{ Carbon::parse($reservation->date_end)->format('d.m.Y') }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold">
                                        {{ number_format($total, 2) }} zł
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 rounded-full text-sm
                                            @class([
                                                'bg-green-100 text-green-800' => $reservation->status === 'aktywna',
                                                'bg-yellow-100 text-yellow-800' => $reservation->status === 'oczekująca',
                                                'bg-gray-200 text-gray-700' => $reservation->status === 'zakończona',
                                            ])">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </section>
@endsection

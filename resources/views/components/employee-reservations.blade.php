<?php
// $reservations = [
//     [
//         'user_id'     => 1,
//         'first_name'   => 'Jan',
//         'surname'     => 'Kowalski',
//         'reservation_id'     => '868',
//         'date_start'  => '2026-01-20',
//         'date_end' => '2026-01-25',
//         'room_id' => 1,
//         'number_of_beds' => 2,
//         'price_per_night' => 250.00,
//         'floor' => 1,
//         'status' => 'aktywna',
//     ],
//     [
//         'user_id'     => 1,
//         'first_name'   => 'Jan',
//         'surname'     => 'Kowalski',
//         'reservation_id'     => '2',
//         'date_start'  => '2026-01-20',
//         'date_end' => '2026-01-25',
//         'room_id' => 1,
//         'number_of_beds' => 2,
//         'price_per_night' => 250.00,
//         'floor' => 1,
//         'status' => 'aktywna',
//     ],
//         [
//         'user_id'     => 1,
//         'first_name'   => 'Jan',
//         'surname'     => 'Kowalski',
//         'reservation_id'     => '3',
//         'date_start'  => '2026-01-20',
//         'date_end' => '2026-01-25',
//         'room_id' => 1,
//         'number_of_beds' => 2,
//         'price_per_night' => 250.00,
//         'floor' => 1,
//         'status' => 'aktywna',
//     ],
// ];
// TODO: Usunąć po dodaniu bazy danych /\

?>
@extends('layouts.app')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">

        <h2 class="text-3xl font-semibold text-sky-900 mb-6 text-center">
            Rezerwacje – panel pracownika
        </h2>

        <div class="overflow-x-auto bg-white rounded-xl shadow">
            <table class="w-full border-collapse text-sm">
                <thead class="bg-sky-900 text-white">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Klient</th>
                        <th class="px-4 py-3">Termin</th>
                        <th class="px-4 py-3">Pokój</th>
                        <th class="px-4 py-3">Łóżka</th>
                        <th class="px-4 py-3">Cena / noc</th>
                        <th class="px-4 py-3">Łącznie</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Akcje</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($reservations as $reservation)
                        @php
                            $days = \Carbon\Carbon::parse($reservation['date_start'])
                                ->diffInDays(\Carbon\Carbon::parse($reservation['date_end']));
                            $total = $days * $reservation->rooms[0]['price_per_night'];
                        @endphp

                        <tr class="border-b hover:bg-slate-50 text-center">
                            <td class="px-4 py-3 font-semibold">
                                #{{ $reservation['reservation_id'] }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $reservation['first_name'] }}
                                {{ $reservation['surname'] }}
                            </td>

                            <td class="px-4 py-3">
                                <div>{{ $reservation['date_start'] }}</div>
                                <div class="text-slate-400">→ {{ $reservation['date_end'] }}</div>
                            </td>

                            <td class="px-4 py-3">
                                {{ $reservation['room_id'] }}
                                <div class="text-xs text-slate-400">
                                    Piętro {{ $reservation->rooms[0]['floor'] }}
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                {{ $reservation->rooms[0]['number_of_beds'] }}
                            </td>

                            <td class="px-4 py-3 font-medium">
                                {{ number_format($reservation->rooms[0]['price_per_night'], 2) }} zł
                            </td>

                            <td class="px-4 py-3 font-semibold">
                                {{ number_format($total, 2) }} zł
                            </td>

                            <td class="px-4 py-3">
                                <span class="
                                    px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $reservation['status'] === 'aktywna'
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($reservation['status']) }}
                                </span>
                            </td>

                            <td class="px-4 py-3 flex gap-3 justify-center">
                                <a href="/employee_reservationsUpdate/{{$reservation['reservation_id']}}"
                                   class="text-sky-800 hover:underline font-medium">
                                    Edytuj
                                </a>

                                <a href="/employee_delete_reservation/{{ $reservation['reservation_id'] }}"
                                   class="text-red-600 hover:underline font-medium">
                                    Anuluj
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>
</section>
</div>

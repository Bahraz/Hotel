@php
// $search = [
//     'date_start' => '2026-01-20',
//     'date_end' => '2026-01-25',
//     'persons' => 2,
//     'rooms' => 1,
// ];

// $availableRooms = [
//     [
//         'room_id' => 101,
//         'number_of_beds' => 2,
//         'floor' => 1,
//         'price_per_night' => 250.00,
//         'description' => 'Pokój dwuosobowy z łazienką',
//     ],
//     [
//         'room_id' => 203,
//         'number_of_beds' => 3,
//         'floor' => 2,
//         'price_per_night' => 320.00,
//         'description' => 'Pokój rodzinny z balkonem',
//     ],
// ];
// TODO: Usunąć po podłączeniu do bazy danych

@endphp

@extends('layouts.app')

@section('content')


<section class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
    <div class="container mx-auto px-6 max-w-7xl">

        <h2 class="text-3xl font-semibold text-sky-900 mb-2 text-center">
            Dostępne pokoje
        </h2>
@if($search['date_start'] && $search['date_end'])
        <p class="text-center text-slate-600 mb-8">
            Termin:
            <strong>{{ $search['date_start'] }}</strong>
            –
            <strong>{{ $search['date_end'] }}</strong>,
            Osoby: <strong>{{ $search['persons'] }}</strong>,
        </p>
@endif
        <div class="overflow-x-auto bg-white rounded-xl shadow">
            <table class="w-full border-collapse">
                <thead class="bg-sky-900 text-white text-sm">
                    <tr>
                        <th class="px-6 py-4">Pokój</th>
                        <th class="px-6 py-4">Łóżka</th>
                        <th class="px-6 py-4">Piętro</th>
                        <th class="px-6 py-4">Cena / noc</th>
                        <th class="px-6 py-4">Opis</th>
                        <th class="px-6 py-4">Akcja</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($availableRooms as $room)
                        <tr class="border-b hover:bg-slate-50 text-center">
                            <td class="px-6 py-4 font-semibold">
                                #{{ $room['room_id'] }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $room['number_of_beds'] }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $room['floor'] }}
                            </td>

                            <td class="px-6 py-4 font-semibold">
                                {{ number_format($room['price_per_night'], 2) }} zł
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $room['description'] }}
                            </td>

                            <td class="px-6 py-4">
                                <form action="registerRoom/{{ $room['room_id'] }}" method="post">
                                    @csrf
                                {{-- <a href="/registerRoom/{{ $room['room_id'] }}" --}}
                                 <input type="hidden" name="search" value="{{ json_encode($search) }}">
                                   <button type="submit" class="bg-amber-400 hover:bg-amber-500 transition
                                          text-black/90 font-semibold px-6 py-2 rounded-xl shadow">
                                    Rezerwuj</button>
                                    </form>
                                    {{-- TODO: przekazać dane rezerwacji + ID pokoju --}}
                                {{-- </a> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                Brak dostępnych pokoi w wybranym terminie
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</section>
</div>
@endsection

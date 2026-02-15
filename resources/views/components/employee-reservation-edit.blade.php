<?php

?>
@extends('layouts.app')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-4xl">

        <h2 class="text-2xl font-semibold text-sky-900 mb-6">
             Edycja rezerwacji # {{ $reservation[0]['reservation_id']}} {{-- TODO: ID rezerwacji --}}
        </h2>

        <form method="POST"
              action="/employee_reservationsUpdate/{{$reservation[0]['reservation_id']}}" {{-- TODO: API POST edycji rezerwacji --}}
              class="bg-white rounded-xl shadow p-8 space-y-6">

            @csrf
            @method('PATCH')

            <div>
                <label class="block mb-1 font-medium">Data od</label>
                <input type="date"
                       name="date_start"
                       value="{{ $reservation[0]['date_start']}}" {{--TODO: Data rozpoczęcia rezerwacji--}}
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Data do</label>
                <input type="date"
                       name="date_end"
                       value="{{ $reservation[0]['date_end'] }}" {
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            {{-- <div>
                <label class="block mb-2 font-medium">Pokoje</label>
                <div class="grid grid-cols-2 gap-2">
                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                   name="rooms[]"
                                      value="{{ $reservation[0]['room_id'] }}" >
                        </label>
                </div>
            </div> --}}

            <div class="flex gap-4">
                <button class="bg-amber-400 hover:bg-amber-500 transition
                           text-black/90 font-semibold px-10 py-3 rounded-xl shadow">
                    Zapisz
                </button>

                <a href="{{ route('employee.dashboard') }}"
                   class="bg-slate-200 px-6 py-2 rounded-lg">
                    Anuluj
                </a>
            </div>

        </form>
    </div>
</section>
</div>

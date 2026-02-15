<?php

?>
@extends('layouts.app')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">

        <h2 class="text-3xl font-semibold text-sky-900 mb-6 text-center">
            Edycja użytkownika #{{ $user['user_id'] }}
        </h2>

        <form method="POST"
              action="/profile/{{ $user['user_id'] }}" 
              class="bg-white rounded-xl shadow p-8 space-y-6">

            @csrf
            @method('PATCH')

            <div>
                <label class="block mb-1 font-medium">Imię</label>
                <input type="text"
                       name="first_name"
                       value="{{ $user['first_name'] }}" {{-- TODO: imię użytkownika --}}
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Nazwisko</label>
                <input type="text"
                       name="surname"
                       value="{{ $user['surname'] }}" {{-- TODO: nazwisko użytkownika --}}
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Email</label>
                <input type="email"
                       name="email"
                       value="{{ $user['email'] }}" {{-- TODO: email użytkownika --}}
                       class="w-full border rounded-lg px-4 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Rola</label>
                <select name="role"
                        class="w-full border rounded-lg px-4 py-2">
                        <option value="user"
                            {{ $user['type_id'] === 3 ? 'selected' : '' }}>
                            User
                        </option>
                        <option value="employee"
                            {{ $user['type_id'] === 2 ? 'selected' : '' }}>
                            Employee
                        </option>
                        <option value="admin"
                            {{ $user['type_id'] === 1 ? 'selected' : '' }}>
                            Admin
                        </option>
                </select>
            </div>

            <div class="flex gap-4 pt-4">
                <button class="bg-amber-400 hover:bg-amber-500 transition
                           text-black/90 font-semibold px-10 py-3 rounded-xl shadow">
                    Zapisz zmiany
                </button>

                <a href="{{ route('dashboards.admin') }}"
                   class="bg-slate-200 px-6 py-2 rounded-lg">
                    Anuluj
                </a>
            </div>

        </form>
    </div>
</section>
</div>


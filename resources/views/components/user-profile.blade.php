@extends('layouts.app')

@section('title', 'Hotel App - Mój profil')

@section('content')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">

<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">

        <h2 class="text-3xl font-semibold text-sky-900 mb-6 text-center">
            Mój profil
        </h2>

        {{-- TODO: Dodać komunikaty powodzenia/niepowodzenia --}}
        <form method="POST" action="/profile/{{ $authUser->user_id }}">
            @csrf
            @method('PATCH')
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Imię
                </label>
                <input
                    type="text"
                    name="first_name"
                    value="{{ old('first_name', $authUser->first_name) }}" {{-- TODO: Wyświetlić imię użytkownika --}}
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring focus:ring-sky-200"
                    required
                />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Nazwisko
                </label>
                <input
                    type="text"
                    name="surname"
                    value="{{ old('surname', $authUser->surname) }}" {{-- TODO: Wyświetlić nazwisko użytkownika --}}
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring focus:ring-sky-200"
                    required
                />
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-700 mb-1">
                    Email
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email', $authUser->email) }}" {{-- TODO: Wyświetlić email użytkownika --}}
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring focus:ring-sky-200"
                    required
                />
            </div>

            <div class="mt-6 border-t pt-6">
                <p class="text-sm text-slate-500 mb-3">
                    Zmień hasło (opcjonalnie)
                </p>

                <input
                    type="password"
                    name="password"
                    placeholder="Nowe hasło"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mb-3"
                />

                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Powtórz nowe hasło"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3"
                />
            </div>
@error('password')
    <div class="text-danger" style="color:red">{{ $message }}</div>
@enderror
            <div class="text-center pt-6">
                <button
                    type="submit"
                    class="bg-amber-400 hover:bg-amber-500 transition
                           text-black/90 font-semibold px-10 py-3 rounded-xl shadow">
                    Zapisz zmiany
                </button>
            </div>

        </form>
    </div>
</section>

</div>
@endsection

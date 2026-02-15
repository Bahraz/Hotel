@extends('layouts.app')

@section('title', 'Logowanie')

@section('content')
<div class="flex justify-center items-center grow h-full">
    <div class="min-h-120 rounded-xl flex shadow-xl overflow-hidden">

        <!-- LEWA KOLUMNA -->
        <div class="bg-sky-900 max-w-md px-8 py-12 flex flex-col justify-center">
            <h1 class="text-white/95 text-5xl text-center pb-6 font-semibold flex justify-center items-center gap-3">
                {{-- ICON --}}
                <svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 576 512" height="86px" width="86px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M560 64c8.84 0 16-7.16 16-16V16c0-8.84-7.16-16-16-16H16C7.16 0 0 7.16 0 16v32c0 8.84 7.16 16 16 16h15.98v384H16c-8.84 0-16 7.16-16 16v32c0 8.84 7.16 16 16 16h240v-80c0-8.8 7.2-16 16-16h32c8.8 0 16 7.2 16 16v80h240c8.84 0 16-7.16 16-16v-32c0-8.84-7.16-16-16-16h-16V64h16zm-304 44.8c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4zm0 96c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4zm-128-96c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4zM179.2 256h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4c0 6.4-6.4 12.8-12.8 12.8zM192 384c0-53.02 42.98-96 96-96s96 42.98 96 96H192zm256-140.8c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4zm0-96c0 6.4-6.4 12.8-12.8 12.8h-38.4c-6.4 0-12.8-6.4-12.8-12.8v-38.4c0-6.4 6.4-12.8 12.8-12.8h38.4c6.4 0 12.8 6.4 12.8 12.8v38.4z"></path>
                </svg>
                ABCHotel
            </h1>

            <p class="text-white/95 leading-relaxed">
                Lorem ipsum dolor sit amet, consectetur adipisicing elit.
                Animi ab iste porro modi tenetur assumenda magnam reprehenderit,
                laboriosam impedit est explicabo repellat eius excepturi consequatur itaque,
                neque culpa sapiente obcaecati!
            </p>
        </div>

        {{-- PRAWA KOLUMNA --}}
        <div class="bg-white/95 flex items-center px-8">
            <form method="POST" action="/login" {{-- TODO: API do logowania --}}
                  class="flex flex-col gap-3">
                @csrf

                {{-- BŁĘDY --}}
                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <input
                    class="border border-sky-800 text-sky-900 rounded-lg py-3 px-6 min-w-sm shadow"
                    type="email"
                    name="email"
                    placeholder="Login"
                    value="{{ old('email') }}"
                    required
                />

                <input
                    class="border border-sky-800 text-sky-900 rounded-lg py-3 px-6 min-w-sm shadow"
                    type="password"
                    name="password"
                    placeholder="Hasło"
                    required
                />

                <button
                    type="submit"
                    class="bg-amber-400 hover:bg-amber-500 duration-300 transition text-black/90 font-semibold py-3 rounded-xl cursor-pointer shadow"
                >
                    Zaloguj się
                </button>

                <a href="{{ route('register') }}"
                   class="text-center">
                     Dołącz do nas! <span class="text-sky-900 font-semibold">Zarejestruj się!</span>
                </a>
            </form>
        </div>

    </div>
</div>
@endsection

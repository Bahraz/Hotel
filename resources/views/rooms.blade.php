@extends('layouts.app')

@section('content')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">
<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-semibold text-sky-900 mb-4">
                Nasze pokoje
            </h1>
            <p class="text-slate-600 max-w-2xl mx-auto">
                Komfortowe wnętrza, nowoczesne wyposażenie i przestrzeń,
                w której naprawdę odpoczniesz.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-20">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                <img
                    src="{{ asset('images/room-standard.jpg') }}"
                    alt="Pokój Standard"
                    class="rounded-2xl shadow-xl"
                />

                <div>
                    <h2 class="text-2xl font-semibold text-sky-900 mb-4">
                        Pokój Standard
                    </h2>

                    <p class="text-slate-600 mb-6">
                        Idealny wybór dla osób podróżujących służbowo lub na krótki
                        pobyt. Funkcjonalny układ, wygodne łóżko i spokojna
                        atmosfera gwarantują komfortowy wypoczynek.
                    </p>

                    <ul class="text-slate-600 space-y-2 mb-6">
                        <li>✔ Łóżko pojedyncze lub podwójne</li>
                        <li>✔ Prywatna łazienka</li>
                        <li>✔ Biurko do pracy</li>
                        <li>✔ Szybkie Wi-Fi</li>
                    </ul>

                    <a href="/"
                       class="inline-block bg-amber-400 hover:bg-amber-500 transition px-6 py-3 rounded-xl font-semibold text-black/90 shadow">
                        Sprawdź dostępność
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center md:flex-row-reverse">
                <div class="md:order-2">
                    <img
                        src="{{ asset('images/room-deluxe.jpg') }}"
                        alt="Pokój Deluxe"
                        class="rounded-2xl shadow-xl"
                    />
                </div>

                <div class="md:order-1">
                    <h2 class="text-2xl font-semibold text-sky-900 mb-4">
                        Pokój Deluxe
                    </h2>

                    <p class="text-slate-600 mb-6">
                        Więcej przestrzeni, więcej komfortu. Pokój Deluxe to
                        doskonały wybór dla par oraz osób ceniących wygodę
                        na wyższym poziomie.
                    </p>

                    <ul class="text-slate-600 space-y-2 mb-6">
                        <li>✔ Duże łóżko małżeńskie</li>
                        <li>✔ Strefa wypoczynkowa</li>
                        <li>✔ Klimatyzacja</li>
                        <li>✔ Widok na okolicę</li>
                    </ul>

                    <a href="/"
                       class="inline-block bg-amber-400 hover:bg-amber-500 transition px-6 py-3 rounded-xl font-semibold text-black/90 shadow">
                        Sprawdź dostępność
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
                <img
                    src="{{ asset('images/room-apartment.jpg') }}"
                    alt="Apartament"
                    class="rounded-2xl shadow-xl"
                />

                <div>
                    <h2 class="text-2xl font-semibold text-sky-900 mb-4">
                        Apartament
                    </h2>

                    <p class="text-slate-600 mb-6">
                        Przestronny apartament zaprojektowany z myślą o
                        dłuższych pobytach oraz wyjątkowych okazjach.
                        Maksimum prywatności i pełna swoboda.
                    </p>

                    <ul class="text-slate-600 space-y-2 mb-6">
                        <li>✔ Oddzielna sypialnia</li>
                        <li>✔ Salon wypoczynkowy</li>
                        <li>✔ Aneks kuchenny</li>
                        <li>✔ Idealny dla rodzin</li>
                    </ul>

                    <a href="/"
                       class="inline-block bg-amber-400 hover:bg-amber-500 transition px-6 py-3 rounded-xl font-semibold text-black/90 shadow">
                        Sprawdź dostępność
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
</div>
@endsection

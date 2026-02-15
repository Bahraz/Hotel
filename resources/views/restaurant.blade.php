@extends('layouts.app')

@section('content')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center gap-6 bg-cover">

<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">

        <div class="text-center mb-16">
            <h1 class="text-4xl font-semibold text-sky-900 mb-4">
                Restauracja hotelowa
            </h1>
            <p class="text-slate-600 max-w-2xl mx-auto">
                Smaki inspirowane kuchnią lokalną i europejską,
                serwowane w eleganckiej i spokojnej atmosferze.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-14 items-center mb-24">
            <img
                src="{{ asset('images/restaurant-interior.jpg') }}"
                alt="Restauracja hotelowa"
                class="rounded-2xl shadow-xl"
            />

            <div>
                <h2 class="text-2xl font-semibold text-sky-900 mb-4">
                    Miejsce spotkań i relaksu
                </h2>

                <p class="text-slate-600 leading-relaxed mb-6">
                    Nasza restauracja to przestrzeń, w której poranki zaczynają się
                    aromatyczną kawą i świeżymi śniadaniami, a wieczory kończą
                    wykwintnymi kolacjami przy nastrojowym świetle.
                </p>

                <p class="text-slate-600 leading-relaxed">
                    Stawiamy na wysokiej jakości składniki, sezonowe menu
                    oraz dania przygotowywane na bieżąco przez doświadczonych kucharzy.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-14 items-center mb-24">
            <div class="md:order-2">
                <img
                    src="{{ asset('images/breakfast-buffet.jpg') }}"
                    alt="Śniadania hotelowe"
                    class="rounded-2xl shadow-xl"
                />
            </div>

            <div class="md:order-1">
                <h2 class="text-2xl font-semibold text-sky-900 mb-4">
                    Śniadania, które robią różnicę
                </h2>

                <p class="text-slate-600 leading-relaxed mb-6">
                    Każdego ranka zapraszamy na bogaty bufet śniadaniowy,
                    który łączy klasyczne smaki z nowoczesnymi propozycjami.
                </p>

                <ul class="text-slate-600 space-y-2">
                    <li>✔ świeże pieczywo i wypieki</li>
                    <li>✔ ciepłe dania śniadaniowe</li>
                    <li>✔ lokalne produkty</li>
                    <li>✔ opcje wegetariańskie</li>
                </ul>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-14 items-center">
            <img
                src="{{ asset('images/fine-dining.jpg') }}"
                alt="Kolacje hotelowe"
                class="rounded-2xl shadow-xl"
            />

            <div>
                <h2 class="text-2xl font-semibold text-sky-900 mb-4">
                    Kolacje i wyjątkowe okazje
                </h2>

                <p class="text-slate-600 leading-relaxed mb-6">
                    Wieczorne menu tworzone jest z myślą o osobach, które
                    cenią sobie spokojną atmosferę oraz starannie skomponowane dania.
                </p>

                <p class="text-slate-600 leading-relaxed mb-8">
                    Restauracja idealnie sprawdzi się również na spotkania biznesowe,
                    kolacje rodzinne oraz kameralne uroczystości.
                </p>
            </div>
        </div>

    </div>
</section>

</div>
@endsection

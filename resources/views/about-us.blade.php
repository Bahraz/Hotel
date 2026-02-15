@extends('layouts.app')

@section('content')
<div class="flex grow flex-col mt-12 mx-auto w-full overflow-hidden shadow-xl items-center justify-center bg-cover">

<section class="relative bg-slate-50 py-8 mt-28">
    <div class="container mx-auto px-6 max-w-7xl">
        <h2 class="text-3xl font-semibold text-sky-900 mb-6 text-center">
            O nas
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-14 items-center mb-20">
            <div>
                <p class="text-slate-600 leading-relaxed mb-4">
                    Jesteśmy nowoczesnym obiektem hotelowym, który łączy komfort,
                    funkcjonalność oraz przyjazną obsługę. Naszym celem jest
                    stworzenie miejsca, do którego goście chcą wracać – zarówno
                    podczas podróży służbowych, jak i wypoczynku.
                </p>

                <p class="text-slate-600 leading-relaxed mb-4">
                    Wierzymy, że prawdziwy komfort to nie tylko estetyczne wnętrza,
                    ale przede wszystkim atmosfera spokoju, bezpieczeństwa i
                    indywidualnego podejścia do każdego gościa.
                </p>

                <p class="text-slate-600 leading-relaxed">
                    Nasz hotel został zaprojektowany z myślą o osobach ceniących
                    ciszę, wygodę oraz intuicyjne rozwiązania. Dbamy o każdy detal
                    pobytu, aby zapewnić najwyższy standard obsługi.
                </p>
            </div>

            <div class="relative">
                <img
                    src="{{ asset('images/hotel.jpg') }}"
                    alt="Pokój hotelowy"
                    class="rounded-2xl shadow-xl w-full"
                />
                <div class="absolute inset-0 rounded-2xl ring-1 ring-black/10"></div>
            </div>
        </div>

        <div class="mb-20">

            <div class="flex flex-wrap justify-center gap-12 mb-16 text-center">
                <div>
                    <p class="text-3xl font-bold text-amber-500">10+</p>
                    <p class="text-sm text-slate-500">lat doświadczenia</p>
                </div>

                <div>
                    <p class="text-3xl font-bold text-amber-500">1200+</p>
                    <p class="text-sm text-slate-500">zadowolonych gości</p>
                </div>

                <div>
                    <p class="text-3xl font-bold text-amber-500">24/7</p>
                    <p class="text-sm text-slate-500">obsługa klienta</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="flex gap-4">
                    <span class="text-amber-500 font-bold text-xl">✔</span>
                    <p class="text-slate-600">
                        Nowoczesne, w pełni wyposażone pokoje
                    </p>
                </div>

                <div class="flex gap-4">
                    <span class="text-amber-500 font-bold text-xl">✔</span>
                    <p class="text-slate-600">
                        Szybki i prosty system rezerwacji online
                    </p>
                </div>

                <div class="flex gap-4">
                    <span class="text-amber-500 font-bold text-xl">✔</span>
                    <p class="text-slate-600">
                        Całodobowa, pomocna obsługa
                    </p>
                </div>

                <div class="flex gap-4">
                    <span class="text-amber-500 font-bold text-xl">✔</span>
                    <p class="text-slate-600">
                        Doskonała lokalizacja blisko centrum
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-sky-50 rounded-2xl p-10 text-center mb-12">
            <h3 class="text-2xl font-semibold text-sky-900 mb-4">
                Nasza misja
            </h3>
            <p class="text-slate-600 leading-relaxed max-w-3xl mx-auto">
                Naszą misją jest tworzenie miejsca, w którym goście czują się
                swobodnie i bezpiecznie – jak u siebie. Stawiamy na jakość,
                uczciwość oraz długofalowe relacje, dlatego wielu naszych klientów
                regularnie do nas wraca.
            </p>

                    <div class="text-center">
            <a href="/rooms" class="inline-block bg-amber-400 hover:bg-amber-500 transition px-6 py-3 rounded-xl font-semibold text-black/90 shadow">
                Zobacz dostępne pokoje
            </a>
        </div>
        </div>
    </div>
</section>

</div>
@endsection

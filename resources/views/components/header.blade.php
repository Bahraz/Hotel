<header class="fixed top-0 w-full z-30">
        <ul class="flex gap-15 items-center justify-center z-10 bg-sky-900 text-sky-50 h-10 fixed w-full">
            <li class="flex gap-2 items-center">
                <svg stroke="currentColor" fill="currentColor" viewBox="0 0 512 512" height="21" width="21">
                    <path d="M497.39 361.8l-112-48a24 24 0 0 0-28 6.9l-49.6 60.6A370.66 370.66 0 0 1 130.6 204.11l60.6-49.6a23.94 23.94 0 0 0 6.9-28l-48-112A24.16 24.16 0 0 0 122.6.61l-104 24A24 24 0 0 0 0 48c0 256.5 207.9 464 464 464a24 24 0 0 0 23.4-18.6l24-104a24.29 24.29 0 0 0-14.01-27.6z"/>
                </svg>
                +48 724 954 134
            </li>

            <li class="flex gap-2 items-center">
                <svg stroke="currentColor" fill="none" stroke-width="2" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" height="21px" width="21px" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 22v-6.57"></path>
                    <path d="M12 11h.01"></path>
                    <path d="M12 7h.01"></path>
                    <path d="M14 15.43V22"></path>
                    <path d="M15 16a5 5 0 0 0-6 0"></path>
                    <path d="M16 11h.01"></path>
                    <path d="M16 7h.01"></path>
                    <path d="M8 11h.01"></path>
                    <path d="M8 7h.01"></path>
                    <rect x="4" y="2" width="16" height="20" rx="2"></rect>
                </svg>
                ul. Kwiatowa 14, 80-011 Gdańsk
            </li>
        </ul>

    <ul class="flex gap-10 items-center justify-between px-8 bg-white h-21 z-10 shadow-xl fixed w-full top-10">
        <div class="flex gap-10">
            <li><a href="/" class="hover:text-sky-700 transition">Strona główna</a></li>
            <li><a href="/about" class="hover:text-sky-700 transition">O nas</a></li>
            <li><a href="/rooms" class="hover:text-sky-700 transition">Pokoje</a></li>
            <li><a href="/restaurant" class="hover:text-sky-700 transition">Restauracja</a></li>
            {{-- <li><a href="#reservation" class="hover:text-sky-700 transition">Rezerwacja</a></li> --}}
            

@auth

    @if (auth()->user()->isAdmin())
        <li>
            <a href="{{ route('dashboards.admin') }}" class="hover:text-sky-700 transition">
                Panel admina
            </a>
        </li>

        <li>
            {{-- <a href="{{ route('dashboards.employee') }}" class="hover:text-sky-700 transition"> --}}
            <a href="{{ route('dashboards.employeeReservations') }}" class="hover:text-sky-700 transition">
                Panel rezerwacji
            </a>
        </li>
        <li>
            <a href="{{ route('dashboards.myReservations') }}" class="hover:text-sky-700 transition">
                Moje rezerwacje
            </a>
        </li>

        <li>
            <a href="{{ route('dashboards.profile') }}" class="hover:text-sky-700 transition">
                Mój profil
            </a>
        </li>
    @endif
        @if (auth()->user()->isEmployee())
                <li>
            {{-- <a href="{{ route('dashboards.employee') }}" class="hover:text-sky-700 transition"> --}}
            <a href="{{ route('dashboards.employeeReservations') }}" class="hover:text-sky-700 transition">
                Panel rezerwacji
            </a>
        </li>

        <li>
            <a href="{{ route('dashboards.myReservations') }}" class="hover:text-sky-700 transition">
                Moje rezerwacje
            </a>
        </li>

        <li>
            <a href="{{ route('dashboards.profile') }}" class="hover:text-sky-700 transition">
                Mój profil
            </a>
        </li>
    @endif
        @if (auth()->user()->isUser())
        <li>
            <a href="{{ route('dashboards.myReservations') }}" class="hover:text-sky-700 transition">
                Moje rezerwacje
            </a>
        </li>

        <li>
            <a href="{{ route('dashboards.profile') }}" class="hover:text-sky-700 transition">
                Mój profil
            </a>
        </li>
    @endif
@endauth

</div>
@guest
    @if (!request()->routeIs('login', 'register'))
        <li>
            <a href="{{ route('login') }}">
                <button class="bg-amber-400 hover:bg-amber-500 transition duration-300 text-black/90 font-semibold py-3 px-8 rounded-xl cursor-pointer shadow">
                    Zaloguj
                </button>
            </a>
        </li>
    @endif
@endguest

@if (auth()->check())
@auth
    <li>
        <form method="POST" action="/logout">
            @csrf
            <button
                type="submit"
                class="bg-amber-400 hover:bg-amber-500 transition duration-300 text-black/90 font-semibold py-3 px-8 rounded-xl cursor-pointer shadow">
                Wyloguj
            </button>
        </form>
    </li>
@endauth
@endif
    </ul>
</header>

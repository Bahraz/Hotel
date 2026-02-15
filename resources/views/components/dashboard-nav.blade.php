<nav class="bg-slate-900 text-white">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">

        <span class="font-bold text-lg">Hotel App</span>

        <div class="flex gap-6 items-center">

            @guest
                @if (!request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="hover:underline">
                        Logowanie
                    </a>
                @endif
            @endguest

            @auth
                <a href="/dashboard" class="hover:underline">
                    Dashboard
                </a>

                @if (auth()->user()->type->name === 'employee')
                    <a href="/dashboard/reservations" class="hover:underline">
                        Rezerwacje
                    </a>
                @endif

                @if (auth()->user()->type->name === 'admin')
                    <a href="/dashboard/users" class="hover:underline">
                        Użytkownicy
                    </a>

                    <a href="/dashboard/settings" class="hover:underline">
                        Ustawienia
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-400 hover:text-red-300">
                        Wyloguj
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>

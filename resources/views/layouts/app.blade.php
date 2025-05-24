<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartRestaurant</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .opacity-0 {
            opacity: 0;
            transition: opacity .6s, transform .6s
        }

        .translate-y-4 {
            transform: translateY(1rem);
        }

        <style>.nav-link {
            @apply text-gray-700 hover:text-teal-600 transition;
        }

        .mobile-link {
            @apply block py-2 text-gray-700 border-b border-gray-100;
        }
    </style>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-800 font-sans leading-normal tracking-normal">
    <nav x-data="{ open: false }" class="bg-white shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-teal-600">SmartRestaurant</a>

            {{-- Botón hamburguesa --}}
            <button @click="open=!open" class="sm:hidden text-gray-600 focus:outline-none">
                <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            {{-- Links escritorio --}}
            <ul class="hidden sm:flex space-x-4">
                @guest
                    <li><a href="{{ route('login') }}" class="nav-link">Entrar</a></li>
                    <li><a href="{{ route('register') }}" class="nav-link">Registro</a></li>
                @else
                    <li><a href="{{ route('user.dashboard') }}" class="nav-link">Mi perfil</a></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}"> @csrf
                            <button class="nav-link">Salir</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>

        {{-- Links móviles: se muestran con open --}}
        <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">
            @guest
                <a href="{{ route('login') }}" class="mobile-link">Entrar</a>
                <a href="{{ route('register') }}" class="mobile-link">Registro</a>
            @else
                <a href="{{ route('user.dashboard') }}" class="mobile-link">Mi perfil</a>
                <form method="POST" action="{{ route('logout') }}"> @csrf
                    <button class="mobile-link w-full text-left">Salir</button>
                </form>
            @endguest
        </div>
    </nav>

    <main>
        @yield('content')
    </main>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('section').forEach(s => {
                s.classList.add('opacity-0', 'translate-y-4');
                setTimeout(() => s.classList.remove('opacity-0', 'translate-y-4'), 100);
            });
        });
    </script>
    @stack('scripts') {{-- permite inyectar scripts por página --}}
</body>

</html>

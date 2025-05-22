<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SmartRestaurant</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .opacity-0 { opacity: 0; transition: opacity .6s, transform .6s }
    .translate-y-4 { transform: translateY(1rem); }
  </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans leading-normal tracking-normal">
  <nav class="bg-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
      <a href="{{ url('/') }}" class="text-2xl font-bold text-teal-600 hover:text-teal-800 transition-colors duration-300">SmartRestaurant</a>
      <ul class="flex space-x-4">
        @guest
          <li><a href="{{ route('login') }}" class="text-gray-700 hover:text-teal-600 transition-colors duration-300">Iniciar sesión</a></li>
          @if (Route::has('register'))
            <li><a href="{{ route('register') }}" class="text-gray-700 hover:text-teal-600 transition-colors duration-300">Registrarse</a></li>
          @endif
        @else
          <li><a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-teal-600 transition-colors duration-300">Mi perfil</a></li>
          <li>
            <form method="POST" action="{{ route('logout') }}" class="inline">
              @csrf
              <button type="submit" class="text-gray-700 hover:text-teal-600 transition-colors duration-300">Cerrar sesión</button>
            </form>
          </li>
        @endguest
      </ul>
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
  @stack('scripts')   {{-- permite inyectar scripts por página --}}
</body>
</html>

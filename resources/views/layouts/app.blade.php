<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartRestaurant</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-dYF...==" crossorigin="anonymous" referrerpolicy="no-referrer" />


    <!-- ﹡UN﹡ solo <style> -->
    <style>
        .opacity-0 { opacity:0; transition:opacity .6s, transform .6s }
        .translate-y-4 { transform:translateY(1rem); }
        /* en lugar de @apply ponemos las clases “a mano” */
    </style>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-800 font-sans leading-normal tracking-normal">

<nav x-data="{ open:false }" class="bg-white shadow-md">
  <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <a href="{{ url('/') }}" class="text-2xl font-bold text-teal-600">SmartRestaurant</a>

      <!-- Botón hamburguesa -->
      <button @click="open=!open" class="sm:hidden text-gray-600 focus:outline-none">
          <svg x-show="!open" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
               viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
          <svg x-show="open" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none"
               viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M6 18L18 6M6 6l12 12"/>
          </svg>
      </button>

      <!-- Links escritorio -->
      <ul class="hidden sm:flex space-x-4">
          @guest
              <li><a href="{{ route('login') }}"  class="text-gray-700 hover:text-teal-600 transition">Entrar</a></li>
              <li><a href="{{ route('register') }}" class="text-gray-700 hover:text-teal-600 transition">Registro</a></li>
          @else
              <li><a href="{{ route('user.dashboard') }}" class="text-gray-700 hover:text-teal-600 transition">Mi perfil</a></li>

              {{-- Sólo para admin --}}
              {{--
              @if(Auth::user()->role === 'admin')
                  <li><a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-amber-600 font-semibold transition">Admin</a></li>
              @endif--}}

              {{-- Preferencias --}}
              <li><a href="{{ route('profile.preferences.edit') }}" class="text-gray-700 hover:text-teal-600 transition">Preferencias</a></li>

              <li>
                  <form method="POST" action="{{ route('logout') }}" class="inline">
                      @csrf
                      <button class="text-gray-700 hover:text-teal-600 transition">Salir</button>
                  </form>
              </li>
          @endguest
      </ul>
  </div>

  <!-- Links móviles -->
  <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">
      @guest
          <a href="{{ route('login') }}"    class="block py-2 text-gray-700 border-b">Entrar</a>
          <a href="{{ route('register') }}" class="block py-2 text-gray-700 border-b">Registro</a>
      @else
          <a href="{{ route('user.dashboard') }}" class="block py-2 text-gray-700 border-b">Mi perfil</a>

          @if(Auth::user()->role === 'admin')
              <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-700 border-b">Admin</a>
          @endif

          <a href="{{ route('profile.preferences.edit') }}" class="block py-2 text-gray-700 border-b">Preferencias</a>

          <form method="POST" action="{{ route('logout') }}"> @csrf
              <button class="block py-2 text-left w-full text-gray-700">Salir</button>
          </form>
      @endguest
  </div>
</nav>

<main>
    @yield('content')
</main>

<script>
  /* animación fade-in */
  document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('section').forEach(s=>{
          s.classList.add('opacity-0','translate-y-4');
          setTimeout(()=>s.classList.remove('opacity-0','translate-y-4'),100);
      });
  });
</script>

@stack('scripts')

@if(session('status'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)"
         x-show="show" x-transition:leave="transition ease-in duration-300"
         class="fixed top-5 right-5 bg-green-600 text-white py-2 px-4 rounded shadow-lg">
        {{ session('status') }}
    </div>
@endif
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>


</body>
</html>

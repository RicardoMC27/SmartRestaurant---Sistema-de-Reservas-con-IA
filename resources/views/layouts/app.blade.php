<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SmartRestaurant</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- FontAwesome --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
        integrity="sha512-papm5hXf6LxqU+b/6cI/8c3bHD9y9Z8CAXR6wX44V5Y4oHOy4Q6USwq8f3lkkK7rTe4YbRSMwW2qxrA9u5rM7w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        .opacity-0 { opacity:0; transition:opacity .6s, transform .6s }
        .translate-y-4 { transform:translateY(1rem); }
        /*animacion para el nav*/
        .-translate-y-6 { transform:translateY(-1.5rem); }
    </style>

    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('styles')
</head>

<body class="bg-gray-50 text-gray-800 font-sans leading-normal tracking-normal">

<nav x-data="{ open:false }"
     x-init="$el.classList.add('opacity-0','-translate-y-6'); setTimeout(()=>{$el.classList.remove('opacity-0','-translate-y-6')},200);"
     class="bg-white shadow-md transition duration-700 opacity-100 translate-y-0 relative z-30">

  <div class="container mx-auto px-4 py-4 flex justify-between items-center">
      <a href="{{ url('/') }}" class="text-2xl font-bold text-teal-600 flex items-center gap-2">
          <i class="fa-solid fa-utensils text-orange-400"></i> SmartRestaurant
      </a>

      <!-- Botón hamburguesa -->
      <button @click="open=!open" class="sm:hidden text-gray-600 focus:outline-none transition-transform duration-300"
        :class="{ 'rotate-90': open }"
        aria-label="Abrir menú">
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

      <ul class="hidden sm:flex space-x-4 items-center relative z-10">
          @guest
              <li>
                  <a href="{{ route('login') }}"
                     class="group relative flex items-center text-gray-700 hover:text-amber-500 font-medium transition
                     @if(request()->routeIs('login')) text-amber-500 @endif">
                      <i class="fa-solid fa-right-to-bracket mr-2 group-hover:scale-125 transition-transform"></i>
                      Entrar
                      <span class="absolute left-0 -bottom-1 w-0 h-1 bg-amber-400 rounded-full
                          transition-all duration-300 group-hover:w-full
                          @if(request()->routeIs('login')) w-full @endif"></span>
                  </a>
              </li>
              <li>
                  <a href="{{ route('register') }}"
                     class="group relative flex items-center text-gray-700 hover:text-amber-500 font-medium transition
                     @if(request()->routeIs('register')) text-amber-500 @endif">
                      <i class="fa-solid fa-user-plus mr-2 group-hover:scale-125 transition-transform"></i>
                      Registro
                      <span class="absolute left-0 -bottom-1 w-0 h-1 bg-amber-400 rounded-full
                          transition-all duration-300 group-hover:w-full
                          @if(request()->routeIs('register')) w-full @endif"></span>
                  </a>
              </li>
          @else
              <li>
                  <a href="{{ route('user.dashboard') }}"
                     class="group relative flex items-center text-gray-700 hover:text-amber-500 font-medium transition
                     @if(request()->routeIs('user.dashboard')) text-amber-500 @endif">
                      <i class="fa-solid fa-user-circle mr-2 group-hover:scale-125 transition-transform"></i>
                      Mi perfil
                      <span class="absolute left-0 -bottom-1 w-0 h-1 bg-amber-400 rounded-full
                          transition-all duration-300 group-hover:w-full
                          @if(request()->routeIs('user.dashboard')) w-full @endif"></span>
                  </a>
              </li>
              <li>
                  <a href="{{ route('profile.preferences.edit') }}"
                     class="group relative flex items-center text-gray-700 hover:text-amber-500 font-medium transition
                     @if(request()->routeIs('profile.preferences.edit')) text-amber-500 @endif">
                      <i class="fa-solid fa-sliders mr-2 group-hover:scale-125 transition-transform"></i>
                      Preferencias
                      <span class="absolute left-0 -bottom-1 w-0 h-1 bg-amber-400 rounded-full
                          transition-all duration-300 group-hover:w-full
                          @if(request()->routeIs('profile.preferences.edit')) w-full @endif"></span>
                  </a>
              </li>
              <li>
                  <form method="POST" action="{{ route('logout') }}" class="inline">
                      @csrf
                      <button class="group relative flex items-center text-gray-700 hover:text-amber-500 font-medium transition">
                          <i class="fa-solid fa-right-from-bracket mr-2 group-hover:scale-125 transition-transform"></i>
                          Salir
                          <span class="absolute left-0 -bottom-1 w-0 h-1 bg-amber-400 rounded-full
                              transition-all duration-300 group-hover:w-full"></span>
                      </button>
                  </form>
              </li>
          @endguest
      </ul>
  </div>

  <div x-show="open" x-transition
      class="sm:hidden px-4 pb-4 space-y-2 z-20 bg-white shadow rounded-b-xl border-t border-gray-100">
      @guest
          <a href="{{ route('login') }}"
             class="block py-2 flex items-center text-gray-700 hover:text-amber-500 font-medium border-b transition">
             <i class="fa-solid fa-right-to-bracket mr-2"></i>
             Entrar
          </a>
          <a href="{{ route('register') }}"
             class="block py-2 flex items-center text-gray-700 hover:text-amber-500 font-medium border-b transition">
             <i class="fa-solid fa-user-plus mr-2"></i>
             Registro
          </a>
      @else
          <a href="{{ route('user.dashboard') }}"
             class="block py-2 flex items-center text-gray-700 hover:text-amber-500 font-medium border-b transition">
             <i class="fa-solid fa-user-circle mr-2"></i>
             Mi perfil
          </a>
          <a href="{{ route('profile.preferences.edit') }}"
             class="block py-2 flex items-center text-gray-700 hover:text-amber-500 font-medium border-b transition">
             <i class="fa-solid fa-sliders mr-2"></i>
             Preferencias
          </a>
          <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="block py-2 w-full text-left flex items-center text-gray-700 hover:text-amber-500 font-medium transition">
                  <i class="fa-solid fa-right-from-bracket mr-2"></i>
                  Salir
              </button>
          </form>
      @endguest
  </div>
</nav>

<main>
    @yield('content')
</main>

<script>
  //animacion en las secciones principales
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
         class="fixed top-5 right-5 bg-green-600 text-white py-2 px-4 rounded shadow-lg z-50">
        {{ session('status') }}
    </div>
@endif

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</body>
</html>

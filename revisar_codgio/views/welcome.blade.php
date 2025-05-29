@extends('layouts.app')

@section('content')
<section class="bg-teal-500 text-white py-16">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Descubre el mejor sabor en SmartRestaurant</h1>
    <p class="text-lg md:text-xl mb-6">Deliciosos platos y excelente ambiente te esperan</p>
    <a href="{{ route('reservations.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 px-6 rounded-full shadow-lg transform hover:-translate-y-1 transition duration-300">Reserva Ahora</a>
  </div>
</section>

<section class="py-12">
  <div class="max-w-5xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-center text-teal-600 mb-10">Nuestros Beneficios</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="text-center p-5 bg-white rounded-lg shadow hover:shadow-xl transition duration-300">
        <h3 class="text-lg font-semibold text-amber-500 mb-2">Ingredientes Frescos</h3>
        <p class="text-gray-700">Usamos solo ingredientes de la más alta calidad para cada plato.</p>
      </div>
      <div class="text-center p-5 bg-white rounded-lg shadow hover:shadow-xl transition duration-300">
        <h3 class="text-lg font-semibold text-amber-500 mb-2">Servicio Rápido</h3>
        <p class="text-gray-700">Atención veloz para que disfrutes de tu comida sin esperas largas.</p>
      </div>
      <div class="text-center p-5 bg-white rounded-lg shadow hover:shadow-xl transition duration-300">
        <h3 class="text-lg font-semibold text-amber-500 mb-2">Ambiente Agradable</h3>
        <p class="text-gray-700">Disfruta de un entorno cómodo y familiar mientras saboreas tu comida.</p>
      </div>
    </div>
  </div>
</section>

{{--   Platos Destacados --}}
<section class="py-12">
    <div class="max-w-5xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-teal-700 mb-10">Platos Destacados</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($featuredDishes as $dish)
                <div class="bg-white rounded-xl shadow-md overflow-hidden transition transform hover:scale-105 hover:shadow-lg group mx-auto w-full max-w-xs">
                    <!-- Imagen del plato -->
                    <img src="{{ asset('images/' . $dish->image) }}"
                         alt="{{ $dish->name }}"
                         class="w-full h-40 object-cover group-hover:brightness-90 transition duration-300">
                    <div class="p-4 flex flex-col gap-1">
                        <h3 class="text-lg font-semibold text-teal-700">{{ $dish->name }}</h3>
                        <p class="text-gray-500 text-xs flex-1">{{ $dish->description }}</p>
                        <span class="font-bold text-orange-500 text-base mt-2">€{{ number_format($dish->price,2) }}</span>
                        <!-- Si NO tienes aún la ruta dishes.show, deja el botón "Ver más" sin enlace funcional -->
                        <a href="#" class="inline-block mt-3 bg-teal-600 text-white rounded px-3 py-1 font-medium shadow hover:bg-teal-700 transition text-sm">
                            Ver más
                        </a>
                    </div>
                    <span class="absolute top-3 left-3 bg-orange-500 text-white text-xs px-3 py-1 rounded-full shadow font-bold">
                        ★ Destacado
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>

@isset($recommendation)
<section class="py-10 bg-amber-50">
  <div class="max-w-5xl mx-auto px-6 text-center">
    <h2 class="text-2xl font-bold text-teal-600 mb-4">Recomendado para ti</h2>
    <p class="text-xl flex items-center justify-center gap-2">
        {{ $recommendation->name }} – €{{ $recommendation->price }}
        @auth
            @if(auth()->user()->favorites->contains($recommendation->id))
                <span class="text-red-500 text-2xl">♥</span>
            @endif
        @endauth
    </p>
  </div>
</section>
@endisset

<footer class="bg-white py-6 mt-12">
  <div class="max-w-5xl mx-auto text-center text-gray-700 px-6">
    © 2025 SmartRestaurant. Todos los derechos reservados.
  </div>
</footer>
@endsection

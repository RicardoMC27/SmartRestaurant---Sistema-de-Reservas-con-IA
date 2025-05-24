@extends('layouts.app')

@section('content')
<section class="bg-teal-500 text-white py-20">
  <div class="container mx-auto px-6 text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4">Descubre el mejor sabor en SmartRestaurant</h1>
    <p class="text-lg md:text-xl mb-6">Deliciosos platos y excelente ambiente te esperan</p>
    <a href="{{ route('reservations.create') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 px-6 rounded-full shadow-lg transform hover:-translate-y-1 transition duration-300">Reserva Ahora</a>
  </div>
</section>

<section class="py-16">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center text-teal-600 mb-12">Nuestros Beneficios</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="text-center p-6 bg-white rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
        <h3 class="text-xl font-semibold text-amber-500 mb-2">Ingredientes Frescos</h3>
        <p class="text-gray-700">Usamos solo ingredientes de la más alta calidad para cada plato.</p>
      </div>
      <div class="text-center p-6 bg-white rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
        <h3 class="text-xl font-semibold text-amber-500 mb-2">Servicio Rápido</h3>
        <p class="text-gray-700">Atención veloz para que disfrutes de tu comida sin esperas largas.</p>
      </div>
      <div class="text-center p-6 bg-white rounded-lg shadow-lg hover:shadow-xl transform hover:scale-105 transition duration-300">
        <h3 class="text-xl font-semibold text-amber-500 mb-2">Ambiente Agradable</h3>
        <p class="text-gray-700">Disfruta de un entorno cómodo y familiar mientras saboreas tu comida.</p>
      </div>
    </div>
  </div>
</section>

<section class="py-16 bg-gray-100">
  <div class="container mx-auto px-6">
    <h2 class="text-3xl font-bold text-center text-teal-600 mb-12">Platos Destacados</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
      <div class="bg-white rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
        <img class="w-full h-48 object-cover rounded-t-lg" src="https://source.unsplash.com/featured/?food" alt="Plato Destacado">
        <div class="p-6">
          <h3 class="text-xl font-semibold text-amber-600 mb-2">Plato Delicioso #1</h3>
          <p class="text-gray-700 mb-4">Una breve descripción del plato destacado que hará agua la boca.</p>
          <a href="#" class="text-teal-600 hover:text-teal-700 font-medium">Ver más</a>
        </div>
      </div>
      <div class="bg-white rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
        <img class="w-full h-48 object-cover rounded-t-lg" src="https://source.unsplash.com/featured/?cuisine" alt="Plato Destacado">
        <div class="p-6">
          <h3 class="text-xl font-semibold text-amber-600 mb-2">Plato Delicioso #2</h3>
          <p class="text-gray-700 mb-4">Una breve descripción del segundo plato destacado del restaurante.</p>
          <a href="#" class="text-teal-600 hover:text-teal-700 font-medium">Ver más</a>
        </div>
      </div>
      <div class="bg-white rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
        <img class="w-full h-48 object-cover rounded-t-lg" src="https://source.unsplash.com/featured/?dish" alt="Plato Destacado">
        <div class="p-6">
          <h3 class="text-xl font-semibold text-amber-600 mb-2">Plato Delicioso #3</h3>
          <p class="text-gray-700 mb-4">Descripción de otro plato estrella de nuestro menú.</p>
          <a href="#" class="text-teal-600 hover:text-teal-700 font-medium">Ver más</a>
        </div>
      </div>
    </div>
  </div>
</section>

@if($recommendation)
<section class="py-16 bg-amber-50">
  <div class="container mx-auto px-6 text-center">
    <h2 class="text-2xl font-bold text-teal-600 mb-4">
      Recomendado para ti
    </h2>
    <p class="text-xl">{{ $recommendation->name }} – €{{ $recommendation->price }}</p>
  </div>
</section>
@endif


<footer class="bg-white py-6 mt-12">
  <div class="container mx-auto text-center text-gray-700">
    © 2025 SmartRestaurant. Todos los derechos reservados.
  </div>
</footer>
@endsection


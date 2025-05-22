@extends('layouts.app')

@section('content')
<div class="container mx-auto px-6 mt-12">
  <h1 class="text-3xl font-bold text-teal-600 mb-6">Mis Reservas</h1>
  @if (session('status'))
    <div class="mb-4 p-4 text-green-800 bg-green-100 rounded">
      {{ session('status') }}
    </div>
  @endif

  @if ($reservations->isEmpty())
    <p class="text-gray-700">No tienes reservas aún.</p>
  @else
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      @foreach ($reservations as $reservation)
        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transform hover:-translate-y-1 transition duration-300">
          <div class="p-4">
            <h2 class="text-xl font-semibold text-gray-800 mb-2">Reserva de {{ $reservation->name }}</h2>
            <p class="text-gray-600"><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($reservation->date)->format('d/m/Y') }}</p>
            <p class="text-gray-600"><strong>Hora:</strong> {{ \Carbon\Carbon::parse($reservation->time)->format('H:i') }}</p>
            <p class="text-gray-600"><strong>Personas:</strong> {{ $reservation->guests }}</p>
            <div class="mt-4">
              <a href="{{ route('reservations.rate', $reservation) }}" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-full transform hover:scale-105 transition duration-300">Valorar</a>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection

{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')
@push('styles')
<style>
.rating label {
    cursor: pointer;
    font-size: 1.5rem;
    color: #ccc;
}
.rating label:hover,
.rating label:hover ~ label {
    color: #facc15;
}
.rating input:checked ~ label {
    color: #facc15;
}
</style>
@endpush

@section('content')
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Mis Reservas</h1>

    @if(session('status'))
        <div class="mb-4 p-4 text-green-800 bg-green-100 rounded">
            {{ session('status') }}
        </div>
    @endif

    @if ($reservations->isEmpty())
        <p class="text-gray-700">No tienes reservas aún.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($reservations as $reservation)
                <div class="bg-white rounded-lg shadow-md p-4 hover:shadow-lg transition">
                    <h2 class="text-xl font-semibold text-gray-800 mb-2">
                        Reserva #{{ $reservation->id }}
                    </h2>
                    <p class="text-gray-600"><strong>Fecha:</strong> {{ $reservation->date }}</p>
                    <p class="text-gray-600"><strong>Hora:</strong> {{ $reservation->time }}</p>
                    <p class="text-gray-600"><strong>Personas:</strong> {{ $reservation->persons }}</p>
                    <p class="text-gray-600"><strong>Mesa:</strong> {{ $reservation->table->number ?? '-' }}</p>

                    @if($reservation->rating)
                        <!-- Si ya tiene valoración, mostrarla -->
                        <div class="mt-2 text-yellow-500">
                            ⭐ Valoración: <strong>{{ $reservation->rating->stars }} / 5</strong>
                            <br>
                            "{{ $reservation->rating->comment }}"
                        </div>
                    @else
                        <!-- Formulario de valoración si no está valorada aún -->
                        <div class="mt-3">
                            <button onclick="document.getElementById('rateForm{{ $reservation->id }}').classList.toggle('hidden')"
                                    class="bg-teal-600 text-white px-3 py-1 rounded hover:bg-teal-700 transition text-sm">
                                Valorar reserva
                            </button>
                            <!-- Formulario oculto por defecto -->
                            <div id="rateForm{{ $reservation->id }}" class="mt-2 p-3 bg-gray-50 rounded hidden">
                                <form action="{{ route('reservations.rate', $reservation->id) }}" method="POST">
                                    @csrf
                                    <!-- Selector de estrellas -->
                                    <div class="rating flex flex-row-reverse justify-end gap-1 text-xl">
                                        <input id="star5-{{$reservation->id}}" type="radio" name="rating" value="5" class="hidden" required>
                                        <label for="star5-{{$reservation->id}}">&#9733;</label>
                                        <input id="star4-{{$reservation->id}}" type="radio" name="rating" value="4" class="hidden" required>
                                        <label for="star4-{{$reservation->id}}">&#9733;</label>
                                        <input id="star3-{{$reservation->id}}" type="radio" name="rating" value="3" class="hidden" required>
                                        <label for="star3-{{$reservation->id}}">&#9733;</label>
                                        <input id="star2-{{$reservation->id}}" type="radio" name="rating" value="2" class="hidden" required>
                                        <label for "star2-{{$reservation->id}}">&#9733;</label>
                                        <input id="star1-{{$reservation->id}}" type="radio" name="rating" value="1" class="hidden" required>
                                        <label for="star1-{{$reservation->id}}">&#9733;</label>
                                    </div>
                                    <textarea name="comment" rows="2" class="w-full mt-2 border border-gray-300 rounded p-2 text-sm"
                                              placeholder="Escribe un comentario..."></textarea>
                                    <button type="submit" class="mt-2 bg-teal-600 text-white px-3 py-1 rounded hover:bg-teal-700 text-sm">
                                        Enviar valoración
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

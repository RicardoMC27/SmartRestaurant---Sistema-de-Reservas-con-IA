@extends('layouts.app')
@push('styles')
    <style>
        .rating label {
            cursor: pointer;
            font-size: 1.5rem;
            color: #ccc;
        }

        .rating label:hover,
        .rating label:hover~label {
            color: #facc15;
        }

        .rating input:checked~label {
            color: #facc15;
        }
    </style>
@endpush

@section('content')
    <div class="container mx-auto px-4 py-6">
        <div
            class="bg-white rounded-xl shadow-md p-6 mb-8 flex flex-col md:flex-row items-center gap-6 border border-gray-100">
            <div class="flex-shrink-0">
                <span
                    class="inline-block w-20 h-20 rounded-full bg-teal-100 flex items-center justify-center text-3xl font-bold text-teal-600 shadow-inner">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
            <div>
                <h2 class="text-xl font-semibold text-teal-700 mb-1">{{ auth()->user()->name }}</h2>
                <p class="text-gray-600"><i class="fa-solid fa-envelope mr-1"></i> {{ auth()->user()->email }}</p>
                <p class="text-gray-600"><i class="fa-regular fa-calendar mr-1"></i>
                    Registrado desde: <span class="font-medium">{{ auth()->user()->created_at->format('d/m/Y') }}</span>
                </p>
                @if (auth()->user()->vegetarian ?? false)
                    <span
                        class="inline-block mt-2 px-3 py-1 bg-amber-100 text-amber-700 text-xs rounded-full font-semibold">Vegetariano</span>
                @endif
            </div>
        </div>

        <h1 class="text-2xl font-bold text-gray-800 mb-4">Mis Reservas</h1>
        <form method="GET" class="mb-6 flex items-center gap-4">
            <label for="estado" class="font-semibold text-gray-700">Filtrar por estado:</label>
            <select name="estado" id="estado" class="rounded border-gray-300 py-1 px-2 text-sm"
                onchange="this.form.submit()">
                <option value="all" {{ $estado == 'all' ? 'selected' : '' }}>Todas</option>
                <option value="active" {{ $estado == 'active' ? 'selected' : '' }}>Próximas</option>
                <option value="finalized" {{ $estado == 'finalized' ? 'selected' : '' }}>Finalizadas</option>
                <option value="cancelled" {{ $estado == 'cancelled' ? 'selected' : '' }}>Canceladas</option>
                <option value="pending" {{ $estado == 'pending' ? 'selected' : '' }}>Pendientes</option>
            </select>
        </form>

        @if (session('status'))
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
                        <p class="text-gray-600"><strong>Personas:</strong> {{ $reservation->num_people }}</p>
                        <p class="text-gray-600"><strong>Mesa:</strong> {{ $reservation->table->name ?? '-' }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            @if ($reservation->status === 'finalized')
                                <span
                                    class="px-2 py-1 text-xs rounded bg-green-100 text-green-700 font-semibold">Finalizada</span>
                            @elseif($reservation->status === 'active')
                                <span
                                    class="px-2 py-1 text-xs rounded bg-blue-100 text-blue-700 font-semibold">Próxima</span>
                            @elseif($reservation->status === 'cancelled')
                                <span
                                    class="px-2 py-1 text-xs rounded bg-red-100 text-red-700 font-semibold">Cancelada</span>
                            @else
                                <span
                                    class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-700 font-semibold">Pendiente</span>
                            @endif
                        </div>

                        @if ($reservation->rating)
                            {{--si ya tiene valoración, mostrarla --}}
                            <div class="mt-2 text-yellow-500">
                                ⭐ Valoración: <strong>{{ $reservation->rating->stars }} / 5</strong>
                                <br>
                                "{{ $reservation->rating->comment }}"
                            </div>
                        @else
                            <div class="mt-3">
                                <button
                                    onclick="document.getElementById('rateForm{{ $reservation->id }}').classList.toggle('hidden')"
                                    class="bg-teal-600 text-white px-3 py-1 rounded hover:bg-teal-700 transition text-sm">
                                    Valorar reserva
                                </button>
                                <div id="rateForm{{ $reservation->id }}" class="mt-2 p-3 bg-gray-50 rounded hidden">
                                    <form action="{{ route('reservations.rate', $reservation->id) }}" method="POST">
                                        @csrf
                                        <div class="rating flex flex-row-reverse justify-end gap-1 text-xl">
                                            <input id="star5-{{ $reservation->id }}" type="radio" name="rating"
                                                value="5" class="hidden" required>
                                            <label for="star5-{{ $reservation->id }}">&#9733;</label>
                                            <input id="star4-{{ $reservation->id }}" type="radio" name="rating"
                                                value="4" class="hidden" required>
                                            <label for="star4-{{ $reservation->id }}">&#9733;</label>
                                            <input id="star3-{{ $reservation->id }}" type="radio" name="rating"
                                                value="3" class="hidden" required>
                                            <label for="star3-{{ $reservation->id }}">&#9733;</label>
                                            <input id="star2-{{ $reservation->id }}" type="radio" name="rating"
                                                value="2" class="hidden" required>
                                            <label for "star2-{{ $reservation->id }}">&#9733;</label>
                                            <input id="star1-{{ $reservation->id }}" type="radio" name="rating"
                                                value="1" class="hidden" required>
                                            <label for="star1-{{ $reservation->id }}">&#9733;</label>
                                        </div>
                                        <textarea name="comment" rows="2" class="w-full mt-2 border border-gray-300 rounded p-2 text-sm"
                                            placeholder="Escribe un comentario..."></textarea>
                                        <button type="submit"
                                            class="mt-2 bg-teal-600 text-white px-3 py-1 rounded hover:bg-teal-700 text-sm">
                                            Enviar valoración
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif


                        <form id="cancel-form-{{ $reservation->id }}"
                            action="{{ route('reservations.destroy', $reservation->id) }}" method="POST"
                            style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>

                        <button type="button"
                            class="mt-3 bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition text-sm"
                            onclick="confirmCancel({{ $reservation->id }})">
                            Cancelar
                        </button>

                    </div>
                @endforeach
            </div>
            <div class="mt-6">
                {{ $reservations->appends(['estado' => $estado])->links() }}
            </div>
        @endif
    </div>
    <script>
        function confirmCancel(resId) {
            Swal.fire({
                title: '¿Cancelar reserva?',
                text: "Esta acción no se puede deshacer.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Sí, cancelar',
                cancelButtonText: 'Volver'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('cancel-form-' + resId).submit();
                }
            });
        }
    </script>

@endsection

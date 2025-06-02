@extends('layouts.app')
@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        <h1 class="text-3xl font-extrabold text-teal-700 mb-6 tracking-tight flex items-center gap-2">
            <svg class="w-7 h-7 inline-block text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7" />
            </svg>
            Reservar mesa
        </h1>
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORMULARIO PRINCIPAL --}}
        <form x-data="reserva()" x-init="init()" method="POST" action="{{ route('reservations.store') }}"
            class="bg-white shadow-xl rounded-2xl p-6 space-y-7 border border-gray-100">
            @csrf
            {{-- 🔒 Campo oculto para la mesa seleccionada (¡dentro del form!) --}}
            <input type="hidden" name="table_id" x-model="selectedTable">

            {{-- Paso 1: Datos de la reserva --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-2">
                {{-- Fecha --}}
                <div>
                    <label for="date" class="block text-sm font-semibold text-gray-700 mb-1 flex items-center gap-1">
                        <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" stroke-width="2" />
                            <path d="M16 2v4M8 2v4" stroke-width="2" />
                            <path d="M3 10h18" stroke-width="2" />
                        </svg>
                        Fecha
                    </label>
                    <input id="date" type="date" name="date" x-model="date"
                        value="{{ old('date', request('date', $preDate)) }}"
                        class="w-full border border-teal-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-500 transition"
                        required>
                    @error('date')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Hora --}}
                <div>
                    <label for="time" class="block text-sm font-semibold text-gray-700 mb-1 flex items-center gap-1">
                        <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10" stroke-width="2" />
                            <path d="M12 6v6l4 2" stroke-width="2" />
                        </svg>
                        Hora
                    </label>
                    <input id="time" type="time" name="time" x-model="time"
                        value="{{ old('time', request('time', $preTime)) }}"
                        class="w-full border border-teal-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-500 transition"
                        required>
                    @error('time')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Personas --}}
                <div>
                    <label for="num_people" class="block text-sm font-semibold text-gray-700 mb-1 flex items-center gap-1">
                        <svg class="w-4 h-4 text-teal-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="8" cy="7" r="4" stroke-width="2" />
                            <circle cx="16" cy="7" r="4" stroke-width="2" />
                            <rect x="4" y="13" width="16" height="7" rx="3" stroke-width="2" />
                        </svg>
                        Personas
                    </label>
                    <input id="num_people" type="number" name="num_people" x-model="num_people" min="1"
                        value="{{ old('num_people', request('num_people', $nump, 2)) }}"
                        class="w-full border border-teal-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400 focus:border-teal-500 transition appearance-none"
                        required>
                    @error('num_people')
                        <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Plano de mesas --}}
            <div class="mb-4">
                <div class="flex gap-4 mb-3 items-center text-sm">
                    <span class="flex items-center gap-1">
                        <span class="inline-block w-5 h-5 rounded-full bg-teal-400 mr-1 border shadow-sm"></span> Disponible
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="inline-block w-5 h-5 rounded-full bg-teal-600 mr-1 border shadow-sm"></span>
                        Seleccionada
                    </span>
                    <span class="flex items-center gap-1">
                        <span class="inline-block w-5 h-5 rounded-full bg-red-500 mr-1 border shadow-sm"></span> Ocupada
                    </span>
                </div>
                <div class="w-full overflow-x-auto">
                    <div class="relative bg-gray-100/80 bg-[url('/images/floorplan.png')] bg-cover bg-no-repeat rounded-2xl mx-auto shadow-inner"
                        style="width:900px; height:700px; min-width:600px; min-height:320px;">
                        <div class="w-[900px] h-[700px] relative">
                            @php
                                $positions = [
                                    1 => ['top' => '18%', 'left' => '22%'],
                                    2 => ['top' => '4%', 'left' => '77%'],
                                    3 => ['top' => '60%', 'left' => '7%'],
                                    4 => ['top' => '42%', 'left' => '79%'],
                                    5 => ['top' => '70%', 'left' => '45%'],
                                ];
                            @endphp
                            @foreach ($tables as $table)
                                @php $pos = $positions[$table->id] ?? ['top'=>'0','left'=>'0']; @endphp
                                <div class="absolute w-14 h-14 rounded-full flex items-center justify-center text-white cursor-pointer
                                    transition-all duration-150 transform hover:scale-110 hover:ring-2 hover:ring-teal-500 ring-offset-2 shadow-md border-2 border-white z-10 text-base font-bold"
                                    style="top: {{ $pos['top'] }}; left: {{ $pos['left'] }};"
                                    x-bind:class="ocupada({{ $table->id }}) ? 'bg-red-500' : (selectedTable ===
                                        {{ $table->id }} ? 'bg-teal-600' : 'bg-teal-400')"
                                    :title="ocupada({{ $table->id }}) ? 'Ocupada' : 'Seleccionar mesa'"
                                    @click="if (!ocupada({{ $table->id }})) selectedTable = {{ $table->id }}">
                                    <span class="drop-shadow">{{ $table->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Recomendación por mesa --}}
            <div x-show="selectedTable" x-transition.opacity
                class="mb-6 p-3 bg-teal-50 border-l-4 border-teal-400 rounded-lg text-base text-teal-800 shadow-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6M12 9v6m7-7v14a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2h7.5" />
                </svg>
                <template x-if="recs[selectedTable] && recs[selectedTable].length">
                    <span>
                        <strong>Los que reservaron tu mesa también pidieron:</strong>
                        <span x-text="recs[selectedTable]"></span>.
                    </span>
                </template>
                <template x-if="!recs[selectedTable] || !recs[selectedTable].length">
                    <span>
                        <strong>Los que reservaron tu mesa también pidieron:</strong>
                        <span>No hay datos aún para esta mesa.</span>
                    </span>
                </template>
            </div>

            {{-- Pedido anticipado de platos --}}
            <div class="mb-4">
                <p class="font-semibold text-teal-600 mb-2 text-lg flex items-center gap-1">
                    <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M3 5h18M6 3v2m12-2v2M4 21V7h16v14a2 2 0 01-2 2H6a2 2 0 01-2-2z" stroke-width="2" />
                    </svg>
                    ¿Pedir algo por adelantado?
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($dishes as $d)
                        <div
                            class="flex items-center mb-2 bg-white rounded-xl shadow px-3 py-2 hover:shadow-lg transition-all border border-gray-100">
                            <img src="{{ asset('images/' . $d->image) }}" alt="{{ $d->name }}"
                                class="w-16 h-16 object-cover rounded-full mr-3 border border-gray-200 shadow-sm" />
                            {{-- checkbox para incluir en pedido anticipado --}}
                            <input type="checkbox" name="dishes[]" value="{{ $d->id }}" x-model="picked"
                                class="mr-2 form-checkbox text-teal-600 focus:ring-teal-500 transition">
                            <span class="mr-auto font-medium text-gray-800">{{ $d->name }}</span>
                            <span class="text-sm text-gray-500 ml-2">€{{ number_format($d->price, 2) }}</span>
                            @auth
                                {{-- ❤️ Favorito AJAX (sin formulario anidado) --}}
                                <button type="button" @click="toggleFav({{ $d->id }})"
                                    class="text-2xl ml-2 focus:outline-none transition"
                                    :class="isFav({{ $d->id }}) ? 'text-red-500' : 'text-gray-400 hover:text-red-500'"
                                    :title="isFav({{ $d->id }}) ? 'Quitar de favoritos' : 'Añadir a favoritos'">
                                    ♥
                                </button>
                            @endauth
                            <input type="number" min="1" value="1" name="qty_{{ $d->id }}"
                                x-show="picked.includes({{ $d->id }})"
                                class="w-16 border border-gray-300 rounded px-1 ml-2 transition" title="Cantidad">
                        </div>
                    @endforeach
                </div>
            </div>

            @error('table_id')
                <p class="text-red-600 text-sm mb-4">* Debes seleccionar una mesa antes de confirmar la reserva.</p>
            @enderror

            {{-- Botón confirmar --}}
            <button type="submit" :disabled="!selectedTable"
                class="w-full bg-gradient-to-r from-orange-400 to-teal-500 text-white font-semibold py-3 rounded-xl shadow hover:from-orange-500 hover:to-teal-600 transition-all duration-300 transform hover:scale-105 disabled:opacity-40">
                <svg class="w-6 h-6 inline mr-2 align-text-bottom" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path d="M5 13l4 4L19 7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Confirmar
            </button>
        </form>
    </div>

    {{-- Alpine component --}}
    <script>
        function reserva() {
            return {
                date: '{{ $preDate }}',
                time: '{{ $preTime }}',
                num_people: '{{ $nump }}',
                selectedTable: Number('{{ old('table_id', request('table_id', $selectedTable ?? 0)) }}') || null,
                busy: [],
                picked: [],
                favorites: @json(Auth::check() ? Auth::user()->favorites->pluck('id') : []),
                recs: @json($recommendations ?? []),
                ocupada(id) {
                    return this.busy.includes(id);
                },
                isFav(id) {
                    return this.favorites.includes(id);
                },
                toggleFav(id) {
                    fetch(`/favoritos/${id}`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: new URLSearchParams({
                            date: this.date,
                            time: this.time,
                            num_people: this.num_people,
                            table_id: this.selectedTable
                        })
                    }).then(() => {
                        if (this.isFav(id)) {
                            this.favorites = this.favorites.filter(f => f !== id);
                        } else {
                            this.favorites.push(id);
                        }
                    });
                },
                fetchBusy() {
                    if (this.date && this.time && this.num_people) {
                        fetch(
                                `{{ route('reservations.busy') }}?date=${this.date}&time=${this.time}&num_people=${this.num_people}`
                                )
                            .then(r => r.json())
                            .then(data => {
                                this.busy = data;
                                                console.log('Mesas ocupadas para', this.date, this.time, ':', this.busy);

                                if (this.selectedTable && this.busy.includes(this.selectedTable))
                                    this.selectedTable = null;
                            });
                    }
                },
                init() {
                    if (this.selectedTable) this.selectedTable = Number(this.selectedTable);
                    this.$watch('date', () => this.fetchBusy());
                    this.$watch('time', () => this.fetchBusy());
                    this.$watch('num_people', () => this.fetchBusy());
                    this.fetchBusy();
                }
            }
        }



    </script>


@endsection

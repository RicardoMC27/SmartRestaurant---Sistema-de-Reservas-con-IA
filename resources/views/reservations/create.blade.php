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
            {{-- Campo oculto para la mesa seleccionada --}}
            <input type="hidden" name="table_id" x-model="selectedTable">

            {{-- Datos de la reserva --}}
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
                            class="relative mb-5 p-5 rounded-2xl border border-gray-100 shadow group bg-white transition-all hover:shadow-xl flex flex-col items-center min-h-[160px]">

                            {{-- Corazón arriba a la derecha --}}
                            @auth
                                <button type="button" @click="toggleFav({{ $d->id }})"
                                    class="absolute top-3 right-4 text-2xl focus:outline-none transition-all duration-300 z-10"
                                    :class="isFav({{ $d->id }}) ? 'text-red-500 scale-125 animate-pulse' :
                                        'text-gray-300 hover:text-red-400 hover:scale-125'"
                                    :title="isFav({{ $d->id }}) ? 'Quitar de favoritos' : 'Añadir a favoritos'">
                                    ♥
                                </button>
                            @endauth

                            <div class="flex flex-col items-center w-full">
                                <img src="{{ asset('images/' . $d->image) }}" alt="{{ $d->name }}"
                                    class="w-16 h-16 object-cover rounded-full border-2 border-orange-100 shadow mb-2">
                                <div class="flex flex-col items-center w-full gap-1">
                                    <span class="font-semibold text-gray-800 text-base">{{ $d->name }}</span>
                                    <span class="font-semibold text-gray-800 text-base">{{ $d->name }}</span>
                                    <span x-ref="dish{{ $d->id }}" class="hidden">{{ $d->name }}</span>
                                    <span x-ref="price{{ $d->id }}" class="hidden">{{ $d->price }}</span>

                                    <span class="text-sm text-gray-500 mb-1">€{{ number_format($d->price, 2) }}</span>
                                    <div class="flex items-center gap-2 w-full justify-center">
                                        <input type="checkbox" name="dishes[]" value="{{ $d->id }}"
                                            x-model="picked" :id="'dish-' + {{ $d->id }}"
                                            class="h-5 w-5 text-orange-500 rounded-lg border-gray-300 cursor-pointer accent-orange-500">
                                        <label :for="'dish-' + {{ $d->id }}"
                                            class="text-sm text-gray-700 cursor-pointer">
                                            Seleccionar
                                        </label>
                                        <!-- Input de cantidad numérico bien encajado y tamaño fijo -->
                                        <input type="number" :name="'qty_' + {{ $d->id }}" min="1"
                                            max="99" x-model="qtys[{{ $d->id }}]"
                                            class="w-14 text-center border-2 border-orange-200 rounded-lg px-1 py-1 bg-white text-base font-bold focus:ring-2 focus:ring-orange-400 focus:border-orange-400 transition"
                                            style="margin-left: 12px">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach


                </div>
            </div>


            @error('table_id')
                <p class="text-red-600 text-sm mb-4">* Debes seleccionar una mesa antes de confirmar la reserva.</p>
            @enderror
            {{-- Resumen de reserva dinámico --}}
            <div x-show="selectedTable && date && time && num_people" x-transition.opacity
                class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-400 rounded-lg shadow text-amber-900 text-base">
                <h3 class="font-bold text-lg mb-2 flex items-center gap-2">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Resumen de tu reserva
                </h3>
                <ul class="mb-2">
                    <li><strong>Mesa:</strong>
                        <span x-text="selectedTable"></span>
                    </li>
                    <li><strong>Fecha:</strong>
                        <span x-text="date"></span>
                    </li>
                    <li><strong>Hora:</strong>
                        <span x-text="time"></span>
                    </li>
                    <li><strong>Personas:</strong>
                        <span x-text="num_people"></span>
                    </li>
                </ul>
                <template x-if="picked.length">
                    <div>
                        <strong>Platos:</strong>
                        <ul class="list-disc pl-6">
                            <template x-for="id in picked" :key="id">
                                <li>
                                    <span x-text="$refs['dish'+id].innerText"></span>
                                    x <span x-text="qtys[id]"></span>
                                    <span class="text-gray-500 text-xs ml-1">
                                        (€<span x-text="Number($refs['price'+id].innerText).toFixed(2)"></span> c/u)
                                    </span>
                                </li>
                            </template>
                        </ul>
                    </div>
                </template>
                <template x-if="picked.length">
                    <div class="mt-2 font-semibold">
                        Total estimado: €
                        <span
                            x-text="picked.reduce((sum,id) => sum + (qtys[id] * Number($refs['price'+id].innerText)),0).toFixed(2)"></span>
                    </div>
                </template>
            </div>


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
                picked: [], // IDs platos seleccionados
                qtys: {
                    @foreach ($dishes as $d)
                        {{ $d->id }}: 1,
                    @endforeach
                },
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
                        }
                    }).then(() => {
                        if (this.isFav(id)) {
                            this.favorites = this.favorites.filter(f => f !== id);
                        } else {
                            this.favorites.push(id);
                        }
                        this.favorites = [...this.favorites];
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
                                if (this.selectedTable && this.busy.includes(this.selectedTable))
                                    this.selectedTable = null;
                            });
                    }
                },

                init() {
                    @foreach ($dishes as $d)
                        this.qtys[{{ $d->id }}] = 1;
                    @endforeach

                    if (this.selectedTable) this.selectedTable = Number(this.selectedTable);

                    this.$watch('date', () => this.fetchBusy());
                    this.$watch('time', () => this.fetchBusy());
                    this.$watch('num_people', () => this.fetchBusy());
                    this.fetchBusy();

                    // Si desmarcas un plato, cantidad sigue igual, no hace falta resetear nada.
                }
            }
        }
    </script>
@endsection

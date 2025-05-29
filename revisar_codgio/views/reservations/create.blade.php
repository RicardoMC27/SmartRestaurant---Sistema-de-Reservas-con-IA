@extends('layouts.app')
@section('content')
    <div class="container mx-auto px-4 py-8 max-w-3xl">
        {{--
        <div class="mb-6">
            <img src="{{ asset('images/restaurante_ambiente.jpg') }}" alt="Ambiente del restaurante"
                class="w-full h-64 object-cover rounded-md shadow" />
        </div> --}}
        <h1 class="text-2xl font-bold text-teal-600 mb-6">Reservar mesa</h1>
        <form x-data="reserva()" x-init="init()" method="POST" action="{{ route('reservations.store') }}">
            @csrf

            {{--Grid de fecha, hora y personas ---}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                {{--Fecha --}}
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700">Fecha</label>
                    <input id="date" type="date" name="date" x-model="date" value="{{ old('date', $preDate) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-teal-500 focus:border-teal-500"
                        required>
                    @error('date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{--Hora --}}
                <div>
                    <label for="time" class="block text-sm font-medium text-gray-700">Hora</label>
                    <input id="time" type="time" name="time" x-model="time" value="{{ old('time', $preTime) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-teal-500 focus:border-teal-500"
                        required>
                    @error('time')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{--Personas --}}
                <div>
                    <label for="num_people" class="block text-sm font-medium text-gray-700">Personas</label>
                    <input id="num_people" type="number" name="num_people" min="1"
                        value="{{ old('num_people', 2) }}"
                        class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:ring-teal-500 focus:border-teal-500"
                        required>
                    @error('num_people')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{--Leyenda de mesas --}}
            <div class="flex gap-4 mb-2 items-center text-sm">
                <span class="flex items-center">
                    <span class="inline-block w-5 h-5 rounded-full bg-teal-400 mr-1 border"></span> Disponible
                </span>
                <span class="flex items-center">
                    <span class="inline-block w-5 h-5 rounded-full bg-teal-600 mr-1 border"></span> Seleccionada
                </span>
                <span class="flex items-center">
                    <span class="inline-block w-5 h-5 rounded-full bg-red-500 mr-1 border"></span> Ocupada
                </span>
            </div>

            {{--Plano de mesas scrollable horizontal --}}

            <div class="w-full overflow-x-auto" style="max-width: 100vw;">
                <div class="relative bg-[url('/images/floorplan.png')] bg-cover bg-no-repeat rounded-md mx-auto"
                    style="width: 900px; height: 700px; min-width: 600px; min-height: 320px;">
                    <div class="w-[900px] h-[700px] relative sm:w-[900px] sm:h-[700px] w-[350px] h-[280px]">
                        @php
                            $positions = [
                                1 => ['top' => '18%', 'left' => '22%'],
                                2 => ['top' => '4%', 'left' => '88%'],
                                3 => ['top' => '70%', 'left' => '7%'],
                                4 => ['top' => '42%', 'left' => '87%'],
                                5 => ['top' => '70%', 'left' => '50%'],
                            ];
                        @endphp
                        @foreach ($tables as $table)
                            @php $pos = $positions[$table->id] ?? ['top'=>'0','left'=>'0']; @endphp
                            <div class="absolute w-12 h-12 rounded-full flex items-center justify-center text-white cursor-pointer
                transition transform hover:scale-105 hover:ring hover:ring-white ring-offset-2 shadow-md border-2 border-white z-10 text-xs sm:text-base font-bold"
                                style="top: {{ $pos['top'] }}; left: {{ $pos['left'] }};"
                                x-bind:class="ocupada({{ $table->id }}) ? 'bg-red-500' : (selectedTable === {{ $table->id }} ?
                                    'bg-teal-600' : 'bg-teal-400')"
                                @click="if (!ocupada({{ $table->id }})) selectedTable = {{ $table->id }}">
                                {{ $table->name }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

           {{-- Recomendación basada en la mesa elegida --}}
            <div x-show="selectedTable" x-transition.opacity
                class="mb-6 p-3 bg-teal-50 border-l-4 border-teal-400 rounded text-sm text-teal-800">
                <template x-if="recs[selectedTable]">
                    📌 <strong>Los que reservaron tu mesa también pidieron:</strong>
                    <span x-text="recs[selectedTable]"></span>.
                </template>
                <template x-if="!recs[selectedTable]">
                    📌 <strong>Los que reservaron tu mesa también pidieron:</strong>
                    <span>No hay datos aún para esta mesa.</span>
                </template>
            </div>

            {{-- Platos --}}
            <div class="mb-4">
                <p class="font-medium mb-2">¿Pedir algo por adelantado?</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($dishes as $d)
                        <div class="flex items-center mb-2 bg-white rounded-lg shadow px-2 py-1 hover:shadow-lg transition">
                            <img src="{{ asset('images/' . $d->image) }}" alt="{{ $d->name }}"
                                class="w-16 h-16 object-cover rounded-full mr-3 border border-gray-200 shadow-sm" />
                            <input type="checkbox" name="dishes[]" value="{{ $d->id }}" x-model="picked"
                                class="mr-2 form-checkbox text-teal-600 focus:ring-teal-500">
                            <span class="mr-auto font-medium">{{ $d->name }}</span>
                            <span class="text-sm text-gray-500 ml-2">€{{ number_format($d->price, 2) }}</span>
                            @auth
                                <button type="submit"
                                    class="text-2xl focus:outline-none {{ $d->fans->contains(auth()->id()) ? 'text-red-500' : 'text-gray-400 hover:text-red-500' }}">
                                    ♥
                                </button>
                            @endauth
                            <input type="number" min="1" value="1" name="qty_{{ $d->id }}"
                                x-show="picked.includes({{ $d->id }})"
                                class="w-16 border border-gray-300 rounded px-1 ml-2">
                        </div>
                    @endforeach

                </div>
            </div>

            <input type="hidden" name="table_id" x-model="selectedTable">
            @error('table_id')
                <p class="text-red-600 text-sm mb-4">* Debes seleccionar una mesa antes de confirmar la reserva.</p>
            @enderror
            <span x-text="selectedTable"></span>


            <button type="submit" :disabled="!selectedTable"
                class="w-full bg-orange-500 text-white py-2 rounded hover:bg-orange-600 transition transform hover:scale-105 duration-300 disabled:opacity-50">
                Confirmar
            </button>

        </form>
    </div>
    <script>
        function reserva() {
            return {
                date: '{{ $preDate }}',
                time: '{{ $preTime }}',
                busy: [],
                picked: [],
                selectedTable: null,
                recs: @json($recommendations ?? []), // para las recomendaciones
                ocupada(id) {
                    return this.busy.includes(id);
                },
                fetchBusy() {
                    if (this.date && this.time) {
                        fetch(`{{ route('reservations.busy') }}?date=${this.date}&time=${this.time}`)
                            .then(r => r.json())
                            .then(data => {
                                this.busy = data;
                                if (this.selectedTable && this.busy.includes(this.selectedTable))
                                    this.selectedTable = null; // deselecciona mesa recién ocupada
                            });
                    }
                },
                init() {
                    this.$watch('date', () => this.fetchBusy());
                    this.$watch('time', () => this.fetchBusy());
                    this.fetchBusy();
                }
            }
        }
    </script>
@endsection

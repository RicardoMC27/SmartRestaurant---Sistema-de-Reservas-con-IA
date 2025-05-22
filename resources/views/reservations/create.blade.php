@extends('layouts.app')

@section('content')
<h2 class="text-xl font-semibold mb-4">Nueva reserva</h2>

{{-- Paso 1: formulario fecha / hora --}}
<form x-data="reserva()" method="POST" action="{{ route('reservations.store') }}">
@csrf

<div class="grid md:grid-cols-3 gap-4 mb-6">
  <div>
    <label class="block text-sm font-medium mb-1">Fecha</label>
    <input type="date" name="date" x-model="date" class="w-full border rounded p-2" required>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Hora</label>
    <input type="time" name="time" x-model="time" class="w-full border rounded p-2" required>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Personas</label>
    <input type="number" name="num_people" min="1" value="2" class="w-full border rounded p-2" required>
  </div>
</div>

{{-- Plano de mesas --}}
<h3 class="font-semibold mb-2">Selecciona tu mesa</h3>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3 mb-6">
  @foreach ($tables as $mesa)
    <label
      x-bind:class="isBusy({{ $mesa->id }}) ? 'bg-red-300 cursor-not-allowed' : (table_id==={{ $mesa->id }} ? 'bg-green-400' : 'bg-slate-200 hover:bg-green-200')"
      class="p-4 rounded text-center transition-all">
      <input type="radio"
             name="table_id"
             value="{{ $mesa->id }}"
             x-model="table_id"
             x-bind:disabled="isBusy({{ $mesa->id }})"
             class="hidden">
      <span class="block font-bold">{{ $mesa->name }}</span>
      <span class="text-xs">{{ $mesa->seats }} personas</span>
    </label>
  @endforeach
</div>

{{-- (opcional) lista de platos --}}
{{-- … podrías re-utilizar el check-list de platos que ya tenías … --}}

<button class="px-4 py-2 bg-teal-600 text-white rounded">Reservar</button>
</form>

{{-- Alpine component --}}
<script>
function reserva() {
  return {
    date: '{{ $preDate ?? now()->toDateString() }}',
    time: '{{ $preTime ?? now()->format("H:i") }}',
    busy: [],
    table_id: null,

    // Cada vez que cambian fecha u hora llamamos a la API
    init() {
      this.$watch('date', () => this.fetchBusy());
      this.$watch('time', () => this.fetchBusy());
      this.fetchBusy();
    },
    fetchBusy() {
      if (!this.date || !this.time) return;
      fetch(`{{ route('reservations.busy') }}?date=${this.date}&time=${this.time}`)
        .then(r => r.json())
        .then(ids => { this.busy = ids; if (this.busy.includes(this.table_id)) this.table_id = null; });
    },
    isBusy(id) { return this.busy.includes(id); }
  }
}
</script>
@endsection

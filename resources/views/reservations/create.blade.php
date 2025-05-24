@extends('layouts.app')
@section('content')
<div class="container mx-auto px-4 py-8 max-w-3xl">
    <h1 class="text-2xl font-bold text-teal-600 mb-6">Reservar mesa</h1>

    <form action="{{ route('reservations.store') }}" method="POST" x-data="reserva()">
        @csrf
        <!-- Fecha -->
        <div class="mb-4">
            <label class="block">Fecha</label>
            <input type="date" name="date" x-model="date"
                   value="{{ old('date',$preDate) }}"
                   class="border rounded px-3 py-2 w-full">
        </div>
        <!-- Hora -->
        <div class="mb-4">
            <label class="block">Hora</label>
            <input type="time" name="time" x-model="time"
                   value="{{ old('time',$preTime) }}"
                   class="border rounded px-3 py-2 w-full">
        </div>
        <!-- Personas -->
        <div class="mb-4">
            <label class="block">Personas</label>
            <input type="number" name="num_people" min="1"
                   value="{{ old('num_people',2) }}"
                   class="border rounded px-3 py-2 w-full">
        </div>
        <!-- Mesas -->
        <div class="mb-4">
            <label class="block mb-1">Elige mesa</label>
            <select name="table_id" class="border rounded px-3 py-2 w-full">
                @foreach($tables as $t)
                   <option :disabled="ocupada({{ $t->id }})" value="{{ $t->id }}">
                        {{ $t->name }} ({{ $t->seats }} plazas)
                   </option>
                @endforeach
            </select>
        </div>
        <!-- Platos -->
        <div class="mb-4">
            <p class="font-medium mb-2">¿Pedir algo por adelantado?</p>
            @foreach($dishes as $d)
               <div class="flex items-center mb-1">
                   <input type="checkbox" name="dishes[]" value="{{ $d->id }}"
                          x-model="picked" class="mr-2">
                   <span class="mr-auto">{{ $d->name }} – €{{ $d->price }}</span>
                   <input type="number" min="1" value="1"
                          name="qty_{{ $d->id }}"
                          x-show="picked.includes({{ $d->id }})"
                          class="w-16 border rounded px-1">
               </div>
            @endforeach
        </div>

        <button class="w-full bg-orange-500 text-white py-2 rounded
                       hover:bg-orange-600 transition">Confirmar</button>
    </form>
</div>

<script>
function reserva(){
return{
    date:'{{ $preDate }}',
    time:'{{ $preTime }}',
    busy:[],
    picked:[],
    ocupada(id){return this.busy.includes(id);},
    fetchBusy(){ if(this.date && this.time){
        fetch(`{{ route('reservations.busy') }}?date=${this.date}&time=${this.time}`)
          .then(r=>r.json()).then(data=>this.busy=data);
    }},
    init(){ this.$watch('date',()=>this.fetchBusy());
            this.$watch('time',()=>this.fetchBusy());
            this.fetchBusy(); };
}}
</script>
@endsection

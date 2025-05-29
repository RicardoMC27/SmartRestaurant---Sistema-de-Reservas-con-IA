@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-12 px-4">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <img src="{{ asset('images/' . $dish->image) }}"
             alt="{{ $dish->name }}"
             class="w-full h-56 object-cover">
        <div class="p-6">
            <h1 class="text-3xl font-bold text-teal-700 mb-2">{{ $dish->name }}</h1>
            <p class="text-gray-700 mb-4">{{ $dish->description }}</p>
            <span class="text-2xl text-orange-500 font-bold">€{{ number_format($dish->price,2) }}</span>
            <div class="mt-6">
                <a href="{{ route('home') }}" class="bg-teal-500 text-white px-4 py-2 rounded hover:bg-teal-600 transition">Volver al inicio</a>
            </div>
        </div>
    </div>
</div>
@endsection

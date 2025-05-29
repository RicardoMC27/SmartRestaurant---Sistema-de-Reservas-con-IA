{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app') {{-- o usar x-guest-layout según prefiera --}}
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Iniciar Sesión</h2>
        @if (session('status'))
            <div class="mb-4 p-3 text-green-800 bg-green-100 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <!-- Campo Email -->
            <div>
                <label for="email" class="block text-gray-700">Email</label>
                <input id="email" type="email" name="email" required autofocus
                       class="mt-1 w-full border border-gray-300 rounded px-3 py-2
                              focus:outline-none focus:ring focus:ring-teal-500 focus:border-teal-500 transition" />
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <!-- Campo Contraseña -->
            <div>
                <label for="password" class="block text-gray-700">Contraseña</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 w-full border border-gray-300 rounded px-3 py-2
                              focus:outline-none focus:ring focus:ring-teal-500 focus:border-teal-500 transition" />
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <!-- Botón Login -->
            <button type="submit" class="w-full bg-teal-600 text-white py-2 rounded
                    font-semibold hover:bg-teal-700 transition transform hover:scale-105">
                Entrar
            </button>
        </form>

        <!-- Enlaces opcionales -->
        <div class="mt-6 text-center text-sm text-gray-600">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="text-teal-600 hover:underline">Regístrate</a>
        </div>
    </div>
</div>
@endsection

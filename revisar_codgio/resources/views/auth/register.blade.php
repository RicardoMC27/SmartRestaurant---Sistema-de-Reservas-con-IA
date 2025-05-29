{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')
@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-sm">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Crear cuenta
        </h2>

        {{-- Mensaje de éxito (p.e. “Verifica tu email…”) --}}
        @if (session('status'))
            <div class="mb-4 p-3 text-green-800 bg-green-100 rounded">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            {{-- Nombre --}}
            <div>
                <label for="name" class="block text-gray-700">Nombre</label>
                <input id="name" type="text" name="name" required autofocus
                       value="{{ old('name') }}"
                       class="mt-1 w-full border border-gray-300 rounded px-3 py-2
                              focus:outline-none focus:ring focus:ring-teal-500
                              focus:border-teal-500 transition" />
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div>
                <label for="email" class="block text-gray-700">Email</label>
                <input id="email" type="email" name="email" required
                       value="{{ old('email') }}"
                       class="mt-1 w-full border border-gray-300 rounded px-3 py-2
                              focus:outline-none focus:ring focus:ring-teal-500
                              focus:border-teal-500 transition" />
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Contraseña --}}
            <div>
                <label for="password" class="block text-gray-700">Contraseña</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 w-full border border-gray-300 rounded px-3 py-2
                              focus:outline-none focus:ring focus:ring-teal-500
                              focus:border-teal-500 transition" />
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmar contraseña --}}
            <div>
                <label for="password_confirmation" class="block text-gray-700">
                    Confirmar contraseña
                </label>
                <input id="password_confirmation" type="password"
                       name="password_confirmation" required
                       class="mt-1 w-full border border-gray-300 rounded px-3 py-2
                              focus:outline-none focus:ring focus:ring-teal-500
                              focus:border-teal-500 transition" />
            </div>

            {{-- Botón --}}
            <button type="submit"
                    class="w-full bg-teal-600 text-white py-2 rounded font-semibold
                           hover:bg-teal-700 transition transform hover:scale-105">
                Registrarme
            </button>
        </form>

        {{-- Enlace a login --}}
        <div class="mt-6 text-center text-sm text-gray-600">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="text-teal-600 hover:underline">
                Inicia sesión
            </a>
        </div>
    </div>
</div>
@endsection

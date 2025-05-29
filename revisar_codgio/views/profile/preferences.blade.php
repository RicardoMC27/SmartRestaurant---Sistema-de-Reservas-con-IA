@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto py-12 px-4">
        <div class="bg-white shadow-lg rounded-2xl p-8 mb-8 border border-gray-100">
            <div class="flex items-center gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Preferencias de comida</h1>
                    <p class="text-gray-500 text-sm">Personaliza tu experiencia en SmartRestaurant.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('profile.preferences.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-6">
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" name="vegetarian" class="form-checkbox text-teal-600"
                            {{ $user->vegetarian ? 'checked' : '' }}>
                        <span class="font-medium text-teal-700 text-lg">Soy vegetariano</span>
                        <span class="ml-2 text-gray-400 text-xs">(Marcar si NO comes carne ni pescado)</span>
                    </label>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="preferences">
                        <span class="inline-flex items-center">
                            <svg class="w-4 h-4 mr-1 text-amber-500" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3-3 3 3m0 6l-3 3-3-3" />
                            </svg>
                            Otras preferencias, alergias o restricciones
                        </span>
                    </label>
                    <textarea id="preferences" name="preferences" rows="5"
                        class="w-full border border-teal-200 rounded-lg p-3 focus:ring-teal-500 focus:border-teal-500 text-gray-800 resize-none"
                        placeholder="¿Tienes alguna alergia alimentaria? ¿Prefieres platos sin gluten, veganos, o tienes platos favoritos? Cuéntanoslo aquí...">{{ old('preferences', $user->preferences) }}</textarea>
                </div>

                <button type="submit"
                    class="w-full md:w-auto bg-teal-600 text-white font-semibold px-6 py-2 rounded-lg shadow hover:bg-teal-700 transition duration-200">
                    Guardar cambios
                </button>
            </form>

            {{-- Toast flotante de confirmación, solo si hay mensaje de status --}}
            @if (session('status'))
                <div
                    x-data="{ show: true }"
                    x-init="setTimeout(() => show = false, 3000)"
                    x-show="show"
                    x-transition:leave="transition ease-in duration-300"
                    class="fixed top-5 right-5 bg-green-600 text-white py-2 px-4 rounded shadow-lg z-50"
                    style="min-width:220px;text-align:center;">
                    {{ session('status') }}
                </div>
            @endif

        </div>

        <div class="bg-teal-50 border-l-4 border-teal-400 text-teal-900 px-6 py-4 rounded-lg">
            <span class="font-medium">¿Por qué te pedimos tus preferencias?</span>
            <p class="text-sm mt-1">Nos ayuda a recomendarte los mejores platos según tus gustos, y a evitar ingredientes
                que puedan ser un problema para ti.</p>
        </div>
    </div>
@endsection

<x-guest-layout>

    <div class="text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Sistema de Gestión de Vehículos
        </h1>

        <p class="text-gray-600 mb-8">
            Bienvenido al sistema. Desde aquí puedes gestionar vehículos y usuarios.
        </p>

        <div class="flex justify-center gap-4">
            @auth
            <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Ir al Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                Iniciar sesión
            </a>

            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                Registrarse
            </a>
            @endif
            @endauth
        </div>
    </div>

</x-guest-layout>
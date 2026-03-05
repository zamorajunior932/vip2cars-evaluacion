<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div
                    class="bg-white border border-gray-100 rounded-2xl shadow-md p-6 hover:shadow-xl hover:-translate-y-1 transition duration-300">
                    <h3 class="text-lg font-bold text-gray-700 mb-2">
                        Vehiculos
                    </h3>

                    <p class="text-gray-500 mb-4">
                        Gestiona los vehículos registrados en el sistema.
                    </p>

                    <a href="{{ route('vehiculos.index') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Ver Vehículos
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Vehículo
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto bg-white p-6 rounded-lg shadow">

            <form action="{{ route('vehiculos.update', $vehiculo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <h3 class="text-lg font-semibold mb-4">Datos del Vehiculo</h3>

                <div class="mb-4">
                    <label class="block text-gray-700">Placa</label>
                    <input type="text" name="placa" value="{{ $vehiculo->placa }}" class="w-full border rounded p-2"
                        required>
                    @error('placa')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Marca</label>
                    <input type="text" name="marca" value="{{ $vehiculo->marca }}" class="w-full border rounded p-2"
                        required>
                    @error('marca')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Modelo</label>
                    <input type="text" name="modelo" value="{{ $vehiculo->modelo }}" class="w-full border rounded p-2"
                        required>
                    @error('modelo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700">Año de fabricación</label>
                    <input type="number" name="fabricacion" value="{{ $vehiculo->fabricacion }}"
                        class="w-full border rounded p-2" required>
                    @error('fabricacion')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <hr class="my-6">

                <h3 class="text-lg font-semibold mb-4">Datos del Cliente</h3>

                <div class="mb-4">
                    <label class="block text-gray-700">Nombre</label>
                    <input type="text" name="nombre_cliente" value="{{ $vehiculo->nombre_cliente }}"
                        class="w-full border rounded p-2" required>
                    @error('nombre_cliente')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Apellidos</label>
                    <input type="text" name="apellidos_cliente" value="{{ $vehiculo->apellidos_cliente }}"
                        class="w-full border rounded p-2" required>
                    @error('apellidos_cliente')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Nro Documento</label>
                    <input type="text" name="documento" value="{{ $vehiculo->documento }}"
                        class="w-full border rounded p-2" required>
                    @error('documento')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Correo</label>
                    <input type="email" name="correo" value="{{ $vehiculo->correo }}" class="w-full border rounded p-2"
                        required>
                    @error('correo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Teléfono</label>
                    <input type="text" name="telefono" value="{{ $vehiculo->telefono }}"
                        class="w-full border rounded p-2" required>
                    @error('telefono')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('vehiculos.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Volver
                    </a>

                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
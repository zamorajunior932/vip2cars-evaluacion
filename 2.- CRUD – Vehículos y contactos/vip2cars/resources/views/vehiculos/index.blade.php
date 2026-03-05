<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lista de Vehículos
            </h2>

            <a href="{{ route('vehiculos.create') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                + Nuevo Vehículo
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-xl p-6 hover:shadow-lg transition">
                <table class="w-full border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-left">
                            <th class="p-3">ID</th>
                            <th class="p-3">Placa</th>
                            <th class="p-3">Marca</th>
                            <th class="p-3">Modelo</th>
                            <th class="p-3">Año</th>
                            <th class="p-3">Cliente</th>
                            <th class="p-3">Documento</th>
                            <th class="p-3">Correo</th>
                            <th class="p-3">Teléfono</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($vehiculos as $vehiculo)
                        <tr class="border-b">
                            <td class="p-3">{{ $vehiculo->id }}</td>
                            <td class="p-3">{{ $vehiculo->placa }}</td>
                            <td class="p-3">{{ $vehiculo->marca }}</td>
                            <td class="p-3">{{ $vehiculo->modelo }}</td>
                            <td class="p-3">{{ $vehiculo->fabricacion }}</td>
                            <td class="p-3">
                                {{ $vehiculo->nombre_cliente }} {{ $vehiculo->apellidos_cliente }}
                            </td>
                            <td class="p-3">{{ $vehiculo->documento }}</td>
                            <td class="p-3">{{ $vehiculo->correo }}</td>
                            <td class="p-3">{{ $vehiculo->telefono }}</td>
                            <td class="p-3 flex gap-2">
                                <a href="{{ route('vehiculos.edit', $vehiculo) }}"
                                    class="bg-yellow-100 text-yellow-600 p-2 rounded hover:bg-yellow-200">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('vehiculos.destroy', $vehiculo) }}" method="POST"
                                    class="form-eliminar">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bg-red-100 text-red-600 p-2 rounded hover:bg-red-200">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center p-4 text-gray-500">
                                No hay vehículos registrados
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if(session('success'))
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: '{{ session('
            success ') }}',
            confirmButtonColor: '#3085d6'
        });
    });
    </script>
    @endif

    <script>
    document.querySelectorAll('.form-eliminar').forEach(form => {

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            Swal.fire({
                title: "¿Estás seguro?",
                text: "No podrás revertir esta acción",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Sí, eliminar",
                cancelButtonText: "Cancelar"
            }).then((result) => {

                if (result.isConfirmed) {
                    form.submit();
                }

            });

        });

    });
    </script>
</x-app-layout>
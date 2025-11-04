@extends('layouts.app')

@section('title', 'Lista de Proveedores')

@section('content')
    <div class="px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">
                <i class="fas fa-truck mr-2"></i>Proveedores
            </h1>
            <a href="{{ route('proveedores.create') }}"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-plus mr-2"></i>Nuevo Proveedor
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($proveedores as $proveedor)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        @if ($proveedor->imagen)
                            <img src="{{ asset('storage/' . $proveedor->imagen) }}" alt="{{ $proveedor->nombre }}"
                                class="h-full w-full object-cover">
                        @else
                            <i class="fas fa-building text-gray-400 text-6xl"></i>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $proveedor->nombre }}</h3>
                        <p class="text-gray-600 mb-2">
                            <i class="fas fa-phone mr-2"></i>{{ $proveedor->contacto }}
                        </p>
                        <p class="text-sm text-gray-500 mb-4">
                            <i class="fas fa-laptop mr-2"></i>{{ $proveedor->computadoras_count }} computadoras
                        </p>
                        <div class="flex justify-between">
                            <a href="{{ route('proveedores.show', $proveedor) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                            <a href="{{ route('proveedores.edit', $proveedor) }}"
                                class="text-yellow-600 hover:text-yellow-800">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800"
                                    onclick="return confirm('¿Estás seguro?')">
                                    <i class="fas fa-trash"></i> Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-gray-500">
                    No hay proveedores registrados
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $proveedores->links() }}
        </div>
    </div>
@endsection

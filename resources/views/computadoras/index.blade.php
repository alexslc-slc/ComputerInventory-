@extends('layouts.app')

@section('title', 'Lista de Computadoras')

@section('content')
<div class="px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            <i class="fas fa-desktop mr-2"></i>Computadoras
            @if(isset($query) && $query)
                <span class="text-lg font-normal text-gray-600"> - Resultados para "{{ $query }}"</span>
            @endif
        </h1>
        <a href="{{ route('computadoras.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg">
            <i class="fas fa-plus mr-2"></i>Nueva Computadora
        </a>
    </div>

    @if(isset($query) && $query)
    <div class="mb-4">
        <a href="{{ route('computadoras.index') }}" class="text-blue-600 hover:text-blue-800 inline-flex items-center">
            <i class="fas fa-arrow-left mr-2"></i>Volver a todas las computadoras
        </a>
    </div>
    @endif

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500">
            <caption class="p-5 text-lg font-semibold text-left rtl:text-right text-gray-900 bg-white">
                Lista de Computadoras
                <p class="mt-1 text-sm font-normal text-gray-500">
                    @if(isset($query) && $query)
                        Resultados de búsqueda para "{{ $query }}"
                    @else
                        Gestiona el inventario de computadoras y sus especificaciones técnicas.
                    @endif
                </p>
            </caption>
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Modelo
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Procesador
                    </th>
                    <th scope="col" class="px-6 py-3">
                        RAM
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Precio
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Proveedor
                    </th>
                    <th scope="col" class="px-6 py-3">
                        <span class="sr-only">Acciones</span>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($computadoras as $computadora)
                <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $computadora->modelo }}
                    </th>
                    <td class="px-6 py-4">
                        {{ $computadora->procesador }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $computadora->ram }}
                    </td>
                    <td class="px-6 py-4 font-semibold text-green-600">
                        ${{ number_format($computadora->precio, 2) }}
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded">
                            {{ $computadora->proveedor->nombre }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end space-x-2">
                            <a href="{{ route('computadoras.show', $computadora) }}" class="font-medium text-blue-600 hover:text-blue-800" title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('computadoras.edit', $computadora) }}" class="font-medium text-yellow-600 hover:text-yellow-800" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('computadoras.destroy', $computadora) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:text-red-800" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar esta computadora?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr class="bg-white border-b border-gray-200">
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        @if(isset($query) && $query)
                            <div class="flex flex-col items-center justify-center py-8">
                                <i class="fas fa-search text-gray-400 text-4xl mb-4"></i>
                                <p class="text-lg font-medium text-gray-600">No se encontraron computadoras</p>
                                <p class="text-gray-500">No hay resultados para "{{ $query }}"</p>
                            </div>
                        @else
                            <div class="flex flex-col items-center justify-center py-8">
                                <i class="fas fa-laptop text-gray-400 text-4xl mb-4"></i>
                                <p class="text-lg font-medium text-gray-600">No hay computadoras registradas</p>
                                <p class="text-gray-500">Comienza agregando una nueva computadora</p>
                            </div>
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($computadoras->hasPages())
    <div class="mt-6 bg-white p-4 rounded-lg shadow-md">
        {{ $computadoras->links() }}
    </div>
    @endif
</div>

<style>
    /* Estilos personalizados para la paginación */
    .bg-white .pagination {
        display: flex;
        justify-content: center;
        list-style: none;
        padding: 0;
    }
    
    .bg-white .pagination li {
        margin: 0 2px;
    }
    
    .bg-white .pagination li a,
    .bg-white .pagination li span {
        display: inline-block;
        padding: 8px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        color: #374151;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .bg-white .pagination li a:hover {
        background-color: #f3f4f6;
        border-color: #d1d5db;
    }
    
    .bg-white .pagination li.active span {
        background-color: #3b82f6;
        border-color: #3b82f6;
        color: white;
    }
    
    .bg-white .pagination li.disabled span {
        color: #9ca3af;
        background-color: #f9fafb;
        border-color: #e5e7eb;
    }
</style>
@endsection
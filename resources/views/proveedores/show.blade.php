@extends('layouts.app')

@section('title', 'Detalle de Proveedor')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="md:flex">
            <div class="md:w-1/3 bg-gray-200 flex items-center justify-center p-8">
                @if($proveedor->imagen)
                    <img src="{{ asset('storage/' . $proveedor->imagen) }}" alt="{{ $proveedor->nombre }}" class="rounded-lg shadow-lg w-full">
                @else
                    <i class="fas fa-building text-gray-400 text-9xl"></i>
                @endif
            </div>
            <div class="md:w-2/3 p-8">
                <div class="flex justify-between items-start mb-4">
                    <h1 class="text-3xl font-bold text-gray-800">{{ $proveedor->nombre }}</h1>
                    <a href="{{ route('proveedores.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-arrow-left mr-2"></i>Volver
                    </a>
                </div>
                
                <div class="mb-6">
                    <p class="text-gray-600 mb-2">
                        <i class="fas fa-phone mr-2"></i><strong>Contacto:</strong> {{ $proveedor->contacto }}
                    </p>
                    <p class="text-gray-600">
                        <i class="fas fa-calendar mr-2"></i><strong>Registrado:</strong> 
                        {{ $proveedor->created_at ? $proveedor->created_at->format('d/m/Y') : 'Fecha no disponible' }}
                    </p>
                </div>

                <div class="flex space-x-4 mb-6">
                    <a href="{{ route('proveedores.edit', $proveedor) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        <i class="fas fa-edit mr-2"></i>Editar
                    </a>
                    <form action="{{ route('proveedores.destroy', $proveedor) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('¿Estás seguro?')">
                            <i class="fas fa-trash mr-2"></i>Eliminar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabla de computadoras del proveedor - Mismo diseño que computadoras index -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-laptop mr-2"></i>Computadoras de este Proveedor
        </h2>
        
        @if($proveedor->computadoras->count() > 0)
            <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                <table class="w-full text-sm text-left rtl:text-right text-gray-500">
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
                                <span class="sr-only">Acciones</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($proveedor->computadoras as $computadora)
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
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-laptop text-gray-400 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-600 mb-2">No hay computadoras</h3>
                <p class="text-gray-500">Este proveedor no tiene computadoras registradas aún.</p>
                <a href="{{ route('computadoras.create') }}" class="inline-flex items-center px-4 py-2 mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg">
                    <i class="fas fa-plus mr-2"></i>Agregar Computadora
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
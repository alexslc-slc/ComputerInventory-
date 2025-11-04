@extends('layouts.app')

@section('title', 'Detalle de Computadora')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 p-6 text-white">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold">
                        <i class="fas fa-laptop mr-3"></i>{{ $computadora->modelo }}
                    </h1>
                    <p class="text-blue-100 mt-2">Detalles completos de la computadora</p>
                </div>
                <a href="{{ route('computadoras.index') }}" class="bg-white text-blue-600 hover:bg-blue-50 font-medium rounded-lg text-sm px-4 py-2 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Volver
                </a>
            </div>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-microchip text-blue-600 mr-2"></i>Especificaciones Técnicas
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Procesador</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $computadora->procesador }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Memoria RAM</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $computadora->ram }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Precio</p>
                            <p class="text-2xl font-bold text-green-600">${{ number_format($computadora->precio, 2) }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <i class="fas fa-truck text-blue-600 mr-2"></i>Información del Proveedor
                    </h3>
                    <div class="space-y-4">
                        <div>
                            <p class="text-sm font-medium text-gray-500">Proveedor</p>
                            <a href="{{ route('proveedores.show', $computadora->proveedor) }}" class="text-lg font-semibold text-blue-600 hover:text-blue-800 hover:underline inline-flex items-center">
                                {{ $computadora->proveedor->nombre }}
                                <i class="fas fa-external-link-alt ml-2 text-sm"></i>
                            </a>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Contacto</p>
                            <p class="text-lg font-semibold text-gray-800">{{ $computadora->proveedor->contacto }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">ID de Registro</p>
                            <p class="text-lg font-semibold text-gray-800">#{{ $computadora->id }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 rounded-lg p-6 border border-blue-200 mb-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-3 flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>Información Adicional
                </h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    <div class="bg-white rounded-lg p-4 border border-blue-100">
                        <p class="text-sm text-blue-600 font-medium">Fecha Registro</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $computadora->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-blue-100">
                        <p class="text-sm text-blue-600 font-medium">Última Actualización</p>
                        <p class="text-lg font-semibold text-gray-800">{{ $computadora->updated_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-blue-100">
                        <p class="text-sm text-blue-600 font-medium">Estado</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-1"></i>Activo
                        </span>
                    </div>
                    <div class="bg-white rounded-lg p-4 border border-blue-100">
                        <p class="text-sm text-blue-600 font-medium">Disponibilidad</p>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-store mr-1"></i>En Stock
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex justify-center space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('computadoras.edit', $computadora) }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 focus:ring-4 focus:outline-none focus:ring-yellow-300 transition duration-200">
                    <i class="fas fa-edit mr-2"></i>Editar Computadora
                </a>
                <form action="{{ route('computadoras.destroy', $computadora) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-center text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:outline-none focus:ring-red-300 transition duration-200" onclick="return confirm('¿Estás seguro de eliminar esta computadora?')">
                        <i class="fas fa-trash mr-2"></i>Eliminar Computadora
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
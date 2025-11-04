@extends('layouts.app')

@section('title', 'Editar Computadora')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-edit mr-2"></i>Editar Computadora
    </h1>

    <form action="{{ route('computadoras.update', $computadora) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div>
                <label for="modelo" class="block mb-2 text-sm font-medium text-gray-900">Modelo</label>
                <input type="text" id="modelo" name="modelo" value="{{ old('modelo', $computadora->modelo) }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('modelo') border-red-500 @enderror" 
                    placeholder="Ej: Dell Inspiron 15" required>
                @error('modelo')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="procesador" class="block mb-2 text-sm font-medium text-gray-900">Procesador</label>
                <input type="text" id="procesador" name="procesador" value="{{ old('procesador', $computadora->procesador) }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('procesador') border-red-500 @enderror" 
                    placeholder="Ej: Intel Core i5-1135G7" required>
                @error('procesador')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="ram" class="block mb-2 text-sm font-medium text-gray-900">RAM</label>
                <input type="text" id="ram" name="ram" value="{{ old('ram', $computadora->ram) }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('ram') border-red-500 @enderror" 
                    placeholder="Ej: 16GB DDR4" required>
                @error('ram')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="precio" class="block mb-2 text-sm font-medium text-gray-900">Precio ($)</label>
                <input type="number" step="0.01" id="precio" name="precio" value="{{ old('precio', $computadora->precio) }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('precio') border-red-500 @enderror" 
                    placeholder="Ej: 1899.99" required>
                @error('precio')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label for="proveedor_id" class="block mb-2 text-sm font-medium text-gray-900">Proveedor</label>
            <select id="proveedor_id" name="proveedor_id" 
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('proveedor_id') border-red-500 @enderror" required>
                @foreach($proveedores as $proveedor)
                    <option value="{{ $proveedor->id }}" {{ old('proveedor_id', $computadora->proveedor_id) == $proveedor->id ? 'selected' : '' }}>
                        {{ $proveedor->nombre }}
                    </option>
                @endforeach
            </select>
            @error('proveedor_id')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('computadoras.index') }}" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                <i class="fas fa-times mr-2"></i>Cancelar
            </a>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                <i class="fas fa-save mr-2"></i>Actualizar Computadora
            </button>
        </div>
    </form>
</div>
@endsection
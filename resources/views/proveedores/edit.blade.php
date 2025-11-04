@extends('layouts.app')

@section('title', 'Editar Proveedor')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">
        <i class="fas fa-edit mr-2"></i>Editar Proveedor
    </h1>

    <form action="{{ route('proveedores.update', $proveedor) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div>
                <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900">Nombre</label>
                <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $proveedor->nombre) }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('nombre') border-red-500 @enderror" 
                    placeholder="Ej: Tech Solutions SAC" required>
                @error('nombre')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label for="contacto" class="block mb-2 text-sm font-medium text-gray-900">Contacto</label>
                <input type="text" id="contacto" name="contacto" value="{{ old('contacto', $proveedor->contacto) }}" 
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 @error('contacto') border-red-500 @enderror" 
                    placeholder="Ej: +51 987654321 o email@empresa.com" required>
                @error('contacto')
                    <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mb-6">
            <label class="block mb-2 text-sm font-medium text-gray-900">Logo Actual</label>
            @if($proveedor->imagen)
                <div class="text-center mb-4">
                    <img src="{{ asset('storage/' . $proveedor->imagen) }}" alt="{{ $proveedor->nombre }}" class="max-w-xs rounded-lg shadow-md mx-auto">
                    <p class="text-sm text-gray-500 mt-2">Imagen actual</p>
                </div>
            @else
                <p class="text-gray-500 mb-4 text-center">Sin imagen</p>
            @endif
            
            <label class="block mb-2 text-sm font-medium text-gray-900">Cambiar Logo</label>
            <div class="flex items-center justify-center w-full">
                <label for="imagen" class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                    <div class="flex flex-col items-center justify-center pt-5 pb-6" id="upload-area">
                        <svg class="w-8 h-8 mb-4 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 16">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2"/>
                        </svg>
                        <p class="mb-2 text-sm text-gray-500"><span class="font-semibold">Click para subir</span> o arrastra y suelta</p>
                        <p class="text-xs text-gray-500">PNG, JPG o GIF (MAX. 2MB)</p>
                    </div>
                    <input id="imagen" name="imagen" type="file" class="hidden" accept="image/*" onchange="previewImage(event)"/>
                </label>
            </div>
            <div id="imagePreview" class="mt-4 hidden text-center">
                <img id="preview" class="max-w-xs rounded-lg shadow-md mx-auto" alt="Vista previa">
                <p class="text-sm text-gray-500 mt-2">Vista previa de la nueva imagen</p>
            </div>
            @error('imagen')
                <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end space-x-4">
            <a href="{{ route('proveedores.index') }}" class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-100 font-medium rounded-lg text-sm px-5 py-2.5">
                <i class="fas fa-times mr-2"></i>Cancelar
            </a>
            <button type="submit" class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5">
                <i class="fas fa-save mr-2"></i>Actualizar Proveedor
            </button>
        </div>
    </form>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    const previewDiv = document.getElementById('imagePreview');
    const uploadArea = document.getElementById('upload-area');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewDiv.classList.remove('hidden');
            uploadArea.classList.add('hidden');
        }
        reader.readAsDataURL(file);
    } else {
        previewDiv.classList.add('hidden');
        uploadArea.classList.remove('hidden');
    }
}
</script>
@endsection
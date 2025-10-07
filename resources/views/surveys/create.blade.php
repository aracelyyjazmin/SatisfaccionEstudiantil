@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="mb-4 sm:mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Crear Nueva Encuesta</h1>
            <p class="text-gray-600 mt-1 text-sm sm:text-base">Completa el formulario para crear una nueva encuesta para tus estudiantes.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="ml-3">
                        <p class="font-medium">Por favor corrige los siguientes errores:</p>
                        <ul class="mt-1 list-disc list-inside text-sm">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('surveys.store') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 gap-4 sm:gap-6">
                <!-- Título de la encuesta -->
                <div class="col-span-1">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Título de la Encuesta <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" 
                        class="form-input w-full" 
                        placeholder="Ej: Evaluación de Satisfacción del Curso" required>
                    <p class="mt-1 text-xs text-gray-500">Un título claro y descriptivo para tu encuesta.</p>
                </div>

                <!-- Descripción -->
                <div class="col-span-1">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea name="description" id="description" rows="3" 
                        class="form-input w-full" 
                        placeholder="Describe brevemente el propósito de esta encuesta...">{{ old('description') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Una breve descripción que ayude a los estudiantes a entender el propósito de la encuesta.</p>
                </div>


                
                <!-- Nota sobre el profesor que realiza la encuesta -->
                <div class="col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Profesor que realiza la encuesta</label>
                    <div class="bg-gray-100 p-2 sm:p-3 rounded-md">
                        <p class="text-xs sm:text-sm text-gray-700"><i class="fas fa-info-circle text-blue-500 mr-1"></i> El sistema asignará automáticamente tu usuario como el profesor que realiza esta encuesta.</p>
                    </div>
                </div>

                <!-- Nota sobre Código de Acceso -->
                <div class="col-span-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Código de Acceso</label>
                    <div class="bg-gray-100 p-2 sm:p-3 rounded-md">
                        <p class="text-xs sm:text-sm text-gray-700"><i class="fas fa-info-circle text-blue-500 mr-1"></i> Se generará automáticamente un código único de 15 caracteres cuando crees la encuesta.</p>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Este código será proporcionado a los estudiantes para acceder a la encuesta.</p>
                </div>

                <!-- Disponibilidad -->
                <div class="col-span-1 sm:col-span-1/2">
                    <label for="available_from" class="block text-sm font-medium text-gray-700 mb-1">Disponible Desde</label>
                    <input type="date" name="available_from" id="available_from" value="{{ old('available_from') }}" 
                        class="form-input w-full">
                    <p class="mt-1 text-xs text-gray-500">Fecha desde la que estará disponible la encuesta.</p>
                </div>

                <div class="col-span-1 sm:col-span-1/2">
                    <label for="available_until" class="block text-sm font-medium text-gray-700 mb-1">Disponible Hasta</label>
                    <input type="date" name="available_until" id="available_until" value="{{ old('available_until') }}" 
                        class="form-input w-full">
                    <p class="mt-1 text-xs text-gray-500">Fecha hasta la que estará disponible la encuesta.</p>
                </div>
            </div>

            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <a href="{{ route('surveys.mysurveys') }}" class="text-gray-600 hover:text-gray-800 text-sm sm:text-base w-full sm:w-auto text-center sm:text-left mb-2 sm:mb-0">
                    <i class="fas fa-arrow-left mr-1"></i> Volver a Mis Encuestas
                </a>
                <button type="submit" class="btn-primary w-full sm:w-auto">
                    Crear Encuesta <i class="fas fa-arrow-right ml-1"></i>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<!-- No se requieren scripts adicionales -->
@endsection
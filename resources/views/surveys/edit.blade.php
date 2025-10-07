@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="mb-4 sm:mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Editar Encuesta</h1>
                <p class="text-gray-600 mt-1 text-sm sm:text-base">Actualiza la información de tu encuesta.</p>
            </div>
            <a href="{{ route('surveys.questions.create', $survey->id) }}" class="btn-primary flex items-center w-full sm:w-auto justify-center sm:justify-start">
                <i class="fas fa-plus mr-2"></i> Agregar Pregunta
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="ml-3">
                        <p>{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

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

        <form action="{{ route('surveys.update', $survey->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 gap-4 sm:gap-6">
                <!-- Título de la encuesta -->
                <div class="col-span-1">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Título de la Encuesta <span class="text-red-500">*</span></label>
                    <input type="text" name="title" id="title" value="{{ old('title', $survey->title) }}" 
                        class="form-input w-full" 
                        placeholder="Ej: Evaluación de Satisfacción del Curso" required>
                </div>

                <!-- Descripción -->
                <div class="col-span-1">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descripción</label>
                    <textarea name="description" id="description" rows="3" 
                        class="form-input w-full" 
                        placeholder="Describe brevemente el propósito de esta encuesta...">{{ old('description', $survey->description) }}</textarea>
                </div>



                <!-- Código de Acceso (Solo lectura) -->
                <div class="col-span-1">
                    <label for="access_code" class="block text-sm font-medium text-gray-700 mb-1">Código de Acceso</label>
                    <div class="flex items-center">
                        <input type="text" id="access_code" value="{{ $survey->access_code }}" 
                            class="form-input bg-gray-100 w-full" readonly>
                        <input type="hidden" name="access_code" value="{{ $survey->access_code }}">
                        <button type="button" class="ml-2 p-2 bg-gray-200 text-gray-700 rounded-md flex-shrink-0" onclick="copyAccessCode()" title="Copiar código">
                            <i class="fas fa-copy"></i>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Este código único es generado automáticamente y no puede ser modificado.</p>
                </div>

                <!-- Disponibilidad -->
                <div class="col-span-1 sm:col-span-1/2">
                    <label for="available_from" class="block text-sm font-medium text-gray-700 mb-1">Disponible Desde</label>
                    <input type="date" name="available_from" id="available_from" 
                        value="{{ old('available_from', $survey->available_from ? date('Y-m-d', strtotime($survey->available_from)) : '') }}" 
                        class="form-input w-full">
                </div>

                <div class="col-span-1 sm:col-span-1/2">
                    <label for="available_until" class="block text-sm font-medium text-gray-700 mb-1">Disponible Hasta</label>
                    <input type="date" name="available_until" id="available_until" 
                        value="{{ old('available_until', $survey->available_until ? date('Y-m-d', strtotime($survey->available_until)) : '') }}" 
                        class="form-input w-full">
                </div>

                <!-- Estado Activo -->
                <div class="col-span-1">
                    <div class="flex items-center">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                            {{ old('is_active', $survey->is_active) ? 'checked' : '' }}>
                        <label for="is_active" class="ml-2 block text-sm text-gray-700">Encuesta Activa</label>
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Desactiva esta opción para suspender temporalmente la encuesta sin eliminarla.</p>
                </div>
            </div>

            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <a href="{{ route('surveys.mysurveys') }}" class="text-gray-600 hover:text-gray-800 text-sm sm:text-base w-full sm:w-auto text-center sm:text-left mb-2 sm:mb-0">
                    <i class="fas fa-arrow-left mr-1"></i> Volver a Mis Encuestas
                </a>
                <button type="submit" class="btn-primary w-full sm:w-auto">
                    Guardar Cambios <i class="fas fa-save ml-1"></i>
                </button>
            </div>
        </form>

        <!-- Sección de Preguntas -->
        <div class="mt-8 sm:mt-12">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg sm:text-xl font-bold text-gray-800">Preguntas de la Encuesta</h2>
                <div class="text-sm text-gray-600">
                    {{ $totalQuestions }}/32 preguntas
                </div>
            </div>
            
            <!-- Progreso general -->
            <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-medium text-blue-800">Progreso General</h3>
                    <span class="text-xs text-blue-600">{{ round(($totalQuestions / 32) * 100, 1) }}%</span>
                </div>
                <div class="w-full bg-blue-200 rounded-full h-2 mb-3">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($totalQuestions / 32) * 100 }}%"></div>
                </div>
                @if($remainingQuestions > 0)
                    <p class="text-xs text-blue-600">
                        <i class="fas fa-info-circle mr-1"></i>
                        Faltan {{ $remainingQuestions }} preguntas para completar la encuesta
                    </p>
                @else
                    <p class="text-xs text-green-600">
                        <i class="fas fa-check-circle mr-1"></i>
                        ¡Encuesta completa! Tienes las 32 preguntas requeridas
                    </p>
                @endif
            </div>
            
            @if($survey->questions->isEmpty())
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 sm:p-6 text-center">
                    <div class="text-yellow-500 text-3xl sm:text-4xl mb-2 sm:mb-3">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-semibold text-gray-800 mb-2">No hay preguntas en esta encuesta</h3>
                    <p class="text-sm sm:text-base text-gray-600 mb-4">Agrega preguntas para que los estudiantes puedan responder a tu encuesta.</p>
                    <a href="{{ route('surveys.questions.create', $survey->id) }}" class="btn-primary inline-flex items-center w-full sm:w-auto justify-center">
                        <i class="fas fa-plus mr-2"></i> Agregar Primera Pregunta
                    </a>
                </div>
            @else
                <!-- Preguntas agrupadas por dimensión -->
                @php
                    $dimensionNames = [
                        'orgullo_institucional' => 'Orgullo Institucional',
                        'calidad_general' => 'Calidad General',
                        'desarrollo_habilidades' => 'Desarrollo de Habilidades',
                        'cumplimiento_metas' => 'Cumplimiento de Metas',
                        'sin_dimension' => 'Sin Dimensión'
                    ];
                    $dimensionColors = [
                        'orgullo_institucional' => 'bg-purple-100 border-purple-300 text-purple-800',
                        'calidad_general' => 'bg-blue-100 border-blue-300 text-blue-800',
                        'desarrollo_habilidades' => 'bg-green-100 border-green-300 text-green-800',
                        'cumplimiento_metas' => 'bg-orange-100 border-orange-300 text-orange-800',
                        'sin_dimension' => 'bg-gray-100 border-gray-300 text-gray-800'
                    ];
                @endphp
                
                @foreach($dimensionNames as $dimensionKey => $dimensionName)
                    @if(isset($questionsByDimension[$dimensionKey]) && count($questionsByDimension[$dimensionKey]) > 0)
                        <div class="mb-6 border border-gray-200 rounded-lg overflow-hidden">
                            <!-- Header de la dimensión -->
                            <div class="{{ $dimensionColors[$dimensionKey] }} px-4 py-3 border-b">
                                <div class="flex justify-between items-center">
                                    <h3 class="font-semibold text-sm">
                                        <i class="fas fa-folder mr-2"></i>
                                        {{ $dimensionName }}
                                    </h3>
                                    <div class="flex items-center space-x-2">
                                        @php
                                            $count = count($questionsByDimension[$dimensionKey]);
                                            $isComplete = $count >= 8;
                                        @endphp
                                        <span class="text-xs font-medium">
                                            {{ $count }}/8 preguntas
                                        </span>
                                        @if($isComplete)
                                            <i class="fas fa-check-circle text-green-600"></i>
                                        @endif
                                    </div>
                                </div>
                                @if($dimensionKey !== 'sin_dimension')
                                    <div class="mt-2">
                                        <div class="w-full bg-white bg-opacity-50 rounded-full h-1.5">
                                            <div class="bg-current h-1.5 rounded-full" style="width: {{ min(($count / 8) * 100, 100) }}%"></div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            
                            <!-- Lista de preguntas -->
                            <div class="bg-white">
                                <ul class="divide-y divide-gray-200">
                                    @foreach($questionsByDimension[$dimensionKey] as $index => $question)
                                        <li class="p-4">
                                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                                                <div class="flex-1 w-full">
                                                    <div class="flex items-start sm:items-center">
                                                        <span class="bg-blue-500 text-white rounded-full h-6 w-6 sm:h-7 sm:w-7 flex items-center justify-center text-xs sm:text-sm font-bold mr-3 flex-shrink-0 mt-1 sm:mt-0">{{ $index + 1 }}</span>
                                                        <h4 class="text-base sm:text-lg font-medium text-gray-900 break-words">{{ $question->question_text }}</h4>
                                                    </div>
                                                    <div class="mt-2 ml-7 sm:ml-9 flex flex-wrap gap-2 sm:gap-4 text-xs sm:text-sm">
                                                        <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-medium {{ $question->question_type == 'likert' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                                            @if($question->question_type == 'likert')
                                                                <i class="fas fa-star-half-alt mr-1"></i> Escala Likert
                                                            @else
                                                                <i class="fas fa-align-left mr-1"></i> Texto Abierto
                                                            @endif
                                                        </span>
                                                        
                                                        @if($question->required)
                                                            <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                                <i class="fas fa-asterisk mr-1 text-xs"></i> Obligatoria
                                                            </span>
                                                        @else
                                                            <span class="inline-flex items-center px-2 sm:px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                                <i class="far fa-circle mr-1 text-xs"></i> Opcional
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="flex space-x-3 mt-3 sm:mt-0 w-full sm:w-auto justify-end">
                                                    <a href="{{ route('surveys.questions.edit', [$survey->id, $question->id]) }}" class="text-indigo-600 hover:text-indigo-900 p-1" title="Editar pregunta">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('surveys.questions.destroy', [$survey->id, $question->id]) }}" method="POST" class="inline" onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta pregunta?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900 p-1" title="Eliminar pregunta">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function copyAccessCode() {
        const accessCodeInput = document.getElementById('access_code');
        accessCodeInput.select();
        document.execCommand('copy');
        
        // Mostrar mensaje de confirmación
        const button = event.currentTarget;
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-check"></i>';
        button.classList.remove('bg-gray-200', 'text-gray-700');
        button.classList.add('bg-green-500', 'text-white');
        
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('bg-green-500', 'text-white');
            button.classList.add('bg-gray-200', 'text-gray-700');
        }, 1500);
    }
</script>
@endsection
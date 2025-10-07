@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="mb-4 sm:mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Agregar Pregunta</h1>
            <p class="text-gray-600 mt-1 text-sm sm:text-base">Encuesta: <span class="font-medium">{{ $survey->title }}</span></p>
            
            <!-- Contador de preguntas -->
            <div class="mt-4 bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-medium text-blue-800">Progreso de la Encuesta</h3>
                    <span class="text-xs text-blue-600">{{ $totalQuestions }}/32 preguntas</span>
                </div>
                
                <div class="w-full bg-blue-200 rounded-full h-2 mb-3">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($totalQuestions / 32) * 100 }}%"></div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    @php
                        $dimensionColors = [
                            'orgullo_institucional' => ['bg' => 'bg-purple-50', 'border' => 'border-purple-300', 'text' => 'text-purple-800', 'progress' => 'bg-purple-500'],
                            'calidad_general' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-300', 'text' => 'text-blue-800', 'progress' => 'bg-blue-500'],
                            'desarrollo_habilidades' => ['bg' => 'bg-green-50', 'border' => 'border-green-300', 'text' => 'text-green-800', 'progress' => 'bg-green-500'],
                            'cumplimiento_metas' => ['bg' => 'bg-orange-50', 'border' => 'border-orange-300', 'text' => 'text-orange-800', 'progress' => 'bg-orange-500']
                        ];
                    @endphp
                    @foreach($dimensionStats as $dimension => $stats)
                        @php
                            $name = $stats['name'];
                            $count = $stats['count'];
                            $isComplete = $stats['complete'];
                            $colors = $dimensionColors[$dimension] ?? ['bg' => 'bg-gray-50', 'border' => 'border-gray-300', 'text' => 'text-gray-800', 'progress' => 'bg-gray-500'];
                        @endphp
                        <div class="{{ $colors['bg'] }} rounded-lg p-3 border {{ $isComplete ? 'border-green-400' : $colors['border'] }}">
                            <div class="flex justify-between items-center mb-2">
                                <div class="font-medium {{ $isComplete ? 'text-green-800' : $colors['text'] }}">{{ $name }}</div>
                                <div class="flex items-center space-x-1">
                                    <span class="{{ $isComplete ? 'text-green-600' : $colors['text'] }} font-bold">{{ $count }}/8</span>
                                    @if($isComplete)
                                        <i class="fas fa-check-circle text-green-600"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="w-full bg-white bg-opacity-50 rounded-full h-1.5">
                                <div class="{{ $isComplete ? 'bg-green-500' : $colors['progress'] }} h-1.5 rounded-full transition-all duration-300" style="width: {{ min(($count / 8) * 100, 100) }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                @if($remainingQuestions > 0)
                    <p class="text-xs text-blue-600 mt-2">
                        <i class="fas fa-info-circle mr-1"></i>
                        Faltan {{ $remainingQuestions }} preguntas para completar la encuesta
                    </p>
                @else
                    <p class="text-xs text-green-600 mt-2">
                        <i class="fas fa-check-circle mr-1"></i>
                        ¡Encuesta completa! Tienes las 32 preguntas requeridas
                    </p>
                @endif
            </div>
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

        <form action="{{ route('surveys.questions.store', $survey->id) }}" method="POST">
            @csrf
            
            <div class="space-y-4 sm:space-y-6">
                <!-- Dimensión de la pregunta -->
                <div>
                    <label for="dimension" class="block text-sm font-medium text-gray-700 mb-2">Dimensión <span class="text-red-500">*</span></label>
                    <select name="dimension" id="dimension" class="form-input w-full" required>
                        <option value="">Selecciona una dimensión</option>
                        @php
                            $dimensions = [
                                'orgullo_institucional' => 'Orgullo Institucional',
                                'calidad_general' => 'Calidad General',
                                'desarrollo_habilidades' => 'Desarrollo de Habilidades', 
                                'cumplimiento_metas' => 'Cumplimiento de Metas'
                            ];
                        @endphp
                        @foreach($dimensions as $key => $name)
                            @php
                                $stats = $dimensionStats[$key] ?? ['count' => 0, 'complete' => false];
                                $count = $stats['count'];
                                $isComplete = $stats['complete'];
                            @endphp
                            <option value="{{ $key }}" 
                                {{ old('dimension') == $key ? 'selected' : '' }}
                                {{ $isComplete ? 'disabled' : '' }}>
                                {{ $name }} ({{ $count }}/8){{ $isComplete ? ' - Completa' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Selecciona la dimensión a la que pertenece esta pregunta. Las dimensiones completas (8/8) no están disponibles.</p>
                </div>

                <!-- Texto de la pregunta -->
                <div>
                    <label for="question_text" class="block text-sm font-medium text-gray-700 mb-1">Texto de la Pregunta <span class="text-red-500">*</span></label>
                    <textarea name="question_text" id="question_text" rows="3" 
                        class="form-input w-full" 
                        placeholder="Escribe aquí tu pregunta..." required>{{ old('question_text') }}</textarea>
                    <p class="mt-1 text-xs text-gray-500">Escribe la pregunta que deseas que los estudiantes respondan.</p>
                </div>

                <!-- Tipo de pregunta -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 sm:mb-3">Tipo de Pregunta <span class="text-red-500">*</span></label>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <div class="relative bg-white border rounded-lg p-3 sm:p-4 cursor-pointer hover:border-blue-500 transition-colors {{ old('question_type') == 'likert' || old('question_type') === null ? 'border-blue-500 ring-2 ring-blue-200' : 'border-gray-200' }}" id="likert-option">
                            <input type="radio" name="question_type" id="question_type_likert" value="likert" class="sr-only" {{ old('question_type') == 'likert' || old('question_type') === null ? 'checked' : '' }} required>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 text-blue-500">
                                    <i class="fas fa-star-half-alt text-xl sm:text-2xl"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <label for="question_type_likert" class="block text-sm font-medium text-gray-900">Escala Likert</label>
                                    <p class="text-xs text-gray-500 mt-1">Los estudiantes responderán en una escala del 1 al 6, donde 1 es "Totalmente en desacuerdo" y 6 es "Totalmente de acuerdo".</p>
                                    <div class="mt-2 sm:mt-3 flex space-x-1 justify-center sm:justify-start">
                                        @for($i = 1; $i <= 6; $i++)
                                            <div class="flex flex-col items-center">
                                                <span class="text-xs font-medium text-gray-700">{{ $i }}</span>
                                                <div class="h-{{ $i * 2 }} w-3 sm:w-4 bg-blue-{{ $i * 100 }} rounded-t-sm mt-1"></div>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="relative bg-white border rounded-lg p-3 sm:p-4 cursor-pointer hover:border-green-500 transition-colors {{ old('question_type') == 'text' ? 'border-green-500 ring-2 ring-green-200' : 'border-gray-200' }}" id="text-option">
                            <input type="radio" name="question_type" id="question_type_text" value="text" class="sr-only" {{ old('question_type') == 'text' ? 'checked' : '' }}>
                            <div class="flex items-start">
                                <div class="flex-shrink-0 text-green-500">
                                    <i class="fas fa-align-left text-xl sm:text-2xl"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <label for="question_type_text" class="block text-sm font-medium text-gray-900">Texto Abierto</label>
                                    <p class="text-xs text-gray-500 mt-1">Los estudiantes podrán escribir una respuesta abierta en formato de texto.</p>
                                    <div class="mt-2 sm:mt-3 border border-gray-200 rounded p-2 bg-gray-50 mx-auto sm:mx-0" style="max-width: 150px">
                                        <div class="h-2 w-3/4 bg-gray-300 rounded mb-1"></div>
                                        <div class="h-2 w-1/2 bg-gray-300 rounded"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pregunta requerida -->
                <div>
                    <div class="flex items-center">
                        <input type="hidden" name="required" value="0">
                        <input type="checkbox" name="required" id="required" value="1"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                            {{ old('required') ? 'checked' : '' }}>
                        <label for="required" class="ml-2 block text-sm text-gray-700">Pregunta Obligatoria</label>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 ml-6">Marca esta opción si quieres que los estudiantes deban responder esta pregunta.</p>
                </div>
            </div>

            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <a href="{{ route('surveys.edit', $survey->id) }}" class="text-gray-600 hover:text-gray-800 text-sm sm:text-base w-full sm:w-auto text-center sm:text-left">
                    <i class="fas fa-arrow-left mr-1"></i> Volver a la Encuesta
                </a>
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-2 w-full sm:w-auto">
                    <button type="submit" name="add_another" value="1" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 w-full sm:w-auto order-2 sm:order-1">
                        Guardar y Agregar Otra
                    </button>
                    <button type="submit" class="btn-primary w-full sm:w-auto order-1 sm:order-2">
                        Guardar Pregunta
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar elementos
        const likertOption = document.getElementById('likert-option');
        const textOption = document.getElementById('text-option');
        const likertRadio = document.getElementById('question_type_likert');
        const textRadio = document.getElementById('question_type_text');
        
        // Verificar que todos los elementos existen
        if (!likertOption) console.error('Error: No se encontró el elemento likert-option');
        if (!textOption) console.error('Error: No se encontró el elemento text-option');
        if (!likertRadio) console.error('Error: No se encontró el elemento question_type_likert');
        if (!textRadio) console.error('Error: No se encontró el elemento question_type_text');
        
        // Función para actualizar la UI según la selección
        function updateSelectionUI() {
            if (textRadio.checked) {
                textOption.classList.add('border-green-500', 'ring-2', 'ring-green-200');
                textOption.classList.remove('border-gray-200');
                likertOption.classList.remove('border-blue-500', 'ring-2', 'ring-blue-200');
                likertOption.classList.add('border-gray-200');
            } else {
                likertOption.classList.add('border-blue-500', 'ring-2', 'ring-blue-200');
                likertOption.classList.remove('border-gray-200');
                textOption.classList.remove('border-green-500', 'ring-2', 'ring-green-200');
                textOption.classList.add('border-gray-200');
            }
        }
        
        // Inicializar UI basado en la selección actual
        updateSelectionUI();
        
        // Función para seleccionar la opción Likert
        function selectLikert() {
            likertRadio.checked = true;
            textRadio.checked = false; // Asegurarse de que el otro esté desmarcado
            updateSelectionUI();
        }
        
        // Función para seleccionar la opción Texto
        function selectText() {
            textRadio.checked = true;
            likertRadio.checked = false; // Asegurarse de que el otro esté desmarcado
            updateSelectionUI();
        }
        
        // Asignar eventos a los contenedores
        likertOption.addEventListener('click', function(e) {
            selectLikert();
            // Prevenir comportamiento por defecto
            e.preventDefault();
            return false;
        });
        
        textOption.addEventListener('click', function(e) {
            selectText();
            // Prevenir comportamiento por defecto
            e.preventDefault();
            return false;
        });
        
        // Asignar eventos a los radio buttons
        likertRadio.addEventListener('change', updateSelectionUI);
        textRadio.addEventListener('change', updateSelectionUI);
        
        // Asignar eventos a las etiquetas
        document.querySelector('label[for="question_type_likert"]').addEventListener('click', function(e) {
            selectLikert();
            e.stopPropagation();
        });
        
        document.querySelector('label[for="question_type_text"]').addEventListener('click', function(e) {
            selectText();
            e.stopPropagation();
        });
        
        // Asegurarse de que los iconos también funcionen
        likertOption.querySelector('.fas.fa-star-half-alt').addEventListener('click', function(e) {
            selectLikert();
            e.stopPropagation();
        });
        
        textOption.querySelector('.fas.fa-align-left').addEventListener('click', function(e) {
            selectText();
            e.stopPropagation();
        });
    });
</script>
@endsection
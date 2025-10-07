@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <div class="bg-white rounded-lg shadow-md p-4 sm:p-6">
        <div class="mb-4 sm:mb-6">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-800">Editar Pregunta</h1>
            <p class="text-gray-600 mt-1 text-sm sm:text-base">Encuesta: <span class="font-medium">{{ $survey->title }}</span></p>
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

        <form action="{{ route('surveys.questions.update', [$survey->id, $question->id]) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="space-y-4 sm:space-y-6">
                <!-- Texto de la pregunta -->
                <div>
                    <label for="question_text" class="block text-sm font-medium text-gray-700 mb-1">Texto de la Pregunta <span class="text-red-500">*</span></label>
                    <textarea name="question_text" id="question_text" rows="3" 
                        class="form-input w-full" 
                        placeholder="Escribe aquí tu pregunta..." required>{{ old('question_text', $question->question_text) }}</textarea>
                </div>

                <!-- Tipo de pregunta -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2 sm:mb-3">Tipo de Pregunta <span class="text-red-500">*</span></label>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <div class="relative bg-white border rounded-lg p-3 sm:p-4 cursor-pointer hover:border-blue-500 transition-colors {{ old('question_type', $question->question_type) == 'likert' ? 'border-blue-500 ring-2 ring-blue-200' : 'border-gray-200' }}" id="likert-option">
                            <input type="radio" name="question_type" id="question_type_likert" value="likert" class="sr-only" {{ old('question_type', $question->question_type) == 'likert' ? 'checked' : '' }} required>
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
                        
                        <div class="relative bg-white border rounded-lg p-3 sm:p-4 cursor-pointer hover:border-green-500 transition-colors {{ old('question_type', $question->question_type) == 'text' ? 'border-green-500 ring-2 ring-green-200' : 'border-gray-200' }}" id="text-option">
                            <input type="radio" name="question_type" id="question_type_text" value="text" class="sr-only" {{ old('question_type', $question->question_type) == 'text' ? 'checked' : '' }}>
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

                <!-- Dimensión de la pregunta -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Dimensión</label>
                    @php
                        $dimensionNames = [
                            'orgullo_institucional' => 'Orgullo Institucional',
                            'calidad_general' => 'Calidad General',
                            'desarrollo_habilidades' => 'Desarrollo de Habilidades',
                            'cumplimiento_metas' => 'Cumplimiento de Metas'
                        ];
                        $dimensionColors = [
                            'orgullo_institucional' => 'bg-purple-100 text-purple-800 border-purple-300',
                            'calidad_general' => 'bg-blue-100 text-blue-800 border-blue-300',
                            'desarrollo_habilidades' => 'bg-green-100 text-green-800 border-green-300',
                            'cumplimiento_metas' => 'bg-orange-100 text-orange-800 border-orange-300'
                        ];
                        $dimensionName = $dimensionNames[$question->dimension] ?? 'Sin Dimensión';
                        $dimensionColor = $dimensionColors[$question->dimension] ?? 'bg-gray-100 text-gray-800 border-gray-300';
                    @endphp
                    <div class="inline-flex items-center px-3 py-2 rounded-lg border {{ $dimensionColor }}">
                        <i class="fas fa-tag mr-2"></i>
                        <span class="font-medium">{{ $dimensionName }}</span>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Esta pregunta pertenece a la dimensión mostrada arriba. El orden se mantiene automáticamente.</p>
                    <input type="hidden" name="order" value="{{ $question->order }}">
                </div>

                <!-- Pregunta requerida -->
                <div>
                    <div class="flex items-center">
                        <input type="hidden" name="required" value="0">
                        <input type="checkbox" name="required" id="required" value="1"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded" 
                            {{ old('required', $question->required) ? 'checked' : '' }}>
                        <label for="required" class="ml-2 block text-sm text-gray-700">Pregunta Obligatoria</label>
                    </div>
                    <p class="mt-1 text-xs text-gray-500 ml-6">Marca esta opción si quieres que los estudiantes deban responder esta pregunta.</p>
                </div>
            </div>

            <div class="mt-6 sm:mt-8 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
                <a href="{{ route('surveys.edit', $survey->id) }}" class="text-gray-600 hover:text-gray-800 text-sm sm:text-base w-full sm:w-auto text-center sm:text-left">
                    <i class="fas fa-arrow-left mr-1"></i> Volver a la Encuesta
                </a>
                <div>
                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        Guardar Cambios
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
@extends('layouts.app')

@section('content')
<div class="pt-32 pb-16 bg-gradient-to-b from-gray-50 to-white">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado de la encuesta -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8 border border-gray-100 transition-all duration-300 hover:shadow-xl">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2 flex items-center">
                        <i class="fas fa-clipboard-list text-blue-600 mr-3"></i>
                        {{ $survey->title ?? 'Encuesta de Satisfacción Estudiantil' }}
                    </h1>
                    <p class="text-gray-600 flex items-center">
                        <i class="fas fa-university text-gray-500 mr-2"></i>
                        <span class="font-medium">Institución:</span> 
                        <span class="ml-2">{{ $survey->institution ?? 'Nombre de la Institución' }}</span>
                    </p>
                </div>
            </div>
            
            <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6 rounded-r-md" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-600 mt-1"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">Tus respuestas son completamente anónimas y ayudarán a mejorar la calidad educativa.</p>
                    </div>
                </div>
            </div>
            
            <p class="text-gray-700 mb-4 leading-relaxed">
                Por favor, responde las siguientes preguntas con honestidad basándote en tu experiencia como estudiante. 
                La encuesta está dividida en cuatro dimensiones principales: orgullo institucional, calidad de formación, 
                desarrollo de habilidades y cumplimiento de metas.
            </p>
        </div>
        
        <!-- Indicador de progreso por dimensiones (solo en modo paginado) -->
        @if(isset($currentDimension))
            <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <i class="fas fa-layer-group text-blue-600 mr-3"></i>
                        {{ $currentDimensionName }}
                    </h2>
                    <div class="text-sm text-gray-600">
                        Dimensión {{ $currentDimensionNumber }} de {{ $totalDimensions }}
                    </div>
                </div>
                
                <!-- Barra de progreso -->
                <div class="mb-4">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Progreso general</span>
                        <span>{{ round(($currentDimensionNumber / $totalDimensions) * 100) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ ($currentDimensionNumber / $totalDimensions) * 100 }}%"></div>
                    </div>
                </div>
                
                <!-- Indicador de preguntas -->
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-question-circle mr-2"></i>
                        <span>{{ $questions->count() }} preguntas en esta dimensión</span>
                    </div>
                    @php
                        $requiredCount = $questions->where('required', true)->count();
                        $optionalCount = $questions->where('required', false)->count();
                    @endphp
                    <div class="flex items-center space-x-4">
                        @if($requiredCount > 0)
                            <div class="flex items-center text-red-600">
                                <i class="fas fa-asterisk text-xs mr-1"></i>
                                <span>{{ $requiredCount }} obligatorias</span>
                            </div>
                        @endif
                        @if($optionalCount > 0)
                            <div class="flex items-center text-gray-500">
                                <i class="fas fa-info-circle text-xs mr-1"></i>
                                <span>{{ $optionalCount }} opcionales</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <!-- Formulario de la encuesta -->
        @if(isset($currentDimension))
            <form action="{{ route('surveys.submit.by.code', $accessCode) }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="access_code" value="{{ $accessCode }}">
                <input type="hidden" name="current_dimension" value="{{ $currentDimension }}">
        @elseif(isset($accessCode) && !empty($accessCode))
            <form action="{{ route('surveys.submit.by.code', $accessCode) }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="access_code" value="{{ $accessCode }}">
        @else
            <form action="{{ route('surveys.submit', $survey->id) }}" method="POST" class="space-y-8">
                @csrf
                <input type="hidden" name="access_code" value="{{ $survey->access_code }}">
        @endif
            
            @if(isset($questions) && $questions->count() > 0)
                @php
                    $currentQuestionNumber = 1;
                @endphp
                
                @foreach($questions as $question)
                    <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100 transition-all duration-300 hover:shadow-xl">
                        <div class="flex items-center mb-6">
                            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-3 rounded-full mr-4 shadow-md">
                                <i class="fas fa-question-circle text-xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800">Pregunta {{ $currentQuestionNumber }}</h2>
                        </div>
                        
                        <div class="space-y-6">
                            @if($question->isLikert())
                                <!-- Pregunta tipo Likert -->
                                <div class="border-b border-gray-200 pb-6">
                                    <label class="block text-lg font-medium text-gray-800 mb-3">
                                        {{ $currentQuestionNumber }}. {{ $question->question_text }}
                                        @if($question->required)
                                            <span class="inline-flex items-center ml-2 text-sm text-red-600 font-medium">
                                                <i class="fas fa-asterisk text-xs mr-1"></i> Obligatorio
                                            </span>
                                        @else
                                            <span class="inline-flex items-center ml-2 text-sm text-gray-500 font-medium">
                                                <i class="fas fa-info-circle text-xs mr-1"></i> Opcional
                                            </span>
                                        @endif
                                    </label>
                                    <div class="grid grid-cols-1 md:grid-cols-6 gap-2 md:gap-4 mt-6">
                                        <!-- Usamos JavaScript para manejar la selección de opciones -->
                                        <script>
                                        document.addEventListener('DOMContentLoaded', function() {
                                            // Seleccionar todos los inputs de tipo radio para esta pregunta
                                            const radioInputs = document.querySelectorAll('input[name="question_{{ $question->id }}"]');
                                            const optionContainers = document.querySelectorAll('.option-container');
                                            
                                            // Función para aplicar estilos al contenedor seleccionado
                                            function applySelectedStyles(input) {
                                                // Quitar clases de todos los contenedores
                                                radioInputs.forEach(radio => {
                                                    const container = radio.closest('.option-container');
                                                    if (container) {
                                                        container.classList.remove('ring-2', 'ring-offset-2', 'shadow-md', 
                                                            'ring-red-500', 'ring-orange-500', 'ring-gray-500', 
                                                            'ring-green-500', 'ring-emerald-500');
                                                    }
                                                });
                                                
                                                // Añadir clases al contenedor seleccionado
                                                const selectedContainer = input.closest('.option-container');
                                                if (selectedContainer) {
                                                    selectedContainer.classList.add('ring-2', 'ring-offset-2', 'shadow-md');
                                                    
                                                    // Añadir clase específica según el valor
                                                    if (input.value === '1') selectedContainer.classList.add('ring-red-500');
                                                    if (input.value === '2') selectedContainer.classList.add('ring-orange-500');
                                                    if (input.value === '3') selectedContainer.classList.add('ring-gray-500');
                                                    if (input.value === '4') selectedContainer.classList.add('ring-blue-500');
                                                    if (input.value === '5') selectedContainer.classList.add('ring-green-500');
                                                    if (input.value === '6') selectedContainer.classList.add('ring-emerald-500');
                                                }
                                            }
                                            
                                            // Verificar si hay alguna opción marcada inicialmente
                                            radioInputs.forEach(input => {
                                                if (input.checked) {
                                                    applySelectedStyles(input);
                                                }
                                                
                                                // Añadir evento change a cada input
                                                input.addEventListener('change', function() {
                                                    applySelectedStyles(this);
                                                });
                                            });
                                            
                                            // Añadir evento click a los contenedores
                                            optionContainers.forEach(container => {
                                                container.addEventListener('click', function() {
                                                    // Encontrar el input dentro de este contenedor
                                                    const input = this.querySelector('input[type="radio"]');
                                                    if (input) {
                                                        // Marcar el input como seleccionado
                                                        input.checked = true;
                                                        // Disparar el evento change para aplicar los estilos
                                                        input.dispatchEvent(new Event('change'));
                                                    }
                                                });
                                            });
                                        });
                                        </script>
                                        <div class="flex flex-col items-center bg-red-50 hover:bg-red-100 rounded-lg p-3 transition-all duration-200 cursor-pointer group option-container">
                                            <div class="relative">
                                                @php
                                                    $savedValue = isset($currentDimension) && session('survey_responses') ? session('survey_responses')['question_' . $question->id] ?? null : null;
                                                    $currentValue = old('question_' . $question->id) ?? $savedValue;
                                                @endphp
                                                <input type="radio" name="question_{{ $question->id }}" id="question_{{ $question->id }}_1" value="1" class="sr-only peer" {{ $question->required ? 'required' : '' }} {{ $currentValue == '1' ? 'checked' : '' }}>
                                                <label for="question_{{ $question->id }}_1" class="flex flex-col items-center cursor-pointer">
                                                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-red-300 group-hover:border-red-400 peer-checked:border-red-500 peer-checked:bg-red-500 peer-checked:text-white transition-all duration-200">
                                                        <i class="fas fa-times text-red-500 peer-checked:text-white"></i>
                                                    </div>
                                                    <span class="mt-2 text-sm font-medium text-gray-700 text-center group-hover:text-gray-900 peer-checked:text-red-700">Totalmente en desacuerdo</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-center bg-orange-50 hover:bg-orange-100 rounded-lg p-3 transition-colors duration-200 cursor-pointer group option-container">
                                            <div class="relative">
                                                <input type="radio" name="question_{{ $question->id }}" id="question_{{ $question->id }}_2" value="2" class="sr-only peer" {{ $currentValue == '2' ? 'checked' : '' }}>
                                                <label for="question_{{ $question->id }}_2" class="flex flex-col items-center cursor-pointer">
                                                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-orange-300 group-hover:border-orange-400 peer-checked:border-orange-500 peer-checked:bg-orange-500 peer-checked:text-white transition-all duration-200">
                                                        <i class="fas fa-thumbs-down text-orange-500 peer-checked:text-white"></i>
                                                    </div>
                                                    <span class="mt-2 text-sm font-medium text-gray-700 text-center group-hover:text-gray-900 peer-checked:text-orange-700">Muy en desacuerdo</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-center bg-gray-50 hover:bg-gray-100 rounded-lg p-3 transition-colors duration-200 cursor-pointer group option-container">
                                            <div class="relative">
                                                <input type="radio" name="question_{{ $question->id }}" id="question_{{ $question->id }}_3" value="3" class="sr-only peer" {{ $currentValue == '3' ? 'checked' : '' }}>
                                                <label for="question_{{ $question->id }}_3" class="flex flex-col items-center cursor-pointer">
                                                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-300 group-hover:border-gray-400 peer-checked:border-gray-500 peer-checked:bg-gray-500 peer-checked:text-white transition-all duration-200">
                                                        <i class="fas fa-minus text-gray-500 peer-checked:text-white"></i>
                                                    </div>
                                                    <span class="mt-2 text-sm font-medium text-gray-700 text-center group-hover:text-gray-900 peer-checked:text-gray-700">En desacuerdo</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-center bg-blue-50 hover:bg-blue-100 rounded-lg p-3 transition-colors duration-200 cursor-pointer group option-container">
                                            <div class="relative">
                                                <input type="radio" name="question_{{ $question->id }}" id="question_{{ $question->id }}_4" value="4" class="sr-only peer" {{ $currentValue == '4' ? 'checked' : '' }}>
                                                <label for="question_{{ $question->id }}_4" class="flex flex-col items-center cursor-pointer">
                                                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-blue-300 group-hover:border-blue-400 peer-checked:border-blue-500 peer-checked:bg-blue-500 peer-checked:text-white transition-all duration-200">
                                                        <i class="fas fa-smile text-blue-500 peer-checked:text-white"></i>
                                                    </div>
                                                    <span class="mt-2 text-sm font-medium text-gray-700 text-center group-hover:text-gray-900 peer-checked:text-blue-700">De acuerdo</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-center bg-green-50 hover:bg-green-100 rounded-lg p-3 transition-colors duration-200 cursor-pointer group option-container">
                                            <div class="relative">
                                                <input type="radio" name="question_{{ $question->id }}" id="question_{{ $question->id }}_5" value="5" class="sr-only peer" {{ $currentValue == '5' ? 'checked' : '' }}>
                                                <label for="question_{{ $question->id }}_5" class="flex flex-col items-center cursor-pointer">
                                                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-green-300 group-hover:border-green-400 peer-checked:border-green-500 peer-checked:bg-green-500 peer-checked:text-white transition-all duration-200">
                                                        <i class="fas fa-thumbs-up text-green-500 peer-checked:text-white"></i>
                                                    </div>
                                                    <span class="mt-2 text-sm font-medium text-gray-700 text-center group-hover:text-gray-900 peer-checked:text-green-700">Muy de acuerdo</span>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-center bg-emerald-50 hover:bg-emerald-100 rounded-lg p-3 transition-colors duration-200 cursor-pointer group option-container">
                                            <div class="relative">
                                                <input type="radio" name="question_{{ $question->id }}" id="question_{{ $question->id }}_6" value="6" class="sr-only peer" {{ $currentValue == '6' ? 'checked' : '' }}>
                                                <label for="question_{{ $question->id }}_6" class="flex flex-col items-center cursor-pointer">
                                                    <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-emerald-300 group-hover:border-emerald-400 peer-checked:border-emerald-500 peer-checked:bg-emerald-500 peer-checked:text-white transition-all duration-200">
                                                        <i class="fas fa-check-double text-emerald-500 peer-checked:text-white"></i>
                                                    </div>
                                                    <span class="mt-2 text-sm font-medium text-gray-700 text-center group-hover:text-gray-900 peer-checked:text-emerald-700">Totalmente de acuerdo</span>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @elseif($question->isText())
                                <!-- Pregunta de texto abierto -->
                                <div>
                                    <label for="question_{{ $question->id }}" class="block text-lg font-medium text-gray-800 mb-3">
                                        {{ $currentQuestionNumber }}. {{ $question->question_text }}
                                        @if($question->required)
                                            <span class="inline-flex items-center ml-2 text-sm text-red-600 font-medium">
                                                <i class="fas fa-asterisk text-xs mr-1"></i> Obligatorio
                                            </span>
                                        @else
                                            <span class="inline-flex items-center ml-2 text-sm text-gray-500 font-medium">
                                                <i class="fas fa-info-circle text-xs mr-1"></i> Opcional
                                            </span>
                                        @endif
                                    </label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <i class="fas fa-pencil-alt text-gray-400"></i>
                                        </div>
                                        @php
                                            $savedTextValue = isset($currentDimension) && session('survey_responses') ? session('survey_responses')['question_' . $question->id] ?? null : null;
                                            $currentTextValue = old('question_' . $question->id) ?? $savedTextValue;
                                        @endphp
                                        <textarea id="question_{{ $question->id }}" name="question_{{ $question->id }}" rows="4" class="block w-full pl-10 px-4 py-3 border border-gray-300 rounded-lg shadow-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200 ease-in-out resize-none" placeholder="Comparte tu opinión aquí..." {{ $question->required ? 'required' : '' }}>{{ $currentTextValue }}</textarea>
                                    </div>
                                    <p class="mt-2 text-xs text-gray-500 italic">Por favor, sé específico en tu respuesta para ayudarnos a mejorar.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    @php
                        $currentQuestionNumber++;
                    @endphp
                @endforeach
            @else
                <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100 transition-all duration-300 hover:shadow-xl">
                    <div class="flex items-center justify-center py-8">
                        <div class="text-center max-w-md">
                            <div class="bg-yellow-100 text-yellow-600 p-4 rounded-full mx-auto mb-6 w-20 h-20 flex items-center justify-center shadow-md">
                                <i class="fas fa-exclamation-triangle text-2xl"></i>
                            </div>
                            <h2 class="text-2xl font-bold text-gray-800 mb-4">No hay preguntas disponibles</h2>
                            <p class="text-gray-600 mb-6">Esta encuesta no tiene preguntas configuradas. Por favor, contacta al administrador para resolver este problema.</p>
                            <a href="{{ route('surveys.index') }}" class="inline-flex items-center px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow transition duration-300 ease-in-out">
                                <i class="fas fa-arrow-left mr-2"></i> Volver a encuestas
                            </a>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Botón de Envío -->
            <div class="flex justify-center">
                <button type="submit" id="submitButton" class="px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold rounded-lg shadow-lg transition duration-300 ease-in-out transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 relative overflow-hidden group">
                    <span class="absolute top-0 left-0 w-full h-full bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300"></span>
                    <div class="relative flex items-center">
                        @if(isset($currentDimension))
                            @if(!$isLastDimension)
                                <i class="fas fa-arrow-right mr-3 group-hover:animate-pulse"></i>
                                <span>Continuar</span>
                            @else
                                <i class="fas fa-paper-plane mr-3 group-hover:animate-pulse"></i>
                                <span>Finalizar</span>
                            @endif
                        @else
                            <i class="fas fa-paper-plane mr-3 group-hover:animate-pulse"></i>
                            <span>Enviar Encuesta</span>
                        @endif
                    </div>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitButton = document.getElementById('submitButton');
    
    if (form && submitButton) {
        form.addEventListener('submit', function(e) {
            // Solo validar en modo paginado
            @if(isset($currentDimension))
                const requiredQuestions = [];
                
                // Buscar todas las preguntas obligatorias
                @foreach($questions as $question)
                    @if($question->required)
                        requiredQuestions.push({{ $question->id }});
                    @endif
                @endforeach
                
                let allAnswered = true;
                let unansweredQuestions = [];
                
                // Verificar cada pregunta obligatoria
                requiredQuestions.forEach(questionId => {
                    const questionInputs = document.querySelectorAll(`input[name="question_${questionId}"], textarea[name="question_${questionId}"]`);
                    let answered = false;
                    
                    questionInputs.forEach(input => {
                        if (input.type === 'radio' && input.checked) {
                            answered = true;
                        } else if (input.type !== 'radio' && input.value.trim() !== '') {
                            answered = true;
                        }
                    });
                    
                    if (!answered) {
                        allAnswered = false;
                        unansweredQuestions.push(questionId);
                    }
                });
                
                if (!allAnswered) {
                    e.preventDefault();
                    
                    // Mostrar mensaje de error
                    let message = 'Por favor, responde todas las preguntas obligatorias antes de continuar.';
                    if (unansweredQuestions.length === 1) {
                        message = 'Por favor, responde la pregunta obligatoria antes de continuar.';
                    }
                    
                    // Crear o actualizar el mensaje de error
                    let errorDiv = document.getElementById('validation-error');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.id = 'validation-error';
                        errorDiv.className = 'bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mt-4';
                        submitButton.parentNode.parentNode.insertBefore(errorDiv, submitButton.parentNode);
                    }
                    
                    errorDiv.innerHTML = `
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            <span>${message}</span>
                        </div>
                    `;
                    
                    // Scroll al primer campo sin responder
                    if (unansweredQuestions.length > 0) {
                        const firstUnanswered = document.querySelector(`input[name="question_${unansweredQuestions[0]}"], textarea[name="question_${unansweredQuestions[0]}"]`);
                        if (firstUnanswered) {
                            firstUnanswered.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                    
                    return false;
                } else {
                    // Remover mensaje de error si existe
                    const errorDiv = document.getElementById('validation-error');
                    if (errorDiv) {
                        errorDiv.remove();
                    }
                }
            @endif
        });
    }
});
</script>

@endsection
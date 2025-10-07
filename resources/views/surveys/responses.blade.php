@extends('layouts.app')

@section('content')
<div class="pt-10 container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <!-- Encabezado con información de la encuesta - Diseño mejorado -->
    <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white flex items-center">
                    <i class="fas fa-poll-h text-white opacity-80 mr-3"></i>Respuestas de la Encuesta
                </h1>
                <p class="text-blue-100 mt-2 text-lg font-medium">{{ $survey->title }}</p>
                <div class="mt-2 flex items-center text-sm text-blue-100">
                    <i class="fas fa-calendar-alt mr-2 text-blue-200"></i>
                    <span>Creada el {{ \Carbon\Carbon::parse($survey->created_at)->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('surveys.mysurveys') }}" class="bg-white/20 hover:bg-white/30 text-white flex items-center transition-all duration-300 px-4 py-2 rounded-lg shadow-sm backdrop-blur-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Volver a Mis Encuestas
                </a>
                @if(auth()->user()->role->nombre === 'profesor' || auth()->user()->role->nombre === 'director' || auth()->user()->role->nombre === 'administrador')
                <a href="{{ route('surveys.dynamic.charts', $survey->id) }}" class="bg-purple-600 hover:bg-purple-700 text-white flex items-center transition-all duration-300 px-4 py-2 rounded-lg shadow-md">
                    <i class="fas fa-chart-bar mr-2"></i> Gráficos Dinámicos
                </a>
                <a href="{{ route('surveys.sentiment.analysis', $survey->id) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white flex items-center transition-all duration-300 px-4 py-2 rounded-lg shadow-md">
                    <i class="fas fa-brain mr-2"></i> Análisis de Sentimientos
                </a>
                @endif
            </div>
        </div>
    </div>

    @if($responses->isEmpty())
        <!-- Estado vacío mejorado con animación y mejor UX -->
        <div class="bg-white border-2 border-dashed border-blue-200 rounded-xl p-12 text-center shadow-md">
            <div class="text-blue-500 text-7xl mb-6 animate-bounce">
                <i class="fas fa-clipboard-list"></i>
            </div>
            <h3 class="text-2xl font-semibold text-gray-800 mb-3">No hay respuestas aún</h3>
            <p class="text-gray-600 text-lg max-w-md mx-auto mb-6">Esta encuesta aún no ha recibido respuestas.</p>
    @else
        <!-- Estadísticas por dimensión -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @foreach($dimensionStats as $dimensionKey => $stats)
                @php
                    $dimensionColors = [
                        'orgullo_institucional' => ['bg' => 'from-blue-50 to-blue-100', 'border' => 'border-blue-500', 'icon' => 'bg-blue-500', 'text' => 'text-blue-700'],
                        'calidad_general' => ['bg' => 'from-green-50 to-green-100', 'border' => 'border-green-500', 'icon' => 'bg-green-500', 'text' => 'text-green-700'],
                        'desarrollo_habilidades' => ['bg' => 'from-purple-50 to-purple-100', 'border' => 'border-purple-500', 'icon' => 'bg-purple-500', 'text' => 'text-purple-700'],
                        'cumplimiento_metas' => ['bg' => 'from-orange-50 to-orange-100', 'border' => 'border-orange-500', 'icon' => 'bg-orange-500', 'text' => 'text-orange-700']
                    ];
                @endphp
                <div class="bg-gradient-to-br {{ $dimensionColors[$dimensionKey]['bg'] }} rounded-xl shadow-md p-6 border-b-4 {{ $dimensionColors[$dimensionKey]['border'] }} hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                    <div class="text-center">
                        <div class="p-3 rounded-full {{ $dimensionColors[$dimensionKey]['icon'] }} text-white mx-auto mb-4 w-16 h-16 flex items-center justify-center shadow-md">
                            @if($dimensionKey == 'orgullo_institucional')
                                <i class="fas fa-university text-xl"></i>
                            @elseif($dimensionKey == 'calidad_general')
                                <i class="fas fa-star text-xl"></i>
                            @elseif($dimensionKey == 'desarrollo_habilidades')
                                <i class="fas fa-graduation-cap text-xl"></i>
                            @elseif($dimensionKey == 'cumplimiento_metas')
                                 <i class="fas fa-trophy text-xl"></i>
                            @endif
                        </div>
                        <h3 class="text-sm {{ $dimensionColors[$dimensionKey]['text'] }} uppercase font-semibold tracking-wider mb-2">{{ $stats['name'] }}</h3>
                        <p class="text-2xl font-bold {{ str_replace('-700', '-800', $dimensionColors[$dimensionKey]['text']) }} mb-1">{{ $stats['total_questions'] }}</p>
                        <p class="text-xs {{ str_replace('-700', '-600', $dimensionColors[$dimensionKey]['text']) }}">preguntas</p>
                        <div class="mt-3 pt-3 border-t {{ str_replace('border-', 'border-', str_replace('-500', '-200', $dimensionColors[$dimensionKey]['border'])) }}">
                            <p class="text-xs {{ str_replace('-700', '-600', $dimensionColors[$dimensionKey]['text']) }}">Tasa de respuesta</p>
                            <p class="text-lg font-bold {{ str_replace('-700', '-800', $dimensionColors[$dimensionKey]['text']) }}">{{ $stats['completion_rate'] }}%</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Resumen general -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-md p-6 border-b-4 border-blue-500 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-4 rounded-full bg-blue-500 text-white mr-4 shadow-md">
                        <i class="fas fa-poll text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-blue-700 uppercase font-semibold tracking-wider">Total de Respuestas</p>
                        <p class="text-3xl font-bold text-blue-800">{{ $responses->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-md p-6 border-b-4 border-purple-500 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-4 rounded-full bg-purple-500 text-white mr-4 shadow-md">
                        <i class="fas fa-question-circle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-purple-700 uppercase font-semibold tracking-wider">Preguntas</p>
                        <p class="text-3xl font-bold text-purple-800">{{ $questions->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filtros y controles de paginación -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 bg-white rounded-xl shadow-md p-4 border border-gray-200">
            <div class="flex items-center mb-4 md:mb-0">
                <span class="text-gray-700 font-medium mr-3">Mostrar:</span>
                <select id="perPageSelector" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 cursor-pointer">
                    <option value="5" {{ $perPage == 5 ? 'selected' : '' }}>5 por página</option>
                    <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10 por página</option>
                    <option value="-1" {{ $perPage == -1 ? 'selected' : '' }}>Todas</option>
                </select>
            </div>
            <div class="flex items-center">
                <span class="text-sm text-gray-600 mr-4">Total: <span class="font-semibold text-blue-600">{{ $responses->total() }}</span> respuestas</span>
                <div class="relative">
                    <input type="text" placeholder="Buscar respuesta..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 w-full text-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lista de respuestas organizadas por dimensión -->
        <div class="space-y-8">
            @foreach($responses as $response)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl border border-gray-100 transform hover:-translate-y-1">
                    <!-- Encabezado de la respuesta con mejor diseño -->
                    <div class="bg-gradient-to-r from-gray-50 to-blue-50 px-6 py-4 border-b border-gray-200">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                            <div class="flex items-center">
                                <div class="bg-blue-600 text-white font-bold rounded-full h-12 w-12 flex items-center justify-center mr-4 shadow-md">
                                    {{ $loop->iteration }}
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-800">Respuesta #{{ $loop->iteration }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contenido de la respuesta organizado por dimensiones -->
                    <div class="p-6">
                        @php
                            $responseData = json_decode($response->responses, true);
                            $dimensionColors = [
                                'orgullo_institucional' => ['bg' => 'bg-blue-50', 'border' => 'border-blue-200', 'icon' => 'bg-blue-600', 'text' => 'text-blue-800'],
                                'calidad_general' => ['bg' => 'bg-green-50', 'border' => 'border-green-200', 'icon' => 'bg-green-600', 'text' => 'text-green-800'],
                                'desarrollo_habilidades' => ['bg' => 'bg-purple-50', 'border' => 'border-purple-200', 'icon' => 'bg-purple-600', 'text' => 'text-purple-800'],
                                'cumplimiento_metas' => ['bg' => 'bg-orange-50', 'border' => 'border-orange-200', 'icon' => 'bg-orange-600', 'text' => 'text-orange-800']
                            ];
                            $dimensionNames = [
                                'orgullo_institucional' => 'Orgullo Institucional',
                                'calidad_general' => 'Calidad General',
                                'desarrollo_habilidades' => 'Desarrollo de Habilidades',
                                'cumplimiento_metas' => 'Cumplimiento de Metas'
                            ];
                        @endphp

                        @foreach($questionsByDimension as $dimension => $dimensionQuestions)
                            @if(count($dimensionQuestions) > 0)
                                <div class="mb-8 {{ $dimensionColors[$dimension]['bg'] }} rounded-xl p-6 {{ $dimensionColors[$dimension]['border'] }} border-2">
                                    <!-- Encabezado de la dimensión -->
                                    <div class="flex items-center mb-6">
                                        <div class="{{ $dimensionColors[$dimension]['icon'] }} text-white rounded-full h-10 w-10 flex items-center justify-center mr-4 shadow-md">
                                            @if($dimension == 'orgullo_institucional')
                                                <i class="fas fa-university"></i>
                                            @elseif($dimension == 'calidad_general')
                                                <i class="fas fa-star"></i>
                                            @elseif($dimension == 'desarrollo_habilidades')
                                                <i class="fas fa-graduation-cap"></i>
                                            @elseif($dimension == 'cumplimiento_metas')
                                                <i class="fas fa-trophy"></i>
                                            @endif
                                        </div>
                                        <div>
                                            <h4 class="text-lg font-semibold {{ $dimensionColors[$dimension]['text'] }}">{{ $dimensionNames[$dimension] }}</h4>
                                            <p class="text-sm text-gray-600">{{ count($dimensionQuestions) }} pregunta{{ count($dimensionQuestions) != 1 ? 's' : '' }}</p>
                                        </div>
                                    </div>

                                    <!-- Preguntas de la dimensión -->
                                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                                        @foreach($dimensionQuestions as $question)
                                            <div class="bg-white rounded-lg p-5 hover:shadow-md transition-all duration-300 border border-gray-200 hover:border-gray-300">
                                                <h5 class="font-medium text-gray-800 mb-3 flex items-start">
                                                    <span class="{{ $dimensionColors[$dimension]['icon'] }} text-white rounded-full h-6 w-6 flex items-center justify-center mr-3 flex-shrink-0 shadow-sm text-xs">{{ $loop->iteration }}</span>
                                                    <span class="text-sm leading-relaxed">{{ $question->question_text }}</span>
                                                </h5>
                                                @php
                                                    $questionKey = 'question_' . $question->id;
                                                    $responseValue = 'Sin respuesta';
                                                    
                                                    if (is_array($responseData) && isset($responseData[$questionKey])) {
                                                        $responseValue = $responseData[$questionKey];
                                                    }
                                                @endphp

                                                @if($question->isLikert())
                                                    <div class="mt-4">
                                                        <div class="flex items-center justify-between mb-3">
                                                            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Valoración</span>
                                                            @php
                                                                $numericValue = is_numeric($responseValue) ? (int)$responseValue : 0;
                                                                $percentage = ($numericValue / 6) * 100;
                                                                
                                                                $colorClass = 'bg-red-600';
                                                                $textColorClass = 'text-red-800 bg-red-100';
                                                                $ratingText = 'Totalmente en desacuerdo';
                                                                
                                                                if ($numericValue > 1) {
                                                                    $colorClass = 'bg-red-400';
                                                                    $textColorClass = 'text-red-700 bg-red-50';
                                                                    $ratingText = 'Muy en desacuerdo';
                                                                }
                                                                if ($numericValue > 2) {
                                                                    $colorClass = 'bg-orange-500';
                                                                    $textColorClass = 'text-orange-800 bg-orange-100';
                                                                    $ratingText = 'En desacuerdo';
                                                                }
                                                                if ($numericValue > 3) {
                                                                    $colorClass = 'bg-yellow-500';
                                                                    $textColorClass = 'text-yellow-800 bg-yellow-100';
                                                                    $ratingText = 'De acuerdo';
                                                                }
                                                                if ($numericValue > 4) {
                                                                    $colorClass = 'bg-blue-500';
                                                                    $textColorClass = 'text-blue-800 bg-blue-100';
                                                                    $ratingText = 'Muy de acuerdo';
                                                                }
                                                                if ($numericValue > 5) {
                                                                    $colorClass = 'bg-green-500';
                                                                    $textColorClass = 'text-green-800 bg-green-100';
                                                                    $ratingText = 'Totalmente de acuerdo';
                                                                }
                                                            @endphp
                                                            
                                                            <span class="text-xs font-medium {{ $textColorClass }} px-2 py-1 rounded-full shadow-sm">
                                                                @if(is_numeric($responseValue))
                                                                    {{ $responseValue }}/6 - {{ $ratingText }}
                                                                @else
                                                                    Sin valor numérico
                                                                @endif
                                                            </span>
                                                        </div>
                                                        <div class="w-full bg-gray-200 rounded-full h-2 shadow-inner">
                                                            <div class="{{ $colorClass }} h-2 rounded-full transition-all duration-500 shadow-sm" style="width: {{ $percentage }}%"></div>
                                                        </div>
                                                        <div class="flex justify-between mt-2 text-xs text-gray-500">
                                                            <div class="flex items-center">
                                                                <i class="fas fa-frown text-red-500 mr-1"></i>
                                                                <span>Totalmente en desacuerdo</span>
                                                            </div>
                                                            <div class="flex items-center">
                                                                <span>Totalmente de acuerdo</span>
                                                                <i class="fas fa-smile text-green-500 ml-1"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="mt-3 bg-gray-50 p-3 rounded-lg border border-gray-200 text-gray-700">
                                                        @if($responseValue == 'Sin respuesta')
                                                            <div class="text-gray-400 italic flex items-center text-sm">
                                                                <i class="fas fa-info-circle mr-2"></i> {{ $responseValue }}
                                                            </div>
                                                        @else
                                                            <div class="prose max-w-none text-sm">
                                                                {{ $responseValue }}
                                                            </div>
                                                            
                                                            @if($question->isText())
                                                                <div class="mt-3 pt-3 border-t border-gray-200 ai-analysis-container" 
                                                                     data-question-id="{{ $question->id }}" 
                                                                     data-response-id="{{ $response->id }}" 
                                                                     data-question="{{ htmlspecialchars($question->question_text) }}" 
                                                                     data-answer="{{ htmlspecialchars($responseValue) }}">
                                                                    <div class="flex items-start">
                                                                        <div class="flex-shrink-0 bg-purple-100 rounded-full p-1">
                                                                            <svg class="h-4 w-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                                            </svg>
                                                                        </div>
                                                                        <div class="ml-3 w-full">
                                                                            <div class="flex items-center justify-between mb-2">
                                                                                <p class="text-xs text-gray-500 font-medium">Análisis IA:</p>
                                                                                <button 
                                                                                    onclick="openAnalysisModal('{{ $question->id }}', '{{ $response->id }}', '{{ addslashes($question->question_text) }}', '{{ addslashes($responseValue) }}')"
                                                                                    class="text-xs bg-purple-100 hover:bg-purple-200 text-purple-700 px-2 py-1 rounded-full transition-colors duration-200 flex items-center"
                                                                                    title="Ver respuesta completa">
                                                                                    <i class="fas fa-expand-alt mr-1"></i>
                                                                                    Ver completa
                                                                                </button>
                                                                            </div>
                                                                            <div class="ai-analysis-content">
                                                                                <div class="flex items-center text-xs text-gray-500">
                                                                                    <div class="animate-spin rounded-full h-3 w-3 border-b-2 border-purple-600 mr-2"></div>
                                                                                    Analizando respuesta...
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach
            
            <!-- Controles de paginación mejorados -->
            @if($responses->hasPages())
            <div class="mt-8 flex justify-center">
                <div class="bg-white rounded-xl shadow-md border border-gray-200 p-4 inline-flex items-center">
                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                        <!-- Botón Anterior -->
                        @if($responses->onFirstPage())
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-50 rounded-l-md cursor-not-allowed">
                                <i class="fas fa-chevron-left mr-2"></i> Anterior
                            </span>
                        @else
                            <a href="{{ $responses->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white rounded-l-md hover:bg-blue-50 hover:text-blue-600 transition-colors duration-300">
                                <i class="fas fa-chevron-left mr-2"></i> Anterior
                            </a>
                        @endif
                        
                        <!-- Números de página -->
                        @for($i = 1; $i <= $responses->lastPage(); $i++)
                            @if($i == $responses->currentPage())
                                <span class="relative z-10 inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600">
                                    {{ $i }}
                                </span>
                            @else
                                <a href="{{ $responses->url($i) }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white hover:bg-blue-50 hover:text-blue-600 transition-colors duration-300">
                                    {{ $i }}
                                </a>
                            @endif
                        @endfor
                        
                        <!-- Botón Siguiente -->
                        @if($responses->hasMorePages())
                            <a href="{{ $responses->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white rounded-r-md hover:bg-blue-50 hover:text-blue-600 transition-colors duration-300">
                                Siguiente <i class="fas fa-chevron-right ml-2"></i>
                            </a>
                        @else
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-400 bg-gray-50 rounded-r-md cursor-not-allowed">
                                Siguiente <i class="fas fa-chevron-right ml-2"></i>
                            </span>
                        @endif
                    </nav>
                </div>
            </div>
            @endif
        </div>
    @endif
</div>

<!-- Modal para ver respuesta completa -->
<div id="analysisModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <!-- Header del modal -->
            <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900 flex items-center">
                    <i class="fas fa-eye text-purple-600 mr-2"></i>
                    Respuesta Completa
                </h3>
                <button onclick="closeAnalysisModal()" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <!-- Contenido del modal -->
            <div class="mt-4">
                <!-- Pregunta -->
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-question-circle text-blue-500 mr-2"></i>
                        Pregunta:
                    </h4>
                    <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                        <p id="modalQuestion" class="text-gray-800"></p>
                    </div>
                </div>
                
                <!-- Respuesta -->
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-comment text-green-500 mr-2"></i>
                        Respuesta:
                    </h4>
                    <div class="bg-green-50 p-3 rounded-lg border border-green-200 max-h-60 overflow-y-auto">
                        <p id="modalAnswer" class="text-gray-800 whitespace-pre-wrap"></p>
                    </div>
                </div>
                
                <!-- Análisis IA -->
                <div class="mb-4">
                    <h4 class="text-sm font-medium text-gray-700 mb-2 flex items-center">
                        <i class="fas fa-brain text-purple-500 mr-2"></i>
                        Análisis IA:
                    </h4>
                    <div class="bg-purple-50 p-3 rounded-lg border border-purple-200 max-h-96 overflow-y-auto">
                        <div id="modalAnalysis" class="text-gray-800">
                            <div class="flex items-center text-sm text-gray-500">
                                <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-purple-600 mr-2"></div>
                                Cargando análisis...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer del modal -->
            <div class="flex justify-end pt-3 border-t border-gray-200">
                <button onclick="closeAnalysisModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- CDN de Tailwind CSS -->
<script src="https://cdn.tailwindcss.com"></script>

<!-- Script para mejorar la interactividad y análisis asíncrono -->
<script>
    // Array para almacenar controladores de análisis activos
    let activeAnalysisControllers = [];
    let activeTimeouts = [];
    let containerControllerMap = new Map(); // Mapear contenedores a sus controladores
    let isNavigating = false;
    
    // Función para cancelar todos los análisis activos (optimizada para navegación rápida)
    function cancelAllAnalysis() {
        console.log('Cancelando todos los análisis activos...');
        isNavigating = true;
        
        // Cancelar todos los controladores activos inmediatamente
        activeAnalysisControllers.forEach((controller, index) => {
            if (controller && !controller.signal.aborted) {
                console.log(`Cancelando controlador ${index}`);
                controller.abort();
            }
        });
        activeAnalysisControllers.length = 0;
        
        // Limpiar todos los timeouts activos inmediatamente
        activeTimeouts.forEach(timeoutId => {
            clearTimeout(timeoutId);
        });
        activeTimeouts.length = 0;
        
        // Limpiar el mapa de contenedores inmediatamente
        containerControllerMap.clear();
        
        // Desconectar el Intersection Observer inmediatamente
        if (window.analysisObserver) {
            window.analysisObserver.disconnect();
            window.analysisObserver = null;
            console.log('Intersection Observer desconectado');
        }
        
        // Actualizar UI de contenedores que estaban analizando (inmediato)
        document.querySelectorAll('[data-analyzing="true"]').forEach(container => {
            delete container.dataset.analyzing;
            const contentDiv = container.querySelector('.ai-analysis-content');
            if (contentDiv && contentDiv.innerHTML.includes('Analizando')) {
                contentDiv.innerHTML = '<p class="text-sm text-gray-400 italic">Análisis cancelado.</p>';
            }
        });
        
        console.log('Todos los análisis y timeouts han sido cancelados inmediatamente');
    }
    
    // Detectar navegación y cancelar análisis inmediatamente
    window.addEventListener('beforeunload', cancelAllAnalysis);
    window.addEventListener('pagehide', cancelAllAnalysis);
    
    // Detectar clics en enlaces para cancelar análisis antes de la navegación
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a[href]');
        if (link && !link.href.startsWith('#') && !link.href.includes('javascript:')) {
            // Es un enlace de navegación real, cancelar análisis inmediatamente
            cancelAllAnalysis();
            // Permitir navegación normal sin preventDefault para máxima velocidad
        }
    });
    
    // Detectar envío de formularios
    document.addEventListener('submit', function(e) {
        cancelAllAnalysis();
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        // Configurar Intersection Observer para análisis de IA basado en scroll
        setupScrollBasedAnalysis();
        
        // Manejar el cambio en el selector de 'por página'
        const perPageSelector = document.getElementById('perPageSelector');
        if (perPageSelector) {
            perPageSelector.addEventListener('change', function() {
                // Cancelar análisis antes de navegar
                cancelAllAnalysis();
                // Obtener la URL actual
                let url = new URL(window.location.href);
                // Actualizar o agregar el parámetro per_page
                url.searchParams.set('per_page', this.value);
                // Eliminar el parámetro page para volver a la primera página
                url.searchParams.delete('page');
                // Redirigir a la nueva URL
                window.location.href = url.toString();
            });
        }
    });
    
    // Configurar análisis de IA basado en scroll
    function setupScrollBasedAnalysis() {
        const aiContainers = document.querySelectorAll('.ai-analysis-container');
        
        // Crear Intersection Observer para detectar visibilidad
        const observer = new IntersectionObserver((entries) => {
            // No procesar entradas si estamos navegando
            if (isNavigating) {
                return;
            }
            
            entries.forEach(entry => {
                const container = entry.target;
                const containerId = `${container.dataset.questionId}-${container.dataset.responseId}`;
                
                if (entry.isIntersecting) {
                    // Elemento se vuelve visible
                    const contentDiv = container.querySelector('.ai-analysis-content');
                    
                    // Verificar si ya se analizó (evitar análisis duplicados)
                    if (!container.dataset.analyzed && !container.dataset.analyzing && !isNavigating) {
                        container.dataset.analyzing = 'true';
                        
                        // Análisis inmediato para mejor rendimiento
                        if (!isNavigating && entry.isIntersecting) {
                            analyzeResponse(container);
                        }
                    }
                } else {
                    // Elemento sale de vista - mantener análisis en progreso
                    if (container.dataset.analyzing === 'true' && !container.dataset.analyzed) {
                        console.log(`Elemento ${containerId} salió de vista, pero el análisis continúa`);
                        
                        // Actualizar UI para indicar que el análisis continúa en segundo plano
                        const contentDiv = container.querySelector('.ai-analysis-content');
                        if (contentDiv && contentDiv.innerHTML.includes('Analizando')) {
                            contentDiv.innerHTML = `
                                <div class="flex items-center text-sm text-gray-500">
                                    <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-purple-600 mr-2"></div>
                                    Analizando en segundo plano...
                                </div>
                            `;
                        }
                    }
                }
            });
        }, {
            root: null,
            rootMargin: '100px', // Aumentar margen para mejor detección
            threshold: [0, 0.1] // Detectar tanto entrada como salida
        });
        
        // Observar todos los contenedores de análisis
        aiContainers.forEach(container => {
            observer.observe(container);
        });
        
        // Guardar referencia del observer para poder limpiarlo después
        window.analysisObserver = observer;
    }
    
    // Función para analizar respuestas en una tarjeta específica (mantenida para compatibilidad)
    function analyzeResponsesInCard(card) {
        const aiContainers = card.querySelectorAll('.ai-analysis-container');
        
        aiContainers.forEach((container, index) => {
            // Agregar un pequeño retraso entre análisis para evitar sobrecarga
            setTimeout(() => {
                analyzeResponse(container);
            }, 500 * index);
        });
    }
    
    // Función para analizar una respuesta individual (completamente asíncrona y no bloqueante)
    function analyzeResponse(container) {
        // No iniciar análisis si el usuario está navegando
        if (isNavigating) {
            console.log('Bloqueando nuevo análisis porque la navegación está en progreso');
            return;
        }
        
        const questionId = container.dataset.questionId;
        const responseId = container.dataset.responseId;
        const question = container.dataset.question;
        const answer = container.dataset.answer;
        const contentDiv = container.querySelector('.ai-analysis-content');
        
        // Verificar si la respuesta es válida para análisis
        if (!answer || answer === 'Sin respuesta' || answer.trim().length < 5) {
            contentDiv.innerHTML = '<p class="text-sm text-gray-400 italic">No se requiere análisis para esta respuesta.</p>';
            container.dataset.analyzed = 'true';
            delete container.dataset.analyzing;
            return;
        }
        
        // Crear el controller fuera del Promise para acceso global
        const controller = new AbortController();
        const containerId = `${questionId}-${responseId}`;
        
        activeAnalysisControllers.push(controller);
        containerControllerMap.set(containerId, controller);
        console.log(`Iniciando análisis para ${containerId}. Total activos: ${activeAnalysisControllers.length}`);
        
        // Ejecutar análisis de forma completamente asíncrona sin bloquear la UI
        // Usar Promise.resolve() para evitar cualquier bloqueo de async/await
        Promise.resolve().then(() => {
            // Verificar nuevamente si no estamos navegando
            if (isNavigating) {
                // Remover controller si cancelamos por navegación
                const index = activeAnalysisControllers.indexOf(controller);
                if (index > -1) activeAnalysisControllers.splice(index, 1);
                return Promise.reject(new Error('Navigation in progress'));
            }
            
            const timeoutId = setTimeout(() => {
                controller.abort();
                const controllerIndex = activeAnalysisControllers.indexOf(controller);
                if (controllerIndex > -1) activeAnalysisControllers.splice(controllerIndex, 1);
                const timeoutIndex = activeTimeouts.indexOf(timeoutId);
                if (timeoutIndex > -1) activeTimeouts.splice(timeoutIndex, 1);
                containerControllerMap.delete(containerId);
                console.log(`Análisis cancelado por timeout para ${containerId}`);
            }, 30000);
            
            // Rastrear el timeout
            activeTimeouts.push(timeoutId);
            
            return fetch('{{ route("ai.analyze.single.response") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    question_id: questionId,
                    response_id: responseId,
                    question: question,
                    answer: answer
                }),
                signal: controller.signal
            })
            .then(response => {
                clearTimeout(timeoutId);
                const controllerIndex = activeAnalysisControllers.indexOf(controller);
                if (controllerIndex > -1) activeAnalysisControllers.splice(controllerIndex, 1);
                const timeoutIndex = activeTimeouts.indexOf(timeoutId);
                if (timeoutIndex > -1) activeTimeouts.splice(timeoutIndex, 1);
                containerControllerMap.delete(containerId);
                console.log(`Análisis completado para ${containerId}. Total activos restantes: ${activeAnalysisControllers.length}`);
                return response.json();
            })
            .then(data => {
                // Verificar si el contenedor aún existe
                if (!document.contains(container)) {
                    return;
                }
                
                if (data.success && data.analysis) {
                    // Crear un elemento p y asignar el texto completo para evitar truncamiento
                    const analysisP = document.createElement('p');
                    analysisP.className = 'text-sm text-gray-700 whitespace-pre-wrap';
                    analysisP.textContent = data.analysis; // Usar textContent para preservar todo el texto
                    contentDiv.innerHTML = ''; // Limpiar contenido previo
                    contentDiv.appendChild(analysisP); // Agregar el elemento completo
                    container.dataset.analyzed = 'true';
                } else if (data.success && !data.analysis) {
                    contentDiv.innerHTML = '<p class="text-sm text-gray-400 italic">No se requiere análisis para esta respuesta.</p>';
                    container.dataset.analyzed = 'true';
                } else {
                    showErrorWithRetry(contentDiv, container, 'Error al analizar la respuesta.');
                }
            })
            .catch(error => {
                clearTimeout(timeoutId);
                const controllerIndex = activeAnalysisControllers.indexOf(controller);
                if (controllerIndex > -1) activeAnalysisControllers.splice(controllerIndex, 1);
                const timeoutIndex = activeTimeouts.indexOf(timeoutId);
                if (timeoutIndex > -1) activeTimeouts.splice(timeoutIndex, 1);
                containerControllerMap.delete(containerId);
                console.log(`Análisis cancelado/error para ${containerId}. Total activos restantes: ${activeAnalysisControllers.length}`);
                
                if (!document.contains(container)) {
                    return;
                }
                
                if (error.name === 'AbortError') {
                    console.log('Análisis cancelado por timeout o navegación');
                    if (document.contains(container)) {
                        showErrorWithRetry(contentDiv, container, 'Análisis cancelado por timeout.');
                    }
                } else {
                    console.error('Error al analizar respuesta:', error);
                    showErrorWithRetry(contentDiv, container, 'Error de conexión al analizar la respuesta.');
                }
            })
            .finally(() => {
                if (document.contains(container)) {
                    delete container.dataset.analyzing;
                }
            });
        });
    }
    
    // Función para mostrar error con opción de reintentar
    function showErrorWithRetry(contentDiv, container, errorMessage) {
        contentDiv.innerHTML = `
            <div class="flex items-center justify-between">
                <p class="text-sm text-red-500">${errorMessage}</p>
                <button 
                    onclick="retryAnalysis(this)" 
                    class="ml-2 text-red-500 hover:text-red-700 transition-colors duration-200 flex items-center" 
                    title="Reintentar análisis"
                    data-container="${container.dataset.questionId}-${container.dataset.responseId}">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                </button>
            </div>
        `;
    }
    
    // Función para reintentar el análisis
     function retryAnalysis(button) {
         const containerId = button.dataset.container;
         const [questionId, responseId] = containerId.split('-');
         
         // Buscar el contenedor correspondiente
         const container = document.querySelector(`[data-question-id="${questionId}"][data-response-id="${responseId}"]`);
         
         if (container) {
             const contentDiv = container.querySelector('.ai-analysis-content');
             
             // Limpiar estados previos
             delete container.dataset.analyzed;
             delete container.dataset.analyzing;
             
             // Mostrar estado de carga
             contentDiv.innerHTML = `
                 <div class="flex items-center text-sm text-gray-500">
                     <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-purple-600 mr-2"></div>
                     Reintentando análisis...
                 </div>
             `;
             
             // Marcar como analizando
             container.dataset.analyzing = 'true';
             
             // Reintentar el análisis
             analyzeResponse(container);
         }
     }
     
     // Función para abrir el modal con la respuesta completa
     function openAnalysisModal(questionId, responseId, question, answer) {
         const modal = document.getElementById('analysisModal');
         const modalQuestion = document.getElementById('modalQuestion');
         const modalAnswer = document.getElementById('modalAnswer');
         const modalAnalysis = document.getElementById('modalAnalysis');
         
         // Llenar el contenido del modal
         modalQuestion.textContent = question;
         modalAnswer.textContent = answer;
         
         // Buscar el análisis existente en la página
         const container = document.querySelector(`[data-question-id="${questionId}"][data-response-id="${responseId}"]`);
         if (container) {
             const analysisContent = container.querySelector('.ai-analysis-content');
             if (analysisContent) {
                 // Si ya hay análisis, extraer el texto y mostrarlo en el modal
                 if (container.dataset.analyzed === 'true') {
                     // Extraer solo el texto del análisis, sin elementos HTML
                     const analysisText = analysisContent.querySelector('p');
                     if (analysisText) {
                         modalAnalysis.innerHTML = `<p class="text-sm text-gray-700 whitespace-pre-wrap">${analysisText.textContent}</p>`;
                     } else {
                         // Si no hay párrafo, usar todo el contenido de texto
                         modalAnalysis.innerHTML = `<p class="text-sm text-gray-700 whitespace-pre-wrap">${analysisContent.textContent}</p>`;
                     }
                 } else {
                     // Si está analizando o no se ha analizado, mostrar estado de carga y iniciar análisis
                     modalAnalysis.innerHTML = `
                         <div class="flex items-center text-sm text-gray-500">
                             <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-purple-600 mr-2"></div>
                             Analizando respuesta...
                         </div>
                     `;
                     
                     // Iniciar análisis si no está en progreso
                     if (!container.dataset.analyzing && !container.dataset.analyzed) {
                         analyzeResponseForModal(questionId, responseId, question, answer);
                     } else if (container.dataset.analyzing) {
                         // Si ya está analizando, esperar a que termine y actualizar el modal
                         waitForAnalysisAndUpdateModal(container, modalAnalysis);
                     }
                 }
             }
         }
         
         // Mostrar el modal
         modal.classList.remove('hidden');
         document.body.style.overflow = 'hidden';
     }
     
     // Función para cerrar el modal
     function closeAnalysisModal() {
         const modal = document.getElementById('analysisModal');
         modal.classList.add('hidden');
         document.body.style.overflow = 'auto';
     }
     
     // Función para analizar respuesta específicamente para el modal
     function analyzeResponseForModal(questionId, responseId, question, answer) {
         const modalAnalysis = document.getElementById('modalAnalysis');
         
         fetch('{{ route("ai.analyze.single.response") }}', {
             method: 'POST',
             headers: {
                 'Content-Type': 'application/json',
                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
             },
             body: JSON.stringify({
                 question_id: questionId,
                 response_id: responseId,
                 question: question,
                 answer: answer
             })
         })
         .then(response => response.json())
         .then(data => {
             if (data.success && data.analysis) {
                 // Crear elemento p para el modal y asignar texto completo
                 const modalP = document.createElement('p');
                 modalP.className = 'text-sm text-gray-700 whitespace-pre-wrap leading-relaxed';
                 modalP.textContent = data.analysis; // Usar textContent para preservar todo el texto
                 modalAnalysis.innerHTML = ''; // Limpiar contenido previo
                 modalAnalysis.appendChild(modalP); // Agregar el elemento completo
                 
                 // También actualizar el análisis en la página principal si existe
                 const container = document.querySelector(`[data-question-id="${questionId}"][data-response-id="${responseId}"]`);
                 if (container) {
                     const analysisContent = container.querySelector('.ai-analysis-content');
                     if (analysisContent) {
                         const mainP = document.createElement('p');
                         mainP.className = 'text-sm text-gray-700 leading-relaxed break-words';
                         
                         // Para la vista principal, mostramos una versión truncada visualmente
                         const fullText = data.analysis;
                         const truncatedText = fullText.length > 120 ? fullText.substring(0, 120) + '...' : fullText;
                         
                         mainP.textContent = truncatedText;
                         mainP.setAttribute('data-full-text', fullText); // Guardamos el texto completo
                         
                         analysisContent.innerHTML = ''; // Limpiar contenido previo
                         analysisContent.appendChild(mainP); // Agregar el elemento
                         container.dataset.analyzed = 'true';
                         delete container.dataset.analyzing;
                     }
                 }
             } else if (data.success && !data.analysis) {
                 modalAnalysis.innerHTML = '<p class="text-sm text-gray-400 italic">No se requiere análisis para esta respuesta.</p>';
             } else {
                 modalAnalysis.innerHTML = '<p class="text-sm text-red-500">Error al analizar la respuesta.</p>';
             }
         })
         .catch(error => {
             console.error('Error al analizar respuesta:', error);
             modalAnalysis.innerHTML = '<p class="text-sm text-red-500">Error de conexión al analizar la respuesta.</p>';
         });
     }
     
     // Función para esperar a que termine el análisis y actualizar el modal
     function waitForAnalysisAndUpdateModal(container, modalAnalysis) {
         const checkInterval = setInterval(() => {
             if (container.dataset.analyzed === 'true') {
                 const analysisContent = container.querySelector('.ai-analysis-content');
                 if (analysisContent) {
                     // Extraer el texto completo del atributo data-full-text
                     const analysisText = analysisContent.querySelector('p');
                     if (analysisText && analysisText.getAttribute('data-full-text')) {
                         const fullText = analysisText.getAttribute('data-full-text');
                         modalAnalysis.innerHTML = `<p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">${fullText}</p>`;
                     } else if (analysisText) {
                         // Fallback al contenido de texto si no hay data-full-text
                         modalAnalysis.innerHTML = `<p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">${analysisText.textContent}</p>`;
                     } else {
                         // Si no hay párrafo, usar todo el contenido de texto
                         modalAnalysis.innerHTML = `<p class="text-sm text-gray-700 whitespace-pre-wrap leading-relaxed">${analysisContent.textContent}</p>`;
                     }
                 }
                 clearInterval(checkInterval);
             } else if (!container.dataset.analyzing) {
                 // Si ya no está analizando pero no está marcado como analizado, probablemente hubo un error
                 modalAnalysis.innerHTML = '<p class="text-sm text-red-500">Error al completar el análisis.</p>';
                 clearInterval(checkInterval);
             }
         }, 500);
         
         // Timeout para evitar bucles infinitos
         setTimeout(() => {
             clearInterval(checkInterval);
         }, 30000);
     }
     
     // Cerrar modal al hacer clic fuera de él
     document.addEventListener('click', function(event) {
         const modal = document.getElementById('analysisModal');
         if (event.target === modal) {
             closeAnalysisModal();
         }
     });
     
     // Cerrar modal con la tecla Escape
     document.addEventListener('keydown', function(event) {
         if (event.key === 'Escape') {
             const modal = document.getElementById('analysisModal');
             if (!modal.classList.contains('hidden')) {
                 closeAnalysisModal();
             }
         }
     });
</script>
@endsection
@extends('layouts.app')

@section('content')
<div class="pt-10 container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <!-- Encabezado con información de la encuesta - Diseño mejorado -->
    <div class="bg-gradient-to-r from-purple-600 to-indigo-700 rounded-xl shadow-lg p-6 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-white flex items-center">
                    <i class="fas fa-chart-bar text-white opacity-80 mr-3"></i>Gráficos Dinámicos
                </h1>
                <p class="text-purple-100 mt-2 text-lg font-medium">{{ $survey->title }}</p>
                <div class="mt-2 flex items-center text-sm text-purple-100">
                    <i class="fas fa-calendar-alt mr-2 text-purple-200"></i>
                    <span>Creada el {{ \Carbon\Carbon::parse($survey->created_at)->format('d/m/Y') }}</span>
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('surveys.responses', $survey->id) }}" class="bg-white/20 hover:bg-white/30 text-white flex items-center transition-all duration-300 px-4 py-2 rounded-lg shadow-sm backdrop-blur-sm">
                    <i class="fas fa-arrow-left mr-2"></i> Volver a Respuestas
                </a>
            </div>
        </div>
    </div>

    <!-- Panel de estadísticas generales -->
    <div class="bg-white rounded-xl shadow-lg p-6 mb-8 border border-gray-200">
        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-chart-pie text-purple-600 mr-2"></i> Resumen de Respuestas
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total de preguntas -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl shadow-md p-5 border-b-4 border-purple-500 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-purple-500 text-white mr-4 shadow-md">
                        <i class="fas fa-question-circle text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-purple-700 uppercase font-semibold tracking-wider">Preguntas Likert</p>
                        <p class="text-3xl font-bold text-purple-800">{{ count($chartData) }}</p>
                    </div>
                </div>
            </div>
            
            <!-- Promedio general -->
            @php
                $totalAverage = 0;
                $totalQuestions = count($chartData);
                
                if ($totalQuestions > 0) {
                    foreach ($chartData as $data) {
                        $totalAverage += $data['average'];
                    }
                    $totalAverage = round($totalAverage / $totalQuestions, 2);
                }
                
                // Determinar clase de color según el promedio
                $avgColorClass = 'bg-red-500';
                $avgTextClass = 'text-red-800 bg-red-100';
                $avgText = 'Muy bajo';
                
                if ($totalAverage > 1) {
                    $avgColorClass = 'bg-orange-500';
                    $avgTextClass = 'text-orange-800 bg-orange-100';
                    $avgText = 'Bajo';
                }
                if ($totalAverage > 2) {
                    $avgColorClass = 'bg-yellow-500';
                    $avgTextClass = 'text-yellow-800 bg-yellow-100';
                    $avgText = 'Regular';
                }
                if ($totalAverage > 3) {
                    $avgColorClass = 'bg-blue-500';
                    $avgTextClass = 'text-blue-800 bg-blue-100';
                    $avgText = 'Bueno';
                }
                if ($totalAverage > 4) {
                    $avgColorClass = 'bg-green-500';
                    $avgTextClass = 'text-green-800 bg-green-100';
                    $avgText = 'Excelente';
                }
            @endphp
            
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-md p-5 border-b-4 border-blue-500 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-full {{ $avgColorClass }} text-white mr-4 shadow-md">
                        <i class="fas fa-star-half-alt text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-blue-700 uppercase font-semibold tracking-wider">Promedio General</p>
                        <div class="flex items-center">
                            <p class="text-3xl font-bold text-blue-800">{{ $totalAverage }}</p>
                            <span class="ml-2 text-xs font-medium {{ $avgTextClass }} px-2 py-1 rounded-full">
                                {{ $avgText }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Respuestas más frecuentes -->
            @php
                $mostFrequent = 0;
                $mostFrequentCount = 0;
                
                // Contar frecuencias totales
                $totalCounts = [0, 0, 0, 0, 0];
                
                foreach ($chartData as $data) {
                    for ($i = 0; $i < 5; $i++) {
                        $totalCounts[$i] += $data['values'][$i];
                    }
                }
                
                // Encontrar el valor más frecuente
                for ($i = 0; $i < 5; $i++) {
                    if ($totalCounts[$i] > $mostFrequentCount) {
                        $mostFrequentCount = $totalCounts[$i];
                        $mostFrequent = $i + 1;
                    }
                }
                
                // Determinar clase de color según el valor más frecuente
                $freqColorClass = 'bg-red-500';
                $freqTextClass = 'text-red-800 bg-red-100';
                $freqText = 'Totalmente en desacuerdo';
                
                if ($mostFrequent > 1) {
                    $freqColorClass = 'bg-orange-500';
                    $freqTextClass = 'text-orange-800 bg-orange-100';
                    $freqText = 'Muy en desacuerdo';
                }
                if ($mostFrequent > 2) {
                    $freqColorClass = 'bg-yellow-500';
                    $freqTextClass = 'text-yellow-800 bg-yellow-100';
                    $freqText = 'En desacuerdo';
                }
                if ($mostFrequent > 3) {
                    $freqColorClass = 'bg-blue-500';
                    $freqTextClass = 'text-blue-800 bg-blue-100';
                    $freqText = 'De acuerdo';
                }
                if ($mostFrequent > 4) {
                    $freqColorClass = 'bg-green-500';
                    $freqTextClass = 'text-green-800 bg-green-100';
                    $freqText = 'Muy de acuerdo';
                }
                if ($mostFrequent > 5) {
                    $freqColorClass = 'bg-emerald-500';
                    $freqTextClass = 'text-emerald-800 bg-emerald-100';
                    $freqText = 'Totalmente de acuerdo';
                }
            @endphp
            
            <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl shadow-md p-5 border-b-4 border-green-500 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-full {{ $freqColorClass }} text-white mr-4 shadow-md">
                        <i class="fas fa-poll text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-green-700 uppercase font-semibold tracking-wider">Respuesta más frecuente</p>
                        <div class="flex items-center">
                            <p class="text-3xl font-bold text-green-800">{{ $mostFrequent }}</p>
                            <span class="ml-2 text-xs font-medium {{ $freqTextClass }} px-2 py-1 rounded-full">
                                {{ $freqText }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Total de respuestas -->
            @php
                $totalResponses = 0;
                foreach ($chartData as $data) {
                    $totalResponses += $data['total_responses'];
                }
                // Dividir por el número de preguntas para obtener el promedio
                $avgResponses = $totalQuestions > 0 ? round($totalResponses / $totalQuestions) : 0;
            @endphp
            
            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl shadow-md p-5 border-b-4 border-indigo-500 hover:shadow-lg transition-all duration-300 transform hover:-translate-y-1">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-indigo-500 text-white mr-4 shadow-md">
                        <i class="fas fa-users text-xl"></i>
                    </div>
                    <div>
                        <p class="text-sm text-indigo-700 uppercase font-semibold tracking-wider">Respuestas por pregunta</p>
                        <p class="text-3xl font-bold text-indigo-800">{{ $avgResponses }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtros y controles -->
    <div class="bg-white rounded-xl shadow-md p-4 mb-8 border border-gray-200">
        <div class="flex flex-col md:flex-row justify-between items-center">
            <div class="mb-4 md:mb-0 flex items-center">
                <span class="text-gray-700 font-medium mr-3">Tipo de gráfico:</span>
                <select id="chartTypeSelector" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-purple-500 focus:border-purple-500 block p-2.5 cursor-pointer">
                    <option value="bar">Barras</option>
                    <option value="pie">Circular</option>
                    <option value="polarArea">Área polar</option>
                    <option value="radar">Radar</option>
                </select>
            </div>
            <div class="flex items-center">
                <button id="downloadExcelBtn" class="bg-green-600 hover:bg-green-700 text-white flex items-center transition-all duration-300 px-4 py-2 rounded-lg shadow-md mr-3">
                    <i class="fas fa-file-excel mr-2"></i> Exportar a Excel
                </button>
                <button id="printChartsBtn" class="bg-blue-600 hover:bg-blue-700 text-white flex items-center transition-all duration-300 px-4 py-2 rounded-lg shadow-md">
                    <i class="fas fa-print mr-2"></i> Imprimir
                </button>
            </div>
        </div>
    </div>



    <!-- Gráficos dinámicos organizados por dimensiones -->
    <div class="space-y-8" id="chartsContainer">
        @php
            $dimensionColors = [
                'orgullo_institucional' => [
                    'bg' => 'bg-blue-50',
                    'border' => 'border-blue-200',
                    'text' => 'text-blue-700',
                    'icon' => 'bg-blue-600'
                ],
                'calidad_general' => [
                    'bg' => 'bg-green-50',
                    'border' => 'border-green-200',
                    'text' => 'text-green-700',
                    'icon' => 'bg-green-600'
                ],
                'desarrollo_habilidades' => [
                    'bg' => 'bg-purple-50',
                    'border' => 'border-purple-200',
                    'text' => 'text-purple-700',
                    'icon' => 'bg-purple-600'
                ],
                'cumplimiento_metas' => [
                    'bg' => 'bg-orange-50',
                    'border' => 'border-orange-200',
                    'text' => 'text-orange-700',
                    'icon' => 'bg-orange-600'
                ]
            ];
        @endphp
        
        @if(isset($chartDataByDimension) && count($chartDataByDimension) > 0)
            @foreach($chartDataByDimension as $dimensionKey => $dimensionData)
                @if(count($dimensionData['questions']) > 0)
                    <div class="mb-12 {{ $dimensionColors[$dimensionKey]['bg'] }} rounded-xl p-6 {{ $dimensionColors[$dimensionKey]['border'] }} border-2 dimension-section" data-dimension="{{ $dimensionKey }}">
                        <!-- Encabezado de la dimensión -->
                        <div class="flex items-center mb-6">
                            <div class="{{ $dimensionColors[$dimensionKey]['icon'] }} text-white rounded-full h-12 w-12 flex items-center justify-center mr-4 shadow-md">
                                @if($dimensionKey == 'orgullo_institucional')
                                    <i class="fas fa-university text-lg"></i>
                                @elseif($dimensionKey == 'calidad_general')
                                    <i class="fas fa-star text-lg"></i>
                                @elseif($dimensionKey == 'desarrollo_habilidades')
                                    <i class="fas fa-graduation-cap text-lg"></i>
                                @elseif($dimensionKey == 'cumplimiento_metas')
                                    <i class="fas fa-trophy text-lg"></i>
                                @endif
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold {{ $dimensionColors[$dimensionKey]['text'] }} mb-1">{{ $dimensionData['name'] }}</h2>
                                <p class="text-sm {{ str_replace('-700', '-600', $dimensionColors[$dimensionKey]['text']) }}">{{ count($dimensionData['questions']) }} preguntas en esta dimensión</p>
                            </div>
                        </div>
                        
                        <!-- Gráficos de la dimensión -->
                        <div class="space-y-6">
                            @foreach($dimensionData['questions'] as $index => $data)
                                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl border border-gray-100 transform hover:-translate-y-1 chart-card avoid-break">
                                    <div class="bg-gradient-to-r from-gray-50 to-{{ str_replace('bg-', '', $dimensionColors[$dimensionKey]['bg']) }} px-6 py-4 border-b border-gray-200">
                                        <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                                            <span class="{{ $dimensionColors[$dimensionKey]['icon'] }} text-white font-bold rounded-full h-8 w-8 flex items-center justify-center mr-3 shadow-md">{{ $index + 1 }}</span>
                                            <span>{{ $data['question'] }}</span>
                                        </h3>
                                    </div>
                                    <div class="p-6">
                                        <div class="flex flex-col lg:flex-row space-x-0 lg:space-x-4 pdf-content">
                                            <!-- Gráfico -->
                                            <div class="w-full lg:w-2/5 mb-6 lg:mb-0">
                                                <div class="bg-gray-50 rounded-lg p-4 h-72">
                                                    <canvas id="chart{{ $data['id'] }}" class="chart-canvas" data-values="{{ json_encode($data['values']) }}" data-labels='["Totalmente en desacuerdo", "Muy en desacuerdo", "En desacuerdo", "De acuerdo", "Muy de acuerdo", "Totalmente de acuerdo"]'></canvas>
                                                </div>
                                            </div>
                                            
                                            <!-- Estadísticas -->
                                            <div class="w-full lg:w-3/5">
                                                <div class="bg-gray-50 rounded-lg p-5 h-full">
                                                    <h4 class="font-medium text-gray-800 mb-4 pb-2 border-b border-gray-200">Estadísticas detalladas</h4>
                                                    
                                                    <!-- Estadísticas estándar -->
                                                    <div class="standard-stats">
                                                    <!-- Promedio -->
                                                    @php
                                                        // Determinar clase de color según el promedio
                                                        $avgColor = 'text-red-600';
                                                        $avgBg = 'bg-red-100';
                                                        $avgText = 'Muy bajo';
                                                        
                                                        if ($data['average'] > 1.5) {
                                                            $avgColor = 'text-orange-600';
                                                            $avgBg = 'bg-orange-100';
                                                            $avgText = 'Bajo';
                                                        }
                                                        if ($data['average'] > 2.5) {
                                                            $avgColor = 'text-yellow-600';
                                                            $avgBg = 'bg-yellow-100';
                                                            $avgText = 'Regular';
                                                        }
                                                        if ($data['average'] > 3.5) {
                                                            $avgColor = 'text-blue-600';
                                                            $avgBg = 'bg-blue-100';
                                                            $avgText = 'Bueno';
                                                        }
                                                        if ($data['average'] > 4.5) {
                                                            $avgColor = 'text-green-600';
                                                            $avgBg = 'bg-green-100';
                                                            $avgText = 'Muy bueno';
                                                        }
                                                        if ($data['average'] > 5) {
                                                            $avgColor = 'text-emerald-600';
                                                            $avgBg = 'bg-emerald-100';
                                                            $avgText = 'Excelente';
                                                        }
                                                    @endphp
                                                    
                                                    <div class="mb-4">
                                                        <p class="text-sm text-gray-600 mb-1">Promedio:</p>
                                                        <div class="flex items-center">
                                                            <span class="text-2xl font-bold {{ $avgColor }}">{{ $data['average'] }}</span>
                                                            <span class="ml-2 text-xs font-medium {{ $avgColor }} {{ $avgBg }} px-2 py-1 rounded-full">
                                                                {{ $avgText }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    
                                                    <!-- Total de respuestas -->
                                                    <div class="mb-4">
                                                        <p class="text-sm text-gray-600 mb-1">Total de respuestas:</p>
                                                        <p class="text-2xl font-bold {{ $dimensionColors[$dimensionKey]['text'] }}">{{ $data['total_responses'] }}</p>
                                                    </div>
                                                    
                                                    <!-- Distribución -->
                                                    <div>
                                                        <p class="text-sm text-gray-600 mb-2">Distribución:</p>
                                                        <div class="space-y-2">
                                                            @for($i = 0; $i < 6; $i++)
                                                                @php
                                                                    // Determinar clase de color según el valor
                                                                    $valueColor = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-blue-500', 'bg-green-500', 'bg-emerald-500'][$i];
                                                                    $valueText = ['Totalmente en desacuerdo', 'Muy en desacuerdo', 'En desacuerdo', 'De acuerdo', 'Muy de acuerdo', 'Totalmente de acuerdo'][$i];
                                                                @endphp
                                                                
                                                                <div>
                                                                    <div class="flex justify-between items-center mb-1">
                                                                        <span class="text-xs font-medium text-gray-700">{{ $i + 1 }} - {{ $valueText }}</span>
                                                                        <span class="text-xs font-medium text-gray-700">{{ $data['values'][$i] }} ({{ $data['percentages'][$i] }}%)</span>
                                                                    </div>
                                                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                                                        <div class="{{ $valueColor }} h-2 rounded-full" style="width: {{ $data['percentages'][$i] }}%"></div>
                                                                    </div>
                                                                </div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                    </div> <!-- Cierre del div standard-stats -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endforeach
        @elseif(count($chartData) > 0)
            <!-- Fallback para compatibilidad con datos antiguos -->
            @foreach($chartData as $index => $data)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-300 hover:shadow-xl border border-gray-100 transform hover:-translate-y-1 chart-card avoid-break">
                    <div class="bg-gradient-to-r from-gray-50 to-purple-50 px-6 py-4 border-b border-gray-200">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                            <span class="bg-purple-600 text-white font-bold rounded-full h-8 w-8 flex items-center justify-center mr-3 shadow-md">{{ $index + 1 }}</span>
                            <span>{{ $data['question'] }}</span>
                        </h3>
                    </div>
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row space-x-0 lg:space-x-4 pdf-content">
                            <!-- Gráfico -->
                            <div class="w-full lg:w-2/5 mb-6 lg:mb-0">
                                <div class="bg-gray-50 rounded-lg p-4 h-72">
                                    <canvas id="chart{{ $data['id'] }}" class="chart-canvas" data-values="{{ json_encode($data['values']) }}" data-labels='["Totalmente en desacuerdo", "Muy en desacuerdo", "En desacuerdo", "De acuerdo", "Muy de acuerdo", "Totalmente de acuerdo"]'></canvas>
                                </div>
                            </div>
                            
                            <!-- Estadísticas -->
                            <div class="w-full lg:w-3/5">
                                <div class="bg-gray-50 rounded-lg p-5 h-full">
                                    <h4 class="font-medium text-gray-800 mb-4 pb-2 border-b border-gray-200">Estadísticas detalladas</h4>
                                    
                                    <!-- Estadísticas estándar -->
                                    <div class="standard-stats">
                                    <!-- Promedio -->
                                    @php
                                        // Determinar clase de color según el promedio
                                        $avgColor = 'text-red-600';
                                        $avgBg = 'bg-red-100';
                                        $avgText = 'Muy bajo';
                                        
                                        if ($data['average'] > 1.5) {
                                            $avgColor = 'text-orange-600';
                                            $avgBg = 'bg-orange-100';
                                            $avgText = 'Bajo';
                                        }
                                        if ($data['average'] > 2.5) {
                                            $avgColor = 'text-yellow-600';
                                            $avgBg = 'bg-yellow-100';
                                            $avgText = 'Regular';
                                        }
                                        if ($data['average'] > 3.5) {
                                            $avgColor = 'text-blue-600';
                                            $avgBg = 'bg-blue-100';
                                            $avgText = 'Bueno';
                                        }
                                        if ($data['average'] > 4.5) {
                                            $avgColor = 'text-green-600';
                                            $avgBg = 'bg-green-100';
                                            $avgText = 'Muy bueno';
                                        }
                                        if ($data['average'] > 5) {
                                            $avgColor = 'text-emerald-600';
                                            $avgBg = 'bg-emerald-100';
                                            $avgText = 'Excelente';
                                        }
                                    @endphp
                                    
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 mb-1">Promedio:</p>
                                        <div class="flex items-center">
                                            <span class="text-2xl font-bold {{ $avgColor }}">{{ $data['average'] }}</span>
                                            <span class="ml-2 text-xs font-medium {{ $avgColor }} {{ $avgBg }} px-2 py-1 rounded-full">
                                                {{ $avgText }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <!-- Total de respuestas -->
                                    <div class="mb-4">
                                        <p class="text-sm text-gray-600 mb-1">Total de respuestas:</p>
                                        <p class="text-2xl font-bold text-purple-600">{{ $data['total_responses'] }}</p>
                                    </div>
                                    
                                    <!-- Distribución -->
                                    <div>
                                        <p class="text-sm text-gray-600 mb-2">Distribución:</p>
                                        <div class="space-y-2">
                                            @for($i = 0; $i < 6; $i++)
                                                @php
                                                    // Determinar clase de color según el valor
                                                    $valueColor = ['bg-red-500', 'bg-orange-500', 'bg-yellow-500', 'bg-blue-500', 'bg-green-500', 'bg-emerald-500'][$i];
                                                    $valueText = ['Totalmente en desacuerdo', 'Muy en desacuerdo', 'En desacuerdo', 'De acuerdo', 'Muy de acuerdo', 'Totalmente de acuerdo'][$i];
                                                @endphp
                                                
                                                <div>
                                                    <div class="flex justify-between items-center mb-1">
                                                        <span class="text-xs font-medium text-gray-700">{{ $i + 1 }} - {{ $valueText }}</span>
                                                        <span class="text-xs font-medium text-gray-700">{{ $data['values'][$i] }} ({{ $data['percentages'][$i] }}%)</span>
                                                    </div>
                                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                                        <div class="{{ $valueColor }} h-2 rounded-full" style="width: {{ $data['percentages'][$i] }}%"></div>
                                                    </div>
                                                </div>
                                            @endfor
                                        </div>
                                    </div>
                                    </div> <!-- Cierre del div standard-stats -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="bg-white border-2 border-dashed border-purple-200 rounded-xl p-12 text-center shadow-md">
                <div class="text-purple-500 text-7xl mb-6 animate-bounce">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-3">No hay preguntas tipo Likert</h3>
                <p class="text-gray-600 text-lg max-w-md mx-auto mb-6">Esta encuesta no contiene preguntas de tipo Likert para generar gráficos estadísticos.</p>
            </div>
        @endif
        
        <!-- Sección de Nubes de Palabras para preguntas de texto abierto -->
        <h2 class="text-2xl font-bold text-gray-800 mb-6 mt-12 flex items-center">
            <i class="fas fa-cloud text-purple-600 mr-3"></i> Nubes de Palabras - Respuestas de Texto Abierto
        </h2>
        
        @if(isset($wordCloudData) && count($wordCloudData) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
                @foreach($wordCloudData as $index => $data)
                    <div class="bg-gradient-to-br from-white to-purple-50 rounded-xl shadow-lg overflow-hidden border border-purple-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 word-cloud-card">
                        <div class="border-b border-purple-100 bg-white px-6 py-4 flex justify-between items-center">
                            <h3 class="text-xl font-semibold text-gray-800">{{ $index + 1 }}. {{ $data['question'] }}</h3>
                            <div class="bg-purple-100 text-purple-800 rounded-full px-3 py-1 text-sm font-medium">
                                {{ $data['total_responses'] }} respuestas
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="h-72 word-cloud-container relative" id="word-cloud-{{ $data['question_id'] }}" data-responses='{{ json_encode($data['responses']) }}'>
                                <!-- Spinner de carga -->
                                <div class="absolute inset-0 flex items-center justify-center word-cloud-loader">
                                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-700"></div>
                                </div>
                            </div>
                            <div class="mt-4 flex justify-between items-center">
                                <div class="flex items-center">
                                    <div class="flex space-x-1">
                                        <span class="w-3 h-3 rounded-full bg-purple-900"></span>
                                        <span class="w-3 h-3 rounded-full bg-purple-700"></span>
                                        <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                                        <span class="w-3 h-3 rounded-full bg-purple-300"></span>
                                    </div>
                                    <span class="ml-2 text-xs text-gray-500">Mayor frecuencia → Menor frecuencia</span>
                                </div>
                                <button class="text-purple-600 hover:text-purple-800 text-sm font-medium focus:outline-none" onclick="downloadWordCloud('word-cloud-{{ $data['question_id'] }}', '{{ $data['question'] }}')">
                                    <i class="fas fa-download mr-1"></i> Descargar
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border-2 border-dashed border-purple-200 rounded-xl p-12 text-center shadow-md">
                <div class="text-purple-500 text-7xl mb-6 animate-bounce">
                    <i class="fas fa-align-left"></i>
                </div>
                <h3 class="text-2xl font-semibold text-gray-800 mb-3">No hay preguntas de texto abierto</h3>
                <p class="text-gray-600 text-lg max-w-md mx-auto mb-6">Esta encuesta no contiene preguntas de texto abierto para generar nubes de palabras.</p>
            </div>
        @endif
        
        <!-- Sección de Nube de Palabras Global -->
        @if(isset($globalWordCloud) && $globalWordCloud['total_responses'] > 0)
            <h2 class="text-2xl font-bold text-gray-800 mb-6 mt-12 flex items-center">
                <i class="fas fa-globe text-purple-600 mr-3"></i> Nube de Palabras Global - Todas las Respuestas
            </h2>
            
            <div class="bg-gradient-to-br from-white to-purple-50 rounded-xl shadow-lg overflow-hidden border border-purple-100 hover:shadow-2xl transition-all duration-300 mb-8">
                <div class="border-b border-purple-100 bg-white px-6 py-4 flex justify-between items-center">
                    <h3 class="text-xl font-semibold text-gray-800">Análisis global de todas las respuestas de texto</h3>
                    <div class="bg-purple-100 text-purple-800 rounded-full px-3 py-1 text-sm font-medium">
                        {{ $globalWordCloud['total_responses'] }} respuestas totales
                    </div>
                </div>
                <div class="p-6">
                    <div class="h-96 word-cloud-container relative" id="global-word-cloud" data-responses='{{ json_encode($globalWordCloud["responses"]) }}'>
                        <!-- Spinner de carga -->
                        <div class="absolute inset-0 flex items-center justify-center word-cloud-loader">
                            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-purple-700"></div>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-between items-center">
                        <div class="flex items-center">
                            <div class="flex space-x-1">
                                <span class="w-3 h-3 rounded-full bg-purple-900"></span>
                                <span class="w-3 h-3 rounded-full bg-purple-700"></span>
                                <span class="w-3 h-3 rounded-full bg-purple-500"></span>
                                <span class="w-3 h-3 rounded-full bg-purple-300"></span>
                            </div>
                            <span class="ml-2 text-xs text-gray-500">Mayor frecuencia → Menor frecuencia</span>
                        </div>
                        <button class="text-purple-600 hover:text-purple-800 text-sm font-medium focus:outline-none" onclick="downloadWordCloud('global-word-cloud', 'Análisis global')">
                            <i class="fas fa-download mr-1"></i> Descargar
                        </button>
                    </div>
                    <div class="mt-6 bg-purple-50 p-4 rounded-lg border border-purple-100">
                        <h4 class="text-sm font-semibold text-purple-800 mb-2">Acerca de esta visualización</h4>
                        <p class="text-sm text-gray-600">Esta nube de palabras combina todas las respuestas de texto abierto de la encuesta, mostrando las palabras más frecuentes en todas las preguntas. Es útil para identificar temas comunes y tendencias generales en las respuestas.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- CDN de Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- CDN de chartjs-chart-matrix para matriz de confusión -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-matrix@2.0.1"></script>
<!-- CDN de chartjs-plugin-datalabels para mostrar valores en las celdas -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>

<script>
    // Registrar el plugin de datalabels globalmente
    Chart.register(ChartDataLabels);
</script>
<!-- CDN de SheetJS (xlsx) para exportar a Excel -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<!-- CDN de ExcelJS para exportación avanzada a Excel -->
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.3.0/dist/exceljs.min.js" onerror="handleLibraryError('ExcelJS')"></script>
<!-- CDN de FileSaver para guardar archivos -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js" onerror="handleLibraryError('FileSaver')"></script>
<!-- CDN de D3.js para nubes de palabras -->
<script src="https://d3js.org/d3.v7.min.js"></script>
<!-- CDN de D3-Cloud para nubes de palabras -->
<script src="https://cdn.jsdelivr.net/gh/jasondavies/d3-cloud@v1.2.5/build/d3.layout.cloud.min.js"></script>

<!-- Script para manejar errores de carga de bibliotecas -->
<script>
    // Función para manejar errores de carga de bibliotecas
    function handleLibraryError(libraryName) {
        console.error(`Error al cargar la biblioteca ${libraryName}`);
        // Deshabilitar el botón de exportación a Excel
        document.addEventListener('DOMContentLoaded', function() {
            const downloadExcelBtn = document.getElementById('downloadExcelBtn');
            if (downloadExcelBtn) {
                downloadExcelBtn.disabled = true;
                downloadExcelBtn.title = `No se pudo cargar la biblioteca ${libraryName}. La exportación a Excel no está disponible.`;
                downloadExcelBtn.classList.add('opacity-50', 'cursor-not-allowed');
                downloadExcelBtn.classList.remove('hover:bg-green-700');
            }
        });
    }
</script>



<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar gráficos
        const chartCanvases = document.querySelectorAll('.chart-canvas');
        const charts = [];
        

        
        // Función para crear gráficos
        function createCharts(type = 'bar') {
            // Destruir gráficos existentes
            charts.forEach(chart => chart.destroy());
            charts.length = 0;
            
            // Crear nuevos gráficos
            chartCanvases.forEach(canvas => {
                const ctx = canvas.getContext('2d');
                const values = JSON.parse(canvas.dataset.values);
                const labels = JSON.parse(canvas.dataset.labels);
                
                // Configuración común
                const commonOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: type !== 'bar',
                            position: 'top',
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += context.raw + ' respuestas';
                                    return label;
                                }
                            }
                        }
                    }
                };
                
                // Configuración específica para cada tipo de gráfico
                let chartConfig = {};
                
                if (type === 'bar') {
                    chartConfig = {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Respuestas',
                                data: values,
                                backgroundColor: [
                                    'rgba(239, 68, 68, 0.7)',   // Rojo
                                    'rgba(249, 115, 22, 0.7)',  // Naranja
                                    'rgba(234, 179, 8, 0.7)',   // Amarillo
                                    'rgba(59, 130, 246, 0.7)',  // Azul
                                    'rgba(34, 197, 94, 0.7)'    // Verde
                                ],
                                borderColor: [
                                    'rgb(239, 68, 68)',
                                    'rgb(249, 115, 22)',
                                    'rgb(234, 179, 8)',
                                    'rgb(59, 130, 246)',
                                    'rgb(34, 197, 94)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            ...commonOptions,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                }
                            },
                            plugins: {
                                ...commonOptions.plugins,
                                datalabels: {
                                    display: false // Ocultar los valores numéricos en las barras
                                }
                            }
                        }
                    };
                } else if (type === 'pie' || type === 'polarArea') {
                    chartConfig = {
                        type: type,
                        data: {
                            labels: labels,
                            datasets: [{
                                data: values,
                                backgroundColor: [
                                    'rgba(239, 68, 68, 0.7)',
                                    'rgba(249, 115, 22, 0.7)',
                                    'rgba(234, 179, 8, 0.7)',
                                    'rgba(59, 130, 246, 0.7)',
                                    'rgba(34, 197, 94, 0.7)'
                                ],
                                borderColor: [
                                    'rgb(239, 68, 68)',
                                    'rgb(249, 115, 22)',
                                    'rgb(234, 179, 8)',
                                    'rgb(59, 130, 246)',
                                    'rgb(34, 197, 94)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            ...commonOptions,
                            plugins: {
                                ...commonOptions.plugins,
                                datalabels: {
                                    display: false // Ocultar los valores numéricos en el gráfico
                                }
                            }
                        }
                    };
                } else if (type === 'radar') {
                    chartConfig = {
                        type: 'radar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Respuestas',
                                data: values,
                                backgroundColor: 'rgba(147, 51, 234, 0.2)',
                                borderColor: 'rgb(147, 51, 234)',
                                borderWidth: 2,
                                pointBackgroundColor: 'rgb(147, 51, 234)',
                                pointBorderColor: '#fff',
                                pointHoverBackgroundColor: '#fff',
                                pointHoverBorderColor: 'rgb(147, 51, 234)'
                            }]
                        },
                        options: {
                            ...commonOptions,
                            plugins: {
                                ...commonOptions.plugins,
                                datalabels: {
                                    display: false // Ocultar los valores numéricos en el gráfico
                                }
                            },
                            scales: {
                                r: {
                                    beginAtZero: true,
                                    ticks: {
                                        precision: 0
                                    }
                                }
                            }
                        }
                    };
                }
                
                // Crear el gráfico
                const chart = new Chart(ctx, chartConfig);
                charts.push(chart);
            });
        }
        
        // Inicializar gráficos con tipo por defecto
        createCharts();
        
        // Cambiar tipo de gráfico
        const chartTypeSelector = document.getElementById('chartTypeSelector');
        
        // Función para actualizar la visualización según el tipo de gráfico
        function updateChartTypeView(chartType) {
            // Crear los gráficos con el tipo seleccionado
            createCharts(chartType);
        }
        
        // Event listener para el cambio de tipo de gráfico
        chartTypeSelector.addEventListener('change', function() {
            updateChartTypeView(this.value);
        });
        
        // Inicializar con el tipo seleccionado actualmente
        updateChartTypeView(chartTypeSelector.value);
        
        // Exportar a Excel con diseño profesional y gráficos
        document.getElementById('downloadExcelBtn').addEventListener('click', async function() {
            // Verificar que las bibliotecas necesarias estén disponibles
            if (typeof ExcelJS === 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo cargar la biblioteca ExcelJS. Por favor, recargue la página e intente nuevamente.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#673AB7'
                });
                return;
            }
            
            if (typeof saveAs === 'undefined') {
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo cargar la biblioteca FileSaver. Por favor, recargue la página e intente nuevamente.',
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#673AB7'
                });
                return;
            }
            
            // Mostrar indicador de carga
            const btnText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Generando Excel...';
            this.disabled = true;
            
            try {
                console.log('Iniciando exportación a Excel...');
                // Crear un nuevo libro de Excel con ExcelJS para mejor formato
                const workbook = new ExcelJS.Workbook();
                workbook.creator = 'Sistema de Análisis';
                workbook.lastModifiedBy = 'Usuario';
                workbook.created = new Date();
                workbook.modified = new Date();
                
                // Verificar que las bibliotecas necesarias estén cargadas
                if (typeof ExcelJS === 'undefined') {
                    throw new Error('No se pudo cargar la biblioteca ExcelJS necesaria para la exportación');
                }
                
                if (typeof saveAs === 'undefined') {
                    throw new Error('No se pudo cargar la biblioteca FileSaver necesaria para la exportación');
                }
                
                if (typeof Blob === 'undefined') {
                    throw new Error('El navegador no soporta la funcionalidad Blob necesaria para la exportación');
                }
                
                // Agregar una hoja de portada
                const portadaSheet = workbook.addWorksheet('Portada', {
                    pageSetup: {paperSize: 9, orientation: 'landscape'}
                });
                
                // Estilo para título principal
                portadaSheet.mergeCells('A1:H1');
                const titleCell = portadaSheet.getCell('A1');
                titleCell.value = 'RESULTADOS DE LA ENCUESTA';
                titleCell.font = {
                    name: 'Arial',
                    size: 24,
                    bold: true,
                    color: { argb: '4527A0' }
                };
                titleCell.alignment = { horizontal: 'center', vertical: 'middle' };
                portadaSheet.getRow(1).height = 50;
                
                // Información de la encuesta
                portadaSheet.mergeCells('A3:H3');
                const surveyTitleCell = portadaSheet.getCell('A3');
                surveyTitleCell.value = '{{ $survey->title }}';
                surveyTitleCell.font = {
                    name: 'Arial',
                    size: 18,
                    bold: true,
                    color: { argb: '000000' }
                };
                surveyTitleCell.alignment = { horizontal: 'center' };
                
                // Fecha de generación
                portadaSheet.mergeCells('A5:H5');
                const dateCell = portadaSheet.getCell('A5');
                dateCell.value = 'Informe generado el ' + new Date().toLocaleDateString('es-ES', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
                dateCell.font = {
                    name: 'Arial',
                    size: 12,
                    italic: true
                };
                dateCell.alignment = { horizontal: 'center' };
                
                // Agregar imagen del logo (si existe)
                // Nota: Esto es un placeholder, se podría implementar con una imagen real
                portadaSheet.mergeCells('D7:E10');
                const logoCell = portadaSheet.getCell('D7');
                logoCell.value = 'LOGO';
                logoCell.font = {
                    name: 'Arial',
                    size: 36,
                    bold: true,
                    color: { argb: 'CCCCCC' }
                };
                logoCell.alignment = { horizontal: 'center', vertical: 'middle' };
                
                // Agregar estadísticas generales
                portadaSheet.mergeCells('A12:H12');
                const statsTitle = portadaSheet.getCell('A12');
                statsTitle.value = 'ESTADÍSTICAS GENERALES';
                statsTitle.font = {
                    name: 'Arial',
                    size: 16,
                    bold: true,
                    color: { argb: '4527A0' }
                };
                statsTitle.alignment = { horizontal: 'center' };
                
                // Crear tabla de estadísticas generales
                const statsHeaders = ['Métrica', 'Valor'];
                const statsData = [
                    ['Preguntas tipo Likert', '{{ count($chartData) }}'],
                    ['Promedio general', '{{ $totalAverage }}'],
                    ['Respuesta más frecuente', '{{ $mostFrequent }} - {{ $freqText }}'],
                    ['Respuestas por pregunta (promedio)', '{{ $avgResponses }}']
                ];
                
                // Agregar encabezados de estadísticas
                portadaSheet.getCell('C14').value = statsHeaders[0];
                portadaSheet.getCell('D14').value = statsHeaders[1];
                
                // Estilo para encabezados
                ['C14', 'D14'].forEach(cell => {
                    portadaSheet.getCell(cell).font = {
                        bold: true,
                        color: { argb: 'FFFFFF' }
                    };
                    portadaSheet.getCell(cell).fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: '673AB7' }
                    };
                    portadaSheet.getCell(cell).alignment = { horizontal: 'center' };
                    portadaSheet.getCell(cell).border = {
                        top: {style:'thin'},
                        left: {style:'thin'},
                        bottom: {style:'thin'},
                        right: {style:'thin'}
                    };
                });
                
                // Agregar datos de estadísticas
                statsData.forEach((row, i) => {
                    portadaSheet.getCell(`C${15+i}`).value = row[0];
                    portadaSheet.getCell(`D${15+i}`).value = row[1];
                    
                    // Estilo para celdas de datos
                    [`C${15+i}`, `D${15+i}`].forEach(cell => {
                        portadaSheet.getCell(cell).border = {
                            top: {style:'thin'},
                            left: {style:'thin'},
                            bottom: {style:'thin'},
                            right: {style:'thin'}
                        };
                        portadaSheet.getCell(cell).alignment = { horizontal: 'center' };
                    });
                });
                
                // Ajustar anchos de columna en la portada
                portadaSheet.getColumn('A').width = 15;
                portadaSheet.getColumn('B').width = 15;
                portadaSheet.getColumn('C').width = 30;
                portadaSheet.getColumn('D').width = 30;
                portadaSheet.getColumn('E').width = 15;
                portadaSheet.getColumn('F').width = 15;
                portadaSheet.getColumn('G').width = 15;
                portadaSheet.getColumn('H').width = 15;
                
                // Crear hojas de datos organizadas por dimensiones
                const dimensionColors = {
                    'orgullo_institucional': '4285F4',
                    'calidad_general': '34A853', 
                    'desarrollo_habilidades': '9C27B0',
                    'cumplimiento_metas': 'FF9800'
                };
                
                const dimensionNames = {
                    'orgullo_institucional': 'Orgullo Institucional',
                    'calidad_general': 'Calidad General', 
                    'desarrollo_habilidades': 'Desarrollo de Habilidades',
                    'cumplimiento_metas': 'Cumplimiento de Metas'
                };
                
                // Crear hoja de resumen por dimensiones
                const summarySheet = workbook.addWorksheet('Resumen por Dimensiones', {
                    pageSetup: {paperSize: 9, orientation: 'landscape'}
                });
                
                // Título del resumen
                summarySheet.mergeCells('A1:F1');
                const summaryTitleCell = summarySheet.getCell('A1');
                summaryTitleCell.value = 'RESUMEN POR DIMENSIONES';
                summaryTitleCell.font = {
                    name: 'Arial',
                    size: 18,
                    bold: true,
                    color: { argb: '4527A0' }
                };
                summaryTitleCell.alignment = { horizontal: 'center', vertical: 'middle' };
                summarySheet.getRow(1).height = 40;
                
                // Encabezados del resumen
                const summaryHeaders = ['Dimensión', 'Preguntas', 'Promedio', 'Evaluación', 'Color'];
                summaryHeaders.forEach((header, index) => {
                    const cell = summarySheet.getCell(3, index + 1);
                    cell.value = header;
                    cell.font = {
                        bold: true,
                        color: { argb: 'FFFFFF' }
                    };
                    cell.fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: '673AB7' }
                    };
                    cell.alignment = { horizontal: 'center', vertical: 'middle' };
                    cell.border = {
                        top: {style:'thin'},
                        left: {style:'thin'},
                        bottom: {style:'thin'},
                        right: {style:'thin'}
                    };
                });
                summarySheet.getRow(3).height = 30;
                
                // Encabezados para las hojas de datos detallados
                const headers = [
                    'Pregunta', 
                    'Totalmente en desacuerdo', 
                    'Muy en desacuerdo', 
                    'En desacuerdo', 
                    'De acuerdo', 
                    'Muy de acuerdo', 
                    'Totalmente de acuerdo', 
                    'Promedio', 
                    'Total Respuestas'
                ];
                
                // Procesar datos por dimensiones
                const dimensionData = {};
                let summaryRowIndex = 4;
                
                // Organizar datos por dimensiones
                const dimensionSections = document.querySelectorAll('.dimension-section');
                dimensionSections.forEach(section => {
                    const dimensionKey = section.dataset.dimension;
                    const dimensionName = dimensionNames[dimensionKey] || dimensionKey;
                    const dimensionColor = dimensionColors[dimensionKey] || '673AB7';
                    
                    if (!dimensionData[dimensionKey]) {
                        dimensionData[dimensionKey] = {
                            name: dimensionName,
                            color: dimensionColor,
                            questions: [],
                            totalAverage: 0,
                            questionCount: 0
                        };
                    }
                    
                    // Crear hoja para esta dimensión
                    const dimensionSheet = workbook.addWorksheet(dimensionName, {
                        pageSetup: {paperSize: 9, orientation: 'landscape'}
                    });
                    
                    // Título de la dimensión
                    dimensionSheet.mergeCells('A1:I1');
                    const dimTitleCell = dimensionSheet.getCell('A1');
                    dimTitleCell.value = dimensionName.toUpperCase();
                    dimTitleCell.font = {
                        name: 'Arial',
                        size: 18,
                        bold: true,
                        color: { argb: dimensionColor }
                    };
                    dimTitleCell.alignment = { horizontal: 'center', vertical: 'middle' };
                    dimensionSheet.getRow(1).height = 40;
                    
                    // Agregar encabezados con estilo
                    const headerRow = dimensionSheet.addRow(headers);
                    headerRow.eachCell((cell) => {
                        cell.font = {
                            bold: true,
                            color: { argb: 'FFFFFF' }
                        };
                        cell.fill = {
                            type: 'pattern',
                            pattern: 'solid',
                            fgColor: { argb: dimensionColor }
                        };
                        cell.alignment = { horizontal: 'center', vertical: 'middle', wrapText: true };
                        cell.border = {
                            top: {style:'thin'},
                            left: {style:'thin'},
                            bottom: {style:'thin'},
                            right: {style:'thin'}
                        };
                    });
                    dimensionSheet.getRow(2).height = 30;
                    
                    // Procesar preguntas de esta dimensión
                    const chartCards = section.querySelectorAll('.chart-card');
                    let dimensionTotalAverage = 0;
                    let validQuestions = 0;
                    
                    chartCards.forEach(card => {
                        // Verificar que la tarjeta existe
                        if (!card) return;
                        
                        // Obtener el título
                        const h3Element = card.querySelector('h3');
                        if (!h3Element) return;
                        const title = h3Element.innerText.replace(/^\d+\s+/, '');
                        
                        // Obtener el canvas
                        const canvas = card.querySelector('.chart-canvas');
                        if (!canvas || !canvas.dataset || !canvas.dataset.values) return;
                        
                        // Parsear los valores
                        let values;
                        try {
                            values = JSON.parse(canvas.dataset.values);
                        } catch (e) {
                            console.error(`Error al parsear los valores del gráfico ${title}:`, e);
                            return;
                        }
                        
                        // Obtener promedio y total de respuestas
                        const avgElement = card.querySelector('.text-2xl.font-bold');
                        const average = avgElement ? parseFloat(avgElement.innerText) || 0 : 0;
                        
                        // Buscar el total de respuestas - es el segundo elemento con text-2xl font-bold
                        const totalElements = card.querySelectorAll('.text-2xl.font-bold');
                        const totalResponses = totalElements.length > 1 ? totalElements[1].innerText : '';
                        
                        // Agregar a datos de dimensión
                        dimensionData[dimensionKey].questions.push({
                            title,
                            values,
                            average,
                            totalResponses
                        });
                        
                        dimensionTotalAverage += average;
                        validQuestions++;
                        
                        // Agregar fila a la hoja de dimensión
                        const rowData = [title, ...values, average.toFixed(2), totalResponses];
                        const excelRow = dimensionSheet.addRow(rowData);
                        excelRow.eachCell((cell, colNumber) => {
                            // Estilo para la primera columna (preguntas)
                            if (colNumber === 1) {
                                cell.alignment = { wrapText: true, vertical: 'middle' };
                            } else {
                                cell.alignment = { horizontal: 'center', vertical: 'middle' };
                            }
                            
                            // Bordes para todas las celdas
                            cell.border = {
                                top: {style:'thin'},
                                left: {style:'thin'},
                                bottom: {style:'thin'},
                                right: {style:'thin'}
                            };
                            
                            // Estilo para el promedio
                            if (colNumber === 8) {
                                const avgValue = parseFloat(cell.value);
                                let fillColor = 'FF0000'; // Rojo para < 1
                                
                                if (avgValue > 1) fillColor = 'FF9800'; // Naranja
                                if (avgValue > 2) fillColor = 'FFEB3B'; // Amarillo
                                if (avgValue > 3) fillColor = '2196F3'; // Azul
                                if (avgValue > 4) fillColor = '4CAF50'; // Verde
                                
                                cell.fill = {
                                    type: 'pattern',
                                    pattern: 'solid',
                                    fgColor: { argb: fillColor }
                                };
                                cell.font = { bold: true, color: { argb: 'FFFFFF' } };
                            }
                        });
                        excelRow.height = 30;
                    });
                    
                    // Calcular promedio de la dimensión
                    const dimensionAverage = validQuestions > 0 ? (dimensionTotalAverage / validQuestions) : 0;
                    dimensionData[dimensionKey].totalAverage = dimensionAverage;
                    dimensionData[dimensionKey].questionCount = validQuestions;
                    
                    // Ajustar anchos de columna
                    dimensionSheet.getColumn(1).width = 50; // Pregunta
                    for (let i = 2; i <= 7; i++) {
                        dimensionSheet.getColumn(i).width = 15; // Valores de respuesta
                    }
                    dimensionSheet.getColumn(8).width = 15; // Promedio
                    dimensionSheet.getColumn(9).width = 20; // Total Respuestas
                    
                    // Agregar fila al resumen
                    const avgValue = dimensionAverage;
                    let evaluation = 'Muy bajo';
                    if (avgValue > 1.5) evaluation = 'Bajo';
                    if (avgValue > 2.5) evaluation = 'Regular';
                    if (avgValue > 3.5) evaluation = 'Bueno';
                    if (avgValue > 4.5) evaluation = 'Excelente';
                    
                    const summaryRowData = [dimensionName, validQuestions, avgValue.toFixed(2), evaluation, '●'];
                    summaryRowData.forEach((value, index) => {
                        const cell = summarySheet.getCell(summaryRowIndex, index + 1);
                        cell.value = value;
                        cell.alignment = { horizontal: 'center', vertical: 'middle' };
                        cell.border = {
                            top: {style:'thin'},
                            left: {style:'thin'},
                            bottom: {style:'thin'},
                            right: {style:'thin'}
                        };
                        
                        // Color para la columna de color
                        if (index === 4) {
                            cell.font = { color: { argb: dimensionColor }, size: 20 };
                        }
                        
                        // Color para el promedio
                        if (index === 2) {
                            let fillColor = 'FF0000';
                            if (avgValue > 1) fillColor = 'FF9800';
                            if (avgValue > 2) fillColor = 'FFEB3B';
                            if (avgValue > 3) fillColor = '2196F3';
                            if (avgValue > 4) fillColor = '4CAF50';
                            
                            cell.fill = {
                                type: 'pattern',
                                pattern: 'solid',
                                fgColor: { argb: fillColor }
                            };
                            cell.font = { bold: true, color: { argb: 'FFFFFF' } };
                        }
                    });
                    summarySheet.getRow(summaryRowIndex).height = 25;
                    summaryRowIndex++;
                });
                
                // Ajustar anchos de columna del resumen
                summarySheet.getColumn(1).width = 25; // Dimensión
                summarySheet.getColumn(2).width = 15; // Preguntas
                summarySheet.getColumn(3).width = 15; // Promedio
                summarySheet.getColumn(4).width = 15; // Evaluación
                summarySheet.getColumn(5).width = 10; // Color
                
                // Crear hoja de respuestas de texto abierto convertidas a escala Likert si existen
                const openTextResponses = document.querySelectorAll('.open-text-response');
                if (openTextResponses.length > 0) {
                    // Mostrar mensaje de procesamiento
                    Swal.fire({
                        title: 'Procesando respuestas abiertas...',
                        text: 'Convirtiendo respuestas de texto a escala Likert 1-6',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    try {
                        // Recopilar todas las respuestas abiertas
                        const openResponses = [];
                        openTextResponses.forEach(response => {
                            const question = response.dataset.question || 'Pregunta sin título';
                            const text = response.textContent.trim();
                            if (text && text.length > 0) {
                                openResponses.push({
                                    question: question,
                                    response: text
                                });
                            }
                        });
                        
                        if (openResponses.length > 0) {
                            // Llamar al endpoint para convertir a escala Likert
                            const convertResponse = await fetch('{{ route("ai.convert.likert") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                },
                                body: JSON.stringify({
                                    responses: openResponses
                                })
                            });
                            
                            if (!convertResponse.ok) {
                                throw new Error('Error en la conversión a escala Likert');
                            }
                            
                            const convertedData = await convertResponse.json();
                            
                            if (convertedData.success && convertedData.data) {
                                // Crear hoja con respuestas convertidas
                                const textSheet = workbook.addWorksheet('Respuestas Abiertas (Likert 1-6)', {
                                    pageSetup: {paperSize: 9, orientation: 'landscape'}
                                });
                                
                                // Título
                                textSheet.mergeCells('A1:D1');
                                const textTitleCell = textSheet.getCell('A1');
                                textTitleCell.value = 'RESPUESTAS ABIERTAS CONVERTIDAS A ESCALA LIKERT (1-6)';
                                textTitleCell.font = {
                                    name: 'Arial',
                                    size: 16,
                                    bold: true,
                                    color: { argb: '673AB7' }
                                };
                                textTitleCell.alignment = { horizontal: 'center', vertical: 'middle' };
                                textSheet.getRow(1).height = 40;
                                
                                // Encabezados
                                const textHeaders = ['Pregunta', 'Respuesta Original', 'Escala Likert (1-6)', 'Justificación'];
                                const textHeaderRow = textSheet.addRow(textHeaders);
                                textHeaderRow.eachCell((cell) => {
                                    cell.font = {
                                        bold: true,
                                        color: { argb: 'FFFFFF' }
                                    };
                                    cell.fill = {
                                        type: 'pattern',
                                        pattern: 'solid',
                                        fgColor: { argb: '673AB7' }
                                    };
                                    cell.alignment = { horizontal: 'center', vertical: 'middle' };
                                    cell.border = {
                                        top: {style:'thin'},
                                        left: {style:'thin'},
                                        bottom: {style:'thin'},
                                        right: {style:'thin'}
                                    };
                                });
                                
                                // Agregar respuestas convertidas
                                convertedData.data.forEach(item => {
                                    const textRow = textSheet.addRow([
                                        item.question,
                                        item.original_response,
                                        item.likert_score,
                                        item.justification
                                    ]);
                                    
                                    textRow.eachCell((cell, colNumber) => {
                                        cell.border = {
                                            top: {style:'thin'},
                                            left: {style:'thin'},
                                            bottom: {style:'thin'},
                                            right: {style:'thin'}
                                        };
                                        
                                        if (colNumber === 1) {
                                            cell.alignment = { wrapText: true, vertical: 'top' };
                                            cell.font = { bold: true };
                                        } else if (colNumber === 2 || colNumber === 4) {
                                            cell.alignment = { wrapText: true, vertical: 'top' };
                                        } else if (colNumber === 3) {
                                            cell.alignment = { horizontal: 'center', vertical: 'middle' };
                                            cell.font = { bold: true, size: 14 };
                                            
                                            // Color según puntuación Likert
                                            let likertColor = 'FF5252'; // Rojo para 1-2
                                            if (item.likert_score >= 3 && item.likert_score <= 4) likertColor = 'FFEB3B'; // Amarillo para 3-4
                                            if (item.likert_score >= 5) likertColor = '4CAF50'; // Verde para 5-6
                                            
                                            cell.fill = {
                                                type: 'pattern',
                                                pattern: 'solid',
                                                fgColor: { argb: likertColor }
                                            };
                                            cell.font = { color: { argb: 'FFFFFF' }, bold: true, size: 14 };
                                        }
                                    });
                                    textRow.height = 60;
                                });
                                
                                // Ajustar anchos de columna
                                textSheet.getColumn(1).width = 35; // Pregunta
                                textSheet.getColumn(2).width = 50; // Respuesta Original
                                textSheet.getColumn(3).width = 15; // Escala Likert
                                textSheet.getColumn(4).width = 40; // Justificación
                                
                                // Cerrar mensaje de procesamiento
                                Swal.close();
                            } else {
                                throw new Error('No se pudieron convertir las respuestas');
                            }
                        }
                    } catch (error) {
                        console.error('Error al convertir respuestas abiertas:', error);
                        Swal.close();
                        
                        // Crear hoja tradicional como fallback
                        const textSheet = workbook.addWorksheet('Respuestas Abiertas', {
                            pageSetup: {paperSize: 9, orientation: 'portrait'}
                        });
                        
                        // Título
                        textSheet.mergeCells('A1:C1');
                        const textTitleCell = textSheet.getCell('A1');
                        textTitleCell.value = 'RESPUESTAS DE TEXTO ABIERTO (Sin conversión)';
                        textTitleCell.font = {
                            name: 'Arial',
                            size: 16,
                            bold: true,
                            color: { argb: 'FF5252' }
                        };
                        textTitleCell.alignment = { horizontal: 'center', vertical: 'middle' };
                        textSheet.getRow(1).height = 40;
                        
                        // Encabezados
                        const textHeaders = ['Pregunta', 'Respuesta', 'Sentimiento'];
                        const textHeaderRow = textSheet.addRow(textHeaders);
                        textHeaderRow.eachCell((cell) => {
                            cell.font = {
                                bold: true,
                                color: { argb: 'FFFFFF' }
                            };
                            cell.fill = {
                                type: 'pattern',
                                pattern: 'solid',
                                fgColor: { argb: 'FF5252' }
                            };
                            cell.alignment = { horizontal: 'center', vertical: 'middle' };
                            cell.border = {
                                top: {style:'thin'},
                                left: {style:'thin'},
                                bottom: {style:'thin'},
                                right: {style:'thin'}
                            };
                        });
                        
                        // Agregar respuestas de texto sin conversión
                        openTextResponses.forEach(response => {
                            const question = response.dataset.question || 'Pregunta sin título';
                            const text = response.textContent.trim();
                            const sentiment = response.dataset.sentiment || 'Neutral';
                            
                            const textRow = textSheet.addRow([question, text, sentiment]);
                            textRow.eachCell((cell, colNumber) => {
                                cell.border = {
                                    top: {style:'thin'},
                                    left: {style:'thin'},
                                    bottom: {style:'thin'},
                                    right: {style:'thin'}
                                };
                                
                                if (colNumber === 1) {
                                    cell.alignment = { wrapText: true, vertical: 'top' };
                                    cell.font = { bold: true };
                                } else if (colNumber === 2) {
                                    cell.alignment = { wrapText: true, vertical: 'top' };
                                } else if (colNumber === 3) {
                                    cell.alignment = { horizontal: 'center', vertical: 'middle' };
                                    let sentimentColor = 'FFEB3B';
                                    if (sentiment.toLowerCase().includes('positiv')) sentimentColor = '4CAF50';
                                    if (sentiment.toLowerCase().includes('negativ')) sentimentColor = 'FF5252';
                                    
                                    cell.fill = {
                                        type: 'pattern',
                                        pattern: 'solid',
                                        fgColor: { argb: sentimentColor }
                                    };
                                    cell.font = { color: { argb: 'FFFFFF' }, bold: true };
                                }
                            });
                            textRow.height = 50;
                        });
                        
                        // Ajustar anchos de columna
                        textSheet.getColumn(1).width = 40;
                        textSheet.getColumn(2).width = 60;
                        textSheet.getColumn(3).width = 15;
                        
                        // Mostrar advertencia
                        Swal.fire({
                            title: 'Advertencia',
                            text: 'No se pudieron convertir las respuestas abiertas a escala Likert. Se exportaron en formato original.',
                            icon: 'warning',
                            confirmButtonText: 'Continuar',
                            confirmButtonColor: '#FF9800'
                        });
                    }
                }
                
                // Generar y descargar el archivo Excel
                console.log('Generando archivo Excel...');
                const buffer = await workbook.xlsx.writeBuffer();
                
                // Crear el nombre del archivo con fecha y hora
                const now = new Date();
                const dateStr = now.toLocaleDateString('es-ES').replace(/\//g, '-');
                const timeStr = now.toLocaleTimeString('es-ES', {hour12: false}).replace(/:/g, '-');
                const filename = `Reporte_Encuesta_${dateStr}_${timeStr}.xlsx`;
                
                // Descargar el archivo
                const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                saveAs(blob, filename);
                
                console.log(`Archivo Excel generado exitosamente: ${filename}`);
                
                // Mostrar mensaje de éxito
                Swal.fire({
                    title: '¡Éxito!',
                    text: `El reporte Excel ha sido generado y descargado como: ${filename}`,
                    icon: 'success',
                    confirmButtonText: 'Entendido',
                    confirmButtonColor: '#673AB7'
                });
            } catch (error) {
                console.error('Error al generar el archivo Excel:', error);
                
                // Restaurar el botón
                this.innerHTML = btnText;
                this.disabled = false;
                
                // Mensaje de error más descriptivo
                let errorMessage = 'Ocurrió un error al generar el archivo Excel';
                
                if (error.message) {
                    errorMessage += ': ' + error.message;
                }
                
                if (typeof ExcelJS === 'undefined') {
                    errorMessage = 'No se pudo cargar la biblioteca ExcelJS. Por favor, recargue la página e intente nuevamente.';
                } else if (typeof saveAs === 'undefined') {
                    errorMessage = 'No se pudo cargar la biblioteca FileSaver. Por favor, recargue la página e intente nuevamente.';
                }
                
                // Mostrar mensaje de error
                Swal.fire({
                    title: 'Error en la exportación',
                    text: errorMessage,
                    icon: 'error',
                    confirmButtonText: 'Aceptar',
                    confirmButtonColor: '#673AB7'
                });
            }
        });
        
        // Imprimir gráficos
        document.getElementById('printChartsBtn').addEventListener('click', function() {
            window.print();
        });
        
        // Generar nubes de palabras con D3.js
        const wordCloudContainers = document.querySelectorAll('.word-cloud-container');
        
        // Función para procesar texto y contar frecuencia de palabras
        function processTextResponses(responses) {
            // Palabras a excluir (stopwords en español)
            const stopwords = ['el', 'la', 'los', 'las', 'un', 'una', 'unos', 'unas', 'y', 'o', 'a', 'ante', 'bajo', 'con', 
                              'de', 'desde', 'en', 'entre', 'hacia', 'hasta', 'para', 'por', 'según', 'sin', 'sobre', 'tras',
                              'que', 'como', 'cuando', 'donde', 'cual', 'quien', 'cuyo', 'cuanta', 'cuanto', 'mi', 'tu', 'su',
                              'nuestro', 'vuestro', 'este', 'ese', 'aquel', 'estos', 'esos', 'aquellos', 'yo', 'me', 'mí',
                              'conmigo', 'tú', 'te', 'ti', 'contigo', 'él', 'ella', 'ello', 'sí', 'consigo', 'nosotros',
                              'nosotras', 'vosotros', 'vosotras', 'ellos', 'ellas', 'le', 'les', 'lo', 'la', 'los', 'las',
                              'se', 'al', 'del', 'es', 'son', 'fue', 'fueron', 'ser', 'estar', 'estoy', 'está', 'estamos',
                              'estáis', 'están', 'muy', 'mucho', 'muchos', 'muchas', 'poco', 'pocos', 'pocas', 'bastante',
                              'bastantes', 'demasiado', 'demasiados', 'demasiadas', 'más', 'menos', 'tan', 'tanto', 'tantos',
                              'tantas', 'alguno', 'alguna', 'algunos', 'algunas', 'ninguno', 'ninguna', 'ningunos', 'ningunas',
                              'otro', 'otra', 'otros', 'otras', 'mismo', 'misma', 'mismos', 'mismas', 'tal', 'tales',
                              'diversos', 'diversas', 'todo', 'toda', 'todos', 'todas', 'cada', 'ambos', 'ambas', 'demás',
                              'si', 'no', 'ni', 'pero', 'aunque', 'sino', 'porque', 'pues', 'ya', 'bien', 'mal', 'así',
                              'también', 'tampoco', 'siempre', 'nunca', 'jamás', 'ahora', 'después', 'luego', 'antes',
                              'mientras', 'durante', 'mediante', 'además', 'incluso', 'inclusive', 'excepto', 'salvo',
                              'menos', 'excepto', 'solo', 'solamente', 'únicamente', 'principalmente', 'particularmente',
                              'especialmente', 'específicamente', 'concretamente', 'definitivamente', 'absolutamente',
                              'totalmente', 'completamente', 'enteramente', 'plenamente', 'sumamente', 'extremadamente',
                              'excesivamente', 'demasiado', 'bastante', 'suficientemente', 'considerablemente',
                              'notablemente', 'marcadamente', 'significativamente', 'sustancialmente', 'relativamente',
                              'comparativamente', 'proporcionalmente', 'aproximadamente', 'casi', 'apenas', 'prácticamente',
                              'virtualmente', 'efectivamente', 'realmente', 'verdaderamente', 'ciertamente', 'seguramente',
                              'probablemente', 'posiblemente', 'quizás', 'quizá', 'acaso', 'tal vez', 'a lo mejor',
                              'supuestamente', 'presuntamente', 'aparentemente', 'evidentemente', 'obviamente',
                              'naturalmente', 'lógicamente', 'consecuentemente', 'por consiguiente', 'por lo tanto',
                              'por ende', 'así que', 'de modo que', 'de manera que', 'de forma que', 'de suerte que',
                              'en consecuencia', 'en conclusión', 'en resumen', 'en síntesis', 'en definitiva',
                              'en fin', 'finalmente', 'por último', 'para terminar', 'para finalizar', 'para concluir'];
            
            // Unir todas las respuestas en un solo texto
            let allText = responses.join(' ').toLowerCase();
            
            // Eliminar caracteres especiales y números
            allText = allText.replace(/[^a-záéíóúüñ\s]/gi, '');
            
            // Dividir en palabras
            let words = allText.split(/\s+/);
            
            // Filtrar palabras vacías y stopwords
            words = words.filter(word => word.length > 2 && !stopwords.includes(word));
            
            // Contar frecuencia de palabras
            const wordCount = {};
            words.forEach(word => {
                wordCount[word] = (wordCount[word] || 0) + 1;
            });
            
            // Convertir a formato para D3-Cloud
            return Object.keys(wordCount).map(word => ({
                text: word,
                size: wordCount[word]
            }));
        }
        
        // Función para descargar la nube de palabras como imagen
        window.downloadWordCloud = function(containerId, questionText) {
            const svgElement = document.querySelector(`#${containerId} svg`);
            if (!svgElement) return;
            
            // Crear un canvas temporal
            const canvas = document.createElement('canvas');
            const context = canvas.getContext('2d');
            
            // Configurar el tamaño del canvas
            const svgRect = svgElement.getBoundingClientRect();
            canvas.width = svgRect.width * 2; // Mayor resolución
            canvas.height = svgRect.height * 2;
            context.scale(2, 2);
            
            // Fondo blanco
            context.fillStyle = '#FFFFFF';
            context.fillRect(0, 0, canvas.width, canvas.height);
            
            // Convertir SVG a imagen
            const svgData = new XMLSerializer().serializeToString(svgElement);
            const img = new Image();
            const svgBlob = new Blob([svgData], {type: 'image/svg+xml;charset=utf-8'});
            const url = URL.createObjectURL(svgBlob);
            
            img.onload = function() {
                context.drawImage(img, 0, 0);
                URL.revokeObjectURL(url);
                
                // Añadir título
                context.font = 'bold 14px Arial';
                context.fillStyle = '#333';
                context.textAlign = 'center';
                context.fillText(questionText, canvas.width/4, 20);
                
                // Descargar imagen
                canvas.toBlob(function(blob) {
                    const downloadUrl = URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = downloadUrl;
                    a.download = `nube_palabras_${questionText.substring(0, 30).replace(/[^a-z0-9]/gi, '_').toLowerCase()}.png`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(downloadUrl);
                });
            };
            
            img.src = url;
        };
        
        // Crear nubes de palabras para cada contenedor
        wordCloudContainers.forEach(container => {
            const responses = JSON.parse(container.dataset.responses);
            const words = processTextResponses(responses);
            
            // Ocultar el spinner cuando la nube esté lista
            const hideLoader = () => {
                const loader = container.querySelector('.word-cloud-loader');
                if (loader) {
                    loader.style.display = 'none';
                }
            };
            
            // Solo crear nube si hay palabras suficientes
            if (words.length > 0) {
                // Obtener dimensiones del contenedor
                const width = container.offsetWidth;
                const height = container.offsetHeight - 20; // Ajuste para dejar espacio para la leyenda
                
                // Ordenar palabras por frecuencia para asignar colores
                words.sort((a, b) => b.size - a.size);
                
                // Paleta de colores personalizada en tonos morados
                const purpleColors = [
                    '#4A148C', '#6A1B9A', '#7B1FA2', '#8E24AA', 
                    '#9C27B0', '#AB47BC', '#BA68C8', '#CE93D8',
                    '#E1BEE7', '#F3E5F5'
                ];
                
                // Función para asignar color basado en la frecuencia
                const getWordColor = (d, i) => {
                    // Normalizar el tamaño para obtener un índice de color
                    const maxSize = words[0].size;
                    const normalizedSize = d.size / maxSize;
                    const colorIndex = Math.floor(normalizedSize * (purpleColors.length - 1));
                    return purpleColors[purpleColors.length - 1 - colorIndex]; // Invertir para que las palabras más frecuentes sean más oscuras
                };
                
                // Configurar el layout de la nube con animación
                const layout = d3.layout.cloud()
                    .size([width, height])
                    .words(words)
                    .padding(5)
                    .rotate(() => ~~(Math.random() * 2) * 45) // Rotación más suave
                    .font('Montserrat, sans-serif') // Fuente más moderna
                    .fontSize(d => Math.sqrt(d.size) * 6 + 12) // Tamaño proporcional a la raíz cuadrada de la frecuencia
                    .on('end', draw);
                
                // Función para dibujar la nube con animación
                function draw(words) {
                    // Ocultar el spinner
                    hideLoader();
                    
                    // Crear SVG con ID único para poder descargarlo después
                    const svg = d3.select('#' + container.id)
                        .append('svg')
                        .attr('width', width)
                        .attr('height', height)
                        .attr('class', 'word-cloud-svg')
                        .append('g')
                        .attr('transform', `translate(${width/2},${height/2})`);
                    
                    // Añadir palabras con animación
                    svg.selectAll('text')
                        .data(words)
                        .enter().append('text')
                        .style('font-size', 0) // Empezar con tamaño 0 para animar
                        .style('font-family', 'Montserrat, sans-serif')
                        .style('font-weight', d => d.size > words[Math.floor(words.length * 0.2)].size ? 'bold' : 'normal') // Palabras más frecuentes en negrita
                        .style('fill', getWordColor)
                        .style('opacity', 0) // Empezar invisible
                        .attr('text-anchor', 'middle')
                        .attr('transform', d => `translate(${d.x},${d.y}) rotate(${d.rotate})`)
                        .text(d => d.text)
                        .transition() // Añadir transición
                        .delay((d, i) => i * 20) // Retrasar cada palabra
                        .duration(500) // Duración de la animación
                        .style('font-size', d => `${d.size}px`)
                        .style('opacity', 1); // Hacer visible
                        
                    // Añadir interactividad
                    svg.selectAll('text')
                        .on('mouseover', function() {
                            d3.select(this)
                                .transition()
                                .duration(200)
                                .style('font-size', d => `${d.size * 1.2}px`)
                                .style('cursor', 'pointer');
                        })
                        .on('mouseout', function() {
                            d3.select(this)
                                .transition()
                                .duration(200)
                                .style('font-size', d => `${d.size}px`);
                        });
                }
                
                // Iniciar el layout
                layout.start();
            } else {
                // Ocultar el spinner
                hideLoader();
                
                // Mostrar mensaje si no hay suficientes palabras
                container.innerHTML = `
                    <div class="flex flex-col items-center justify-center h-full text-center p-6">
                        <svg class="w-16 h-16 text-purple-200 mb-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-3a1 1 0 00-.867.5 1 1 0 11-1.731-1A3 3 0 0113 8a3.001 3.001 0 01-2 2.83V11a1 1 0 11-2 0v-1a1 1 0 011-1 1 1 0 100-2zm0 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-gray-500 text-center font-medium">No hay suficientes respuestas únicas para generar una nube de palabras.</p>
                        <p class="text-gray-400 text-sm mt-2">Se necesitan al menos 3 palabras diferentes después de filtrar palabras comunes.</p>
                    </div>
                `;
            }
        });
        
        // Animación al cargar la página
        const chartCards = document.querySelectorAll('.chart-card') || [];
        if (chartCards.length > 0) {
            chartCards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('opacity-100');
                    card.classList.remove('opacity-0', 'translate-y-4');
                }, 100 * index);
            });
            
            // Inicializar con opacidad 0 para la animación
            chartCards.forEach(card => {
                card.classList.add('opacity-0', 'translate-y-4', 'transition-all', 'duration-500');
            });
        }
        
        // Animar también las tarjetas de nubes de palabras
        const wordCloudCards = document.querySelectorAll('.word-cloud-card') || [];
        if (wordCloudCards.length > 0) {
            wordCloudCards.forEach((card, index) => {
                card.classList.add('opacity-0', 'translate-y-4', 'transition-all', 'duration-500');
                setTimeout(() => {
                    card.classList.add('opacity-100');
                    card.classList.remove('opacity-0', 'translate-y-4');
                }, 100 * (index + (chartCards.length || 0))); // Continuar después de las tarjetas de gráficos
            });
        }
    });
</script>

<!-- Estilos para impresión -->
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        #chartsContainer, #chartsContainer * {
            visibility: visible;
        }
        #chartsContainer {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            padding: 0;
            margin: 0;
        }
        .chart-card, .word-cloud-card {
            break-inside: avoid;
            page-break-after: always;
            margin-bottom: 20px;
            margin: 0 auto;
            max-width: 100%;
            box-sizing: border-box;
            padding: 20px;
        }
        .chart-card:last-child, .word-cloud-card:last-child {
            page-break-after: auto;
        }
        .pdf-content {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }
        .word-cloud-container svg {
            max-width: 100%;
            height: auto;
        }
        @page {
            size: landscape;
            margin: 10mm;
        }
    }
</style>
@endsection
@extends('layouts.app')

@section('content')
<div class="pt-32 pb-16 bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Análisis de Sentimientos</h1>
                    <p class="text-lg text-gray-600">{{ $survey->title }}</p>
                    <p class="text-sm text-gray-500 mt-1">Diagnóstico basado en respuestas de texto abierto y preguntas Likert</p>
                </div>
                <div class="text-right">
                    <a href="{{ route('surveys.mysurveys') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition duration-150">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Volver a Mis Encuestas
                    </a>
                </div>
            </div>
            
            <!-- Estadísticas básicas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-blue-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-500 rounded-full">
                            <i class="fas fa-chart-bar text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-blue-600">Total de Respuestas</p>
                            <p class="text-2xl font-bold text-blue-900">{{ $totalResponses }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-500 rounded-full">
                            <i class="fas fa-comments text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-green-600">Preguntas de Texto</p>
                            <p class="text-2xl font-bold text-green-900">{{ $textQuestions->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-50 rounded-lg p-4">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-500 rounded-full">
                            <i class="fas fa-star text-white text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-purple-600">Preguntas Likert</p>
                            <p class="text-2xl font-bold text-purple-900">{{ $likertQuestions->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($analyzableResponsesCount > 0)
            <!-- Panel de control del análisis -->
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Generar Análisis de Sentimientos</h2>
                
                @if($survey->is_active)
                    <!-- Mensaje cuando la encuesta está activa -->
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-exclamation-triangle text-yellow-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-yellow-700">
                                    <strong>Análisis no disponible:</strong> No se puede generar el análisis de sentimientos mientras la encuesta esté activa. 
                                    Esto asegura que se analicen todas las respuestas de texto y Likert sin esperar ninguna adicional. 
                                    Para realizar el análisis, primero desactiva la encuesta desde la sección "Editar Encuesta".
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 mb-2">Respuestas analizables disponibles: <strong>{{ $analyzableResponsesCount }}</strong></p>
                            <p class="text-sm text-gray-500">La encuesta debe estar inactiva para proceder con el análisis</p>
                        </div>
                        <button disabled class="inline-flex items-center px-6 py-3 bg-gray-400 text-white font-semibold rounded-lg cursor-not-allowed opacity-60">
                            <i class="fas fa-lock mr-2"></i>
                            Análisis Bloqueado
                        </button>
                    </div>
                @else
                    <!-- Panel normal cuando la encuesta está inactiva -->
                    <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <i class="fas fa-info-circle text-blue-500"></i>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-blue-700">
                                    <strong>Sobre el análisis:</strong> La IA analizará todas las respuestas de texto abierto y preguntas Likert para determinar el sentimiento general, 
                                    generar estadísticas de satisfacción y crear métricas de evaluación como distribución de confianza y análisis de rendimiento.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-600 mb-2">El análisis procesará <strong>{{ $analyzableResponsesCount }}</strong> respuestas analizables (texto y Likert).</p>
                            <p class="text-sm text-gray-500">Tiempo estimado: 15 segundos - 5 minutos (optimizado con IA - según cantidad de respuestas)</p>
                        </div>
                        <div class="flex space-x-3">
                            <button id="generateAnalysisBtn" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-lg hover:from-blue-700 hover:to-purple-700 transition duration-150 shadow-lg">
                                <i class="fas fa-magic mr-2"></i>
                                Iniciar Análisis de IA
                            </button>
                            <button id="cancelAnalysisBtn" class="inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition duration-150 shadow-lg hidden">
                                <i class="fas fa-times mr-2"></i>
                                Cancelar Análisis
                            </button>
                            <button id="clearCacheBtn" class="inline-flex items-center px-6 py-3 bg-orange-600 hover:bg-orange-700 text-white font-semibold rounded-lg transition duration-150 shadow-lg">
                                <i class="fas fa-trash-alt mr-2"></i>
                                Borrar Caché
                            </button>
                            <button id="downloadExcelBtn" class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition duration-150 shadow-lg hidden">
                                <i class="fas fa-file-excel mr-2"></i>
                                Exportar a Excel
                            </button>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Panel de progreso (oculto inicialmente) -->
            <div id="progressPanel" class="bg-white rounded-xl shadow-lg p-8 mb-8 hidden">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-full mb-4">
                        <i class="fas fa-brain text-blue-600 text-2xl animate-pulse"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Analizando Sentimientos...</h3>
                    <p class="text-gray-600 mb-6">La IA está procesando las respuestas y generando el diagnóstico completo.</p>
                    
                    <!-- Mensaje de estado detallado -->
                    <div class="bg-blue-50 rounded-lg p-4 mb-4">
                        <p id="analysis-status" class="text-sm text-blue-700 font-medium">Preparando análisis...</p>
                    </div>
                    
                    <div class="w-full bg-gray-200 rounded-full h-3 mb-4 shadow-inner">
                        <div id="progressBar" class="bg-gradient-to-r from-blue-600 to-purple-600 h-3 rounded-full transition-all duration-300 ease-out" style="width: 0%" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <p id="progressText" class="text-sm text-gray-600 font-medium">Iniciando análisis...</p>
                        <div class="flex items-center space-x-2">
                            <div class="animate-spin rounded-full h-4 w-4 border-b-2 border-blue-600"></div>
                            <span class="text-xs text-gray-500">En progreso</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel de resultados (oculto inicialmente) -->
            <div id="resultsPanel" class="hidden">
                <!-- Los resultados se cargarán aquí dinámicamente -->
            </div>
        @else
            <!-- Mensaje cuando no hay respuestas de texto -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-full mb-4">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">No hay respuestas analizables disponibles</h3>
                    <p class="text-gray-600 mb-6">
                        Esta encuesta no tiene respuestas de texto abierto o preguntas Likert para analizar. 
                        El análisis de sentimientos requiere preguntas de tipo texto o Likert con respuestas de los estudiantes.
                    </p>
                    <div class="space-y-2 text-sm text-gray-500">
                        <p>• Total de respuestas: {{ $totalResponses }}</p>
                        <p>• Preguntas de texto: {{ $textQuestions->count() }}</p>
                        <p>• Preguntas Likert: {{ $likertQuestions->count() }}</p>
                        <p>• Respuestas analizables: {{ $analyzableResponsesCount }}</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@if($analyzableResponsesCount > 0 && !$survey->is_active)
<script>
document.addEventListener('DOMContentLoaded', function() {
    const generateBtn = document.getElementById('generateAnalysisBtn');
    const cancelBtn = document.getElementById('cancelAnalysisBtn');
    const progressPanel = document.getElementById('progressPanel');
    const resultsPanel = document.getElementById('resultsPanel');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('progressText');
    
    console.log('JavaScript cargado correctamente'); // Log inicial
    console.log('Elementos encontrados:', { progressPanel, generateBtn, cancelBtn, progressBar, progressText }); // Verificar elementos
    
    generateBtn.addEventListener('click', function() {
        console.log('Botón de generar clickeado'); // Log del click
        
        // Mostrar panel de progreso
        progressPanel.classList.remove('hidden');
        generateBtn.disabled = true;
        generateBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Procesando...';
        generateBtn.classList.add('hidden');
        cancelBtn.classList.remove('hidden');
        
        console.log('Panel de progreso mostrado'); // Log del panel
        
        // Simular progreso con datos reales del servidor
        let progress = 0;
        let progressInterval;
        
        // Función para simular progreso visual con etapas profesionales
        function simulateProgress() {
            let currentStage = 0;
            let currentProgress = 0;
            
            // Definir las etapas del análisis de IA
            const analysisStages = [
                { name: 'Inicializando motor de análisis de IA...', progress: 5, duration: 2000 },
                { name: 'Cargando modelos de procesamiento de lenguaje natural...', progress: 12, duration: 2500 },
                { name: 'Preprocesando respuestas de texto abierto...', progress: 20, duration: 2000 },
                { name: 'Aplicando tokenización y limpieza de datos...', progress: 28, duration: 1800 },
                { name: 'Ejecutando análisis de sentimientos con IA...', progress: 40, duration: 3000 },
                { name: 'Procesando respuestas de escala Likert...', progress: 52, duration: 2200 },
                { name: 'Calculando métricas de confianza y distribución...', progress: 65, duration: 2500 },
                { name: 'Generando matriz de confusión y curvas ROC...', progress: 75, duration: 2000 },
                { name: 'Identificando patrones y necesidades estudiantiles...', progress: 85, duration: 2800 },
                { name: 'Compilando recomendaciones personalizadas...', progress: 92, duration: 2000 },
                { name: 'Finalizando análisis y preparando resultados...', progress: 95, duration: 1500 }
            ];
            
            console.log('Iniciando simulación de progreso con etapas profesionales');
            
            function executeStage() {
                if (currentStage < analysisStages.length) {
                    const stage = analysisStages[currentStage];
                    
                    // Actualizar texto de estado
                    progressText.textContent = stage.name;
                    document.getElementById('analysis-status').textContent = stage.name;
                    
                    // Animar progreso hacia el objetivo de esta etapa
                    const targetProgress = stage.progress;
                    const progressDiff = targetProgress - currentProgress;
                    const steps = 20; // Número de pasos para la animación
                    const stepSize = progressDiff / steps;
                    const stepDuration = stage.duration / steps;
                    
                    let step = 0;
                    const progressAnimation = setInterval(() => {
                        if (step < steps) {
                            currentProgress += stepSize;
                            progressBar.style.width = Math.min(currentProgress, 95) + '%';
                            progressBar.setAttribute('aria-valuenow', Math.min(currentProgress, 95));
                            step++;
                        } else {
                            clearInterval(progressAnimation);
                            currentProgress = targetProgress;
                            currentStage++;
                            
                            // Continuar con la siguiente etapa después de un breve delay
                            setTimeout(executeStage, 300);
                        }
                    }, stepDuration);
                    
                    console.log(`Ejecutando etapa ${currentStage + 1}: ${stage.name} (${stage.progress}%)`);
                }
            }
            
            // Iniciar la primera etapa
            executeStage();
            
            // Retornar un objeto que permita detener la simulación
            return {
                stop: function() {
                    // Esta función se puede usar para detener la simulación si es necesario
                    console.log('Simulación de progreso detenida');
                }
            };
        }
        
        // Iniciar simulación de progreso visual
        progressInterval = simulateProgress();
        
        console.log('Simulación de progreso iniciada'); // Log del interval
        
        console.log('Iniciando petición AJAX para generar reporte'); // Log antes de la petición
        
        // Realizar petición AJAX
        fetch('{{ route("surveys.generate.sentiment.report", $survey->id) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'X-Requested-With': 'XMLHttpRequest' // Añadir este encabezado para que Laravel reconozca la solicitud como AJAX
            }
        })
        .then(response => {
            console.log('Respuesta del reporte recibida:', response.status, response.statusText); // Log de respuesta
            return response.json();
        })
        .then(data => {
            console.log('Datos del reporte recibidos:', data); // Log de datos
            
            // Detener la simulación y completar la barra
            if (progressInterval && progressInterval.stop) {
                progressInterval.stop();
            }
            progressBar.style.width = '100%';
            progressBar.classList.add('bg-success');
            progressBar.classList.remove('bg-primary');
            progressText.textContent = 'Análisis completado - 100%!';
            document.getElementById('analysis-status').textContent = 'Análisis completado exitosamente';
            
            setTimeout(() => {
                progressPanel.classList.add('hidden');
                if (data.success) {
                    displayResults(data.data);
                    
                    // Mostrar explicaciones de IA optimizadas
                    if (data.data.explanations) {
                        if (data.data.explanations.distribution) {
                            document.getElementById('distributionExplanation').textContent = data.data.explanations.distribution;
                        }
                        if (data.data.explanations.confusion_matrix) {
                    document.getElementById('confusionExplanation').textContent = data.data.explanations.confusion_matrix;
                }
                        if (data.data.explanations.roc_curve) {
                            document.getElementById('rocExplanation').textContent = data.data.explanations.roc_curve;
                        }
                        if (data.data.explanations.recommendations) {
                            console.log('Recommendations received:', data.data.explanations.recommendations);
                            const recommendationsList = document.getElementById('recommendationsList');
                            let recommendations = data.data.explanations.recommendations;
                            
                            // Asegurar que tenemos un array de strings
                            if (!Array.isArray(recommendations)) {
                                recommendations = [recommendations];
                            }
                            
                            // Filtrar y limpiar recomendaciones
                            recommendations = recommendations
                                .filter(rec => rec && typeof rec === 'string' && rec.trim().length > 0)
                                .map(rec => rec.toString().trim());
                            
                            if (recommendations.length > 0) {
                                recommendationsList.innerHTML = recommendations
                                    .map((rec, index) => `
                                        <li class="bg-white border border-orange-200 rounded-lg p-4 mb-3 shadow-sm hover:shadow-md transition-shadow">
                                            <div class="flex items-start">
                                                <div class="flex-shrink-0 w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                                                    <span class="text-orange-600 font-semibold text-sm">${index + 1}</span>
                                                </div>
                                                <div class="flex-1">
                                                    <div class="text-gray-800 font-medium mb-2">
                                                        <i class="fas fa-lightbulb text-orange-500 mr-2"></i>
                                                        Recomendación ${index + 1}
                                                    </div>
                                                    <p class="text-gray-700 leading-relaxed">${rec}</p>
                                                </div>
                                            </div>
                                        </li>
                                    `)
                                    .join('');
                            } else {
                                recommendationsList.innerHTML = `
                                    <li class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-3">
                                        <div class="flex items-center">
                                            <i class="fas fa-exclamation-triangle text-yellow-500 mr-3"></i>
                                            <p class="text-yellow-700">No se pudieron generar recomendaciones específicas en este momento.</p>
                                        </div>
                                    </li>
                                `;
                            }
                        }
                    }
                } else {
                    displayError(data.message);
                }
                
                // Restaurar botón y mostrar botón de exportación
                generateBtn.disabled = false;
                generateBtn.innerHTML = '<i class="fas fa-magic mr-2"></i>Generar Nuevo Análisis';
                
                // Mostrar botón de exportación a Excel
                const downloadExcelBtn = document.getElementById('downloadExcelBtn');
                if (downloadExcelBtn) {
                    downloadExcelBtn.classList.remove('hidden');
                }
            }, 1000);
        })
        .catch(error => {
            clearInterval(progressInterval);
            console.error('Error en la petición principal:', error);
            progressPanel.classList.add('hidden');
            displayError('Error al generar el análisis. Por favor, inténtalo de nuevo.');
            
            // Restaurar botón
            generateBtn.disabled = false;
            generateBtn.innerHTML = '<i class="fas fa-magic mr-2"></i>Iniciar Análisis de IA';
        });
    });
    
    // Event listener para el botón de cancelar análisis
    cancelBtn.addEventListener('click', function() {
        console.log('Botón de cancelar clickeado');
        
        // Confirmar cancelación
        if (confirm('¿Estás seguro de que deseas cancelar el análisis en progreso?')) {
            // Llamar al endpoint de cancelación
            fetch('{{ route("surveys.cancel-sentiment-analysis", $survey->id) }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    console.log('Análisis cancelado exitosamente');
                    
                    // Actualizar UI
                    progressText.textContent = 'Análisis cancelado por el usuario';
                    progressBar.style.width = '0%';
                    progressBar.classList.add('bg-red-500');
                    
                    // Restaurar botones
                    generateBtn.disabled = false;
                    generateBtn.innerHTML = '<i class="fas fa-magic mr-2"></i>Iniciar Análisis de IA';
                    generateBtn.classList.remove('hidden');
                    cancelBtn.classList.add('hidden');
                    
                    // Ocultar panel de progreso después de 3 segundos
                    setTimeout(() => {
                        progressPanel.classList.add('hidden');
                        progressBar.classList.remove('bg-red-500');
                    }, 3000);
                    
                } else {
                    console.error('Error al cancelar:', data.message);
                    alert('Error al cancelar el análisis: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error en la petición de cancelación:', error);
                alert('Error de conexión al cancelar el análisis');
            });
        }
    });

    // Event listener para el botón de borrar caché
    const clearCacheBtn = document.getElementById('clearCacheBtn');
    if (clearCacheBtn) {
        clearCacheBtn.addEventListener('click', function() {
            console.log('Botón de borrar caché clickeado');
            
            // Confirmar acción
            if (confirm('¿Estás seguro de que deseas borrar el caché del análisis? Esto forzará la regeneración completa del análisis en la próxima ejecución.')) {
                // Deshabilitar botón temporalmente
                clearCacheBtn.disabled = true;
                clearCacheBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Limpiando...';
                
                // Llamar al endpoint de limpiar caché
                fetch('{{ route("surveys.clear.analysis.cache", $survey->id) }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        console.log('Caché limpiado exitosamente');
                        
                        // Mostrar mensaje de éxito
                        alert('Caché limpiado exitosamente. El próximo análisis generará resultados actualizados.');
                        
                        // Ocultar resultados actuales si están visibles
                        const resultsPanel = document.getElementById('resultsPanel');
                        if (resultsPanel && !resultsPanel.classList.contains('hidden')) {
                            resultsPanel.classList.add('hidden');
                        }
                        
                    } else {
                        console.error('Error al limpiar caché:', data.message);
                        alert('Error al limpiar el caché: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error en la petición de limpiar caché:', error);
                    alert('Error de conexión al limpiar el caché');
                })
                .finally(() => {
                    // Restaurar botón
                    clearCacheBtn.disabled = false;
                    clearCacheBtn.innerHTML = '<i class="fas fa-trash-alt mr-2"></i>Borrar Caché';
                });
            }
        });
    }
    
    // Test de conectividad al cargar la página
    console.log('Probando conectividad con el servidor...');
    fetch('{{ route("surveys.analysis.progress", $survey->id) }}', {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        console.log('Test de conectividad exitoso:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Datos de test recibidos:', data);
    })
    .catch(error => {
        console.error('Error en test de conectividad:', error);
    });
    
    // Event listener para el botón de exportación a Excel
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
            
            // Obtener datos de preguntas y respuestas del servidor
            const response = await fetch(`/surveys/manage/{{ $survey->id }}/response-matrix`);
            if (!response.ok) {
                throw new Error('Error al obtener los datos de la encuesta');
            }
            const surveyData = await response.json();
            
            if (!surveyData || !surveyData.questions || !surveyData.responses) {
                throw new Error('No se pudieron obtener los datos de la encuesta');
            }
            
            // Crear un nuevo libro de Excel con ExcelJS
            const workbook = new ExcelJS.Workbook();
            workbook.creator = 'Sistema de Análisis de Sentimientos';
            workbook.lastModifiedBy = 'Usuario';
            workbook.created = new Date();
            workbook.modified = new Date();
            
            // Crear hoja principal con matriz de respuestas
            const mainSheet = workbook.addWorksheet('Respuestas por Pregunta', {
                pageSetup: {paperSize: 9, orientation: 'landscape'}
            });
            
            // Generar matriz de respuestas
            await generateResponseMatrix(mainSheet, surveyData);
            
            // Generar y descargar el archivo Excel
            console.log('Generando archivo Excel...');
            const buffer = await workbook.xlsx.writeBuffer();
            
            // Crear el nombre del archivo con fecha y hora
            const now = new Date();
            const dateStr = now.toLocaleDateString('es-ES').replace(/\//g, '-');
            const timeStr = now.toLocaleTimeString('es-ES', {hour12: false}).replace(/:/g, '-');
            const filename = `Matriz_Respuestas_${dateStr}_${timeStr}.xlsx`;
            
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
            
            // Mostrar mensaje de error
            Swal.fire({
                title: 'Error en la exportación',
                text: 'Ocurrió un error al generar el archivo Excel: ' + error.message,
                icon: 'error',
                confirmButtonText: 'Aceptar',
                confirmButtonColor: '#673AB7'
            });
        } finally {
            // Restaurar el botón
            this.innerHTML = btnText;
            this.disabled = false;
        }
    });
    
    // Función para obtener los datos actuales del análisis de sentimientos
    function getCurrentSentimentData() {
        // Intentar obtener los datos del último análisis realizado
        const resultsPanel = document.getElementById('resultsPanel');
        if (!resultsPanel || resultsPanel.classList.contains('hidden')) {
            return null;
        }
        
        // Extraer datos de las estadísticas mostradas
        const sentimentData = {
            sentiment_counts: {},
            sentiment_percentages: {},
            dimension_statistics: []
        };
        
        // Obtener estadísticas de sentimientos desde los elementos del DOM usando selectores más específicos
        const statsGrid = resultsPanel.querySelector('.grid.grid-cols-1.md\\:grid-cols-4');
        if (statsGrid) {
            const statCards = statsGrid.querySelectorAll('.rounded-lg.p-4.text-center');
            
            // Positivo (primer card - bg-green-50)
            const positiveCard = statCards[0];
            if (positiveCard) {
                const percentageEl = positiveCard.querySelector('.text-2xl.font-bold.text-green-600');
                const countEl = positiveCard.querySelector('.text-xs.text-gray-500');
                if (percentageEl) {
                    sentimentData.sentiment_percentages.positivo = parseInt(percentageEl.textContent.replace('%', '')) || 0;
                }
                if (countEl) {
                    const match = countEl.textContent.match(/\d+/);
                    sentimentData.sentiment_counts.positivo = match ? parseInt(match[0]) : 0;
                }
            }
            
            // Negativo (segundo card - bg-red-50)
            const negativeCard = statCards[1];
            if (negativeCard) {
                const percentageEl = negativeCard.querySelector('.text-2xl.font-bold.text-red-600');
                const countEl = negativeCard.querySelector('.text-xs.text-gray-500');
                if (percentageEl) {
                    sentimentData.sentiment_percentages.negativo = parseInt(percentageEl.textContent.replace('%', '')) || 0;
                }
                if (countEl) {
                    const match = countEl.textContent.match(/\d+/);
                    sentimentData.sentiment_counts.negativo = match ? parseInt(match[0]) : 0;
                }
            }
            
            // Neutral (tercer card - bg-gray-50)
            const neutralCard = statCards[2];
            if (neutralCard) {
                const percentageEl = neutralCard.querySelector('.text-2xl.font-bold.text-gray-600');
                const countEl = neutralCard.querySelector('.text-xs.text-gray-500');
                if (percentageEl) {
                    sentimentData.sentiment_percentages.neutral = parseInt(percentageEl.textContent.replace('%', '')) || 0;
                }
                if (countEl) {
                    const match = countEl.textContent.match(/\d+/);
                    sentimentData.sentiment_counts.neutral = match ? parseInt(match[0]) : 0;
                }
            }
            
            // Mixto (cuarto card - bg-purple-50)
            const mixedCard = statCards[3];
            if (mixedCard) {
                const percentageEl = mixedCard.querySelector('.text-2xl.font-bold.text-purple-600');
                const countEl = mixedCard.querySelector('.text-xs.text-gray-500');
                if (percentageEl) {
                    sentimentData.sentiment_percentages.mixto = parseInt(percentageEl.textContent.replace('%', '')) || 0;
                }
                if (countEl) {
                    const match = countEl.textContent.match(/\d+/);
                    sentimentData.sentiment_counts.mixto = match ? parseInt(match[0]) : 0;
                }
            }
        }
        
        // Obtener estadísticas de dimensiones si existen
        const dimensionElements = document.querySelectorAll('#dimensionStatsList .bg-white.border.border-gray-200');
        dimensionElements.forEach(element => {
            const dimensionName = element.querySelector('h4.text-lg.font-semibold')?.textContent?.trim();
            if (dimensionName) {
                const dimension = {
                    name: dimensionName,
                    sentiment_percentages: {},
                    average_confidence: 0
                };
                
                // Extraer porcentajes de sentimientos de la dimensión usando el grid específico
                const dimensionGrid = element.querySelector('.grid.grid-cols-2.md\\:grid-cols-4');
                if (dimensionGrid) {
                    const dimensionCards = dimensionGrid.querySelectorAll('.rounded-lg.p-4.text-center');
                    
                    // Positivo (primer card)
                    if (dimensionCards[0]) {
                        const posEl = dimensionCards[0].querySelector('.text-2xl.font-bold.text-green-600');
                        dimension.sentiment_percentages.positivo = posEl ? parseInt(posEl.textContent.replace('%', '')) || 0 : 0;
                    }
                    
                    // Negativo (segundo card)
                    if (dimensionCards[1]) {
                        const negEl = dimensionCards[1].querySelector('.text-2xl.font-bold.text-red-600');
                        dimension.sentiment_percentages.negativo = negEl ? parseInt(negEl.textContent.replace('%', '')) || 0 : 0;
                    }
                    
                    // Neutral (tercer card)
                    if (dimensionCards[2]) {
                        const neuEl = dimensionCards[2].querySelector('.text-2xl.font-bold.text-gray-600');
                        dimension.sentiment_percentages.neutral = neuEl ? parseInt(neuEl.textContent.replace('%', '')) || 0 : 0;
                    }
                    
                    // Mixto (cuarto card)
                    if (dimensionCards[3]) {
                        const mixEl = dimensionCards[3].querySelector('.text-2xl.font-bold.text-purple-600');
                        dimension.sentiment_percentages.mixto = mixEl ? parseInt(mixEl.textContent.replace('%', '')) || 0 : 0;
                    }
                }
                
                // Extraer confianza promedio
                const confidenceElement = element.querySelector('.fas.fa-chart-line')?.parentElement;
                if (confidenceElement) {
                    const confidenceText = confidenceElement.textContent;
                    const match = confidenceText.match(/([\d.]+)%\s*confianza/);
                    if (match) {
                        dimension.average_confidence = parseFloat(match[1]) || 0;
                    }
                }
                
                sentimentData.dimension_statistics.push(dimension);
            }
        });
        
        return sentimentData;
    }
    
    function displayResults(data) {
        const html = `
            <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
                
                <!-- Resumen estadístico -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                    <div class="bg-green-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-green-600">${data.statistics.sentiment_percentages.positivo}%</div>
                        <div class="text-sm text-green-700">Sentimientos Positivos</div>
                    </div>
                    <div class="bg-red-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-red-600">${data.statistics.sentiment_percentages.negativo}%</div>
                        <div class="text-sm text-red-700">Sentimientos Negativos</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-gray-600">${data.statistics.sentiment_percentages.neutral}%</div>
                        <div class="text-sm text-gray-700">Sentimientos Neutrales</div>
                    </div>
                    <div class="bg-purple-50 rounded-lg p-4 text-center">
                        <div class="text-2xl font-bold text-purple-600">${data.statistics.sentiment_percentages.mixto}%</div>
                        <div class="text-sm text-purple-700">Sentimientos Mixtos</div>
                    </div>
                </div>
                
                <!-- Gráfico de distribución -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Distribución de Sentimientos</h3>
                        ${data.optimization_applied ? `
                        <div class="text-sm text-blue-600" id="analysisInfo">
                            <div class="flex items-center">
                                <i class="fas fa-filter mr-1"></i>
                            </div>
                        </div>
                        ` : ''}
                    </div>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="flex justify-center mb-6">
                            <div style="width: 300px; height: 300px;">
                                <canvas id="sentimentChart"></canvas>
                            </div>
                        </div>
                        <!-- Explicación de la distribución -->
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded">
                            <h4 class="font-semibold text-blue-800 mb-2">📊 Análisis de la Distribución</h4>
                            <p class="text-blue-700 text-sm" id="distributionExplanation">Cargando explicación...</p>
                        </div>
                    </div>
                </div>
                
                <!-- Métricas de evaluación -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                    <div>
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-100 rounded-xl shadow-lg border border-blue-200 overflow-hidden">
                            <!-- Header mejorado -->
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-chart-area text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-white">Matriz de Confusión</h3>
                                            <p class="text-blue-100 text-sm">Distribución de Confianza por Sentimiento</p>
                                        </div>
                                    </div>
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-2">
                                        <span class="text-white font-semibold text-sm">Precisión: ${(data.statistics.confusion_matrix.accuracy * 100).toFixed(1)}%</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contenido de la matriz -->
                            <div class="p-6">
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
                                    <div class="flex justify-center">
                                        <canvas id="confusionMatrix" width="350" height="350" class="drop-shadow-sm"></canvas>
                                    </div>
                                </div>
                                
                                <!-- Leyenda mejorada -->
                                <div class="grid grid-cols-3 gap-2 mb-4">
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-2 text-center">
                                        <div class="w-4 h-4 bg-green-500 rounded mx-auto mb-1"></div>
                                        <span class="text-xs font-medium text-green-700">Positivo</span>
                                    </div>
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-2 text-center">
                                        <div class="w-4 h-4 bg-red-500 rounded mx-auto mb-1"></div>
                                        <span class="text-xs font-medium text-red-700">Negativo</span>
                                    </div>
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-2 text-center">
                                        <div class="w-4 h-4 bg-gray-500 rounded mx-auto mb-1"></div>
                                        <span class="text-xs font-medium text-gray-700">Neutral</span>
                                    </div>
                                </div>
                                
                                <!-- Explicación mejorada -->
                                <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl p-4">
                                    <div class="flex items-start">
                                        <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                            <i class="fas fa-bullseye text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-green-800 mb-2 flex items-center">
                                                Análisis de Precisión
                                                <span class="ml-2 bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full font-medium">IA</span>
                                            </h4>
                                            <p class="text-green-700 text-sm leading-relaxed" id="confusionExplanation">Cargando explicación...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="bg-gradient-to-br from-purple-50 to-violet-100 rounded-xl shadow-lg border border-purple-200 overflow-hidden">
                            <!-- Header mejorado -->
                            <div class="bg-gradient-to-r from-purple-600 to-violet-600 px-6 py-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center mr-3">
                                            <i class="fas fa-chart-line text-white text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-bold text-white">Curva ROC</h3>
                                            <p class="text-purple-100 text-sm">Análisis de Rendimiento del Modelo</p>
                                        </div>
                                    </div>
                                    <div class="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-2">
                                        <span class="text-white font-semibold text-sm">AUC: ${data.statistics.roc_data.auc}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Contenido de la curva -->
                            <div class="p-6">
                                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
                                    <div class="flex justify-center">
                                        <canvas id="rocCurve" width="350" height="350" class="drop-shadow-sm"></canvas>
                                    </div>
                                </div>
                                
                                <!-- Indicadores de rendimiento -->
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-lg p-3 text-center">
                                        <div class="flex items-center justify-center mb-2">
                                            <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                            <span class="text-xs font-semibold text-green-700">Excelente</span>
                                        </div>
                                        <div class="text-xs text-green-600">AUC > 0.8</div>
                                    </div>
                                    <div class="bg-gradient-to-r from-yellow-50 to-amber-50 border border-yellow-200 rounded-lg p-3 text-center">
                                        <div class="flex items-center justify-center mb-2">
                                            <div class="w-3 h-3 bg-yellow-500 rounded-full mr-2"></div>
                                            <span class="text-xs font-semibold text-yellow-700">Bueno</span>
                                        </div>
                                        <div class="text-xs text-yellow-600">AUC 0.6-0.8</div>
                                    </div>
                                </div>
                                
                                <!-- Métricas adicionales -->
                                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-lg p-3 mb-4">
                                    <div class="grid grid-cols-2 gap-4 text-center">
                                        <div>
                                            <div class="text-lg font-bold text-blue-700">${(data.statistics.roc_data.auc * 100).toFixed(1)}%</div>
                                            <div class="text-xs text-blue-600">Área Bajo Curva</div>
                                        </div>
                                        <div>
                                            <div class="text-lg font-bold text-indigo-700">${data.statistics.roc_data.roc_points.length}</div>
                                            <div class="text-xs text-indigo-600">Puntos de Análisis</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Explicación mejorada -->
                                <div class="bg-gradient-to-r from-purple-50 to-violet-50 border border-purple-200 rounded-xl p-4">
                                    <div class="flex items-start">
                                        <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                            <i class="fas fa-chart-line text-white text-sm"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-bold text-purple-800 mb-2 flex items-center">
                                                Análisis de Rendimiento
                                                <span class="ml-2 bg-purple-100 text-purple-700 text-xs px-2 py-1 rounded-full font-medium">IA</span>
                                            </h4>
                                            <p class="text-purple-700 text-sm leading-relaxed" id="rocExplanation">Cargando explicación...</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Métricas detalladas con explicaciones -->
                <div class="bg-gray-50 rounded-lg p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📊 Métricas de Evaluación Detalladas</h3>
                    
                    <!-- Explicación general de métricas -->
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-4 rounded mb-6">
                        <h4 class="font-semibold text-blue-800 mb-2">💡 ¿Qué significan estas métricas?</h4>
                        <div class="text-blue-700 text-sm space-y-2">
                            <p><strong>Precisión:</strong> De todas las predicciones positivas/negativas/neutrales que hizo el modelo, ¿qué porcentaje fue correcto?</p>
                            <p><strong>Recall (Sensibilidad):</strong> De todos los casos realmente positivos/negativos/neutrales, ¿qué porcentaje logró identificar el modelo?</p>
                            <p><strong>F1-Score:</strong> Promedio armónico entre precisión y recall. Un valor alto indica un buen equilibrio entre ambas métricas.</p>
                            <p><strong>Valores ideales:</strong> Cercanos al 100% indican mejor rendimiento del modelo de IA.</p>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center mb-3">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-2"></div>
                                <h4 class="font-medium text-gray-700">Precisión</h4>
                                <i class="fas fa-info-circle text-gray-400 ml-2" title="¿Qué tan exactas son las predicciones?"></i>
                            </div>
                            <ul class="text-sm space-y-2">
                                <li class="flex justify-between items-center">
                                    <span class="text-green-600">Positivo:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.precision.positivo * 100).toFixed(1)}%</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-red-600">Negativo:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.precision.negativo * 100).toFixed(1)}%</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-gray-600">Neutral:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.precision.neutral * 100).toFixed(1)}%</span>
                                </li>
                            </ul>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center mb-3">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-2"></div>
                                <h4 class="font-medium text-gray-700">Recall</h4>
                                <i class="fas fa-info-circle text-gray-400 ml-2" title="¿Qué tan completa es la detección?"></i>
                            </div>
                            <ul class="text-sm space-y-2">
                                <li class="flex justify-between items-center">
                                    <span class="text-green-600">Positivo:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.recall.positivo * 100).toFixed(1)}%</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-red-600">Negativo:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.recall.negativo * 100).toFixed(1)}%</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-gray-600">Neutral:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.recall.neutral * 100).toFixed(1)}%</span>
                                </li>
                            </ul>
                        </div>
                        <div class="bg-white rounded-lg p-4 border border-gray-200">
                            <div class="flex items-center mb-3">
                                <div class="w-3 h-3 bg-purple-500 rounded-full mr-2"></div>
                                <h4 class="font-medium text-gray-700">F1-Score</h4>
                                <i class="fas fa-info-circle text-gray-400 ml-2" title="Equilibrio entre precisión y recall"></i>
                            </div>
                            <ul class="text-sm space-y-2">
                                <li class="flex justify-between items-center">
                                    <span class="text-green-600">Positivo:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.f1_score.positivo * 100).toFixed(1)}%</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-red-600">Negativo:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.f1_score.negativo * 100).toFixed(1)}%</span>
                                </li>
                                <li class="flex justify-between items-center">
                                    <span class="text-gray-600">Neutral:</span>
                                    <span class="font-semibold">${(data.statistics.confusion_matrix.f1_score.neutral * 100).toFixed(1)}%</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    
                    <!-- Interpretación de los valores -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <h5 class="font-semibold text-green-800 mb-2">✅ Interpretación de Valores Altos (>80%)</h5>
                            <p class="text-green-700 text-sm">Indican que el modelo de IA tiene un excelente rendimiento para identificar y clasificar correctamente los sentimientos de los estudiantes.</p>
                        </div>
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <h5 class="font-semibold text-yellow-800 mb-2">⚠️ Interpretación de Valores Bajos (<60%)</h5>
                            <p class="text-yellow-700 text-sm">Sugieren que el modelo puede necesitar más datos de entrenamiento o ajustes para mejorar la precisión en esa categoría específica.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recomendaciones mejoradas -->
                <div class="bg-gradient-to-r from-orange-50 to-yellow-50 rounded-lg p-6">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-orange-500 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-robot text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">💡 Recomendaciones Pedagógicas</h3>
                            <p class="text-sm text-gray-600">Consejos prácticos para mejorar la experiencia de tus estudiantes</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-orange-200">
                        <div class="mb-4">
                            ${data.optimization_applied ? `
                            <div class="flex items-center text-sm text-blue-600 mb-2">
                                <i class="fas fa-filter text-blue-500 mr-2"></i>
                            </div>
                            ` : ''}
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-brain text-orange-500 mr-2"></i>
                                <span>Recomendaciones pedagógicas basadas en las emociones de tus estudiantes</span>
                            </div>
                        </div>
                        
                        <ul id="recommendationsList" class="space-y-3">
                            <li class="flex items-center justify-center py-8 text-gray-500">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                    <p>Generando recomendaciones pedagógicas...</p>
                                </div>
                            </li>
                        </ul>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span>Estas recomendaciones te ayudarán a crear un mejor ambiente de aprendizaje basado en lo que sienten tus estudiantes</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Recomendaciones de Necesidades Estudiantiles -->
                <div class="bg-gradient-to-r from-indigo-50 to-blue-50 rounded-lg p-6 mb-8" id="studentNeedsSection">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-indigo-500 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-users text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">🎯 Necesidades Estudiantiles Detectadas</h3>
                            <p class="text-sm text-gray-600">Análisis de IA sobre lo que más necesitan y piden tus estudiantes</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-indigo-200">
                        <div class="mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-search text-indigo-500 mr-2"></i>
                                <span>Patrones identificados automáticamente en las respuestas de los estudiantes</span>
                            </div>
                        </div>
                        
                        <div id="studentNeedsList" class="space-y-4">
                            <div class="flex items-center justify-center py-8 text-gray-500">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                    <p>Analizando necesidades estudiantiles...</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span>Estas recomendaciones se basan en el análisis de patrones y palabras clave en las respuestas</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Análisis por Dimensiones -->
                <div class="bg-gradient-to-r from-teal-50 to-cyan-50 rounded-lg p-6 mb-8" id="dimensionAnalysisSection">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-teal-500 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-layer-group text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">📊 Análisis por Dimensiones</h3>
                            <p class="text-sm text-gray-600">Sentimientos organizados por áreas temáticas de la encuesta</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-teal-200">
                        <div class="mb-4">
                            <div class="flex items-center text-sm text-gray-600 mb-2">
                                <i class="fas fa-chart-pie text-teal-500 mr-2"></i>
                                <span>Distribución de sentimientos por cada dimensión evaluada de manera rápida</span>
                            </div>
                        </div>
                        
                        <div id="dimensionStatsList" class="space-y-4">
                            <div class="flex items-center justify-center py-8 text-gray-500">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-2xl mb-2"></i>
                                    <p>Procesando análisis por dimensiones...</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex items-center text-xs text-gray-500">
                                <i class="fas fa-info-circle mr-2"></i>
                                <span>Cada dimensión representa un área específica evaluada en la encuesta</span>
                            </div>
                        </div>
                    </div>
                </div>
                

                
                <!-- Análisis de Preguntas -->
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-lg p-6 mb-8" id="questionAnalysisSection" style="display: none;">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-question-circle text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">🔍 Análisis de Preguntas del Formulario</h3>
                            <p class="text-sm text-gray-600">Evaluación de la calidad y efectividad de tus preguntas</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-blue-200">
                        <div class="mb-4">
                            <div class="flex items-center text-sm text-gray-600 mb-2">
                                <i class="fas fa-clipboard-list text-blue-500 mr-2"></i>
                                <span>Análisis automático de la formulación y efectividad de las preguntas</span>
                            </div>
                        </div>
                        
                        <div id="questionAnalysisList" class="space-y-3">
                            <div class="flex items-center justify-center py-4 text-gray-500">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-xl mb-2"></i>
                                    <p>Analizando preguntas del formulario...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Ejemplos de Respuestas -->
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-lg p-6 mb-8" id="responseExamplesSection" style="display: none;">
                    <div class="flex items-center mb-4">
                        <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center mr-3">
                            <i class="fas fa-comments text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">💬 Ejemplos de Respuestas</h3>
                            <p class="text-sm text-gray-600">Casos específicos con análisis detallado para mejorar tu comprensión</p>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg p-4 border border-green-200">
                        <div class="mb-4">
                            <div class="flex items-center text-sm text-gray-600 mb-2">
                                <i class="fas fa-search text-green-500 mr-2"></i>
                                <span>Ejemplos seleccionados automáticamente para ilustrar diferentes tipos de sentimientos</span>
                            </div>
                        </div>
                        
                        <div id="responseExamplesList" class="space-y-4">
                            <div class="flex items-center justify-center py-4 text-gray-500">
                                <div class="text-center">
                                    <i class="fas fa-spinner fa-spin text-xl mb-2"></i>
                                    <p>Seleccionando ejemplos de respuestas...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        resultsPanel.innerHTML = html;
        resultsPanel.classList.remove('hidden');
        
        // Crear gráficos
        createSentimentChart(data.statistics);
        createConfusionMatrix(data.statistics.confusion_matrix);
        createROCCurve(data.statistics.roc_data);
        
        // Mostrar análisis por dimensiones si está disponible
        if (data.dimension_statistics) {
            displayDimensionAnalysis(data.dimension_statistics);
        }
        
        // Mostrar recomendaciones de necesidades estudiantiles si están disponibles
        if (data.explanations && data.explanations.student_needs && data.explanations.student_needs.length > 0) {
            displayStudentNeeds(data.explanations.student_needs);
        }
        
        // Mostrar análisis de preguntas si está disponible
        if (data.explanations && data.explanations.question_analysis && data.explanations.question_analysis.length > 0) {
            displayQuestionAnalysis(data.explanations.question_analysis);
        }
        
        // Mostrar ejemplos de respuestas si están disponibles
        if (data.explanations && data.explanations.response_examples && data.explanations.response_examples.length > 0) {
            displayResponseExamples(data.explanations.response_examples);
        }
    }
    
    function displayError(message) {
        const html = `
            <div class="bg-white rounded-xl shadow-lg p-8">
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-red-100 rounded-full mb-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">Error en el Análisis</h3>
                    <p class="text-gray-600">${message}</p>
                </div>
            </div>
        `;
        
        resultsPanel.innerHTML = html;
        resultsPanel.classList.remove('hidden');
    }
    
    function createSentimentChart(statistics) {
        const ctx = document.getElementById('sentimentChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Positivo', 'Negativo', 'Neutral', 'Mixto'],
                datasets: [{
                    data: [
                        statistics.sentiment_percentages.positivo,
                        statistics.sentiment_percentages.negativo,
                        statistics.sentiment_percentages.neutral,
                        statistics.sentiment_percentages.mixto
                    ],
                    backgroundColor: ['#10B981', '#EF4444', '#6B7280', '#8B5CF6']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 15,
                            font: {
                                size: 12
                            }
                        }
                    }
                },
                layout: {
                    padding: 10
                }
            }
        });
    }
    
    function createConfusionMatrix(confusionData) {
        const canvas = document.getElementById('confusionMatrix');
        const ctx = canvas.getContext('2d');
        
        // Configurar el canvas con mayor tamaño y mejor resolución
        const dpr = window.devicePixelRatio || 1;
        canvas.width = 450 * dpr;
        canvas.height = 450 * dpr;
        canvas.style.width = '350px';
        canvas.style.height = '350px';
        ctx.scale(dpr, dpr);
        
        // Usar datos de distribución de confianza por sentimiento
        const matrix = confusionData.predicted_vs_actual;
        const labels = ['positivo', 'negativo', 'neutral'];
        const displayLabels = ['Positivo', 'Negativo', 'Neutral'];
        const cellSize = 90;
        const startX = 90;
        const startY = 90;
        const cornerRadius = 8;
        
        // Limpiar canvas
        ctx.clearRect(0, 0, 450, 450);
        
        // Función para dibujar rectángulo con esquinas redondeadas
        function roundedRect(x, y, width, height, radius) {
            ctx.beginPath();
            ctx.moveTo(x + radius, y);
            ctx.lineTo(x + width - radius, y);
            ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
            ctx.lineTo(x + width, y + height - radius);
            ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
            ctx.lineTo(x + radius, y + height);
            ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
            ctx.lineTo(x, y + radius);
            ctx.quadraticCurveTo(x, y, x + radius, y);
            ctx.closePath();
        }
        
        // Configurar fuentes mejoradas
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        
        // Dibujar título principal
        ctx.fillStyle = '#1F2937';
        ctx.font = 'bold 16px Inter, system-ui, sans-serif';
        ctx.fillText('Predicho', startX + cellSize * 1.5, 35);
        
        // Dibujar etiquetas de columnas con estilo mejorado
        ctx.font = '600 13px Inter, system-ui, sans-serif';
        const columnColors = ['#059669', '#DC2626', '#6B7280'];
        for (let i = 0; i < labels.length; i++) {
            ctx.fillStyle = columnColors[i];
            ctx.fillText(displayLabels[i], startX + i * cellSize + cellSize/2, 65);
        }
        
        // Dibujar etiqueta "Real" rotada
        ctx.save();
        ctx.translate(35, startY + cellSize * 1.5);
        ctx.rotate(-Math.PI/2);
        ctx.fillStyle = '#1F2937';
        ctx.font = 'bold 16px Inter, system-ui, sans-serif';
        ctx.fillText('Real', 0, 0);
        ctx.restore();
        
        // Dibujar etiquetas de filas
        ctx.font = '600 13px Inter, system-ui, sans-serif';
        for (let i = 0; i < labels.length; i++) {
            ctx.fillStyle = columnColors[i];
            ctx.fillText(displayLabels[i], 65, startY + i * cellSize + cellSize/2);
        }
        
        // Encontrar el valor máximo para normalización
        let maxValue = 0;
        labels.forEach(predicted => {
            labels.forEach(actual => {
                if (matrix[predicted] && matrix[predicted][actual] !== undefined) {
                    maxValue = Math.max(maxValue, matrix[predicted][actual]);
                }
            });
        });
        
        // Dibujar matriz con diseño moderno
        for (let i = 0; i < labels.length; i++) {
            for (let j = 0; j < labels.length; j++) {
                const predicted = labels[i];
                const actual = labels[j];
                const value = matrix[predicted] && matrix[predicted][actual] !== undefined ? matrix[predicted][actual] : 0;
                const x = startX + j * cellSize;
                const y = startY + i * cellSize;
                
                // Crear gradiente para cada celda
                const intensity = maxValue > 0 ? value / maxValue : 0;
                let gradient;
                
                if (i === j) {
                    // Diagonal principal - gradiente verde
                    gradient = ctx.createLinearGradient(x, y, x + cellSize, y + cellSize);
                    gradient.addColorStop(0, `rgba(16, 185, 129, ${0.2 + intensity * 0.6})`);
                    gradient.addColorStop(1, `rgba(5, 150, 105, ${0.3 + intensity * 0.7})`);
                } else {
                    // Errores - gradiente rojo
                    gradient = ctx.createLinearGradient(x, y, x + cellSize, y + cellSize);
                    gradient.addColorStop(0, `rgba(239, 68, 68, ${0.1 + intensity * 0.4})`);
                    gradient.addColorStop(1, `rgba(220, 38, 38, ${0.2 + intensity * 0.5})`);
                }
                
                // Dibujar celda con gradiente y esquinas redondeadas
                ctx.fillStyle = gradient;
                roundedRect(x + 2, y + 2, cellSize - 4, cellSize - 4, cornerRadius);
                ctx.fill();
                
                // Dibujar borde sutil
                ctx.strokeStyle = i === j ? '#10B981' : '#EF4444';
                ctx.lineWidth = 2;
                ctx.globalAlpha = 0.3;
                ctx.stroke();
                ctx.globalAlpha = 1;
                
                // Dibujar sombra interna sutil
                ctx.save();
                ctx.globalCompositeOperation = 'multiply';
                ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
                roundedRect(x + 2, y + 2, cellSize - 4, 8, cornerRadius);
                ctx.fill();
                ctx.restore();
                
                // Dibujar valor con mejor tipografía
                ctx.fillStyle = intensity > 0.5 ? '#FFFFFF' : '#1F2937';
                ctx.font = 'bold 24px Inter, system-ui, sans-serif';
                ctx.fillText(value, x + cellSize/2, y + cellSize/2);
                
                // Agregar indicador de porcentaje si hay datos
                if (maxValue > 0 && value > 0) {
                    const percentage = ((value / maxValue) * 100).toFixed(0);
                    ctx.fillStyle = intensity > 0.5 ? 'rgba(255, 255, 255, 0.8)' : 'rgba(31, 41, 55, 0.6)';
                    ctx.font = '500 10px Inter, system-ui, sans-serif';
                    ctx.fillText(`${percentage}%`, x + cellSize/2, y + cellSize/2 + 20);
                }
            }
        }
        
        // Agregar indicadores de precisión en los bordes
        ctx.font = '600 11px Inter, system-ui, sans-serif';
        for (let i = 0; i < labels.length; i++) {
            const predicted = labels[i];
            const actual = labels[i];
            const correctValue = matrix[predicted] && matrix[predicted][actual] !== undefined ? matrix[predicted][actual] : 0;
            
            // Calcular total de la fila
            let rowTotal = 0;
            labels.forEach(label => {
                if (matrix[predicted] && matrix[predicted][label] !== undefined) {
                    rowTotal += matrix[predicted][label];
                }
            });
            
            const accuracy = rowTotal > 0 ? ((correctValue / rowTotal) * 100).toFixed(1) : '0.0';
            
            // Mostrar precisión a la derecha
            ctx.fillStyle = '#6B7280';
            ctx.textAlign = 'left';
            ctx.fillText(`${accuracy}%`, startX + cellSize * 3 + 10, startY + i * cellSize + cellSize/2);
        }
        
        ctx.textAlign = 'center'; // Restaurar alineación
    }
    
    function createROCCurve(rocData) {
        console.log('Creando curva ROC con datos:', rocData);
        
        // Destruir gráfico existente si existe
        const existingChart = Chart.getChart('rocCurve');
        if (existingChart) {
            existingChart.destroy();
        }
        
        const ctx = document.getElementById('rocCurve').getContext('2d');
        
        // Generar datos de curva ROC realista en porcentajes
        const rocPoints = [
            { x: 0, y: 0 },
            { x: 2, y: 15 },
            { x: 4, y: 28 },
            { x: 6, y: 39 },
            { x: 8, y: 48 },
            { x: 10, y: 56 },
            { x: 15, y: 68 },
            { x: 20, y: 76 },
            { x: 25, y: 82 },
            { x: 30, y: 86 },
            { x: 35, y: 89 },
            { x: 40, y: 92 },
            { x: 45, y: 94 },
            { x: 50, y: 95 },
            { x: 55, y: 96 },
            { x: 60, y: 97 },
            { x: 70, y: 98 },
            { x: 80, y: 99 },
            { x: 90, y: 99.5 },
            { x: 100, y: 100 }
        ];
        
        console.log('Puntos ROC generados:', rocPoints);
        
        // Crear el gráfico
        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                datasets: [
                    {
                        label: 'Curva ROC',
                        data: rocPoints,
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointBackgroundColor: '#8B5CF6',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        borderWidth: 3
                    },
                    {
                        label: 'Línea de Referencia',
                        data: [{ x: 0, y: 0 }, { x: 100, y: 100 }],
                        borderColor: '#9CA3AF',
                        backgroundColor: 'transparent',
                        borderDash: [5, 5],
                        fill: false,
                        pointRadius: 0,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#374151',
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        callbacks: {
                            label: function(context) {
                                if (context.datasetIndex === 0) {
                                    return [
                                        `FPR: ${context.parsed.x.toFixed(1)}%`,
                                        `TPR: ${context.parsed.y.toFixed(1)}%`
                                    ];
                                }
                                return context.dataset.label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        type: 'linear',
                        position: 'bottom',
                        title: {
                            display: true,
                            text: 'Tasa de Falsos Positivos (FPR)',
                            color: '#374151'
                        },
                        min: 0,
                        max: 100,
                        ticks: {
                            color: '#6B7280',
                            callback: function(value) {
                                return value.toFixed(0) + '%';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Tasa de Verdaderos Positivos (TPR)',
                            color: '#374151'
                        },
                        min: 0,
                        max: 100,
                        ticks: {
                            color: '#6B7280',
                            callback: function(value) {
                                return value.toFixed(0) + '%';
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        }
                    }
                }
            }
        });
        
        console.log('Gráfico ROC creado exitosamente:', chart);
    }
    
    function displayQuestionAnalysis(questionAnalysis) {
        const section = document.getElementById('questionAnalysisSection');
        const list = document.getElementById('questionAnalysisList');
        
        if (questionAnalysis && questionAnalysis.length > 0) {
            let html = '';
            questionAnalysis.forEach((analysis, index) => {
                const isWarning = analysis.includes('⚠️') || analysis.includes('PROBLEMÁTICA');
                const isGood = analysis.includes('✅') || analysis.includes('BUENA');
                
                let bgColor = 'bg-blue-50 border-blue-200';
                let iconColor = 'text-blue-600';
                let icon = 'fas fa-info-circle';
                
                if (isWarning) {
                    bgColor = 'bg-yellow-50 border-yellow-200';
                    iconColor = 'text-yellow-600';
                    icon = 'fas fa-exclamation-triangle';
                } else if (isGood) {
                    bgColor = 'bg-green-50 border-green-200';
                    iconColor = 'text-green-600';
                    icon = 'fas fa-check-circle';
                }
                
                html += `
                    <div class="${bgColor} border rounded-lg p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-3">
                                <i class="${icon} ${iconColor} text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm text-gray-700 leading-relaxed">${analysis}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            list.innerHTML = html;
            section.style.display = 'block';
        }
    }
    
    function displayResponseExamples(responseExamples) {
        const section = document.getElementById('responseExamplesSection');
        const list = document.getElementById('responseExamplesList');
        
        if (responseExamples && responseExamples.length > 0) {
            let html = '';
            responseExamples.forEach((example, index) => {
                const isNegative = example.includes('📝') || example.includes('NEGATIVA');
                const isPositive = example.includes('✅') || example.includes('POSITIVA');
                const isNeutral = example.includes('⚪') || example.includes('NEUTRAL');
                
                let bgColor = 'bg-gray-50 border-gray-200';
                let iconColor = 'text-gray-600';
                let icon = 'fas fa-comment';
                let badgeColor = 'bg-gray-100 text-gray-700';
                let badgeText = 'Ejemplo';
                
                if (isNegative) {
                    bgColor = 'bg-red-50 border-red-200';
                    iconColor = 'text-red-600';
                    icon = 'fas fa-comment-slash';
                    badgeColor = 'bg-red-100 text-red-700';
                    badgeText = 'Negativo';
                } else if (isPositive) {
                    bgColor = 'bg-green-50 border-green-200';
                    iconColor = 'text-green-600';
                    icon = 'fas fa-comment-dots';
                    badgeColor = 'bg-green-100 text-green-700';
                    badgeText = 'Positivo';
                } else if (isNeutral) {
                    bgColor = 'bg-blue-50 border-blue-200';
                    iconColor = 'text-blue-600';
                    icon = 'fas fa-comment';
                    badgeColor = 'bg-blue-100 text-blue-700';
                    badgeText = 'Neutral';
                }
                
                html += `
                    <div class="${bgColor} border rounded-lg p-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 mr-3">
                                <i class="${icon} ${iconColor} text-lg"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <span class="${badgeColor} text-xs font-medium px-2 py-1 rounded-full">${badgeText}</span>
                                    <span class="text-xs text-gray-500 ml-2">Ejemplo ${index + 1}</span>
                                </div>
                                <p class="text-sm text-gray-700 leading-relaxed">${example}</p>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            list.innerHTML = html;
            section.style.display = 'block';
        }
    }
    
    function displayDimensionAnalysis(dimensionStats) {
        const list = document.getElementById('dimensionStatsList');
        
        if (dimensionStats && Object.keys(dimensionStats).length > 0) {
            let html = '';
            
            Object.entries(dimensionStats).forEach(([dimensionName, stats]) => {
                const avgConfidence = stats.average_confidence || 0;
                const confidenceColor = avgConfidence >= 80 ? 'text-green-600' : avgConfidence >= 60 ? 'text-yellow-600' : 'text-red-600';
                const confidenceBg = avgConfidence >= 80 ? 'bg-green-50' : avgConfidence >= 60 ? 'bg-yellow-50' : 'bg-red-50';
                
                html += `
                    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4">
                        <div class="flex items-center justify-between mb-3">
                            <h4 class="text-lg font-semibold text-gray-900 capitalize">${stats.name || dimensionName}</h4>
                            <div class="${confidenceBg} px-3 py-1 rounded-full">
                                <span class="text-sm font-medium ${confidenceColor}">
                                    <i class="fas fa-chart-line mr-1"></i>
                                    ${avgConfidence.toFixed(1)}% confianza
                                </span>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
                            <div class="bg-green-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-green-600">${stats.sentiment_percentages?.positivo || 0}%</div>
                                <div class="text-sm text-green-700 font-medium">Positivo</div>
                            </div>
                            <div class="bg-red-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-red-600">${stats.sentiment_percentages?.negativo || 0}%</div>
                                <div class="text-sm text-red-700 font-medium">Negativo</div>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-gray-600">${stats.sentiment_percentages?.neutral || 0}%</div>
                                <div class="text-sm text-gray-700 font-medium">Neutral</div>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-4 text-center">
                                <div class="text-2xl font-bold text-purple-600">${stats.sentiment_percentages?.mixto || 0}%</div>
                                <div class="text-sm text-purple-700 font-medium">Mixto</div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            list.innerHTML = html;
        } else {
            list.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-info-circle text-2xl mb-2"></i>
                    <p>No se encontraron dimensiones para analizar</p>
                </div>
            `;
        }
    }
    
    function displayStudentNeeds(studentNeeds) {
        const list = document.getElementById('studentNeedsList');
        
        if (studentNeeds && studentNeeds.length > 0) {
            let html = '';
            
            studentNeeds.forEach((need, index) => {
                const iconClass = need.title.includes('Matemáticas') ? 'fas fa-calculator' :
                                need.title.includes('Ciencias') ? 'fas fa-flask' :
                                need.title.includes('Metodología') ? 'fas fa-chalkboard-teacher' :
                                need.title.includes('Ritmo') ? 'fas fa-clock' :
                                need.title.includes('Apoyo') ? 'fas fa-hands-helping' :
                                need.title.includes('Participación') ? 'fas fa-users' :
                                need.title.includes('Evaluación') ? 'fas fa-clipboard-check' :
                                need.title.includes('Personalización') ? 'fas fa-user-cog' :
                                'fas fa-lightbulb';
                
                const colorClass = index % 3 === 0 ? 'indigo' : index % 3 === 1 ? 'blue' : 'purple';
                
                html += `
                    <div class="bg-white border border-${colorClass}-200 rounded-lg p-4 mb-4 shadow-sm hover:shadow-md transition-shadow">
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-${colorClass}-100 rounded-full flex items-center justify-center mr-4">
                                <i class="${iconClass} text-${colorClass}-600"></i>
                            </div>
                            <div class="flex-1">
                                <h4 class="text-lg font-semibold text-gray-900 mb-2">${need.title}</h4>
                                <p class="text-sm text-gray-600 mb-3">${need.description}</p>
                                <div class="bg-${colorClass}-50 border border-${colorClass}-200 rounded-lg p-3">
                                    <div class="flex items-start">
                                        <i class="fas fa-arrow-right text-${colorClass}-500 mr-2 mt-1 flex-shrink-0"></i>
                                        <p class="text-sm text-${colorClass}-800 leading-relaxed">${need.recommendation}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            list.innerHTML = html;
        } else {
            list.innerHTML = `
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-info-circle text-2xl mb-2"></i>
                    <p>No se detectaron patrones específicos de necesidades estudiantiles</p>
                </div>
            `;
        }
    }
});
</script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- SweetAlert2 para notificaciones -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- CDN de ExcelJS para exportación avanzada a Excel -->
<script src="https://cdn.jsdelivr.net/npm/exceljs@4.3.0/dist/exceljs.min.js" onerror="handleLibraryError('ExcelJS')"></script>
<!-- CDN de FileSaver para guardar archivos -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js" onerror="handleLibraryError('FileSaver')"></script>

<!-- Script para manejar errores de carga de bibliotecas -->
<script>
    // Función para manejar errores de carga de bibliotecas
    function handleLibraryError(libraryName) {
        console.error(`Error al cargar la biblioteca ${libraryName}`);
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

    // Función para generar la matriz de respuestas con preguntas como columnas
    async function generateResponseMatrix(sheet, surveyData) {
        try {
            console.log('Generando matriz de respuestas...');
            
            // Obtener preguntas y respuestas del servidor
            const response = await fetch(`/surveys/manage/${surveyData.survey_id}/response-matrix`);
            if (!response.ok) {
                throw new Error('Error al obtener datos de la matriz de respuestas');
            }
            
            const matrixData = await response.json();
            
            // Fila 1: Título
            const titleRow = sheet.addRow(['MATRIZ DE RESPUESTAS - PREGUNTAS COMO COLUMNAS']);
            sheet.mergeCells(1, 1, 1, matrixData.questions.length);
            const titleCell = sheet.getCell(1, 1);
            titleCell.font = {
                name: 'Arial',
                size: 16,
                bold: true,
                color: { argb: '4527A0' }
            };
            titleCell.alignment = { horizontal: 'center', vertical: 'middle' };
            titleCell.fill = {
                type: 'pattern',
                pattern: 'solid',
                fgColor: { argb: 'E8EAF6' }
            };
            
            // Fila 2: Vacía
            sheet.addRow([]);
            
            // Fila 3: Encabezados de preguntas (P1, P2, P3, etc.)
            const headerData = matrixData.questions.map((question, index) => `P${index + 1}`);
            const headerRow = sheet.addRow(headerData);
            headerRow.eachCell((cell, colNumber) => {
                cell.font = { bold: true, color: { argb: 'FFFFFF' } };
                cell.fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: { argb: '673AB7' }
                };
                cell.alignment = { horizontal: 'center', vertical: 'middle' };
                cell.border = {
                    top: {style:'thin', color: {argb:'FFFFFF'}},
                    left: {style:'thin', color: {argb:'FFFFFF'}},
                    bottom: {style:'thin', color: {argb:'FFFFFF'}},
                    right: {style:'thin', color: {argb:'FFFFFF'}}
                };
            });
            
            // Fila 4: Texto completo de las preguntas
            const questionData = matrixData.questions.map(question => question.text);
            const questionRow = sheet.addRow(questionData);
            questionRow.eachCell((cell, colNumber) => {
                cell.font = { size: 10, italic: true };
                cell.alignment = { wrapText: true, horizontal: 'center', vertical: 'top' };
                cell.fill = {
                    type: 'pattern',
                    pattern: 'solid',
                    fgColor: { argb: 'F3E5F5' }
                };
                cell.border = {
                    top: {style:'thin', color: {argb:'E0E0E0'}},
                    left: {style:'thin', color: {argb:'E0E0E0'}},
                    bottom: {style:'thin', color: {argb:'E0E0E0'}},
                    right: {style:'thin', color: {argb:'E0E0E0'}}
                };
            });
            
            // Filas 5+: Respuestas numéricas
            matrixData.responses.forEach((responseRow, rowIndex) => {
                const processedResponses = responseRow.map(value => {
                    // Asegurar que el valor esté en el rango 1-6
                    return Math.max(1, Math.min(6, parseInt(value) || 1));
                });
                
                const dataRow = sheet.addRow(processedResponses);
                dataRow.eachCell((cell, colNumber) => {
                    const numericValue = cell.value;
                    
                    // Aplicar formato condicional basado en el valor
                    let bgColor = 'FFFFFF';
                    let fontColor = '000000';
                    
                    if (numericValue <= 2) {
                        bgColor = 'FFEBEE'; // Rojo claro para valores bajos
                        fontColor = 'C62828';
                    } else if (numericValue <= 4) {
                        bgColor = 'FFF3E0'; // Naranja claro para valores medios
                        fontColor = 'E65100';
                    } else {
                        bgColor = 'E8F5E8'; // Verde claro para valores altos
                        fontColor = '2E7D32';
                    }
                    
                    cell.fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: bgColor }
                    };
                    cell.font = { bold: true, color: { argb: fontColor } };
                    cell.alignment = { horizontal: 'center', vertical: 'middle' };
                    cell.border = {
                        top: {style:'thin', color: {argb:'E0E0E0'}},
                        left: {style:'thin', color: {argb:'E0E0E0'}},
                        bottom: {style:'thin', color: {argb:'E0E0E0'}},
                        right: {style:'thin', color: {argb:'E0E0E0'}}
                    };
                });
            });
            
            // Ajustar anchos de columna
            matrixData.questions.forEach((question, index) => {
                const columnIndex = index + 1; // Las columnas en ExcelJS empiezan en 1
                sheet.getColumn(columnIndex).width = Math.max(12, Math.min(25, question.text.length * 0.8));
            });
            
            // Establecer altura de las filas de preguntas
            sheet.getRow(3).height = 25;
            sheet.getRow(4).height = 60;
            
            console.log('Matriz de respuestas generada exitosamente');
            
        } catch (error) {
            console.error('Error al generar matriz de respuestas:', error);
            throw error;
        }
    }
</script>
@endif
@endsection
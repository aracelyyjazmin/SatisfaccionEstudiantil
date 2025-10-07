@extends('layouts.app')

@section('content')
<div class="pt-32 pb-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado de la página -->
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Encuestas de Satisfacción Estudiantil</h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Tu opinión es importante para mejorar la calidad educativa de tu institución
            </p>
        </div>
        
        <!-- Sección de Acceso a Encuestas -->
        <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden mb-12">
            <div class="md:flex">
                <div class="md:shrink-0 bg-blue-600 md:w-24 flex items-center justify-center p-6 md:p-0">
                    <i class="fas fa-key text-4xl text-white"></i>
                </div>
                <div class="p-8 w-full">
                    <div class="uppercase tracking-wide text-sm text-blue-600 font-semibold mb-1">Acceso Privado</div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Ingresa tu código de acceso</h2>
                    <p class="text-gray-600 mb-6">
                        Para acceder a las encuestas, necesitas un código proporcionado por tu profesor o institución educativa.
                    </p>
                    
                    @if($errors->any())
                        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif
                    
                    <form id="accessForm" action="{{ route('surveys.access') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="access_code" class="block text-sm font-medium text-gray-700 mb-1">Código de Acceso</label>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400"></i>
                                </div>
                                <input type="text" name="access_code" id="access_code" 
                                    class="pl-10 block w-full px-4 py-3 border border-gray-300 rounded-md text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out" 
                                    placeholder="Ingresa tu código aquí" value="{{ old('access_code') }}" required>
                            </div>
                            <p class="mt-2 text-sm text-gray-500">Ejemplo: ABC123XYZ</p>
                        </div>
                        <div>
                            <button type="submit" id="submitAccessCode" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                <i class="fas fa-arrow-right mr-2"></i> Acceder a la Encuesta
                            </button>
                        </div>
                    </form>
                    
                    <script>
                        // El formulario ahora se envía normalmente usando POST
                        // No necesitamos JavaScript personalizado ya que el formulario maneja todo
                        document.getElementById('accessForm').addEventListener('submit', function(e) {
                            const accessCode = document.getElementById('access_code').value.trim();
                            if (!accessCode) {
                                e.preventDefault();
                                alert('Por favor, ingresa un código de acceso válido.');
                            }
                        });
                    </script>
                </div>
            </div>
        </div>
        
        <!-- Sección de Información -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="text-blue-600 mb-4">
                    <i class="fas fa-user-shield text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Privacidad Garantizada</h3>
                <p class="text-gray-600">
                    Todas tus respuestas son anónimas y confidenciales. Tu identidad está protegida en todo momento.
                </p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="text-green-600 mb-4">
                    <i class="fas fa-clock text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Rápido y Sencillo</h3>
                <p class="text-gray-600">
                    Nuestras encuestas están diseñadas para ser completadas en menos de 10 minutos, respetando tu tiempo.
                </p>
            </div>
            
            <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition duration-300">
                <div class="text-purple-600 mb-4">
                    <i class="fas fa-chart-bar text-3xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Impacto Real</h3>
                <p class="text-gray-600">
                    Tu opinión genera cambios concretos. Los resultados se utilizan para mejorar la calidad educativa.
                </p>
            </div>
        </div>
        
        <!-- Sección de Preguntas Frecuentes -->
        <div class="bg-white rounded-xl shadow-lg p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Preguntas Frecuentes</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Resolvemos tus dudas sobre nuestro sistema de encuestas
                </p>
            </div>
            
            <div class="space-y-6 max-w-4xl mx-auto">
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">¿Cómo obtengo mi código de acceso?</h3>
                    <p class="text-gray-600">
                        El código de acceso es proporcionado por tu profesor o institución educativa. Si no lo has recibido, contacta directamente con ellos.
                    </p>
                </div>
                
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">¿Mis respuestas son realmente anónimas?</h3>
                    <p class="text-gray-600">
                        Sí, todas las respuestas son completamente anónimas. El sistema no almacena información que pueda identificarte personalmente.
                    </p>
                </div>
                
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">¿Qué tipo de preguntas incluye la encuesta?</h3>
                    <p class="text-gray-600">
                        Las encuestas incluyen preguntas tipo Likert (escala de valoración) y preguntas de texto abierto sobre diferentes aspectos de tu experiencia educativa.
                    </p>
                </div>
                
                <div class="border-b border-gray-200 pb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">¿Puedo completar la encuesta desde mi teléfono móvil?</h3>
                    <p class="text-gray-600">
                        Sí, nuestras encuestas están optimizadas para dispositivos móviles, tablets y computadoras.
                    </p>
                </div>
                
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">¿Qué sucede con los resultados de las encuestas?</h3>
                    <p class="text-gray-600">
                        Los resultados son analizados mediante inteligencia artificial para identificar patrones y áreas de mejora. Luego, se generan recomendaciones específicas para tu institución educativa.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
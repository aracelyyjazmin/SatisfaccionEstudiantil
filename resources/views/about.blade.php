@extends('layouts.app')

@section('content')
<div class="pt-32 pb-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado de la página -->
        <div class="text-center mb-16">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Sobre Nosotros</h1>
            <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">Conoce más sobre nuestra plataforma de análisis de satisfacción estudiantil impulsada por inteligencia artificial</p>
        </div>
        
        <!-- Sección de Misión -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0 md:pr-8">
                    <div class="bg-blue-600 text-white p-4 rounded-full inline-block mb-4">
                        <i class="fas fa-bullseye text-3xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Nuestra Misión</h2>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        Transformar la educación a través del análisis inteligente de la satisfacción estudiantil. Buscamos proporcionar a las instituciones educativas herramientas avanzadas que les permitan comprender mejor las necesidades de sus estudiantes y mejorar continuamente la calidad de la enseñanza.
                    </p>
                </div>
                <div class="md:w-1/2">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Equipo de trabajo" class="rounded-lg shadow-md w-full h-auto object-cover">
                </div>
            </div>
        </div>
        
        <!-- Sección de Tecnología IA -->
        <div class="bg-gradient-to-r from-blue-700 to-indigo-800 text-white rounded-xl shadow-lg p-8 mb-12">
            <div class="text-center mb-8">
                <div class="bg-white/20 backdrop-blur-sm p-4 rounded-full inline-block mb-4">
                    <i class="fas fa-brain text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">Inteligencia Artificial a tu Servicio</h2>
                <p class="text-xl max-w-3xl mx-auto">
                    Nuestra plataforma utiliza algoritmos avanzados de inteligencia artificial para analizar datos de encuestas y proporcionar insights valiosos.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 hover:bg-white/20 transition duration-300">
                    <div class="text-blue-300 mb-4">
                        <i class="fas fa-chart-pie text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Análisis de Encuestas</h3>
                    <p class="text-blue-100">
                        Procesamos encuestas tipo Likert y preguntas de texto abierto para extraer patrones, tendencias y sentimientos de los estudiantes.
                    </p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 hover:bg-white/20 transition duration-300">
                    <div class="text-blue-300 mb-4">
                        <i class="fas fa-lightbulb text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Recomendaciones Personalizadas</h3>
                    <p class="text-blue-100">
                        Generamos recomendaciones específicas basadas en los resultados del análisis para mejorar la experiencia educativa.
                    </p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-6 hover:bg-white/20 transition duration-300">
                    <div class="text-blue-300 mb-4">
                        <i class="fas fa-tasks text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Plan de Acción</h3>
                    <p class="text-blue-100">
                        Creamos planes de acción detallados y prácticos para implementar mejoras basadas en los datos recopilados.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Sección de Dimensiones -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-12">
            <div class="text-center mb-8">
                <div class="bg-blue-600 text-white p-4 rounded-full inline-block mb-4">
                    <i class="fas fa-cubes text-3xl"></i>
                </div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Dimensiones de Análisis</h2>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Nuestras encuestas abarcan múltiples dimensiones para proporcionar una visión integral de la satisfacción estudiantil.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-100 text-blue-600 p-3 rounded-full mr-4">
                            <i class="fas fa-flag text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Orgullo Institucional</h3>
                    </div>
                    <p class="text-gray-600">
                        Evaluamos el nivel de identificación, pertenencia y orgullo que sienten los estudiantes hacia su institución educativa, factores clave para la retención y el compromiso estudiantil.
                    </p>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-4">
                        <div class="bg-green-100 text-green-600 p-3 rounded-full mr-4">
                            <i class="fas fa-award text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Calidad General de la Formación</h3>
                    </div>
                    <p class="text-gray-600">
                        Analizamos la percepción de los estudiantes sobre la calidad de la enseñanza, el plan de estudios, los recursos educativos y la infraestructura académica.
                    </p>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-4">
                        <div class="bg-purple-100 text-purple-600 p-3 rounded-full mr-4">
                            <i class="fas fa-brain text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Desarrollo de Habilidades</h3>
                    </div>
                    <p class="text-gray-600">
                        Medimos cómo los estudiantes perciben el desarrollo de sus habilidades técnicas, blandas y competencias profesionales a lo largo de su formación académica.
                    </p>
                </div>
                
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition duration-300">
                    <div class="flex items-center mb-4">
                        <div class="bg-orange-100 text-orange-600 p-3 rounded-full mr-4">
                            <i class="fas fa-bullseye text-xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-800">Cumplimiento de Metas</h3>
                    </div>
                    <p class="text-gray-600">
                        Evaluamos si los estudiantes sienten que están alcanzando sus objetivos educativos y si la institución está cumpliendo con las expectativas y promesas establecidas.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Sección de Beneficios -->
        <div class="bg-gray-900 text-white rounded-xl shadow-lg p-8">
            <div class="text-center mb-8">
                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-full inline-block mb-4">
                    <i class="fas fa-star text-3xl text-yellow-400"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">Beneficios de Nuestra Plataforma</h2>
                <p class="text-xl max-w-3xl mx-auto text-gray-300">
                    Descubre cómo nuestra solución puede transformar la experiencia educativa en tu institución.
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-gradient-to-br from-gray-800 to-gray-700 rounded-lg p-6 hover:from-gray-700 hover:to-gray-600 transition duration-300">
                    <div class="text-blue-400 mb-4">
                        <i class="fas fa-chart-line text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Mejora Continua</h3>
                    <p class="text-gray-300">
                        Identifica áreas de oportunidad y mide el progreso a lo largo del tiempo para una mejora educativa constante.
                    </p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-800 to-gray-700 rounded-lg p-6 hover:from-gray-700 hover:to-gray-600 transition duration-300">
                    <div class="text-green-400 mb-4">
                        <i class="fas fa-users text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Mayor Retención</h3>
                    <p class="text-gray-300">
                        Aumenta la satisfacción y el compromiso estudiantil, lo que se traduce en mejores tasas de retención.
                    </p>
                </div>
                
                <div class="bg-gradient-to-br from-gray-800 to-gray-700 rounded-lg p-6 hover:from-gray-700 hover:to-gray-600 transition duration-300">
                    <div class="text-purple-400 mb-4">
                        <i class="fas fa-trophy text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Prestigio Institucional</h3>
                    <p class="text-gray-300">
                        Demuestra el compromiso con la calidad educativa y la satisfacción estudiantil, mejorando la reputación de tu institución.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="pt-32 pb-16 bg-gray-50">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-8">
                <div class="flex justify-center mb-6">
                    <div class="bg-green-100 text-green-600 p-4 rounded-full">
                        <i class="fas fa-check-circle text-4xl"></i>
                    </div>
                </div>
                
                <h1 class="text-3xl font-bold text-center text-gray-800 mb-4">¡Gracias por tu participación!</h1>
                
                <p class="text-lg text-center text-gray-600 mb-6">
                    Tu opinión es muy valiosa para nosotros. Tus respuestas nos ayudarán a mejorar la calidad educativa de nuestra institución.
                </p>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 mb-6" role="alert">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-info-circle mt-1"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium">Tus respuestas han sido registradas de forma anónima y serán analizadas para implementar mejoras.</p>
                        </div>
                    </div>
                </div>
                
                <div class="space-y-6 mb-8">
                    <div class="flex items-center">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-full mr-3">
                            <i class="fas fa-robot"></i>
                        </div>
                        <p class="text-gray-700">Nuestro sistema de inteligencia artificial analizará tus respuestas junto con las de otros estudiantes.</p>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="bg-purple-100 text-purple-600 p-2 rounded-full mr-3">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <p class="text-gray-700">Generaremos informes detallados sobre las áreas de mejora identificadas.</p>
                    </div>
                    
                    <div class="flex items-center">
                        <div class="bg-green-100 text-green-600 p-2 rounded-full mr-3">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <p class="text-gray-700">Desarrollaremos planes de acción específicos basados en los resultados.</p>
                    </div>
                </div>
                
                <div class="flex justify-center space-x-4">
                    <a href="{{ route('surveys.index') }}" class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium rounded-lg transition duration-300 ease-in-out">
                        <i class="fas fa-arrow-left mr-2"></i> Volver a Encuestas
                    </a>
                    
                    <a href="{{ url('/') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-300 ease-in-out">
                        <i class="fas fa-home mr-2"></i> Ir al Inicio
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
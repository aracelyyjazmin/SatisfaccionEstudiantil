@extends('layouts.app')

@section('content')
<div class="pt-32 pb-12">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Panel de Profesor</h1>
                    <p class="text-gray-600"><i class="fas fa-school mr-2"></i>{{ $profesor->institucion_educativa }}</p>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition-colors duration-300">
                        <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                    </button>
                </form>
            </div>

            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-blue-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-blue-600 rounded-full">
                            <i class="fas fa-clipboard-list text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Mis Cuestionarios</h2>
                            <p class="text-3xl font-bold">{{ $surveyCount }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-green-600 rounded-full">
                            <i class="fas fa-users text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Respuestas</h2>
                            <p class="text-3xl font-bold">{{ $responseCount }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-purple-500 text-white rounded-lg p-6 shadow-md">
                    <div class="flex items-center">
                        <div class="p-3 bg-purple-600 rounded-full">
                            <i class="fas fa-chart-bar text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h2 class="text-lg font-semibold">Análisis</h2>
                            <p class="text-3xl font-bold">{{ $analysisCount }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Mis Cuestionarios</h2>
                    <a href="{{ route('surveys.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors duration-300">
                        <i class="fas fa-plus mr-2"></i> Nuevo Cuestionario
                    </a>
                </div>

                @if(count(Auth::user()->surveys ?? []) > 0)
                    <!-- Versión para escritorio (md y superior) -->
                    <div class="hidden md:block bg-white shadow overflow-hidden rounded-lg">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                                    <th scope="col" class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach(Auth::user()->surveys as $survey)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{ $survey->title }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-500">{{ $survey->access_code }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @if($survey->is_active)
                                            <span class="px-3 py-1 inline-flex items-center justify-center text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                <i class="fas fa-check-circle mr-1"></i> Activa
                                            </span>
                                        @else
                                            <span class="px-3 py-1 inline-flex items-center justify-center text-sm leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                                <i class="fas fa-times-circle mr-1"></i> Inactiva
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex justify-center items-center space-x-4">
                                            <a href="{{ route('surveys.questions.create', $survey->id) }}" class="text-blue-600 hover:text-blue-900" title="Agregar Preguntas">
                                                <i class="fas fa-question-circle text-xl"></i>
                                            </a>
                                            <a href="{{ route('surveys.responses', $survey->id) }}" class="text-purple-600 hover:text-purple-900" title="Ver Respuestas ({{ $survey->responses_count }})">
                                                <i class="fas fa-poll text-xl"></i>
                                                <span class="text-xs">{{ $survey->responses_count }}</span>
                                            </a>
                                            <a href="{{ route('surveys.edit', $survey->id) }}" class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                                <i class="fas fa-edit text-xl"></i>
                                            </a>
                                            @if(!$survey->is_active)
                                                <a href="{{ route('surveys.sentiment.analysis', $survey->id) }}" class="text-orange-600 hover:text-orange-900" title="Mejorar con IA">
                                                    <i class="fas fa-robot text-xl"></i>
                                                </a>
                                            @endif
                                            <form action="{{ route('surveys.destroy', $survey->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar esta encuesta?')">
                                                    <i class="fas fa-trash text-xl"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Versión para móviles (sm y xs) -->
                    <div class="md:hidden space-y-4">
                        @foreach(Auth::user()->surveys as $survey)
                        <div class="bg-white shadow rounded-lg p-4 border-l-4 border-blue-500">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-medium text-gray-900">{{ $survey->title }}</h3>
                                <div>
                                    @if($survey->is_active)
                                        <span class="px-2 py-1 inline-flex items-center text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i> Activa
                                        </span>
                                    @else
                                        <span class="px-2 py-1 inline-flex items-center text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i> Inactiva
                                        </span>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="mb-3 text-sm">
                                <div>
                                    <span class="text-gray-500 font-medium">Código:</span>
                                    <p class="text-gray-800">{{ $survey->access_code }}</p>
                                </div>
                            </div>
                            
                            <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                                <div class="flex space-x-3">
                                    <a href="{{ route('surveys.questions.create', $survey->id) }}" class="text-blue-600 hover:text-blue-900" title="Agregar Preguntas">
                                        <i class="fas fa-question-circle"></i>
                                    </a>
                                    <a href="{{ route('surveys.responses', $survey->id) }}" class="text-purple-600 hover:text-purple-900" title="Ver Respuestas ({{ $survey->responses_count }})">
                                        <i class="fas fa-poll"></i>
                                        <span class="text-xs">{{ $survey->responses_count }}</span>
                                    </a>
                                    <a href="{{ route('surveys.edit', $survey->id) }}" class="text-indigo-600 hover:text-indigo-900" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if(!$survey->is_active)
                                        <a href="{{ route('surveys.sentiment.analysis', $survey->id) }}" class="text-orange-600 hover:text-orange-900" title="Mejorar con IA">
                                            <i class="fas fa-robot"></i>
                                        </a>
                                    @endif
                                </div>
                                <form action="{{ route('surveys.destroy', $survey->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" title="Eliminar" onclick="return confirm('¿Estás seguro de que deseas eliminar esta encuesta?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="bg-gray-50 p-6 text-center rounded-lg">
                        <p class="text-gray-500">No tienes cuestionarios creados aún.</p>
                        <a href="{{ route('surveys.create') }}" class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition-colors duration-300">
                            <i class="fas fa-plus mr-2"></i> Crear mi primer cuestionario
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
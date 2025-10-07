@extends('layouts.app')

@section('content')
<div class="pt-10 container mx-auto px-4 sm:px-6 lg:px-8 py-8 mt-20">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Mis Encuestas</h1>
            <a href="{{ route('surveys.create') }}" class="btn-primary flex items-center">
                <i class="fas fa-plus mr-2"></i> Crear Nueva Encuesta
            </a>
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

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <div class="ml-3">
                        <p>{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($surveys->isEmpty())
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-8 text-center">
                <div class="text-blue-500 text-5xl mb-4">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">No tienes encuestas creadas</h3>
                <p class="text-gray-600 mb-6">Comienza creando tu primera encuesta para recopilar feedback de tus estudiantes.</p>
                <a href="{{ route('surveys.create') }}" class="btn-primary inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i> Crear Mi Primera Encuesta
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-lg overflow-hidden">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Título</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Código de Acceso</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Disponibilidad</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($surveys as $survey)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $survey->title }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($survey->description, 50) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900 font-mono bg-gray-100 px-2 py-1 rounded">{{ $survey->access_code }}</div>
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
                                    <div class="text-sm text-gray-900 inline-block px-3 py-1 rounded-md bg-gray-50">
                                        @if($survey->available_from && $survey->available_until)
                                            Del {{ \Carbon\Carbon::parse($survey->available_from)->format('d/m/Y') }}
                                            al {{ \Carbon\Carbon::parse($survey->available_until)->format('d/m/Y') }}
                                        @elseif($survey->available_from)
                                            Desde {{ \Carbon\Carbon::parse($survey->available_from)->format('d/m/Y') }}
                                        @elseif($survey->available_until)
                                            Hasta {{ \Carbon\Carbon::parse($survey->available_until)->format('d/m/Y') }}
                                        @else
                                            Sin restricción
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="flex justify-center items-center space-x-4">
                                        <a href="{{ route('surveys.questions.create', $survey->id) }}" class="text-blue-600 hover:text-blue-900" title="Agregar Preguntas">
                                            <i class="fas fa-question-circle text-xl"></i>
                                        </a>
                                        <a href="{{ route('surveys.responses', $survey->id) }}" class="text-purple-600 hover:text-purple-900" title="Ver Respuestas">
                                            <i class="fas fa-poll text-xl"></i>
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

            <div class="mt-4">
                {{ $surveys->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Cualquier script adicional que necesites
</script>
@endsection
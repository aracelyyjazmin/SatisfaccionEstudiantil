<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIAnalysisController extends Controller
{
    protected $apiKey;
    protected $apiUrl;
    protected $model;

    public function __construct()
    {
        $this->apiKey = env('OPENROUTER_API_KEY');
        $this->apiUrl = env('OPENROUTER_API_URL');
        $this->model = env('OPENROUTER_MODEL');
    }

    /**
     * Analiza si una respuesta tiene sentido con respecto a una pregunta
     * Puede ser llamado directamente desde el código o a través de una solicitud HTTP
     *
     * @param string|Request $questionOrRequest La pregunta original o la solicitud HTTP
     * @param string|null $answer La respuesta dada por el usuario (opcional si se pasa Request)
     * @return string|JsonResponse El análisis de la IA (máximo 100 caracteres) o una respuesta JSON
     */
    public function analyzeResponse($questionOrRequest, $answer = null)
    {
        try {
            // Determinar si estamos recibiendo una solicitud HTTP o parámetros directos
            if ($questionOrRequest instanceof Request) {
                $request = $questionOrRequest;
                $question = $request->input('question');
                $answer = $request->input('answer');
                $isHttpRequest = true;
            } else {
                $question = $questionOrRequest;
                $isHttpRequest = false;
            }
            
            // Validar que tenemos los datos necesarios
            if (empty($question) || empty($answer)) {
                $errorMessage = 'La pregunta y la respuesta son obligatorias';
                return $isHttpRequest ? response()->json(['error' => $errorMessage], 400) : $errorMessage;
            }
            
            $systemMessage = "Analiza si la respuesta es coherente con la pregunta. "
                . "Responde con un máximo de 100 caracteres tu respuestas, no especifiques mucho, solo da la respuesta necesaria para saber si la pregunta es coherente o no y la razón.";

            $userMessage = "P: {$question}\nR: {$answer}\n\nAnálisis:";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'HTTP-Referer' => config('app.url'),
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemMessage],
                    ['role' => 'user', 'content' => $userMessage]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $analysis = $result['choices'][0]['message']['content'] ?? 'No se pudo analizar la respuesta.';
                
                // Asegurar que la respuesta no exceda los 250 caracteres
                if (strlen($analysis) > 250) {
                    $analysis = substr($analysis, 0, 47) . '...';
                }
                
                // Devolver la respuesta según el tipo de solicitud
                return $isHttpRequest 
                    ? response()->json(['analysis' => $analysis]) 
                    : $analysis;
            } else {
                $errorMessage = 'No se pudo analizar la respuesta.';
                Log::error('Error al analizar respuesta con OpenRouter: ' . $response->body());
                return $isHttpRequest 
                    ? response()->json(['error' => $errorMessage], 500) 
                    : $errorMessage;
            }
        } catch (\Exception $e) {
            $errorMessage = 'Error al analizar la respuesta.';
            Log::error('Excepción al analizar respuesta: ' . $e->getMessage());
            return $isHttpRequest 
                ? response()->json(['error' => $errorMessage], 500) 
                : $errorMessage;
        }
    }

    /**
     * Analiza una respuesta individual de forma asíncrona
     * Específicamente diseñado para llamadas AJAX desde la vista de respuestas
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function analyzeSingleResponse(Request $request): JsonResponse
    {
        try {
            $question = $request->input('question');
            $answer = $request->input('answer');
            $questionId = $request->input('question_id');
            $responseId = $request->input('response_id');
            
            // Validar que tenemos los datos necesarios
            if (empty($question) || empty($answer)) {
                return response()->json([
                    'success' => false,
                    'error' => 'La pregunta y la respuesta son obligatorias'
                ], 400);
            }
            
            // Si la respuesta está vacía o es 'Sin respuesta', proporcionamos análisis empático
            if (empty($answer) || $answer == 'Sin respuesta') {
                return response()->json([
                    'success' => true,
                    'analysis' => "Tengo entendido que el estudiante prefirió no responder en este momento, lo cual es válido.",
                    'question_id' => $questionId,
                    'response_id' => $responseId
                ]);
            }
            
            // AHORA ANALIZAMOS TODAS LAS RESPUESTAS SIN IMPORTAR LA LONGITUD
            
            $systemMessage = "Eres un analista empático de respuestas estudiantiles. Tu trabajo es interpretar las respuestas de estudiantes jóvenes con máxima comprensión y empatía.

INSTRUCCIONES ESPECÍFICAS:
1. SIEMPRE responde en español
2. SIEMPRE comienza tu análisis con 'El estudiante dijo...' cuando la respuesta tenga algún sentido relacionado con la pregunta
3. SOLO usa 'No le encuentro sentido a la respuesta en base a la pregunta' cuando la respuesta sea completamente incoherente o sin relación alguna
4. Después de decir que no le encuentras sentido, SIEMPRE da libre albedrío diciendo algo como 'sin embargo, respeto su libertad de expresión'
5. Sé generoso en tu interpretación - busca cualquier conexión posible
6. Máximo 200 caracteres en tu respuesta
7. Nunca uses palabras como 'incoherente', 'sin sentido' o 'irrelevante' a menos que sea absolutamente necesario
8. Todas tus respuestas deben estar en español, sin excepción

EJEMPLOS:
- Para 'si': 'Tengo entendido que el estudiante dijo que sí, expresando una respuesta afirmativa a la pregunta.'
- Para 'no se': 'Tengo entendido que el estudiante dijo que no sabe, lo cual es una respuesta honesta y válida.'
- Para 'jajaja': 'Tengo entendido que el estudiante expresó humor o diversión, posiblemente relacionado con el tema.'
- Para respuestas totalmente sin relación: 'No le encuentro sentido a la respuesta en base a la pregunta, sin embargo, respeto su libertad de expresión.'";

            $userMessage = "Pregunta: {$question}\nRespuesta del estudiante: {$answer}\n\nPor favor analiza esta respuesta:";

            $response = Http::timeout(15)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'HTTP-Referer' => config('app.url'),
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemMessage],
                    ['role' => 'user', 'content' => $userMessage]
                ]
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $analysis = $result['choices'][0]['message']['content'] ?? 'Tengo entendido que el estudiante quiso expresar algo relacionado con la pregunta.';
                
                // Limpiar caracteres especiales pero mantener el texto completo
                $analysis = trim(preg_replace('/[^\p{L}\p{N}\s\.,;:¿?¡!\-]/u', '', $analysis));
                
                // NO TRUNCAMOS AQUÍ - dejamos que la vista maneje la visualización
                // El análisis completo se envía al frontend para que pueda mostrarse en el modal
                
                return response()->json([
                    'success' => true,
                    'analysis' => $analysis,
                    'question_id' => $questionId,
                    'response_id' => $responseId
                ]);
            } else {
                Log::error('Error al analizar respuesta con OpenRouter: ' . $response->body());
                // Fallback empático con la nueva frase
                $fallbackAnalysis = "Tengo entendido que el estudiante quiso expresar algo relacionado con '{$answer}', aunque no pude procesar completamente su respuesta.";
                return response()->json([
                    'success' => true,
                    'analysis' => $fallbackAnalysis,
                    'question_id' => $questionId,
                    'response_id' => $responseId
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Excepción al analizar respuesta: ' . $e->getMessage());
            // Fallback empático con la nueva frase
            $fallbackAnalysis = "Tengo entendido que el estudiante quiso comunicar algo relacionado con '{$answer}'.";
            return response()->json([
                'success' => true,
                'analysis' => $fallbackAnalysis,
                'question_id' => $request->input('question_id'),
                'response_id' => $request->input('response_id')
            ]);
        }
    }

    /**
     * Convierte respuestas abiertas a escala Likert 1-6 usando IA
     * Específicamente diseñado para la exportación Excel
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function convertToLikertScale(Request $request): JsonResponse
    {
        try {
            $responses = $request->input('responses', []);
            
            if (empty($responses)) {
                return response()->json([
                    'success' => false,
                    'error' => 'No se proporcionaron respuestas para convertir'
                ], 400);
            }

            $convertedResponses = [];
            
            foreach ($responses as $response) {
                $question = $response['question'] ?? '';
                $answer = $response['answer'] ?? '';
                $responseId = $response['response_id'] ?? '';
                
                if (empty($question) || empty($answer)) {
                    // Si no hay respuesta válida, asignar valor neutral (3)
                    $convertedResponses[] = [
                        'response_id' => $responseId,
                        'original_answer' => $answer,
                        'likert_value' => 3,
                        'reasoning' => 'Respuesta vacía o inválida - asignado valor neutral'
                    ];
                    continue;
                }

                // Convertir la respuesta usando IA
                $likertValue = $this->convertResponseToLikert($question, $answer);
                
                $convertedResponses[] = [
                    'response_id' => $responseId,
                    'original_answer' => $answer,
                    'likert_value' => $likertValue['value'],
                    'reasoning' => $likertValue['reasoning']
                ];
            }

            return response()->json([
                'success' => true,
                'converted_responses' => $convertedResponses
            ]);

        } catch (\Exception $e) {
            Log::error('Error al convertir respuestas a escala Likert: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error interno al procesar las respuestas'
            ], 500);
        }
    }

    /**
     * Convierte una respuesta individual a escala Likert 1-6 usando IA
     *
     * @param string $question
     * @param string $answer
     * @return array
     */
    private function convertResponseToLikert(string $question, string $answer): array
    {
        try {
            $systemMessage = "Eres un experto en análisis de respuestas educativas. Tu tarea es convertir respuestas abiertas a una escala Likert del 1 al 6, donde:

1 = Muy negativo/Muy malo/Totalmente en desacuerdo
2 = Negativo/Malo/En desacuerdo  
3 = Ligeramente negativo/Regular/Ligeramente en desacuerdo
4 = Ligeramente positivo/Bueno/Ligeramente de acuerdo
5 = Positivo/Muy bueno/De acuerdo
6 = Muy positivo/Excelente/Totalmente de acuerdo

INSTRUCCIONES IMPORTANTES:
- Analiza el sentimiento y la valoración implícita en la respuesta
- Considera el contexto de la pregunta para determinar la escala
- Si la respuesta es neutral o ambigua, asigna valor 3 o 4
- Si hay aspectos tanto positivos como negativos, pondera hacia el sentimiento predominante
- SIEMPRE responde en español
- Todas tus respuestas deben estar en español, sin excepción

Responde ÚNICAMENTE con un número del 1 al 6, seguido de dos puntos y una breve explicación en español (máximo 50 palabras).
Ejemplo: '4: La respuesta muestra una actitud ligeramente positiva hacia el tema.'";

            $userMessage = "Pregunta: {$question}\n\nRespuesta del estudiante: {$answer}\n\nConversión a escala Likert (1-6):";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'HTTP-Referer' => config('app.url'),
                'Content-Type' => 'application/json',
            ])->timeout(30)->post($this->apiUrl, [
                'model' => $this->model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemMessage],
                    ['role' => 'user', 'content' => $userMessage]
                ],
                'max_tokens' => 100,
                'temperature' => 0.3
            ]);

            if ($response->successful()) {
                $result = $response->json();
                $aiResponse = $result['choices'][0]['message']['content'] ?? '3: No se pudo analizar la respuesta.';
                
                // Extraer el valor numérico y la explicación
                if (preg_match('/^(\d+):\s*(.+)$/', trim($aiResponse), $matches)) {
                    $value = (int)$matches[1];
                    $reasoning = trim($matches[2]);
                    
                    // Validar que el valor esté en el rango correcto
                    if ($value < 1 || $value > 6) {
                        $value = 3; // Valor por defecto si está fuera de rango
                        $reasoning = 'Valor fuera de rango - asignado valor neutral';
                    }
                } else {
                    // Si no se puede parsear la respuesta, usar valor por defecto
                    $value = 3;
                    $reasoning = 'No se pudo interpretar la respuesta de la IA - asignado valor neutral';
                }

                return [
                    'value' => $value,
                    'reasoning' => $reasoning
                ];
            } else {
                Log::error('Error al convertir respuesta con OpenRouter: ' . $response->body());
                return [
                    'value' => 3,
                    'reasoning' => 'Error en la conversión - asignado valor neutral'
                ];
            }
        } catch (\Exception $e) {
            Log::error('Excepción al convertir respuesta a Likert: ' . $e->getMessage());
            return [
                'value' => 3,
                'reasoning' => 'Error técnico - asignado valor neutral'
            ];
        }
    }
}
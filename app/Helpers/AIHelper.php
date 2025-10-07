<?php

namespace App\Helpers;

use App\Http\Controllers\AIAnalysisController;

class AIHelper
{
    /**
     * Analiza si una respuesta tiene sentido con respecto a una pregunta
     *
     * @param string $question La pregunta original
     * @param string $answer La respuesta dada por el usuario
     * @return string|null El análisis de la IA (máximo 100 caracteres) o null si no se puede analizar
     */
    public static function analyzeResponse($question, $answer)
    {
        // Si la respuesta está vacía o es 'Sin respuesta', no analizamos
        if (empty($answer) || $answer == 'Sin respuesta') {
            return null;
        }
        
        // Si la respuesta es muy corta (menos de 5 caracteres), no analizamos
        if (strlen(trim($answer)) < 5) {
            return null;
        }
        
        $controller = new AIAnalysisController();
        return $controller->analyzeResponse($question, $answer);
    }
}
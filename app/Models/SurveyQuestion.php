<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyQuestion extends Model
{
    use HasFactory;

    /**
     * Constantes para las dimensiones de las preguntas
     */
    const DIMENSION_ORGULLO_INSTITUCIONAL = 'orgullo_institucional';
    const DIMENSION_CALIDAD_GENERAL = 'calidad_general';
    const DIMENSION_DESARROLLO_HABILIDADES = 'desarrollo_habilidades';
    const DIMENSION_CUMPLIMIENTO_METAS = 'cumplimiento_metas';

    /**
     * Máximo de preguntas por dimensión
     */
    const MAX_QUESTIONS_PER_DIMENSION = 8;

    /**
     * Total de preguntas requeridas por encuesta
     */
    const TOTAL_QUESTIONS_REQUIRED = 32;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'survey_id',
        'question_text',
        'question_type',
        'dimension',
        'order',
        'required'
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'required' => 'boolean',
    ];

    /**
     * Obtener la encuesta a la que pertenece esta pregunta.
     */
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    /**
     * Determinar si la pregunta es de tipo Likert.
     *
     * @return bool
     */
    public function isLikert()
    {
        return $this->question_type === 'likert';
    }

    /**
     * Determinar si la pregunta es de tipo texto.
     *
     * @return bool
     */
    public function isText()
    {
        return $this->question_type === 'text';
    }

    /**
     * Obtener todas las dimensiones disponibles
     *
     * @return array
     */
    public static function getDimensions()
    {
        return [
            self::DIMENSION_ORGULLO_INSTITUCIONAL => 'Orgullo Institucional',
            self::DIMENSION_CALIDAD_GENERAL => 'Calidad General',
            self::DIMENSION_DESARROLLO_HABILIDADES => 'Desarrollo de Habilidades',
            self::DIMENSION_CUMPLIMIENTO_METAS => 'Cumplimiento de Metas'
        ];
    }

    /**
     * Obtener el nombre legible de una dimensión
     *
     * @param string $dimension
     * @return string
     */
    public static function getDimensionName($dimension)
    {
        $dimensions = self::getDimensions();
        return $dimensions[$dimension] ?? $dimension;
    }

    /**
     * Contar preguntas por dimensión en una encuesta
     *
     * @param int $surveyId
     * @param string $dimension
     * @return int
     */
    public static function countByDimension($surveyId, $dimension)
    {
        return self::where('survey_id', $surveyId)
                  ->where('dimension', $dimension)
                  ->count();
    }

    /**
     * Verificar si una dimensión está completa (8 preguntas)
     *
     * @param int $surveyId
     * @param string $dimension
     * @return bool
     */
    public static function isDimensionComplete($surveyId, $dimension)
    {
        return self::countByDimension($surveyId, $dimension) >= self::MAX_QUESTIONS_PER_DIMENSION;
    }

    /**
     * Verificar si una encuesta está completa (32 preguntas total)
     *
     * @param int $surveyId
     * @return bool
     */
    public static function isSurveyComplete($surveyId)
    {
        return self::where('survey_id', $surveyId)->count() >= self::TOTAL_QUESTIONS_REQUIRED;
    }

    /**
     * Obtener estadísticas de preguntas por dimensión para una encuesta
     *
     * @param int $surveyId
     * @return array
     */
    public static function getDimensionStats($surveyId)
    {
        $stats = [];
        foreach (self::getDimensions() as $key => $name) {
            $count = self::countByDimension($surveyId, $key);
            $stats[$key] = [
                'name' => $name,
                'count' => $count,
                'remaining' => self::MAX_QUESTIONS_PER_DIMENSION - $count,
                'complete' => $count >= self::MAX_QUESTIONS_PER_DIMENSION
            ];
        }
        return $stats;
    }
}
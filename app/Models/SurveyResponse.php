<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyResponse extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'survey_id',
        'response_id',
        'responses'
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'responses' => 'array',
    ];

    /**
     * Obtener la encuesta asociada a esta respuesta.
     */
    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    /**
     * Obtener el valor de una respuesta específica por su clave.
     *
     * @param string $key
     * @return mixed|null
     */
    public function getResponseValue($key)
    {
        $responses = $this->responses;
        
        return $responses[$key] ?? null;
    }

    /**
     * Calcular el promedio de las respuestas numéricas para una dimensión específica.
     *
     * @param array $keys Las claves de las respuestas a promediar
     * @return float|null
     */
    public function calculateAverageForDimension(array $keys)
    {
        $responses = $this->responses;
        $values = [];

        foreach ($keys as $key) {
            if (isset($responses[$key]) && is_numeric($responses[$key])) {
                $values[] = (float) $responses[$key];
            }
        }

        if (empty($values)) {
            return null;
        }

        return array_sum($values) / count($values);
    }

    /**
     * Obtener todas las respuestas de texto abierto.
     *
     * @param array $keys Las claves de las respuestas de texto abierto
     * @return array
     */
    public function getOpenTextResponses(array $keys)
    {
        $responses = $this->responses;
        $textResponses = [];

        foreach ($keys as $key) {
            if (isset($responses[$key]) && !empty($responses[$key])) {
                $textResponses[$key] = $responses[$key];
            }
        }

        return $textResponses;
    }
}
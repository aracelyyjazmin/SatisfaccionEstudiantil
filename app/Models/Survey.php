<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'description',
        'institution',
        'access_code',
        'is_active',
        'created_by',
        'teacher_id',
        'expires_at',
        'available_from',
        'available_until',
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
        'available_from' => 'datetime',
        'available_until' => 'datetime',
    ];

    /**
     * Obtener el usuario que creó la encuesta.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    /**
     * Obtener el profesor que realizó la encuesta.
     */
    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Obtener las respuestas asociadas a esta encuesta.
     */
    public function responses()
    {
        return $this->hasMany(SurveyResponse::class);
    }
    
    /**
     * Obtener las preguntas asociadas a esta encuesta.
     */
    public function questions()
    {
        return $this->hasMany(SurveyQuestion::class)->orderBy('order');
    }

    /**
     * Determinar si la encuesta ha expirado.
     *
     * @return bool
     */
    public function hasExpired()
    {
        if (!$this->expires_at) {
            return false;
        }

        return now()->greaterThan($this->expires_at);
    }

    /**
     * Determinar si la encuesta está disponible para ser respondida.
     *
     * @return bool
     */
    public function isAvailable()
    {
        $now = now();
        $isWithinTimeWindow = true;
        
        if ($this->available_from && $this->available_until) {
            $isWithinTimeWindow = $now->greaterThanOrEqualTo($this->available_from) && 
                                  $now->lessThanOrEqualTo($this->available_until);
        } elseif ($this->available_from) {
            $isWithinTimeWindow = $now->greaterThanOrEqualTo($this->available_from);
        } elseif ($this->available_until) {
            $isWithinTimeWindow = $now->lessThanOrEqualTo($this->available_until);
        }
        
        return $this->is_active && !$this->hasExpired() && $isWithinTimeWindow;
    }
    
    /**
     * Obtener el nombre legible de la dimensión.
     *
     * @return string
     */
    public function getDimensionNameAttribute()
    {
        $dimensions = [
            'orgullo_institucional' => 'Orgullo Institucional',
            'calidad_formacion' => 'Calidad de Formación',
            'desarrollo_habilidades' => 'Desarrollo de Habilidades',
            'cumplimiento_metas' => 'Cumplimiento de Metas',
            'general' => 'General'
        ];
        
        return $dimensions[$this->dimension] ?? ucfirst(str_replace('_', ' ', $this->dimension));
    }
}
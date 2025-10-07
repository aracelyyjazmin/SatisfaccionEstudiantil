<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('survey_questions', function (Blueprint $table) {
            $table->enum('dimension', [
                'orgullo_institucional',
                'calidad_general', 
                'desarrollo_habilidades',
                'cumplimiento_metas'
            ])->nullable()->after('question_type')->comment('Dimensión a la que pertenece la pregunta');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('survey_questions', function (Blueprint $table) {
            $table->dropColumn('dimension');
        });
    }
};

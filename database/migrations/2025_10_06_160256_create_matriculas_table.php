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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id('ID_MAT')->primary()->autoIncrement();
            $table->string('CED_CLI', 20);
            $table->string('ID_CUR', 10);
            $table->dateTime('FECHA_MAT')->nullable()->default(now());
            $table->foreign('CED_CLI')->references('CED_CLI')->on('estudiantes')->onDelete('cascade');
            $table->foreign('ID_CUR')->references('ID_CUR')->on('cursos')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};

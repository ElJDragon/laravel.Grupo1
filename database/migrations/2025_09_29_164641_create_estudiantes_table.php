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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->string('CED_CLI', 20)->primary();
            $table->string('NOM_CLI', 100);
            $table->string('APE_CLI', 100);
            $table->string('DIR_CLI', 200)->nullable();
            $table->string('COR_CLI', 100)->nullable();
            $table->string('NUM_CLI', 20)->nullable();
            $table->dateTime('FECHA_REGISTRO')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
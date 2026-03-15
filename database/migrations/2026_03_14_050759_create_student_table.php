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
       Schema::create('student', function (Blueprint $table) {
    $table->id();
    $table->string('Nombre');
    $table->string('Ap_paterno');
    $table->string('Ap_materno');
    $table->string('Sexo');
    $table->string('email');
    $table->string('Carrera');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student');
    }
};

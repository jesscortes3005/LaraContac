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
        // 1. Tabla de Usuarios
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable(); // 🟢 Corregido: en singular 'timestamp'
            $table->string('password');
            $table->string('phone')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes(); // 🟢 Corregido: sin la 't' extra
        });

        // 2. Tabla de Imágenes (Polimórfica)
        Schema::create('images', function (Blueprint $table) {
            $table->id(); // 🟢 Corregido: ya no está duplicado
            $table->string('url');
            $table->morphs('imageable'); // 🟢 Corregido: agregado el ';' al final
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // El orden inverso: primero se borra la que puede depender de la otra
        Schema::dropIfExists('images');
        Schema::dropIfExists('users'); // 🟢 AGREGADO: Para limpiar la base de datos por completo
    }
};
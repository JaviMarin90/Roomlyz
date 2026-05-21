<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->enum('plan', ['basic', 'standard', 'premium']);
            $table->string('blade_file', 100); // p.ej. "basic.index" => public/basic/index.blade.php
            $table->boolean('activo')->default(true);
            $table->text('descripcion')->nullable();
            $table->string('thumbnail', 255)->nullable();
            $table->timestamps();

            $table->index(['plan', 'activo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paroisses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doyenne_id')->constrained('doyennes')->cascadeOnDelete();
            $table->string('name');
            $table->timestamps();

            $table->unique(['doyenne_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paroisses');
    }
};
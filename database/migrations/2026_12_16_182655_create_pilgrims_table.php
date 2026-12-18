<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pilgrims', function (Blueprint $table) {
            $table->id();
            $table->string('token', 36)->unique();
            $table->string('pilgrim_number')->nullable()->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->date('date_naissance');
            $table->string('telephone');
            $table->foreignId('doyenne_id')->constrained('doyennes');
            $table->foreignId('paroisse_id')->constrained('paroisses');
            $table->string('maladie_allergie')->nullable();
            $table->string('photo')->nullable();
            $table->string('status')->default('en_attente'); // en_attente | confirme
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pilgrims');
    }
};
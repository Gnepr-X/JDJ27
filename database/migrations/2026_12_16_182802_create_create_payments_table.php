<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pilgrim_id')->constrained('pilgrims')->cascadeOnDelete();
            $table->foreignId('tshirt_order_id')->nullable()->constrained('tshirt_orders')->cascadeOnDelete();
            $table->string('type');   // inscription | tshirt
            $table->string('method'); // orange_money | wave | mtn_money
            $table->unsignedInteger('amount');
            $table->string('proof')->nullable();
            $table->string('status')->default('en_attente'); // en_attente | valide | rejete
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
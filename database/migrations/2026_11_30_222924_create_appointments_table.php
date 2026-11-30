<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    /**
     * Reverse the migrations.
     */

public function up(): void
{
    Schema::create('appointments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('client_id')->constrained()->cascadeOnDelete();
        $table->string('service');
        $table->date('appointment_date');
        $table->time('appointment_time');
        $table->string('status')->default('Agendado');
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

Public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};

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
        Schema::create('satisfactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_satisfaction_id')->constrained('collection_satisfactions');
            $table->foreignId('ticket_id')->constrained('tickets');
            $table->integer('request_match_rating');
            $table->integer('on_time_rating');
            $table->integer('satisfaction_rating');
            $table->text('feedback')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    
        Schema::dropIfExists('satisfactions');
    }
};

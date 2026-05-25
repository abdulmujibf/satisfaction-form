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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ticket_number')->unique();
            $table->string('summary');
            $table->text('description')->nullable();
            $table->integer('priority')->default(2);
            $table->enum('status', ['open', 'in_progress', 'closed'])->default('open');
            $table->datetime('created_date');
            $table->datetime('updated_date');
            $table->datetime('closed_date')->nullable();
            $table->string('category')->nullable();
            $table->string('dampak')->nullable();
            $table->string('dampak_gangguan')->nullable();
            $table->string('sla_level')->nullable();
            $table->enum('ticket_status', ['open', 'on_progress', 'done'])->default('open');
            $table->string('company')->default('YCAB Foundation');
            $table->string('location')->default('Jabodetabek');
            $table->float('time_spent', 2, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

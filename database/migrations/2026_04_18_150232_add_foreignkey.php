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
        Schema::table('tickets', function (Blueprint $table) {
            $table->string('email_end_user')->nullable()->after('closed_date');
            $table->string('email_assignee')->nullable()->after('email_end_user');
            $table->foreignId('satisfaction_id')->nullable()->constrained('satisfactions')->after('time_spent');
            
            $table->foreign('email_end_user')->references('email')->on('employees');
            $table->foreign('email_assignee')->references('email')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['email_end_user']);
            $table->dropForeign(['email_assignee']);
            $table->dropForeign(['satisfaction_id']);

            $table->dropColumn(['email_end_user', 'email_assignee', 'satisfaction_id']);
        });
    }
};

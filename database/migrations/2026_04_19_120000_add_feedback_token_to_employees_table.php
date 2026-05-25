<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->uuid('feedback_token')->nullable()->unique()->after('email');
        });

        foreach (DB::table('employees')->whereNull('feedback_token')->pluck('id') as $id) {
            DB::table('employees')->where('id', $id)->update([
                'feedback_token' => (string) Str::uuid(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn('feedback_token');
        });
    }
};

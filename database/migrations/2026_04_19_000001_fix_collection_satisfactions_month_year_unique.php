<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collection_satisfactions', function (Blueprint $table) {
            $table->dropUnique(['month']);
            $table->dropUnique(['year']);
        });

        Schema::table('collection_satisfactions', function (Blueprint $table) {
            $table->unique(['month', 'year']);
        });
    }

    public function down(): void
    {
        Schema::table('collection_satisfactions', function (Blueprint $table) {
            $table->dropUnique(['month', 'year']);
        });

        Schema::table('collection_satisfactions', function (Blueprint $table) {
            $table->unique('month');
            $table->unique('year');
        });
    }
};

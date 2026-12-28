<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('working_times', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('day');
        });
    }

    public function down(): void
    {
        Schema::table('working_times', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};

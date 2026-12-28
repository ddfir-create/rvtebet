<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->index('arrival_date');
            $table->index('status');
        });

        Schema::table('working_times', function (Blueprint $table) {
            $table->index('day');
        });

        Schema::table('holidays', function (Blueprint $table) {
            $table->index('holiday');
        });

        Schema::table('blacklist_patients', function (Blueprint $table) {
            $table->index('number');
        });

        Schema::table('biodatas', function (Blueprint $table) {
            $table->string('nik_number', 20)->nullable()->change();
            $table->string('kk_number', 20)->nullable()->change();
            $table->string('parent_nik_number', 20)->nullable()->change();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('subject');
            $table->text('message');
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropIndex(['arrival_date']);
            $table->dropIndex(['status']);
        });

        Schema::table('working_times', function (Blueprint $table) {
            $table->dropIndex(['day']);
        });

        Schema::table('holidays', function (Blueprint $table) {
            $table->dropIndex(['holiday']);
        });

        Schema::table('blacklist_patients', function (Blueprint $table) {
            $table->dropIndex(['number']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('biodatas', function (Blueprint $table) {
            $table->string('gender', 20)->nullable()->after('full_name');
            $table->unsignedSmallInteger('child_order')->nullable()->after('gender');
            $table->string('religion', 30)->nullable()->after('child_order');
            $table->string('birth_place', 100)->nullable()->after('religion');
            $table->text('address')->nullable()->after('parent_nik_number');
            $table->string('rt', 10)->nullable()->after('address');
            $table->string('rw', 10)->nullable()->after('rt');
            $table->string('kelurahan', 100)->nullable()->after('rw');
            $table->string('kecamatan', 100)->nullable()->after('kelurahan');
            $table->string('city', 100)->nullable()->after('kecamatan');
            $table->string('province', 100)->nullable()->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('biodatas', function (Blueprint $table) {
            $table->dropColumn([
                'gender',
                'child_order',
                'religion',
                'birth_place',
                'address',
                'rt',
                'rw',
                'kelurahan',
                'kecamatan',
                'city',
                'province',
            ]);
        });
    }
};

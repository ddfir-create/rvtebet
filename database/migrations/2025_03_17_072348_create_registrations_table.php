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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biodata_id')->constrained('biodatas')->onDelete('cascade');
            $table->string('registration_code')->unique();
            $table->string('day');
            $table->date('arrival_date');
            $table->enum('patient_type', ['pasien baru', 'pasien lama']);
            $table->string('assurance_name')->nullable();
            $table->enum('payment_method', ['Tunai', 'Transfer Bank', 'QRIS', 'Mobile Banking']);
            $table->longText('notes')->nullable();
            $table->enum('status', ['sudah datang', 'belum datang', 'tidak datang'])->default('belum datang');
            $table->dateTime('estimated_arrival');
            $table->bigInteger('queue_number');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};

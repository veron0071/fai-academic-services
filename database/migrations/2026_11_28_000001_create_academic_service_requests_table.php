<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_service_requests', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique()->index();
            $table->string('nim')->index();
            $table->string('nama');
            $table->string('email')->index();
            $table->string('whatsapp')->nullable();
            $table->string('jenjang')->index(); // S1, S2, S3
            $table->string('prodi');
            $table->string('service_slug')->index();
            $table->string('service_name');
            $table->json('form_data')->nullable();
            $table->string('status')->default('pending')->index(); // pending, diproses, selesai, ditolak
            $table->string('nomor_surat')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_service_requests');
    }
};

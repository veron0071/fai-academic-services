<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('academic_service_requests', function (Blueprint $table) {
            $table->string('link_surat')->nullable()->after('nomor_surat');
        });
    }

    public function down(): void
    {
        Schema::table('academic_service_requests', function (Blueprint $table) {
            $table->dropColumn('link_surat');
        });
    }
};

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
        Schema::table('pengumuman_sekolahs', function (Blueprint $table) {
            $table->string('judul')->after('id');
            $table->string('gambar')->nullable()->after('description');
            $table->boolean('is_active')->default(true)->after('gambar');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengumuman_sekolahs', function (Blueprint $table) {
            $table->dropColumn(['judul', 'gambar', 'is_active']);
        });
    }
};


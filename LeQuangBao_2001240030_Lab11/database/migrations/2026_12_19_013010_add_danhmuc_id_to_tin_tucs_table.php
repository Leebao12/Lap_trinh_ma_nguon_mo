<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tin_tucs', function (Blueprint $table) {
            $table->foreignId('danhmuc_id')->nullable()
                  ->constrained('danh_mucs')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tin_tucs', function (Blueprint $table) {
            $table->dropConstrainedForeignId('danhmuc_id');
        });
    }
};
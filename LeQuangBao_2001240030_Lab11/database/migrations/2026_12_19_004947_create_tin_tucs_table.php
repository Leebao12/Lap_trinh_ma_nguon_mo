<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tin_tucs', function (Blueprint $table) {
            $table->id();
            $table->string('tieude', 200);
            $table->string('slug', 255)->nullable()->unique();
            $table->string('tomtat', 300)->nullable();
            $table->longText('noidung');
            $table->date('ngaydang')->nullable();
            $table->string('hinhanh')->nullable();
            $table->string('hinhanh_path', 255)->nullable();
            $table->enum('trang_thai', ['draft', 'published'])
                  ->default('draft');

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tin_tucs');
    }
};
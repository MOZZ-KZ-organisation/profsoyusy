<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            // Тип файла: изображения или один файл
            $table->enum('type', ['images', 'file'])->default('file')->after('file_path');
            
            // Название набора изображений (опционально)
            $table->string('title')->nullable()->after('type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('discounts', function (Blueprint $table) {
            $table->dropColumn(['type', 'title']);
        });
    }
};

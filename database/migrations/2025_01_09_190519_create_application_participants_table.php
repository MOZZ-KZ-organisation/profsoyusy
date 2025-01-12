<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tourist_spot_application_id')->constrained('tourist_spot_applications')->onDelete('cascade');
            $table->string('name');
            $table->string('relation');
            $table->integer('age');
            $table->integer('discount')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_participants');
    }
};

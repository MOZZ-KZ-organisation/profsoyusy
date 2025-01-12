<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sport_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('subdivision_id')->constrained()->onDelete('cascade');
            $table->foreignId('sport_type_id')->constrained('sport_types')->onDelete('cascade');
            $table->date('birth_date');
            $table->integer('height'); 
            $table->integer('weight'); 
            $table->text('previous_sport')->nullable();
            $table->integer('years_experience')->nullable(); 
            $table->integer('months_experience')->nullable();
            $table->integer('start_age')->nullable(); 
            $table->string('achievements')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sport_applications');
    }
};

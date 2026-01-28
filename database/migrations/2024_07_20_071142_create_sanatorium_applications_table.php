<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanatorium_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('subdivision_id');
            $table->date('birth_date');
            $table->date('planned_date');
            $table->integer('days')->default(7); 
            $table->string('diagnosis');   
            $table->unsignedBigInteger('sanatorium_id');     
            $table->string('status')->default('sent');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanatorium_applications');
    }
};

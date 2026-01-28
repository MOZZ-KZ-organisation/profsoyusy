<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bayananul_tour_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('subdivision_id');
            $table->unsignedBigInteger('tourist_spot_id');
            $table->date('arrival_date');
            $table->integer('nights');
            $table->string('room_class');
            $table->integer('people_for_meals');
            $table->enum('transportation', ['own', 'bus']);
            $table->string('status')->default('sent');
            $table->timestamps();
        });        
    }

    public function down(): void
    {
        Schema::dropIfExists('bayananul_tour_applications');
    }
};

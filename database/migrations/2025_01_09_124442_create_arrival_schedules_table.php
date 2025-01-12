<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arrival_schedules', function (Blueprint $table) {
            $table->id();
            $table->integer('number_of_rooms');
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->time('arrival_time');
            $table->time('departure_time');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arrival_schedules');
    }
};

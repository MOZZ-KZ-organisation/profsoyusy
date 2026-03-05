<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tourist_spot_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('subdivision_id');
            $table->unsignedBigInteger('tourist_spot_id');
            $table->unsignedBigInteger('schedule_id');
            $table->string('employee');
            $table->boolean('is_self_transport');
            $table->integer('discount')->nullable();
            $table->string('status')->default('in_review');
            $table->text('response_comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tourist_spot_applications');
    }
};

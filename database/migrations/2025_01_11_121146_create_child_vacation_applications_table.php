<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_vacation_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('subdivision_id');
            $table->string('second_parent_name');
            $table->string('second_parent_phone');
            $table->string('child_name');
            $table->date('child_birthdate');
            $table->string('desired_month');
            $table->text('chronic_diseases_details');
            $table->string('supervising_doctor');
            $table->text('important_notes')->nullable();
            $table->string('status')->default('sent');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_vacation_applications');
    }
};

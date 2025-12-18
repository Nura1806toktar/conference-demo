<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->string('surname');
            $table->string('name');
            $table->string('patronymic')->nullable();
            $table->string('degree')->nullable();
            $table->string('academic_title')->nullable();
            $table->string('science_field')->nullable();
            $table->string('workplace')->nullable();
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->string('country');
            $table->foreignId('city_id')->constrained();
            $table->string('postal_code')->nullable();
            $table->string('address')->nullable();
            $table->string('work_phone')->nullable();
            $table->string('home_phone')->nullable();
            $table->string('email');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};

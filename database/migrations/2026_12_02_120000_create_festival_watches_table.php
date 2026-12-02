<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('festival_watches', function (Blueprint $table) {
            $table->id();
            $table->string('festival_name');
            $table->date('expected_on')->nullable();
            $table->string('tithi_name');
            $table->unsignedInteger('days_left')->default(0);
            $table->boolean('ready')->default(false);
            $table->string('city_name');
            $table->text('prep')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('festival_watches');
    }
};

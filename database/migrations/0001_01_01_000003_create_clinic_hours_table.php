<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_hours', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('day_of_week'); // 0=Sun .. 6=Sat
            $table->time('open_time');
            $table->time('close_time');
            $table->unique('day_of_week');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_hours');
    }
};

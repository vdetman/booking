<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('guide_id')->unsigned();
            $table->integer('participants_count')->default(1);
            $table->string('tour_name');
            $table->string('hunter_name');
            $table->date('date');
            $table->timestamps();

            $table->foreign('guide_id')->references('id')->on('guides');
            $table->index(['date', 'guide_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

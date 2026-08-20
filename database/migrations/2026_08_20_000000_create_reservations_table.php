<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationsTable extends Migration
{
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('court', 20);
            $table->date('reservation_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('team_name');
            $table->string('representative_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->unsignedBigInteger('players');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['court', 'reservation_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservations');
    }
}

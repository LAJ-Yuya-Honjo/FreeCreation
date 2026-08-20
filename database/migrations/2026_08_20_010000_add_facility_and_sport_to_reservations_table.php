<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFacilityAndSportToReservationsTable extends Migration
{
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('sport', 30)->nullable()->after('id');
            $table->string('facility_name')->nullable()->after('sport');
            $table->index(['sport', 'facility_name', 'reservation_date'], 'reservations_facility_date_index');
        });
    }

    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropIndex('reservations_facility_date_index');
            $table->dropColumn(['sport', 'facility_name']);
        });
    }
}

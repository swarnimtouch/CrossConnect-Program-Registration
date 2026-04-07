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
        Schema::create('doctor_registrations', function (Blueprint $table) {
            $table->id();

            $table->string('unique_number')->unique();
            $table->string('team_code');
            $table->string('activity_zone');
            $table->string('hcp_segment');

            $table->string('doctor_name');
            $table->string('doctor_phone')->unique();
            $table->string('doctor_email')->unique();
            $table->string('doctor_qualification');

            $table->string('registration_state');
            $table->string('registration_number');

            $table->string('city');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_registrations');
    }
};

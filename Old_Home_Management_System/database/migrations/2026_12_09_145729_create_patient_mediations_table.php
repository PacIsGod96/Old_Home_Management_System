<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('patient_mediations', function (Blueprint $table) {
            //Primary Key
            $table->increments('MedicationID');

            //Regular Columns
            $table->string('MedicationName');
            $table->string('Schedule');
            $table->boolean('IsActive')->default(true);

            //Foreign Keys
            $table->unsignedInteger('PatientID');
            $table->foreign('PatientID')
                  ->references('PatientID')
                  ->on('patients');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_mediations');
    }
};

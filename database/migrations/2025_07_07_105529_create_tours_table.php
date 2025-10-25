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
        Schema::create('tours', function (Blueprint $table) {
             $table->id();
            $table->string('pickup_location');
            $table->string('tour');         

            // Hourly rates for 1 pax
            $table->string('1pax_3h_pr')->nullable();
            $table->string('1pax_3h_to')->nullable();
            $table->string('1pax_4h_pr')->nullable();
            $table->string('1pax_4h_to')->nullable();
            $table->string('1pax_5h_pr')->nullable();
            $table->string('1pax_5h_to')->nullable();
            $table->string('1pax_6h_pr')->nullable();
            $table->string('1pax_6h_to')->nullable();
            $table->string('1pax_7h_pr')->nullable();
            $table->string('1pax_7h_to')->nullable();
            $table->string('1pax_8h_pr')->nullable();
            $table->string('1pax_8h_to')->nullable();
            $table->string('1pax_9h_pr')->nullable();
            $table->string('1pax_9h_to')->nullable();
            $table->string('1pax_10h_pr')->nullable();
            $table->string('1pax_10h_to')->nullable();
            $table->string('1pax_dh_pr')->nullable();
            $table->string('1pax_dh_to')->nullable();
            $table->string('1pax_ow_pr')->nullable();
            $table->string('1pax_ow_to')->nullable();

             $table->string('1pax_rw_pr')->nullable();
            $table->string( '1pax_rw_to')->nullable();
          

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};

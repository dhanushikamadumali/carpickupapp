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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('pickup_location');
            $table->string('drop_location');
            $table->date('pickup_date');
            $table->time('pickup_time');        
          
            $table->boolean('round_trip')->default(0);
            $table->string('return_pickup_location')->nullable();
            $table->string('return_destination')->nullable();
            $table->date('return_pickup_date')->nullable();
            $table->time('roundtrippickup_time')->nullable();
            $table->string('return_arrival_flight_no')->nullable();
            $table->string('return_arrival_flight_from')->nullable();
            $table->string('return_departure_flight_no')->nullable();
            $table->string('return_departure_flight_to')->nullable();
            $table->text('return_disney_paris_pickupaddress')->nullable();
            $table->text('return_destination_address')->nullable();
            $table->text('return_special_notes_to_the_driver')->nullable();
            

            $table->text('arrival_destination_address')->nullable();
            $table->text('pickup_address')->nullable();
            $table->text('destination_address')->nullable();
            $table->text('paris_city_pickup_locaion_address')->nullable();
            $table->string('departure_train_station')->nullable();
            $table->string('departure_train_going_to')->nullable();
            $table->string('departure_train_no')->nullable();


            
            $table->string('audult_count')->nullable();
            $table->string('child_count')->nullable(); 
            $table->string('lauggage_count')->nullable(); 
            $table->string('hand_luggage_count')->nullable();            
            $table->string('arrival_flight_no')->nullable(); 
            $table->string('arrival_flight_from')->nullable(); 
            $table->string('departure_flight_no')->nullable(); 
            $table->string('departure_flight_to')->nullable(); 
            $table->string('description')->nullable(); 
            $table->foreignId('customer_id')->constrained('customer');
            $table->string('total_rate')->nullable();          
            $table->integer('status')->default(1);   
            $table->string('payment_method');
             $table->string('car_count');
              $table->string('van_count');
             $table->string('childseats')->nullable(); 
            $table->string('boosterseats')->nullable();    
            
            $table->string('tour_checkbox')->nullable();
            $table->string('tour_pickup')->nullable();
            $table->string('tourdrop_location')->nullable();
            $table->string('hours')->nullable();
            $table->string('tours')->nullable();

            $table->string('touraudult_count')->nullable();
            $table->string('tourchild_count')->nullable();          
            $table->string('tourchildseats')->nullable();
            $table->string('tourboosterseats')->nullable();

               $table->string('tour_lauggage_count')->nullable();
            $table->string('tour_hand_luggage_count')->nullable();
            $table->string('tour_pickup_date')->nullable();
            $table->string('tourpickup_time')->nullable();
            $table->string('tour_pickupaddress')->nullable();

              $table->string('tour_special_notes_to_the_driver')->nullable();
           
            $table->timestamps();



        });


       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

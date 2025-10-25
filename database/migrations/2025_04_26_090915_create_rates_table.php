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
        Schema::create('rates', function (Blueprint $table) {
            $table->id();
            $table->string('pickup_from');
            $table->string('destination');
            $table->string('1pax');
            $table->string('2pax');
            $table->string('3pax');
            $table->string('4pax');
            $table->string('5pax');
            $table->string('6pax');
            $table->string('7pax');
            $table->string('8pax');     
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rates');
    }
};

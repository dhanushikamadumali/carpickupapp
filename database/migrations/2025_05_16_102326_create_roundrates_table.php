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
        Schema::create('roundrates', function (Blueprint $table) {
            $table->id();
             $table->string('pickup_from');
            $table->string('destination');
            $table->string('1paxcar');
            $table->string('1paxvan');
            $table->string('2paxcar');
            $table->string('2paxvan');
            $table->string('3paxcar');
            $table->string('3paxvan');
            $table->string('4paxvan');
            $table->string('5paxvan');
            $table->string('6paxvan');
            $table->string('7paxvan');
            $table->string('8paxvan');     
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roundrates');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
            $table->enum('type', ['go', 'stay', 'return']);
            $table->enum('status', ['planned', 'ongoing', 'completed'])->default('planned');
            $table->enum('mode', ['driving', 'walking', 'flying', 'public_transport', 'cycling'])->default('driving')->nullable();
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('origin');
            $table->json('origin_coordinates')->nullable();
            $table->string('destination')->nullable();
            $table->json('destination_coordinates')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('segments');
    }
};

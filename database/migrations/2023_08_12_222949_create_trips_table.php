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
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->string('origin');
            $table->json('origin_coordinates')->nullable();
            $table->string('destination');
            $table->json('destination_coordinates')->nullable();
            $table->enum('status', ['planned', 'ongoing', 'completed'])->default('planned');
            $table->enum('type', ['one-way', 'two-way'])->default('two-way');
            $table->enum('mode_of_travel', ['walking', 'driving', 'public_transport']);
            $table->foreignId('narration_style_id')->constrained('narration_styles');
            $table->json('safety_alerts')->nullable();
            $table->json('weather_updates')->nullable();
            $table->text('trip_summary')->nullable();
            $table->json('trip_metadata')->nullable();
            $table->boolean('offline_mode')->default(false);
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
        Schema::dropIfExists('trips');
    }
};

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
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string("name")->nullable();
            $table->foreignId('segment_id')->nullable();
            $table->foreignId('poi_id')->nullable(); //main POI
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('activity_type_id')->constrained('activity_types')->cascadeOnDelete();
            $table->enum('status', ['planned', 'ongoing', 'completed'])->default('planned');
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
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
        Schema::dropIfExists('activities');
    }
};

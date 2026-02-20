<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('narrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('narratable_id')->nullable();
            $table->string('narratable_type')->nullable();
            $table->text('narration');
            $table->enum('type', ['intro', 'outro'])->nullable();
            $table->foreignId('narration_style_id')->nullable();
            $table->string('audio_file_url')->nullable();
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
        Schema::dropIfExists('narrations');
    }
};

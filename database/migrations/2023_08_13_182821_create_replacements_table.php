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
        Schema::create('replacements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('prompt_template_id');
            $table->string('variable');
            $table->text('eloquent_query')->nullable();
            $table->text('test_data')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('prompt_template_id')
                ->references('id')
                ->on('prompt_templates')
                ->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('replacements');
    }
};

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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('narration_style_id')->nullable()->after('password');

            // Create foreign key relationship
            $table->foreign('narration_style_id')
                ->references('id')
                ->on('narration_styles')
                ->onDelete('set null');
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
               // Drop the foreign key relationship
            $table->dropForeign(['narration_style_id']);

            // Drop the narration_style_id column
            $table->dropColumn('narration_style_id');
        });
    }
};

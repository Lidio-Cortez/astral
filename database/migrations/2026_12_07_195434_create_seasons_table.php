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
        Schema::disableForeignKeyConstraints();

        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->smallInteger('number');
            $table->text('resume');
            $table->bigInteger('series_id');
            $table->foreign('series_id')->references('id')->on('series');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seasons');
    }
};

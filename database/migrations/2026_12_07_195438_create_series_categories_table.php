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

        Schema::create('series_categories', function (Blueprint $table) {
            $table->bigInteger('series_id')->primary();
            $table->foreign('series_id')->references('id')->on('series');
            $table->bigInteger('categories_id');
            $table->foreign('categories_id')->references('id')->on('categories');
        });

        Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series_categories');
    }
};

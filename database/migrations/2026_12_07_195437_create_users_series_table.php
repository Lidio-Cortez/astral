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

        Schema::create('users_series', function (Blueprint $table) {
            $table->bigInteger('users_id')->primary();
            $table->foreign('users_id')->references('id')->on('users');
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
        Schema::dropIfExists('users_series');
    }
};

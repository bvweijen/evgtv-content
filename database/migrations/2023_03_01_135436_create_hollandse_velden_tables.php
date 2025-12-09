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
    public function up(): void
    {
        Schema::create('hollandse_velden_leaguetables', function (Blueprint $table) {
            $table->id();
            $table->string('league');
            $table->unsignedInteger('position');
            $table->string('name');
            $table->string('shirt');
            $table->unsignedInteger('matches');
            $table->unsignedInteger('wins');
            $table->unsignedInteger('ties');
            $table->unsignedInteger('losses');
            $table->unsignedInteger('points');
            $table->unsignedInteger('goals_for');
            $table->unsignedInteger('goals_against');
            $table->timestamps();
        });

        Schema::create('hollandse_velden_programs', function (Blueprint $table) {
            $table->id();
            $table->string('league');
            $table->string('status');
            $table->date('date')->nullable();
            $table->string('home');
            $table->string('home_shirt')->nullable();
            $table->string('away');
            $table->string('away_shirt')->nullable();
            $table->unsignedInteger('home_goals');
            $table->unsignedInteger('away_goals');
            $table->string('result');
            $table->timestamps();
        });

        Schema::create('hollandse_velden_results', function (Blueprint $table) {
            $table->id();
            $table->string('league');
            $table->string('status');
            $table->date('date')->nullable();
            $table->string('home');
            $table->string('home_shirt')->nullable();
            $table->string('away');
            $table->string('away_shirt')->nullable();
            $table->unsignedInteger('home_goals');
            $table->unsignedInteger('away_goals');
            $table->string('result');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('hollandse_velden_leaguetables');
        Schema::dropIfExists('hollandse_velden_programs');
        Schema::dropIfExists('hollandse_velden_results');
    }
};

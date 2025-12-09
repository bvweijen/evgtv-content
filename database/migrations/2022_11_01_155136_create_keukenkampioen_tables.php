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
        Schema::create('keuken_kampioen_leaguetables', function (Blueprint $table) {
            $table->id();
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

        Schema::create('keuken_kampioen_programs', function (Blueprint $table) {
            $table->id();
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

        Schema::create('keuken_kampioen_results', function (Blueprint $table) {
            $table->id();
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
        Schema::dropIfExists('keuken_kampioen_leaguetables');
        Schema::dropIfExists('keuken_kampioen_programs');
        Schema::dropIfExists('keuken_kampioen_results');
    }
};

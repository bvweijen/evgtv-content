<?php

use App\Models\WorldCupTeam;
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
        Schema::create('world_cup_teams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo');
            $table->unsignedBigInteger('current_season_id');
            $table->timestamps();
        });

        Schema::create('world_cup_matches', function (Blueprint $table) {
            $table->id();
            $table->dateTime('match_date');
            $table->string('status');
            $table->unsignedInteger('home_team_id');
            $table->string('home_team_name')->nullable();
            $table->unsignedSmallInteger('home_score');
            $table->unsignedInteger('away_team_id');
            $table->string('away_team_name')->nullable();
            $table->unsignedInteger('group_id')->nullable();
            $table->unsignedSmallInteger('away_score');
            $table->string('round');

            $table->timestamps();
        });

        Schema::create('world_cup_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('standings');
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
        Schema::dropIfExists('world_cup_groups');
        Schema::dropIfExists('world_cup_teams');
        Schema::dropIfExists('world_cup_matches');
    }
};

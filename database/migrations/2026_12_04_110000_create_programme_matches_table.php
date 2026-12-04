<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->string('competition');
            $table->string('season');
            $table->string('day_label');
            $table->date('match_date');
            $table->string('match_time', 10);
            $table->string('home_team');
            $table->string('home_logo')->nullable();
            $table->string('away_team');
            $table->string('away_logo')->nullable();
            $table->string('stadium')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_matches');
    }
};

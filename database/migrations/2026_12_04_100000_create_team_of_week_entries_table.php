<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('team_of_week_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->string('competition');
            $table->string('category');
            $table->string('season');
            $table->string('day_label');
            // line: 1 = gardien, 2 = defense, 3 = milieu defensif, 4 = milieu offensif, 5 = attaque
            $table->unsignedTinyInteger('line');
            // ordre gauche -> droite dans la ligne
            $table->unsignedTinyInteger('sort_order')->default(1);
            $table->string('player_name');
            $table->string('team_name');
            $table->string('team_logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('team_of_week_entries');
    }
};

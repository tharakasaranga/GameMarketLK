<?php

namespace Database\Seeders;

use App\Models\Game;
use Illuminate\Database\Seeder;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            ['name' => 'Free Fire', 'slug' => 'free-fire', 'attribute_label' => 'Account Level / Rank'],
            ['name' => 'PUBG Mobile', 'slug' => 'pubg-mobile', 'attribute_label' => 'Tier / Collection Level'],
            ['name' => 'Clash of Clans', 'slug' => 'clash-of-clans', 'attribute_label' => 'Town Hall Level'],
            ['name' => 'eFootball / FC Mobile', 'slug' => 'efootball-fc-mobile', 'attribute_label' => 'Team Strength / OVR'],
            ['name' => 'COD Mobile', 'slug' => 'cod-mobile', 'attribute_label' => 'Level / Rank'],
            ['name' => 'Other Games', 'slug' => 'other-games', 'attribute_label' => 'Level / Spec'],
        ];

        foreach ($games as $game) {
            Game::updateOrCreate(['slug' => $game['slug']], $game);
        }
    }
}
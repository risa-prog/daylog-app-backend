<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Event::create([
            'id' => 1,
            'user_id' => 1,
            'title' => '勉強',
            'date' => now()->toDateString(),
            'description' => '今日はNext.jsを勉強する',
            'is_completed' => false,
        ]);
    }
}

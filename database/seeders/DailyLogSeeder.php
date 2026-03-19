<?php

namespace Database\Seeders;

use App\Models\DailyLog;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DailyLogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DailyLog::create([
            'id' => 1,
            'user_id' => 1,
            'date' => now()->toDateString(),
            'content' => 'Next.jsの勉強を6時間した',
        ]);
    }
}

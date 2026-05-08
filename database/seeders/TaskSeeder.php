<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tasks')->insert([
            'user_id' => User::inRandomOrder()->first()->id,    
            'title' => 'Belajar Laravel',
            'description' => 'Pelajari dasar-dasar Laravel untuk membuat aplikasi web yang kuat.',
            'is_completed' => false,
        ]);
    }
}

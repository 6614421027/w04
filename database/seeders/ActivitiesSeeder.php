<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       DB::table('activities')->insert([
        ['name' => 'ปลูกต้นไม้', 'date' => '2025-11-15'],
        ['name' => 'สอนหนังสือเด็ก', 'date' => '2025-12-01'],
    ]); //
    }
}

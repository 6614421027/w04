<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommunitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    DB::table('communities')->insert([
        [
            'name' => 'ชุมชนบ้านเหนือ',
            'lat' => 14.12345,
            'long' => 100.56789,
            'district' => 'เมือง',
            'province' => 'กาญจนบุรี'
        ],
        [
            'name' => 'ชุมชนทุ่งสมอ',
            'lat' => 14.54321,
            'long' => 100.98765,
            'district' => 'เมือง',
            'province' => 'กาญจนบุรี'
        ],
    ]);
}
}

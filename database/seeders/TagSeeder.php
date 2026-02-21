<?php


namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    DB::table('tag')->insert([
        ['tag_name' => 'Education'],
        ['tag_name' => 'Environment'],
        ['tag_name' => 'Community'],
    ]);
}
}

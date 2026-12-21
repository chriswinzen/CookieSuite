<?php

namespace Database\Seeders;

use App\Models\Cookie;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Cookie::factory()->count(10)->create();
    }
}

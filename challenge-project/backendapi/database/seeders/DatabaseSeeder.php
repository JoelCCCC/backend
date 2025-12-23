<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\BorrowerSeeder;
use Database\Seeders\LenderSeeder;
use Database\Seeders\LoanSeeder;
use Database\Seeders\RequestLoanSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            //UserSeeder::class,
            BorrowerSeeder::class,
            LenderSeeder::class,
            //LoanSeeder::class,
            RequestLoanSeeder::class,
        ]);
    }
}

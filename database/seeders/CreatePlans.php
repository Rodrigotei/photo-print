<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CreatePlans extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
            DB::table('plans')->insert([
                [
                    'plan_id' => '3efr7c3',
                    'name' => 'Basic Plan',
                    'price' => 9.99,
                    'description' => 'Plano com limite de 5 fotos',
                    'limite_images' => 5,
                ],
                [
                    'plan_id' => '37oypdj',
                    'name' => 'Standard Plan',
                    'price' => 19.99,
                    'description' => 'Plano com limite de 15 fotos',
                    'limite_images' => 15,
                ],
                [
                    'plan_id' => '34f36i5',
                    'name' => 'Premium Plan',
                    'price' => 29.99,
                    'description' => 'Plano com limite de 30 fotos',
                    'limite_images' => 30,
                ],
            ]);
    }
}

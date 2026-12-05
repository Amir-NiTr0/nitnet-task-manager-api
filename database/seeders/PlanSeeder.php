<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'title' => 'Test Plan',
                'type' => 'trial',
                'status' => 'active'
            ],
            [
                'title' => 'Economy Plan',
                'type' => 'silver',
                'status' => 'active'
            ],
            [
                'title' => 'Pro Plan',
                'type' => 'gold',
                'status' => 'active'
            ]
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate($plan);
        }
    }
}

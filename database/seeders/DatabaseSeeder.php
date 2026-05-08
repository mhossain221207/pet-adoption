<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pet; // Important: Import the Pet model

class PetSeeder extends Seeder
{
    public function run(): void
    {
        Pet::create([
            'name' => 'Buddy',
            'species' => 'Dog',
            'breed' => 'Golden Retriever',
            'age' => 2,
            'description' => 'A very friendly and energetic dog who loves to play fetch.',
            'is_featured' => true,
            'status' => 'Available',
        ]);

        Pet::create([
            'name' => 'Mittens',
            'species' => 'Cat',
            'breed' => 'Persian',
            'age' => 1,
            'description' => 'A calm and fluffy cat who loves napping in the sun.',
            'is_featured' => true,
            'status' => 'Available',
        ]);
    }
}

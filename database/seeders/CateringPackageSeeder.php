<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CateringPackage;

class CateringPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CateringPackage::create([
            'package_name' => 'Basic Package',
            'description' => 'Good for birthdays and small gatherings.',
            'price' => 5000.00,
            'max_pax' => 50,
            'image' => null,
        ]);

        CateringPackage::create([
            'package_name' => 'Silver Package',
            'description' => 'Ideal for medium-sized celebrations.',
            'price' => 10000.00,
            'max_pax' => 100,
            'image' => null,
        ]);

        CateringPackage::create([
            'package_name' => 'Gold Package',
            'description' => 'Perfect for weddings and corporate events.',
            'price' => 15000.00,
            'max_pax' => 150,
            'image' => null,
        ]);

        CateringPackage::create([
            'package_name' => 'Platinum Package',
            'description' => 'Complete premium catering service.',
            'price' => 25000.00,
            'max_pax' => 250,
            'image' => null,
        ]);
    }
}
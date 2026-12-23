<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kafe;

class KafeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kafe::truncate();

        $kafes = json_decode(file_get_contents(database_path('seeders/data/kafe.json')), true);

        foreach ($kafes as $kafe) {
            Kafe::create([
                'name' => $kafe['name'] ?? '',
                'category' => $kafe['category'] ?? '',
                'price_range' => $kafe['price_range'] ?? '',
                'address' => $kafe['address'] ?? '',
                'area' => $kafe['area'] ?? '',
                'phone' => $kafe['phone'] ?? '',
                'hours' => $kafe['hours'] ?? '',
                'description' => $kafe['description'] ?? '',
                'image_url' => $kafe['image_url'] ?? '',
                'map_url' => $kafe['map_url'] ?? '',
            ]);
        }
    }
}
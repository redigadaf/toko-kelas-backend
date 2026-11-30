<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all()->keyBy('name');

        if ($categories->isEmpty()) {
            return;
        }

        $products = [
            [
                'category_name' => 'SUV',
                'name' => 'Toyota Fortuner 2.8 VRZ GR Sport',
                'brand' => 'Toyota',
                'year' => 2024,
                'price' => 650000000,
                'stock' => 4,
                'description' => 'SUV tangguh bermesin diesel 2.8L dengan fitur keselamatan lengkap, suspensi nyaman, dan tampilan sporty GR Sport.',
            ],
            [
                'category_name' => 'SUV',
                'name' => 'Honda CR-V 2.0 RS e:HEV',
                'brand' => 'Honda',
                'year' => 2024,
                'price' => 814000000,
                'stock' => 3,
                'description' => 'SUV hybrid modern dengan efisiensi bahan bakar tinggi, Honda Sensing, dan kabin premium.',
            ],
            [
                'category_name' => 'Sedan',
                'name' => 'Honda Civic RS Turbo',
                'brand' => 'Honda',
                'year' => 2024,
                'price' => 616000000,
                'stock' => 2,
                'description' => 'Sedan sporty dengan mesin 1.5L VTEC Turbo bertenaga, desain aerodinamis tajam, dan kokpit modern.',
            ],
            [
                'category_name' => 'MPV',
                'name' => 'Toyota Kijang Innova Zenix Q Hybrid',
                'brand' => 'Toyota',
                'year' => 2024,
                'price' => 625000000,
                'stock' => 6,
                'description' => 'MPV keluarga favorit dengan teknologi hybrid generasi baru, captain seat nyaman, dan panoramic sunroof.',
            ],
            [
                'category_name' => 'Hatchback',
                'name' => 'Honda City Hatchback RS',
                'brand' => 'Honda',
                'year' => 2024,
                'price' => 352000000,
                'stock' => 5,
                'description' => 'Hatchback lincah untuk mobilitas perkotaan dengan konfigurasi kursi ULTRA Seat yang fleksibel.',
            ],
            [
                'category_name' => 'Mobil Listrik (EV)',
                'name' => 'Hyundai Ioniq 5 Signature Long Range',
                'brand' => 'Hyundai',
                'year' => 2024,
                'price' => 895000000,
                'stock' => 3,
                'description' => 'Mobil listrik futuristik dengan jarak tempuh hingga 451 km, pengisian daya ultra-cepat, dan fitur Vehicle-to-Load.',
            ],
        ];

        $fallbackCategory = $categories->first();

        foreach ($products as $item) {
            $category = $categories->get($item['category_name']) ?? $fallbackCategory;
            unset($item['category_name']);

            Product::create([
                ...$item,
                'category_id' => $category->id,
            ]);
        }
    }
}

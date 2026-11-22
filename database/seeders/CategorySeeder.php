<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'SUV',
                'description' => 'Sport Utility Vehicle dengan ground clearance tinggi, tangguh di berbagai medan jalan, serta ruang kabin luas dan nyaman untuk keluarga.',
            ],
            [
                'name' => 'Sedan',
                'description' => 'Mobil berpenumpang dengan desain aerodinamis elegan, kenyamanan suspensi premium, serta performa berkendara yang stabil dan mewah.',
            ],
            [
                'name' => 'MPV',
                'description' => 'Multi-Purpose Vehicle serbaguna berkapasitas 7-8 penumpang, kabin fleksibel, dan sangat ideal untuk perjalanan keluarga besar.',
            ],
            [
                'name' => 'Hatchback',
                'description' => 'Mobil perkotaan kompak, lincah bermanuver di jalan sempit, hemat bahan bakar, dan berdesain sporty modern.',
            ],
            [
                'name' => 'Mobil Listrik (EV)',
                'description' => 'Kendaraan ramah lingkungan bertenaga baterai murni dengan akselerasi instan, biaya operasional hemat, dan teknologi masa depan.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $promos = [
            [
                'menu_id' => 3,
                'promo_name' => 'Diskon Cireng',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'status' => 'active',
            ],
            [
                'menu_id' => 3,
                'promo_name' => 'Promo Cireng Rujak',
                'discount_type' => 'nominal',
                'discount_value' => 5000,
                'status' => 'active',
            ],
        ];

        foreach ($promos as $promo) {
            Promo::create($promo);
        }
    }
}

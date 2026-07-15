<?php

namespace Database\Seeders;

use App\Models\Kopi;
use Illuminate\Database\Seeder;

class KedaiKopiSeeder extends Seeder {
    public function run(): void {
        $menu = [
            ['nama_menu' => 'Espresso Single Shot', 'harga' => 20000, 'deskripsi' => 'Kopi hitam murni ekstraksi tinggi dengan aroma pekat dan crema emas tebal.'],
            ['nama_menu' => 'Ice Americano Premium', 'harga' => 24000, 'deskripsi' => 'Dua shot espresso dicampur air dingin dan es batu, menyegarkan dan rendah kalori.'],
            ['nama_menu' => 'Caffè Latte Warm', 'harga' => 28000, 'deskripsi' => 'Kombinasi espresso premium dengan microfoam susu segar yang lembut dan manis murni.'],
            ['nama_menu' => 'Ice Caramel Macchiato', 'harga' => 35000, 'deskripsi' => 'Espresso berpadu sirup vanilla murni, susu segar, dan siraman saus karamel gurih manis.'],
            ['nama_menu' => 'Creamy Hazelnut Latte', 'harga' => 32000, 'deskripsi' => 'Es kopi susu beraroma kacang hazelnut panggang gurih, kental, dan sangat bertekstur.'],
            ['nama_menu' => 'Aren Signature Coffee', 'harga' => 22000, 'deskripsi' => 'Kopi susu gula aren rahasia khas Nusantara, manis legit organik terfavorit.']
        ];
        foreach ($menu as $item) { Kopi::create($item); }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Kopi;
use Illuminate\Database\Seeder;

class KopiSeeder extends Seeder {
    public function run(): void {
        $daftarMenu = [
            ['nama_menu' => 'Espresso Single Shot', 'harga' => 20000, 'deskripsi' => 'Ekstraksi kopi murni dengan aroma pekat dan crema emas tebal.'],
            ['nama_menu' => 'Ice Americano', 'harga' => 24000, 'deskripsi' => 'Dua shot espresso premium dipadukan dengan air dingin menyegarkan.'],
            ['nama_menu' => 'Caffè Latte Warm', 'harga' => 28000, 'deskripsi' => 'Perpaduan espresso pekat dengan susu segar bertabur foam lembut.'],
            ['nama_menu' => 'Ice Caramel Macchiato', 'harga' => 35000, 'deskripsi' => 'Espresso dengan sirup vanilla, susu segar, dan saus karamel manis.'],
            ['nama_menu' => 'Creamy Hazelnut Latte', 'harga' => 32000, 'deskripsi' => 'Kopi susu beraroma kacang hazelnut panggang yang manis gurih.'],
            ['nama_menu' => 'Aren Signature Coffee', 'harga' => 22000, 'deskripsi' => 'Es kopi susu kekinian dengan manis legitnya gula aren organik.']
        ];
        foreach ($daftarMenu as $menu) { Kopi::create($menu); }
    }
}

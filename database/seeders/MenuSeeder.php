<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Support\Str;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Persiapkan data Kategori (karena tabel menus menggunakan category_id, bukan tipe enum langsung)
        $categories = [
            'makanan' => Category::firstOrCreate(['name' => 'Makanan', 'slug' => 'makanan']),
            'minuman' => Category::firstOrCreate(['name' => 'Minuman', 'slug' => 'minuman']),
            'cemilan' => Category::firstOrCreate(['name' => 'Cemilan', 'slug' => 'cemilan']),
        ];

        // 2. Persiapkan 15 Data Dummy Khas Warkop
        $menus = [
            // --- Kategori: Minuman ---
            [
                'name' => 'Kopi Hitam Kapal Api',
                'description' => 'Kopi hitam bubuk legendaris diseduh air panas, pahit manisnya pas untuk ngeronda.',
                'price' => 5000,
                'category_id' => $categories['minuman']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Es Kopi Susu Gula Aren',
                'description' => 'Perpaduan kopi, susu full cream, dan legitnya gula aren asli.',
                'price' => 12000,
                'category_id' => $categories['minuman']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Es Teh Manis Jumbo',
                'description' => 'Es teh manis segar ukuran gelas besar, pelepas dahaga terbaik.',
                'price' => 4000,
                'category_id' => $categories['minuman']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Teh Tarik Hangat',
                'description' => 'Teh susu panas yang ditarik hingga berbuih tebal.',
                'price' => 8000,
                'category_id' => $categories['minuman']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Kopi Susu Jahe',
                'description' => 'Kopi susu panas dengan campuran jahe geprek asli, cocok untuk menghangatkan badan.',
                'price' => 8000,
                'category_id' => $categories['minuman']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Es Jeruk Peras',
                'description' => 'Perasan jeruk asli murni ditambah es batu dan sedikit gula.',
                'price' => 6000,
                'category_id' => $categories['minuman']->id,
                'is_available' => true,
            ],

            // --- Kategori: Makanan ---
            [
                'name' => 'Indomie Goreng Telur Kornet',
                'description' => 'Indomie goreng double diaduk dengan telur mata sapi setengah matang dan kornet sapi.',
                'price' => 15000,
                'category_id' => $categories['makanan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Indomie Kuah Soto Spesial',
                'description' => 'Indomie rasa soto dengan tambahan sayur sawi, telur rebus, dan irisan cabe rawit.',
                'price' => 13000,
                'category_id' => $categories['makanan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Mie Dok Dok Warkop',
                'description' => 'Mie rebus kuah kental khas warkop dengan racikan bumbu rahasia dan kocokan telur.',
                'price' => 14000,
                'category_id' => $categories['makanan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Nasi Goreng Gila',
                'description' => 'Nasi goreng panas dengan topping sosis, bakso, dan telur bumbu pedas manis.',
                'price' => 20000,
                'category_id' => $categories['makanan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Bubur Kacang Ijo Ketan Hitam',
                'description' => 'Bubur kacang hijau hangat dicampur ketan hitam dan siraman santan gurih.',
                'price' => 8000,
                'category_id' => $categories['makanan']->id,
                'is_available' => true,
            ],

            // --- Kategori: Cemilan ---
            [
                'name' => 'Roti Bakar Coklat Keju',
                'description' => 'Roti panggang tebal dengan taburan meses coklat, keju parut berlimpah, dan susu kental manis.',
                'price' => 12000,
                'category_id' => $categories['cemilan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Pisang Bakar Coklat Susu',
                'description' => 'Pisang kepok panggang disiram kental manis coklat dan meses.',
                'price' => 10000,
                'category_id' => $categories['cemilan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Singkong Goreng Keju',
                'description' => 'Singkong goreng merekah yang empuk dengan taburan bumbu keju gurih.',
                'price' => 10000,
                'category_id' => $categories['cemilan']->id,
                'is_available' => true,
            ],
            [
                'name' => 'Kentang Goreng Sosis',
                'description' => 'Cemilan mantap porsi sharing, kentang goreng renyah dicampur potongan sosis.',
                'price' => 15000,
                'category_id' => $categories['cemilan']->id,
                'is_available' => true,
            ],
        ];

        // 3. Eksekusi penyimpanan ke tabel menus
        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['name' => $menu['name']], // Hindari duplikasi berdasarkan nama
                [
                    'description' => $menu['description'],
                    'price' => $menu['price'],
                    'category_id' => $menu['category_id'],
                    'is_available' => $menu['is_available']
                ]
            );
        }
    }
}

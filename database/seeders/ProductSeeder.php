<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => ['en' => 'Sodium Chloride', 'id' => 'Natrium Klorida'],
                'hs_code' => '2501.00.10',
                'cas_number' => '7647-14-5',
                'description' => [
                    'en' => 'Sodium chloride, commonly known as salt, is an ionic compound with the chemical formula NaCl. It is used in food industry, chemical manufacturing, and de-icing roads.',
                    'id' => 'Natrium klorida, umumnya dikenal sebagai garam, adalah senyawa ionik dengan rumus kimia NaCl. Digunakan dalam industri makanan, manufaktur kimia, dan pencairan es di jalan.'
                ],
                'application' => [
                    'en' => 'Food processing, Chemical industry, Water treatment, De-icing',
                    'id' => 'Pengolahan makanan, Industri kimia, Pengolahan air, Pencairan es'
                ],
                'meta_title' => ['en' => 'Sodium Chloride - Industrial Grade Salt', 'id' => 'Natrium Klorida - Garam Industri'],
                'meta_keyword' => ['en' => 'sodium chloride, salt, NaCl, industrial salt', 'id' => 'natrium klorida, garam, NaCl, garam industri'],
                'meta_description' => ['en' => 'Buy high quality sodium chloride for industrial applications', 'id' => 'Beli natrium klorida berkualitas tinggi untuk aplikasi industri'],
            ],
            [
                'name' => ['en' => 'Citric Acid', 'id' => 'Asam Sitrat'],
                'hs_code' => '2918.14.00',
                'cas_number' => '77-92-9',
                'description' => [
                    'en' => 'Citric acid is a weak organic acid found in citrus fruits. It is widely used as an acidifier, flavoring, and chelating agent in food and beverages.',
                    'id' => 'Asam sitrat adalah asam organik lemah yang ditemukan dalam buah jeruk. Banyak digunakan sebagai pengasam, perasa, dan agen pengkelat dalam makanan dan minuman.'
                ],
                'application' => [
                    'en' => 'Food & Beverage, Pharmaceuticals, Cosmetics, Cleaning products',
                    'id' => 'Makanan & Minuman, Farmasi, Kosmetik, Produk pembersih'
                ],
                'meta_title' => ['en' => 'Citric Acid - Food Grade', 'id' => 'Asam Sitrat - Food Grade'],
                'meta_keyword' => ['en' => 'citric acid, food additive, E330', 'id' => 'asam sitrat, bahan tambahan makanan, E330'],
                'meta_description' => ['en' => 'Premium citric acid for food and industrial use', 'id' => 'Asam sitrat premium untuk penggunaan makanan dan industri'],
            ],
            [
                'name' => ['en' => 'Calcium Carbonate', 'id' => 'Kalsium Karbonat'],
                'hs_code' => '2836.50.00',
                'cas_number' => '471-34-1',
                'description' => [
                    'en' => 'Calcium carbonate is a chemical compound with the formula CaCO3. It is commonly found in rocks and is the main component of shells, pearls, and eggshells.',
                    'id' => 'Kalsium karbonat adalah senyawa kimia dengan rumus CaCO3. Umumnya ditemukan di batuan dan merupakan komponen utama cangkang, mutiara, dan kulit telur.'
                ],
                'application' => [
                    'en' => 'Construction, Paper industry, Plastics, Paints, Pharmaceuticals',
                    'id' => 'Konstruksi, Industri kertas, Plastik, Cat, Farmasi'
                ],
                'meta_title' => ['en' => 'Calcium Carbonate - CaCO3 Powder', 'id' => 'Kalsium Karbonat - Bubuk CaCO3'],
                'meta_keyword' => ['en' => 'calcium carbonate, CaCO3, limestone, chalk', 'id' => 'kalsium karbonat, CaCO3, batu kapur, kapur'],
                'meta_description' => ['en' => 'High purity calcium carbonate powder', 'id' => 'Bubuk kalsium karbonat kemurnian tinggi'],
            ],
            [
                'name' => ['en' => 'Glycerin', 'id' => 'Gliserin'],
                'hs_code' => '1520.00.00',
                'cas_number' => '56-81-5',
                'description' => [
                    'en' => 'Glycerin is a simple polyol compound. It is a colorless, odorless, viscous liquid that is sweet-tasting and non-toxic.',
                    'id' => 'Gliserin adalah senyawa poliol sederhana. Ini adalah cairan kental tidak berwarna, tidak berbau, berasa manis dan tidak beracun.'
                ],
                'application' => [
                    'en' => 'Cosmetics, Food industry, Pharmaceuticals, E-liquids',
                    'id' => 'Kosmetik, Industri makanan, Farmasi, E-liquid'
                ],
                'meta_title' => ['en' => 'Glycerin - USP Grade', 'id' => 'Gliserin - USP Grade'],
                'meta_keyword' => ['en' => 'glycerin, glycerol, vegetable glycerin', 'id' => 'gliserin, gliserol, gliserin nabati'],
                'meta_description' => ['en' => 'Pure vegetable glycerin for various applications', 'id' => 'Gliserin nabati murni untuk berbagai aplikasi'],
            ],
            [
                'name' => ['en' => 'Stearic Acid', 'id' => 'Asam Stearat'],
                'hs_code' => '3823.11.00',
                'cas_number' => '57-11-4',
                'description' => [
                    'en' => 'Stearic acid is a saturated fatty acid with an 18-carbon chain. It is used in making candles, soaps, plastics, and cosmetics.',
                    'id' => 'Asam stearat adalah asam lemak jenuh dengan rantai 18 karbon. Digunakan dalam pembuatan lilin, sabun, plastik, dan kosmetik.'
                ],
                'application' => [
                    'en' => 'Candle making, Soap production, Rubber industry, Cosmetics',
                    'id' => 'Pembuatan lilin, Produksi sabun, Industri karet, Kosmetik'
                ],
                'meta_title' => ['en' => 'Stearic Acid - Industrial Grade', 'id' => 'Asam Stearat - Grade Industri'],
                'meta_keyword' => ['en' => 'stearic acid, fatty acid, soap making', 'id' => 'asam stearat, asam lemak, pembuatan sabun'],
                'meta_description' => ['en' => 'Quality stearic acid for industrial applications', 'id' => 'Asam stearat berkualitas untuk aplikasi industri'],
            ],
        ];

        foreach ($products as $data) {
            Product::create($data);
        }
    }
}

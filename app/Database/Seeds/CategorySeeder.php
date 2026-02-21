<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
         $data = [
            [
                'nama_kategori' => 'Makanan Berat',
                'slug'          => 'makanan-berat',
            ],
            [
                'nama_kategori' => 'Cemilan',
                'slug'          => 'cemilan',
            ],
            [
                'nama_kategori' => 'Minuman',
                'slug'          => 'minuman',
            ],
            [
                'nama_kategori' => 'Makanan Pedas',
                'slug'          => 'makanan-pedas',
            ],
            [
                'nama_kategori' => 'Makanan Tradisional',
                'slug'          => 'makanan-tradisional',
            ],
        ];

        // Using Query Builder
        $this->db->table('categories')->insertBatch($data);
    }
}

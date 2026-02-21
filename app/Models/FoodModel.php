<?php

namespace App\Models;

use CodeIgniter\Model;

class FoodModel extends Model
{
    protected $table = 'foods';
    protected $primaryKey = 'id';
    protected $allowedFields = ['judul', 'slug', 'deskripsi', 'gambar', 'level_pedas', 'category_id'];
    protected $useTimestamps = true;
    protected $useAutoIncrement = true;
}

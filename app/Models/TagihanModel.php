<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table            = 'tagihan';
    protected $primaryKey       = 'id_tagihan';
    protected $allowedFields    = ['nis', 'bulan', 'id_tahun', 'nominal', 'status_tagihan'];
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class OrangTuaModel extends Model
{
    protected $table            = 'orang_tua';
    protected $primaryKey       = 'id_orang_tua';
    protected $allowedFields    = ['nama_orang_tua', 'telepon', 'alamat', 'id_user'];
}
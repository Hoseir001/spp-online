<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'nis';
    protected $allowedFields    = ['nis', 'nisn', 'nama_siswa', 'tempat_lahir', 'tgl_lahir', 'jenis_kelamin', 'id_orang_tua'];
}
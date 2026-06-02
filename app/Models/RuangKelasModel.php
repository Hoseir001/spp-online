<?php
namespace App\Models;
use CodeIgniter\Model;

class RuangKelasModel extends Model {
    protected $table = 'ruang_kelas';
    protected $primaryKey = 'id_ruang';
    protected $allowedFields = ['nama_ruangan', 'gedung'];
}
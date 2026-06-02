<?php
namespace App\Models;
use CodeIgniter\Model;

class DistribusiKelasModel extends Model {
    protected $table = 'distribusi_kelas';
    protected $primaryKey = 'id_distribusi';
    protected $allowedFields = ['nis', 'id_kelas', 'id_tahun', 'id_guru'];
}
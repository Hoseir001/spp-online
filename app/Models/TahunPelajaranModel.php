<?php
namespace App\Models;
use CodeIgniter\Model;

class TahunPelajaranModel extends Model {
    protected $table = 'tahun_pelajaran';
    protected $primaryKey = 'id_tahun';
    protected $allowedFields = ['tahun_akademik', 'semester', 'status'];
}
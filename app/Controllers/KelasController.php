<?php

namespace App\Controllers;

use App\Models\KelasModel;
use App\Models\RuangKelasModel;
use App\Models\SiswaModel;
use App\Models\TahunPelajaranModel;
use App\Models\GuruModel;
use App\Models\DistribusiKelasModel;

class KelasController extends BaseController
{
    protected $kelasModel;
    protected $ruangModel;
    protected $siswaModel;
    protected $tahunModel;
    protected $guruModel;
    protected $distribusiModel;

    public function __construct()
    {
        $this->kelasModel = new KelasModel();
        $this->ruangModel = new RuangKelasModel();
        $this->siswaModel = new SiswaModel();
        $this->tahunModel = new TahunPelajaranModel();
        $this->guruModel = new GuruModel();
        $this->distribusiModel = new DistribusiKelasModel();
    }

    // --- MANAJEMEN KELAS & RUANGAN ---
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $kelas = $this->kelasModel->select('kelas.*, ruang_kelas.nama_ruangan, ruang_kelas.gedung')
                                  ->join('ruang_kelas', 'ruang_kelas.id_ruang = kelas.id_ruangan', 'left')
                                  ->findAll();

        $data = [
            'title'       => 'Kelas & Ruangan',
            'kelas'       => $kelas,
            'ruang_kelas' => $this->ruangModel->findAll()
        ];

        return view('admin/kelas/index', $data);
    }

    public function storeKelas()
    {
        $this->kelasModel->insert([
            'nama_kelas' => $this->request->getPost('nama_kelas'),
            'kapasitas'  => $this->request->getPost('kapasitas'),
            'id_ruangan' => $this->request->getPost('id_ruangan') ?: null
        ]);

        return redirect()->back()->with('success', 'Kelas baru berhasil disimpan.');
    }

    public function deleteKelas($id)
    {
        $this->kelasModel->delete($id);
        return redirect()->back()->with('success', 'Kelas berhasil dihapus.');
    }

    public function storeRuang()
    {
        $this->ruangModel->insert([
            'nama_ruangan' => $this->request->getPost('nama_ruangan'),
            'gedung'       => $this->request->getPost('gedung')
        ]);

        return redirect()->back()->with('success', 'Ruang Kelas baru berhasil disimpan.');
    }

    public function deleteRuang($id)
    {
        // Set id_ruangan menjadi NULL pada kelas yang merujuk ruangan ini
        $this->kelasModel->where('id_ruangan', $id)->set(['id_ruangan' => null])->update();

        $this->ruangModel->delete($id);
        return redirect()->back()->with('success', 'Ruangan berhasil dihapus.');
    }


    // --- DISTRIBUSI KELAS SISWA (FR-11) ---
    public function distribusiIndex()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        // Ambil tahun pelajaran aktif secara default
        $tahunAktif = $this->tahunModel->where('status', 'Aktif')->first();
        
        // Tangkap input filter jika ada pencarian manual
        $id_tahun = $this->request->getVar('id_tahun') ?: ($tahunAktif['id_tahun'] ?? null);
        $id_kelas = $this->request->getVar('id_kelas');

        $distributedSiswa = [];
        $undistributedSiswa = [];

        if ($id_tahun && $id_kelas) {
            // 1. Ambil siswa yang SUDAH terdistribusi di kelas & tahun terpilih
            $distributedSiswa = $this->distribusiModel->select('distribusi_kelas.*, siswa.nama_siswa, guru.nama_guru')
                                                      ->join('siswa', 'siswa.nis = distribusi_kelas.nis')
                                                      ->join('guru', 'guru.id_guru = distribusi_kelas.id_guru', 'left')
                                                      ->where('distribusi_kelas.id_tahun', $id_tahun)
                                                      ->where('distribusi_kelas.id_kelas', $id_kelas)
                                                      ->findAll();

            // 2. Ambil siswa yang BELUM mendapatkan kelas pada tahun pelajaran terpilih
            $subQuery = $this->distribusiModel->select('nis')->where('id_tahun', $id_tahun)->findAll();
            $assignedNis = array_column($subQuery, 'nis');

            $siswaQuery = $this->siswaModel;
            if (!empty($assignedNis)) {
                $siswaQuery = $siswaQuery->whereNotIn('nis', $assignedNis);
            }
            $undistributedSiswa = $siswaQuery->findAll();
        }

        $data = [
            'title'           => 'Distribusi Siswa',
            'tahun_pelajaran' => $this->tahunModel->findAll(),
            'kelas'           => $this->kelasModel->findAll(),
            'guru'            => $this->guruModel->findAll(),
            'selected_tahun'  => $id_tahun,
            'selected_kelas'  => $id_kelas,
            'distributed'     => $distributedSiswa,
            'undistributed'   => $undistributedSiswa,
            'tahun_aktif'     => $tahunAktif
        ];

        return view('admin/kelas/distribusi', $data);
    }

    public function prosesDistribusi()
    {
        $id_tahun = $this->request->getPost('id_tahun');
        $id_kelas = $this->request->getPost('id_kelas');
        $id_guru  = $this->request->getPost('id_guru') ?: null;
        $nis_list = $this->request->getPost('nis'); // Berupa Array dari Checkbox

        if (empty($nis_list)) {
            return redirect()->back()->with('error', 'Silakan pilih siswa yang ingin didistribusikan.');
        }

        // Simpan massal
        foreach ($nis_list as $nis) {
            $this->distribusiModel->insert([
                'nis'      => $nis,
                'id_kelas' => $id_kelas,
                'id_tahun' => $id_tahun,
                'id_guru'  => $id_guru
            ]);
        }

        return redirect()->to("/admin/distribusi?id_tahun={$id_tahun}&id_kelas={$id_kelas}")
                         ->with('success', count($nis_list) . ' siswa berhasil dimasukkan ke dalam kelas.');
    }

    public function batalDistribusi($id)
    {
        $dist = $this->distribusiModel->find($id);
        if (!$dist) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $id_tahun = $dist['id_tahun'];
        $id_kelas = $dist['id_kelas'];

        $this->distribusiModel->delete($id);

        return redirect()->to("/admin/distribusi?id_tahun={$id_tahun}&id_kelas={$id_kelas}")
                         ->with('success', 'Distribusi siswa berhasil dibatalkan.');
    }
}
<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\KelasModel;
use App\Models\TahunPelajaranModel;
use App\Models\SiswaModel;
use App\Models\DistribusiKelasModel;

class TagihanController extends BaseController
{
    protected $tagihanModel;
    protected $kelasModel;
    protected $tahunModel;
    protected $siswaModel;
    protected $distribusiModel;

    public function __construct()
    {
        $this->tagihanModel    = new TagihanModel();
        $this->kelasModel      = new KelasModel();
        $this->tahunModel      = new TahunPelajaranModel();
        $this->siswaModel      = new SiswaModel();
        $this->distribusiModel = new DistribusiKelasModel();
    }

    // --- TAMPILKAN DAFTAR TAGIHAN ---
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $tahunAktif = $this->tahunModel->where('status', 'Aktif')->first();

        // Ambil filter dari request
        $id_tahun = $this->request->getVar('id_tahun') ?: ($tahunAktif['id_tahun'] ?? null);
        $id_kelas = $this->request->getVar('id_kelas');
        $status   = $this->request->getVar('status');

        // Buat Query Builder dasar
        $query = $this->tagihanModel->select('tagihan.*, siswa.nama_siswa, tahun_pelajaran.tahun_akademik, tahun_pelajaran.semester, kelas.nama_kelas')
                                    ->join('siswa', 'siswa.nis = tagihan.nis')
                                    ->join('tahun_pelajaran', 'tahun_pelajaran.id_tahun = tagihan.id_tahun')
                                    // Left join distribusi kelas untuk melacak kelas siswa di tahun pelajaran tersebut
                                    ->join('distribusi_kelas', 'distribusi_kelas.nis = tagihan.nis AND distribusi_kelas.id_tahun = tagihan.id_tahun', 'left')
                                    ->join('kelas', 'kelas.id_kelas = distribusi_kelas.id_kelas', 'left');

        if ($id_tahun) {
            $query->where('tagihan.id_tahun', $id_tahun);
        }
        if ($id_kelas) {
            $query->where('distribusi_kelas.id_kelas', $id_kelas);
        }
        if ($status != "") {
            $query->where('tagihan.status_tagihan', $status);
        }

        $data = [
            'title'           => 'Daftar Tagihan SPP',
            'tagihan'         => $query->orderBy('tagihan.id_tagihan', 'DESC')->findAll(),
            'kelas'           => $this->kelasModel->findAll(),
            'tahun_pelajaran' => $this->tahunModel->findAll(),
            'selected_tahun'  => $id_tahun,
            'selected_kelas'  => $id_kelas,
            'selected_status' => $status
        ];

        return view('admin/tagihan/index', $data);
    }

    // --- HALAMAN BUAT TAGIHAN ---
    public function create()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $data = [
            'title'           => 'Buat Tagihan SPP',
            'kelas'           => $this->kelasModel->findAll(),
            'tahun_pelajaran' => $this->tahunModel->findAll(),
            'siswa'           => $this->siswaModel->findAll(),
            'bulan_list'      => [
                'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
                'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'
            ]
        ];

        return view('admin/tagihan/create', $data);
    }

    // --- PROSES MASSAL / BULK PER KELAS (FR-13) ---
    public function storeBulk()
    {
        $id_kelas = $this->request->getPost('id_kelas');
        $id_tahun = $this->request->getPost('id_tahun');
        $bulan    = $this->request->getPost('bulan');
        $nominal  = $this->request->getPost('nominal');

        // 1. Ambil semua siswa yang terdaftar di kelas & tahun tersebut
        $siswaList = $this->distribusiModel->where('id_kelas', $id_kelas)
                                           ->where('id_tahun', $id_tahun)
                                           ->findAll();

        if (empty($siswaList)) {
            return redirect()->back()->withInput()->with('error', 'Tidak ada siswa yang terdistribusi di kelas terpilih.');
        }

        $inserted = 0;
        $skipped  = 0;

        foreach ($siswaList as $s) {
            // Cek duplikasi tagihan
            $exists = $this->tagihanModel->where('nis', $s['nis'])
                                         ->where('bulan', $bulan)
                                         ->where('id_tahun', $id_tahun)
                                         ->first();

            if (!$exists) {
                $this->tagihanModel->insert([
                    'nis'            => $s['nis'],
                    'bulan'          => $bulan,
                    'id_tahun'       => $id_tahun,
                    'nominal'        => $nominal,
                    'status_tagihan' => 'Belum_bayar'
                ]);
                $inserted++;
            } else {
                $skipped++;
            }
        }

        $message = "Berhasil membuat {$inserted} tagihan.";
        if ($skipped > 0) {
            $message .= " ({$skipped} siswa dilewati karena sudah memiliki tagihan pada bulan ini).";
        }

        return redirect()->to('/admin/tagihan')->with('success', $message);
    }

    // --- PROSES SATUAN / INDIVIDU ---
    public function storeIndividual()
    {
        $nis      = $this->request->getPost('nis');
        $id_tahun = $this->request->getPost('id_tahun');
        $bulan    = $this->request->getPost('bulan');
        $nominal  = $this->request->getPost('nominal');

        // Cek duplikasi tagihan
        $exists = $this->tagihanModel->where('nis', $nis)
                                     ->where('bulan', $bulan)
                                     ->where('id_tahun', $id_tahun)
                                     ->first();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Siswa tersebut sudah memiliki tagihan untuk bulan dan tahun pelajaran terpilih.');
        }

        $this->tagihanModel->insert([
            'nis'            => $nis,
            'bulan'          => $bulan,
            'id_tahun'       => $id_tahun,
            'nominal'        => $nominal,
            'status_tagihan' => 'Belum_bayar'
        ]);

        return redirect()->to('/admin/tagihan')->with('success', 'Tagihan individu berhasil dibuat.');
    }

    // --- HAPUS TAGIHAN ---
    public function delete($id)
    {
        $tagihan = $this->tagihanModel->find($id);
        if (!$tagihan) {
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan.');
        }

        // Demi keamanan data, hanya tagihan yang BELUM DIBAYAR yang boleh dihapus
        if ($tagihan['status_tagihan'] === 'Lunas') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus tagihan yang sudah Lunas dibayar.');
        }

        $this->tagihanModel->delete($id);
        return redirect()->back()->with('success', 'Tagihan berhasil dihapus.');
    }

    // --- MONITORING SELURUH TRANSAKSI (REAL-TIME) ---
    public function monitoring()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $transaksi = $db->table('pembayaran')
                         ->select('pembayaran.*, tagihan.bulan, tagihan.nominal, siswa.nama_siswa, siswa.nis, kelas.nama_kelas')
                         ->join('tagihan', 'tagihan.id_tagihan = pembayaran.id_tagihan')
                         ->join('siswa', 'siswa.nis = tagihan.nis')
                         ->join('distribusi_kelas', 'distribusi_kelas.nis = tagihan.nis AND distribusi_kelas.id_tahun = tagihan.id_tahun', 'left')
                         ->join('kelas', 'kelas.id_kelas = distribusi_kelas.id_kelas', 'left')
                         ->orderBy('pembayaran.tgl_bayar', 'DESC')
                         ->get()
                         ->getResultArray();

        $data = [
            'title'     => 'Monitoring Transaksi',
            'transaksi' => $transaksi
        ];

        return view('admin/tagihan/monitoring', $data);
    }

    // --- HALAMAN PILIH RANGE TANGGAL LAPORAN ---
    public function laporanView()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        return view('admin/tagihan/laporan', [
            'title' => 'Laporan Keuangan'
        ]);
    }

    // --- EKSPOR LAPORAN (PDF / EXCEL) ---
    public function laporanExport()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $tgl_mulai   = $this->request->getPost('tgl_mulai');
        $tgl_selesai = $this->request->getPost('tgl_selesai');
        $format      = $this->request->getPost('format');

        $db = \Config\Database::connect();
        $laporan = $db->table('pembayaran')
                      ->select('pembayaran.*, tagihan.bulan, tagihan.nominal, siswa.nama_siswa, siswa.nis, kelas.nama_kelas')
                      ->join('tagihan', 'tagihan.id_tagihan = pembayaran.id_tagihan')
                      ->join('siswa', 'siswa.nis = tagihan.nis')
                      ->join('distribusi_kelas', 'distribusi_kelas.nis = tagihan.nis AND distribusi_kelas.id_tahun = tagihan.id_tahun', 'left')
                      ->join('kelas', 'kelas.id_kelas = distribusi_kelas.id_kelas', 'left')
                      ->where('pembayaran.tgl_bayar >=', $tgl_mulai . ' 00:00:00')
                      ->where('pembayaran.tgl_bayar <=', $tgl_selesai . ' 23:59:59')
                      ->orderBy('pembayaran.tgl_bayar', 'ASC')
                      ->get()
                      ->getResultArray();

        $data = [
            'laporan'     => $laporan,
            'tgl_mulai'   => $tgl_mulai,
            'tgl_selesai' => $tgl_selesai
        ];

        if ($format === 'pdf') {
            // Ekspor ke PDF menggunakan Dompdf
            $options = new \Dompdf\Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $dompdf = new \Dompdf\Dompdf($options);

            $html = view('admin/tagihan/laporan_pdf', $data);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return $this->response->setHeader('Content-Type', 'application/pdf')
                                  ->setHeader('Content-Disposition', 'attachment; filename=Laporan_SPP_' . $tgl_mulai . '_sd_' . $tgl_selesai . '.pdf')
                                  ->setBody($dompdf->output());
        } elseif ($format === 'excel') {
            // Ekspor ke Excel (Menggunakan format file HTML Table ber-header XLS - Ringan dan bebas eror library)
            return $this->response->setHeader('Content-Type', 'application/vnd.ms-excel')
                                  ->setHeader('Content-Disposition', 'attachment; filename=Laporan_SPP_' . $tgl_mulai . '_sd_' . $tgl_selesai . '.xls')
                                  ->setBody(view('admin/tagihan/laporan_excel', $data));
        }
    }
}
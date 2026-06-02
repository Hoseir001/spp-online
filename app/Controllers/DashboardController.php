<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\TahunPelajaranModel;

class DashboardController extends BaseController
{
    protected $tagihanModel;
    protected $tahunModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->tahunModel   = new TahunPelajaranModel();
    }

    // --- DASHBOARD UTAMA KEPALA SEKOLAH ---
    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'ks') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        // 1. Hitung total pendapatan (Lunas)
        $totalLunas = $this->tagihanModel->selectSum('nominal')
                                         ->where('status_tagihan', 'Lunas')
                                         ->first();

        // 2. Hitung total tunggakan (Belum Bayar)
        $totalTunggakan = $this->tagihanModel->selectSum('nominal')
                                             ->where('status_tagihan', 'Belum_bayar')
                                             ->first();

        // 3. Rekapitulasi bulanan untuk Grafik Batang (Bar Chart)
        $months = ['Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
        $lunasBulanan = array_fill_keys($months, 0);
        $tunggakanBulanan = array_fill_keys($months, 0);

        $monthlyRaw = $db->table('tagihan')
                         ->select('bulan, status_tagihan, SUM(nominal) as total')
                         ->groupBy('bulan, status_tagihan')
                         ->get()
                         ->getResultArray();

        foreach ($monthlyRaw as $row) {
            $bln = $row['bulan'];
            if (in_array($bln, $months)) {
                if ($row['status_tagihan'] === 'Lunas') {
                    $lunasBulanan[$bln] = (int)$row['total'];
                } else {
                    $tunggakanBulanan[$bln] = (int)$row['total'];
                }
            }
        }

        $data = [
            'title'           => 'Dashboard Kepala Sekolah',
            'total_lunas'     => $totalLunas['nominal'] ?? 0,
            'total_tunggakan' => $totalTunggakan['nominal'] ?? 0,
            'months'          => json_encode($months),
            'lunas_chart'     => json_encode(array_values($lunasBulanan)),
            'tunggakan_chart' => json_encode(array_values($tunggakanBulanan))
        ];

        return view('kepsek/dashboard', $data);
    }

    // --- HALAMAN REKAP ARSIP BULANAN ---
    public function arsip()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'ks') {
            return redirect()->to('/login');
        }

        $data = [
            'title'      => 'Arsip Laporan Bulanan',
            'tahun_list' => $this->tahunModel->findAll(),
            'bulan_list' => ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember']
        ];

        return view('kepsek/arsip', $data);
    }

    // --- DOWNLOAD REKAP LAPORAN BULANAN (PDF) ---
    public function exportPDF()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'ks') {
            return redirect()->to('/login');
        }

        $id_tahun = $this->request->getPost('id_tahun');
        $bulan    = $this->request->getPost('bulan');

        $db = \Config\Database::connect();
        $laporan = $db->table('pembayaran')
                      ->select('pembayaran.*, tagihan.bulan, tagihan.nominal, siswa.nama_siswa, siswa.nis, kelas.nama_kelas')
                      ->join('tagihan', 'tagihan.id_tagihan = pembayaran.id_tagihan')
                      ->join('siswa', 'siswa.nis = tagihan.nis')
                      ->join('distribusi_kelas', 'distribusi_kelas.nis = tagihan.nis AND distribusi_kelas.id_tahun = tagihan.id_tahun', 'left')
                      ->join('kelas', 'kelas.id_kelas = distribusi_kelas.id_kelas', 'left')
                      ->where('tagihan.id_tahun', $id_tahun)
                      ->where('tagihan.bulan', $bulan)
                      ->orderBy('pembayaran.tgl_bayar', 'ASC')
                      ->get()
                      ->getResultArray();

        $tahunInfo = $this->tahunModel->find($id_tahun);

        $data = [
            'laporan'     => $laporan,
            'bulan'       => $bulan,
            'tahun_info'  => $tahunInfo
        ];

        // Ekspor ke PDF menggunakan Dompdf
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        $html = view('kepsek/arsip_pdf', $data);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response->setHeader('Content-Type', 'application/pdf')
                              ->setHeader('Content-Disposition', 'inline; filename=Arsip_Laporan_SPP_' . $bulan . '.pdf')
                              ->setBody($dompdf->output());
    }
}
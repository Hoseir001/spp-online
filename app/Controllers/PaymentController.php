<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\TahunPelajaranModel;
use App\Models\SiswaModel;
use Midtrans\Config;
use Midtrans\Snap;

class PaymentController extends BaseController
{
    protected $tagihanModel;
    protected $tahunModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->tagihanModel = new TagihanModel();
        $this->tahunModel   = new TahunPelajaranModel();
        $this->siswaModel   = new SiswaModel();

        // Konfigurasi Kunci Utama Midtrans SDK
        Config::$serverKey    = env('midtrans.serverKey');
        Config::$isProduction = false; // Gunakan false untuk Sandbox
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    // Tampilkan daftar tagihan aktif anak di sisi Wali Murid
    public function tagihanWali()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'wali') {
            return redirect()->to('/login');
        }

        $nis = session()->get('active_child_nis');
        if (!$nis) {
            return redirect()->to('/wali/pilih-anak');
        }

        // Cari semua tagihan belum lunas milik anak aktif
        $tagihan = $this->tagihanModel->select('tagihan.*, tahun_pelajaran.tahun_akademik, tahun_pelajaran.semester')
                                      ->join('tahun_pelajaran', 'tahun_pelajaran.id_tahun = tagihan.id_tahun')
                                      ->where('tagihan.nis', $nis)
                                      ->orderBy('tagihan.id_tagihan', 'DESC')
                                      ->findAll();

        $data = [
            'title'   => 'Tagihan SPP Anak',
            'tagihan' => $tagihan,
            'clientKey' => env('midtrans.clientKey')
        ];

        return view('wali/tagihan', $data);
    }

    // Meminta token Snap dari API Midtrans
    public function getSnapToken()
    {
        $id_tagihan = $this->request->getPost('id_tagihan');
        $tagihan = $this->tagihanModel->find($id_tagihan);

        if (!$tagihan) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tagihan tidak ditemukan.']);
        }

        $siswa = $this->siswaModel->find($tagihan['nis']);

        // Data transaksi yang dikirimkan ke Midtrans
        $params = [
            'transaction_details' => [
                'order_id'     => 'SPP-' . $tagihan['id_tagihan'] . '-' . time(), // Format order_id harus unik
                'gross_amount' => (int) $tagihan['nominal'],
            ],
            'customer_details' => [
                'first_name' => $siswa['nama_siswa'],
                'email'      => session()->get('email')
            ],
            'item_details' => [
                [
                    'id'       => $tagihan['id_tagihan'],
                    'price'    => (int) $tagihan['nominal'],
                    'quantity' => 1,
                    'name'     => 'SPP Bulan ' . $tagihan['bulan']
                ]
            ]
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            return $this->response->setJSON(['status' => 'success', 'token' => $snapToken]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    // --- TAMPILKAN RIWAYAT PEMBAYARAN SUKSES WALI MURID ---
    public function riwayatWali()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'wali') {
            return redirect()->to('/login');
        }

        $nis = session()->get('active_child_nis');
        if (!$nis) {
            return redirect()->to('/wali/pilih-anak');
        }

        $db = \Config\Database::connect();
        $riwayat = $db->table('pembayaran')
                      ->select('pembayaran.*, tagihan.bulan, tagihan.nominal, tahun_pelajaran.tahun_akademik, tahun_pelajaran.semester')
                      ->join('tagihan', 'tagihan.id_tagihan = pembayaran.id_tagihan')
                      ->join('tahun_pelajaran', 'tahun_pelajaran.id_tahun = tagihan.id_tahun')
                      ->where('tagihan.nis', $nis)
                      ->orderBy('pembayaran.tgl_bayar', 'DESC')
                      ->get()
                      ->getResultArray();

        $data = [
            'title'   => 'Riwayat Pembayaran',
            'riwayat' => $riwayat
        ];

        return view('wali/riwayat', $data);
    }

    // --- CETAK BUKTI BAYAR PDF (DOMPDF) ---
    public function cetakBukti($id_bayar)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'wali') {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();
        $pembayaran = $db->table('pembayaran')
                         ->select('pembayaran.*, tagihan.bulan, tagihan.nominal, tahun_pelajaran.tahun_akademik, siswa.nama_siswa, siswa.nis')
                         ->join('tagihan', 'tagihan.id_tagihan = pembayaran.id_tagihan')
                         ->join('siswa', 'siswa.nis = tagihan.nis')
                         ->join('tahun_pelajaran', 'tahun_pelajaran.id_tahun = tagihan.id_tahun')
                         ->where('pembayaran.id_bayar', $id_bayar)
                         ->get()
                         ->getRowArray();

        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        // Generate PDF menggunakan Dompdf
        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);

        // Render HTML view kuitansi ke PDF
        $html = view('wali/bukti_pdf', ['pembayaran' => $pembayaran]);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A5', 'landscape'); // A5 Landscape ideal untuk ukuran kuitansi bukti pembayaran
        $dompdf->render();

        // Stream output ke browser (Otomatis membuka file PDF di browser)
        return $this->response->setHeader('Content-Type', 'application/pdf')
                              ->setBody($dompdf->output());
    }
}
<?php

namespace App\Controllers;

use App\Models\TagihanModel;
use App\Models\UserModel; // Untuk mengambil koneksi manual di model jika diperlukan
use CodeIgniter\Controller;

class WebhookController extends Controller
{
    public function terima()
    {
        $jsonStr = file_get_contents('php://input');
        $notification = json_decode($jsonStr, true);

        if (!$notification) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Invalid payload']);
        }

        // Tarik data notifikasi penting dari Midtrans
        $order_id           = $notification['order_id'];
        $status_code        = $notification['status_code'];
        $gross_amount       = $notification['gross_amount'];
        $transaction_status = $notification['transaction_status'];
        $payment_type       = $notification['payment_type'];
        $signature_key      = $notification['signature_key'];

        // Ambil Server Key dari berkas konfigurasi .env
        $server_key = env('midtrans.serverKey');

        // VERIFIKASI SIGNATURE KEY SHA512 (FR-18 / Pengamanan Data)
        $local_signature = hash("sha512", $order_id . $status_code . $gross_amount . $server_key);

        if ($signature_key !== $local_signature) {
            return $this->response->setStatusCode(403)->setJSON(['message' => 'Signature key invalid']);
        }

        // Dapatkan id_tagihan murni dari order_id (Format: SPP-[id_tagihan]-[timestamp])
        $parts = explode('-', $order_id);
        $id_tagihan = $parts[1] ?? null;

        if (!$id_tagihan) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'ID Tagihan tidak ditemukan di dalam Order ID']);
        }

        $tagihanModel = new TagihanModel();
        $db = \Config\Database::connect();

        // Cari data tagihan terkait
        $tagihan = $tagihanModel->find($id_tagihan);
        if (!$tagihan) {
            return $this->response->setStatusCode(404)->setJSON(['message' => 'Tagihan tidak ditemukan di database']);
        }

        // Tentukan status pembayaran baru berdasarkan respon status transaksi Midtrans
        if ($transaction_status == 'settlement' || $transaction_status == 'capture') {
            
            $db->transStart();

            // 1. Update status tagihan di database menjadi Lunas
            $tagihanModel->update($id_tagihan, ['status_tagihan' => 'Lunas']);

            // 2. Insert detail transaksi sukses ke dalam tabel pembayaran
            $db->table('pembayaran')->replace([
                'id_bayar'   => $order_id,
                'id_tagihan' => $id_tagihan,
                'tgl_bayar'  => date('Y-m-d H:i:s'),
                'metode'     => $payment_type,
                'attachment' => null
            ]);

            $db->transComplete();
        }

        return $this->response->setStatusCode(200)->setJSON(['message' => 'Webhook berhasil diproses']);
    }
}
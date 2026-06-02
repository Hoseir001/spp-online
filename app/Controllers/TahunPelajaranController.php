<?php

namespace App\Controllers;

use App\Models\TahunPelajaranModel;

class TahunPelajaranController extends BaseController
{
    protected $tahunModel;

    public function __construct()
    {
        $this->tahunModel = new TahunPelajaranModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tahun Pelajaran',
            'tahun_pelajaran' => $this->tahunModel->findAll()
        ];

        return view('admin/tahun_pelajaran/index', $data);
    }

    public function store()
    {
        $rules = [
            'tahun_akademik' => 'required',
            'semester'       => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->tahunModel->insert([
            'tahun_akademik' => $this->request->getPost('tahun_akademik'),
            'semester'       => $this->request->getPost('semester'),
            'status'         => 'Tidak Aktif'
        ]);

        return redirect()->back()->with('success', 'Tahun Pelajaran baru berhasil ditambahkan.');
    }

    public function toggle($id)
    {
        // Ubah semua menjadi Tidak Aktif terlebih dahulu
        $this->tahunModel->where('id_tahun !=', $id)->set(['status' => 'Tidak Aktif'])->update();

        // Aktifkan item yang dipilih
        $this->tahunModel->update($id, ['status' => 'Aktif']);

        return redirect()->back()->with('success', 'Status Tahun Pelajaran berhasil diperbarui.');
    }

    public function delete($id)
    {
        $tahun = $this->tahunModel->find($id);
        if ($tahun['status'] === 'Aktif') {
            return redirect()->back()->with('error', 'Tidak dapat menghapus Tahun Pelajaran yang sedang Aktif.');
        }

        $this->tahunModel->delete($id);
        return redirect()->back()->with('success', 'Tahun Pelajaran berhasil dihapus.');
    }
}
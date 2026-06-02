<?php

namespace App\Controllers;

use App\Models\SiswaModel;
use App\Models\OrangTuaModel;

class SiswaController extends BaseController
{
    protected $siswaModel;
    protected $ortuModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
        $this->ortuModel = new OrangTuaModel();
    }

    public function index()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        // Join dengan data orang tua agar terlihat relasinya
        $siswa = $this->siswaModel->select('siswa.*, orang_tua.nama_orang_tua')
                                  ->join('orang_tua', 'orang_tua.id_orang_tua = siswa.id_orang_tua', 'left')
                                  ->findAll();

        $data = [
            'title' => 'Manajemen Siswa',
            'siswa' => $siswa
        ];

        return view('admin/siswa/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Tambah Data Siswa',
            'orang_tua' => $this->ortuModel->findAll()
        ];

        return view('admin/siswa/create', $data);
    }

    public function store()
    {
        $rules = [
            'nis'           => 'required|is_unique[siswa.nis]',
            'nama_siswa'    => 'required',
            'jenis_kelamin' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_ortu = $this->request->getPost('id_orang_tua');

        $this->siswaModel->insert([
            'nis'           => $this->request->getPost('nis'),
            'nisn'          => $this->request->getPost('nisn'),
            'nama_siswa'    => $this->request->getPost('nama_siswa'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tgl_lahir'     => $this->request->getPost('tgl_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'id_orang_tua'  => $id_ortu != "" ? $id_ortu : null
        ]);

        return redirect()->to('/admin/siswa')->with('success', 'Data Siswa berhasil ditambahkan.');
    }

    public function edit($nis)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'admin') {
            return redirect()->to('/login');
        }

        $data = [
            'title' => 'Edit Data Siswa',
            'siswa' => $this->siswaModel->find($nis),
            'orang_tua' => $this->ortuModel->findAll()
        ];

        return view('admin/siswa/edit', $data);
    }

    public function update($nis)
    {
        $rules = [
            'nama_siswa'    => 'required',
            'jenis_kelamin' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $id_ortu = $this->request->getPost('id_orang_tua');

        $this->siswaModel->update($nis, [
            'nisn'          => $this->request->getPost('nisn'),
            'nama_siswa'    => $this->request->getPost('nama_siswa'),
            'tempat_lahir'  => $this->request->getPost('tempat_lahir'),
            'tgl_lahir'     => $this->request->getPost('tgl_lahir'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'id_orang_tua'  => $id_ortu != "" ? $id_ortu : null
        ]);

        return redirect()->to('/admin/siswa')->with('success', 'Data Siswa berhasil diperbarui.');
    }

    public function delete($nis)
    {
        $this->siswaModel->delete($nis);
        return redirect()->to('/admin/siswa')->with('success', 'Data Siswa berhasil dihapus.');
    }
}
<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OrangTuaModel;
use App\Models\SiswaModel;

class AuthController extends BaseController
{
    protected $userModel;
    protected $orangTuaModel;
    protected $siswaModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->orangTuaModel = new OrangTuaModel();
        $this->siswaModel = new SiswaModel();
    }

    // --- VIEW LOGIN ---
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectByRole(session()->get('role'));
        }
        return view('auth/login');
    }

    // --- PROSES LOGIN ---
    public function loginProcess()
    {
        $session = session();
        $usernameOrEmail = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Cari user berdasarkan username atau email
        $user = $this->userModel->where('username', $usernameOrEmail)
                                ->orWhere('email', $usernameOrEmail)
                                ->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessionData = [
                    'id_user'    => $user['id_user'],
                    'username'   => $user['username'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'isLoggedIn' => true,
                ];
                $session->set($sessionData);

                return $this->redirectByRole($user['role']);
            } else {
                $session->setFlashdata('error', 'Kata sandi salah.');
                return redirect()->back()->withInput();
            }
        } else {
            $session->setFlashdata('error', 'Username atau Email tidak ditemukan.');
            return redirect()->back()->withInput();
        }
    }

    // --- LOGOUT ---
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // --- REGISTER WALI MURID ---
    public function registerWali()
    {
        return view('auth/register_wali');
    }

    public function registerWaliProcess()
    {
        $rules = [
            'nis'              => 'required',
            'username'         => 'required|is_unique[user.username]|min_length[4]',
            'email'            => 'required|valid_email|is_unique[user.email]',
            'password'         => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
            'conf_password'    => 'required|matches[password]',
            'nama_orang_tua'   => 'required',
            'telepon'          => 'required'
        ];

        $messages = [
            'password' => [
                'regex_match' => 'Kata sandi harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta karakter khusus.'
            ]
        ];

        if (!$this->validate($rules, $messages ?? [])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Validasi NIS di database siswa (FR-01)
        $nis = $this->request->getPost('nis');
        $siswa = $this->siswaModel->find($nis);

        if (!$siswa) {
            session()->setFlashdata('error', 'Nomor Induk Siswa (NIS) tidak terdaftar di sekolah.');
            return redirect()->back()->withInput();
        }

        if ($siswa['id_orang_tua'] !== null) {
            session()->setFlashdata('error', 'Siswa dengan NIS tersebut sudah memiliki akun wali murid terdaftar.');
            return redirect()->back()->withInput();
        }

        // Transaksi Database manual untuk keamanan data
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Simpan ke tabel User
        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'email'    => $this->request->getPost('email'),
            'role'     => 'wali'
        ];
        $this->userModel->insert($userData);
        $userId = $this->userModel->insertID();

        // 2. Simpan ke tabel Orang Tua
        $ortuData = [
            'nama_orang_tua' => $this->request->getPost('nama_orang_tua'),
            'telepon'        => $this->request->getPost('telepon'),
            'alamat'         => $this->request->getPost('alamat'),
            'id_user'        => $userId
        ];
        $this->orangTuaModel->insert($ortuData);
        $ortuId = $this->orangTuaModel->insertID();

        // 3. Update relasi di tabel Siswa
        $this->siswaModel->update($nis, ['id_orang_tua' => $ortuId]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            session()->setFlashdata('error', 'Terjadi kesalahan sistem saat registrasi.');
            return redirect()->back()->withInput();
        }

        session()->setFlashdata('success', 'Registrasi berhasil! Silakan masuk.');
        return redirect()->to('/login');
    }

    // --- REGISTER ADMIN ---
    public function registerAdmin()
    {
        return view('auth/register_admin');
    }

    public function registerAdminProcess()
    {
        $rules = [
            'username'      => 'required|is_unique[user.username]|min_length[4]',
            'email'         => 'required|valid_email|is_unique[user.email]',
            'password'      => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
            'conf_password' => 'required|matches[password]',
            'kode_otoritas' => 'required'
        ];

        $messages = [
            'password' => [
                'regex_match' => 'Kata sandi harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta karakter khusus.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verifikasi kode otorisasi admin (FR-02)
        $adminCode = env('auth.adminCode') ?: 'ADMIN123';
        if ($this->request->getPost('kode_otoritas') !== $adminCode) {
            session()->setFlashdata('error', 'Kode Otorisasi Sekolah tidak valid.');
            return redirect()->back()->withInput();
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'email'    => $this->request->getPost('email'),
            'role'     => 'admin'
        ];
        $this->userModel->insert($userData);

        session()->setFlashdata('success', 'Registrasi Admin berhasil! Silakan masuk.');
        return redirect()->to('/login');
    }

    // --- REGISTER KEPALA SEKOLAH ---
    public function registerKepsek()
    {
        return view('auth/register_kepsek');
    }

    public function registerKepsekProcess()
    {
        $rules = [
            'username'      => 'required|is_unique[user.username]|min_length[4]',
            'email'         => 'required|valid_email|is_unique[user.email]',
            'password'      => 'required|min_length[8]|regex_match[/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/]',
            'conf_password' => 'required|matches[password]',
            'kode_otoritas' => 'required'
        ];

        $messages = [
            'password' => [
                'regex_match' => 'Kata sandi harus minimal 8 karakter dan mengandung huruf besar, huruf kecil, angka, serta karakter khusus.'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Verifikasi kode otorisasi kepala sekolah (FR-03)
        $kepsekCode = env('auth.kepsekCode') ?: 'KEPSEK123';
        if ($this->request->getPost('kode_otoritas') !== $kepsekCode) {
            session()->setFlashdata('error', 'Kode Otorisasi Khusus Kepala Sekolah tidak valid.');
            return redirect()->back()->withInput();
        }

        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'email'    => $this->request->getPost('email'),
            'role'     => 'ks'
        ];
        $this->userModel->insert($userData);

        session()->setFlashdata('success', 'Registrasi Kepala Sekolah berhasil! Silakan masuk.');
        return redirect()->to('/login');
    }

    // --- REDIRECT HELPER BY ROLE ---
    private function redirectByRole($role)
    {
        if ($role === 'admin') {
            return redirect()->to('/dashboard/admin');
        } elseif ($role === 'wali') {
            return redirect()->to('/dashboard/wali');
        } elseif ($role === 'ks') {
            return redirect()->to('/dashboard/kepsek');
        }
        return redirect()->to('/login');
    }

    // --- TEMPORARY DASHBOARDS FOR TESTING ---
    public function dashboardWali() {
        // Jika belum memilih anak aktif di session, arahkan ke halaman pilih anak
        if (!session()->get('active_child_nis')) {
            return redirect()->to('/wali/pilih-anak');
        }
        
            return redirect()->to('/wali/tagihan');
    }

    public function dashboardAdmin() {
        return view('admin/dashboard', ['title' => 'Admin / Bendahara']);
    }

    public function dashboardKepsek() {
        return view('dashboard_temp', ['title' => 'Kepala Sekolah']);
    }

    // Tampilkan halaman pilih anak
    public function pilihAnakView()
    {
        // Cari data orang tua berdasarkan user ID aktif
        $ortu = $this->orangTuaModel->where('id_user', session()->get('id_user'))->first();
        
        // Cari semua anak (siswa) yang terhubung dengan ID Orang Tua ini
        $anak = [];
        if ($ortu) {
            $anak = $this->siswaModel->where('id_orang_tua', $ortu['id_orang_tua'])->findAll();
        }

        return view('auth/pilih_anak', [
            'title' => 'Pilih Anak',
            'anak'  => $anak
        ]);
    }

    // Set anak yang aktif dipantau di session global
    public function setAnakActive($nis)
    {
        $siswa = $this->siswaModel->find($nis);
        if ($siswa) {
            session()->set([
                'active_child_nis'  => $siswa['nis'],
                'active_child_nama' => $siswa['nama_siswa']
            ]);
        }

        return redirect()->to('/wali/tagihan');
    }
}
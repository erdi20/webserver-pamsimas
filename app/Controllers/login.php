<?php

namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\PelangganModel;

class Login extends BaseController
{
    public function index()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Methods: POST, OPTIONS');
      
      echo "12345";
		return;
        if ($this->request->getMethod() === 'options') {
            return $this->response->setStatusCode(200);
        }

        try {
            $rawInput = json_decode(file_get_contents('php://input'), true);
            $idPelanggan = $rawInput['id_pelanggan'] ?? $this->request->getVar('id_pelanggan');
          return "12345";
          
          return $idPelanggan;

            if (!$idPelanggan) {
                return $this->response->setJSON([
                    'message' => 'ID Pelanggan harus diisi'
                ])->setStatusCode(400);
            }

            $pelangganModel = new PelangganModel();
            
            // Memanggil fungsi model yang hanya menggunakan ID Pelanggan
            $pelanggan = $pelangganModel->getPelangganByLogin($idPelanggan);

            if (!$pelanggan) {
                return $this->response->setJSON([
                    'message' => 'ID pelanggan tidak ditemukan'
                ])->setStatusCode(401);
            }

            $db = \Config\Database::connect();
            $sambungan = [];
            if ($db->tableExists('pamsimas_sambungan')) {
                $sambungan = $db->table('pamsimas_sambungan')
                                ->where('id_pelanggan', $idPelanggan) 
                                ->get()
                                ->getResultArray();
            }

            $token = md5($idPelanggan . time());

            return $this->response->setJSON([
                'token'     => $token,
                'pelanggan' => $pelanggan,
                'sambungan' => $sambungan
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'message' => 'Server Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
  
  	// 1. Fungsi untuk mengambil data jenis aduan (menghubungkan ke model)
    public function getJenisAduan()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Methods: GET, OPTIONS');

        if ($this->request->getMethod() === 'options') {
            return $this->response->setStatusCode(200);
        }

        try {
            $pelangganModel = new PelangganModel();
            $result = $pelangganModel->getJenisAduan();

            return $this->response->setJSON($result);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'message' => 'Server Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    // 2. Fungsi untuk menyimpan laporan pengaduan dari APK ke tabel_pengaduan
    public function storePengaduan()
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
        header('Access-Control-Allow-Methods: POST, OPTIONS');

        if ($this->request->getMethod() === 'options') {
            return $this->response->setStatusCode(200);
        }

        try {
            $db = \Config\Database::connect();

            // Ambil data kiriman dari FormData aplikasi Android
            $jenis      = $this->request->getPost('jenis');
            $keterangan = $this->request->getPost('keterangan');
            $latitude   = $this->request->getPost('latitude');
            $longitude  = $this->request->getPost('longitude');
            $userId     = $this->request->getPost('user_id'); // Jika login (member)
            $nama       = $this->request->getPost('nama');       // Jika umum
            $noTelp     = $this->request->getPost('no_telp');   // Jika umum

            // Validasi input wajib
            if (!$jenis || !$keterangan) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Jenis aduan dan keterangan wajib diisi'
                ])->setStatusCode(400);
            }

            // Tangani proses upload foto (jika dilampirkan)
            $namaFoto = null;
            $fileFoto = $this->request->getFile('foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $namaFoto = $fileFoto->getRandomName();
                $fileFoto->move(FCPATH . 'uploads', $namaFoto);
            }

            // Siapkan data untuk dimasukkan ke tabel_pengaduan (struktur transaksi Anda tetap)
            $dataSimpan = [
                'jenis'      => $jenis,
                'keterangan' => $keterangan,
                'latitude'   => $latitude,
                'longitude'  => $longitude,
                'foto'       => $namaFoto,
                'status'     => 'Diterima',
                'tanggal'    => date('Y-m-d H:i:s'),
                'user_id'    => !empty($userId) ? $userId : null,
                'nama'       => !empty($nama) ? $nama : null,
                'no_telp'    => !empty($noTelp) ? $noTelp : null,
            ];

            // Masukkan data ke tabel_pengaduan
            $db->table('tabel_pengaduan')->insert($dataSimpan);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Pengaduan berhasil dikirim'
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Server Error: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }
  	
}
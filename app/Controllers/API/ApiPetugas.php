<?php
namespace App\Controllers\API;

use App\Controllers\BaseController;
use App\Models\Mapipetugas;

class ApiPetugas extends BaseController {

    

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        
        

        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Accept, Authorization, X-Requested-With');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE');
    }

    public function options() {
        return $this->response->setStatusCode(200);
    }

    public function login() {
        $this->response->setHeader('Access-Control-Allow-Origin', '*');
        
        $json = $this->request->getJSON(true);
        $username = $json['username'] ?? '';
        $password = $json['password'] ?? '';

        if (empty($username) || empty($password)) {
            return $this->response->setJSON(["status" => false, "pesan" => "Username dan Password wajib diisi!"]);
        }

        $user = $this->mapipetugas->getPetugasByUsername($username);

        if ($user) {
            if ($user->status != 'Y') {
                return $this->response->setJSON(["status" => false, "pesan" => "Akun Anda tidak aktif!"]);
            }

            helper('custom_function'); 

            try {
                $password_valid = md5(base64_encode(enkripsi($password))); 
            } catch (\Exception $e) {
                $password_valid = "error_helper"; 
            }

            if ($user->password === $password_valid || $user->password === md5($password) || $user->password === $password) {
                return $this->response->setJSON([
                    "status" => true,
                    "pesan" => "Login Berhasil",
                    "data" => [
                        "id_petugas" => $user->id,
                        "nama" => $user->nama,
                        "username" => $user->username,
                        "id_level" => $user->id_level
                    ]
                ]);
            } else {
                return $this->response->setJSON(["status" => false, "pesan" => "Password salah!"]);
            }
        } else {
            return $this->response->setJSON(["status" => false, "pesan" => "Username tidak ditemukan!"]);
        }
    }
  
  	
    public function get_profil($id_petugas = null) {
        if (empty($id_petugas)) {
            return $this->response->setJSON(["status" => false, "pesan" => "ID Petugas tidak ditemukan.", "data" => []]);
        }

        $profil = $this->mapipetugas->getProfilPetugas($id_petugas);

        if ($profil) {
            return $this->response->setJSON(["status" => true, "pesan" => "Data profil ditemukan.", "data" => $profil]);
        } else {
            return $this->response->setJSON(["status" => false, "pesan" => "Data profil tidak ditemukan.", "data" => []]);
        }
    }
  
    // MENGUBAH KE METODE GET STANDAR RESTful
    public function get_tugas($id_petugas = null) {
        if (empty($id_petugas)) {
            return $this->response->setJSON(["status" => false, "pesan" => "Parameter ID Petugas tidak ditemukan.", "data" => []]);
        }

        $tugas = $this->mapipetugas->getTugasAktif($id_petugas);

        if (count($tugas) > 0) {
            return $this->response->setJSON(["status" => true, "pesan" => "Data tugas ditemukan.", "data" => $tugas]);
        } else {
            return $this->response->setJSON(["status" => false, "pesan" => "Belum ada tugas baru untuk Anda.", "data" => []]);
        }
    }
  
    // MENGUBAH KE METODE GET STANDAR RESTful
  	public function get_riwayat($id_petugas = null) {
        if (empty($id_petugas)) {
            return $this->response->setJSON(["status" => false, "pesan" => "Parameter ID Petugas tidak ditemukan.", "data" => []]);
        }

        $riwayat = $this->mapipetugas->getRiwayatSelesai($id_petugas);

        if (count($riwayat) > 0) {
            return $this->response->setJSON(["status" => true, "pesan" => "Data riwayat ditemukan.", "data" => $riwayat]);
        } else {
            return $this->response->setJSON(["status" => false, "pesan" => "Belum ada riwayat pekerjaan.", "data" => []]);
        }
    }

  	
    public function submit_penanganan()
    {
        $json = $this->request->getJSON(true);

        $id_laporan = $json['id_laporan'] ?? '';
        $id_petugas = $json['id_petugas'] ?? '';
        $catatan = trim($json['catatan'] ?? '');
        $lat = $json['latitude'] ?? null;
        $lng = $json['longitude'] ?? null;

        $foto0 = $json['foto0'] ?? '';
        $foto50 = $json['foto50'] ?? '';
        $foto100 = $json['foto100'] ?? '';

        if (empty($id_laporan) || empty($id_petugas)) {
            return $this->response->setJSON(['status' => false, 'pesan' => 'ID Laporan dan Petugas tidak valid!']);
        }

        // Format ID Statis agar saat update progres menimpa data yang sama
        $id_penanganan = 'PNG_' . $id_laporan;

        $nama_foto = [];
        $folder_path = FCPATH . 'writable/uploads/penanganan/';
        if (!is_dir($folder_path)) {
            mkdir($folder_path, 0777, true);
        }

        $foto_array = ['0' => $foto0, '50' => $foto50, '100' => $foto100];

        // Proses simpan foto baru, pertahankan foto lama, atau hapus foto yang dibuang
        foreach ($foto_array as $persen => $isi_foto) {
            $file_name = $id_penanganan . '_' . $persen . '.jpg';
            $full_path = $folder_path . $file_name;

            if (!empty($isi_foto)) {
                if (strpos($isi_foto, 'data:image') !== false) {
                    $image_parts = explode(';base64,', $isi_foto);
                    if (count($image_parts) == 2) {
                        file_put_contents($full_path, base64_decode($image_parts[1]));
                        $nama_foto[] = $file_name;
                    }
                } elseif (file_exists($full_path)) {
                    // URL foto dari progres sebelumnya yang tidak diganti dan filenya ada di server
                    $nama_foto[] = $file_name;
                }
            } else {
                if (file_exists($full_path)) {
                    unlink($full_path);
                }
            }
        }

        // Validasi ulang jika 3 foto sudah terkumpul tetapi catatan masih kosong
        if (count($nama_foto) === 3 && $catatan === '') {
            return $this->response->setJSON([
                'status' => false,
                'pesan' => 'Catatan penanganan wajib diisi sebelum menyelesaikan laporan!'
            ]);
        }

        // Status berubah menjadi Menunggu Verifikasi hanya jika 3 foto valid tersimpan & catatan terisi
        $is_complete = (count($nama_foto) === 3 && $catatan !== '');
        $status_laporan = $is_complete ? 'Menunggu Verifikasi' : 'Diproses';

        $data_penanganan = [
            'id_laporan' => $id_laporan,
            'id_petugas' => $id_petugas,
            'catatan_penanganan' => $catatan,
            'foto_perbaikan' => json_encode(array_values($nama_foto)),
            'latitude_petugas' => $lat,
            'longitude_petugas' => $lng,
            'tgl_tindakan' => date('Y-m-d H:i:s')
        ];

        if ($is_complete) {
            $data_penanganan['status_verifikasi'] = 'Pending';
        }

        $simpan = $this->mapipetugas->upsertPenanganan($id_penanganan, $data_penanganan, $status_laporan);

        if ($simpan) {
            $pesan = $is_complete ? 'Pekerjaan selesai dan dikirim ke Admin!' : 'Progres berhasil diamankan ke Server!';
            return $this->response->setJSON(['status' => true, 'pesan' => $pesan, 'is_complete' => $is_complete]);
        } else {
            return $this->response->setJSON(['status' => false, 'pesan' => 'Gagal menyimpan data ke database.']);
        }
    }
  
}
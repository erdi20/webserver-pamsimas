<?php
namespace App\Controllers\API;

use App\Controllers\BaseController;

class ApiPelapor extends BaseController {

    public function submit_laporan() {
        $json = $this->request->getJSON(true);
        
        $tipe_pelapor = $json['tipe_pelapor'] ?? 'Guest';
        $id_pelanggan = $json['id_pelanggan'] ?? null;
        $nama_guest   = $json['nama_guest'] ?? null;
        $no_hp_guest  = $json['no_hp_guest'] ?? null;
        $alamat_guest = $json['alamat_guest'] ?? null;
        
        $kategori     = $json['kategori'] ?? '';
        $deskripsi    = $json['deskripsi'] ?? '';
        $foto         = $json['foto'] ?? ''; 
        $latitude     = $json['latitude'] ?? null;
        $longitude    = $json['longitude'] ?? null;

        if (empty($deskripsi) || empty($kategori)) {
            return $this->response->setJSON([
                "status" => false,
                "pesan" => "Kategori dan Deskripsi kerusakan wajib diisi!"
            ]);
        }

        $id_laporan = 'LAP' . date('YmdHis') . rand(100, 999);

        // Proses simpan foto
        $nama_foto = null;
        if (!empty($foto)) {
            $image_parts = explode(";base64,", $foto);
            if (count($image_parts) == 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $nama_foto = $id_laporan . '.jpg';
                
                // PERBAIKAN: Gunakan WRITEPATH agar masuk ke folder writable
                $folder_path = WRITEPATH . 'uploads/laporan/';
                if (!is_dir($folder_path)) {
                    mkdir($folder_path, 0777, true);
                }
                
                $file_path = $folder_path . $nama_foto;
                file_put_contents($file_path, $image_base64);
            }
        }

        $db = \Config\Database::connect();
        $data_insert = [
            'id'           => $id_laporan,
            'tipe_pelapor' => $tipe_pelapor,
            'id_pelanggan' => $id_pelanggan,
            'nama_guest'   => $nama_guest,
            'no_hp_guest'  => $no_hp_guest,
            'alamat_guest' => $alamat_guest,
            'kategori'     => $kategori,
            'deskripsi'    => $deskripsi,
            'foto_laporan' => $nama_foto,
            'latitude'     => $latitude,
            'longitude'    => $longitude,
            'status'       => 'Menunggu',
            'tgl_lapor'    => date('Y-m-d H:i:s')
        ];

        $simpan = $db->table('laporan_kerusakan')->insert($data_insert);

        if ($simpan) {
            return $this->response->setJSON([
                "status" => true,
                "pesan" => "Laporan berhasil dikirim!"
            ]);
        } else {
            return $this->response->setJSON([
                "status" => false,
                "pesan" => "Gagal menyimpan laporan ke database."
            ]);
        }
    }
}
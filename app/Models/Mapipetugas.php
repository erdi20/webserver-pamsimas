<?php
namespace App\Models;

use CodeIgniter\Model;

class Mapipetugas extends Model
{
    public function getPetugasByUsername($username)
    {
        $db = \Config\Database::connect();
        return $db->table('akses')->where('username', $username)->get()->getRow();
    }

  	
    public function getProfilPetugas($id_petugas)
    {
        $db = \Config\Database::connect();
        return $db->table('akses')
                  ->select('nama, username, tgl_buat, status')
                  ->where('id', $id_petugas)
                  ->get()
                  ->getRowArray();
    }
  
   public function getTugasAktif($id_petugas)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tabel_pengaduan l');
        
        $builder->select('
            l.id, 
            l.tanggal, 
            j.uraian AS jenis, 
            l.foto, 
            l.status, 
            IFNULL(p.nama, l.nama) AS nama, 
            l.keterangan, 
            l.no_telp,
            l.latitude, 
            l.longitude,
            png.catatan_penanganan,
            png.foto_perbaikan
        '); 
        
        $builder->join('pamsimas_pelanggan p', 'p.id = l.user_id', 'left');
        $builder->join('jenis_aduan j', 'j.urut = l.jenis', 'left');
        $builder->join('penanganan_laporan png', 'png.id_laporan = l.id', 'left');
        
        $builder->where('l.petugas', $id_petugas);
        $builder->whereIn('l.status', ['Ditugaskan', 'Menunggu Verifikasi', 'Diproses']);
        $builder->orderBy('l.tanggal', 'ASC'); 
        
        return $builder->get()->getResultArray();
    }

   public function getRiwayatSelesai($id_petugas)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('tabel_pengaduan l');

        $builder->select('
            l.id,
            l.tanggal,
            j.uraian AS jenis,
            l.foto,
            l.status,
            IFNULL(p.nama, l.nama) AS nama,
            l.keterangan,
            l.no_telp,
            png.catatan_penanganan,
            png.foto_perbaikan,
            png.tgl_tindakan
        ');

        $builder->join('pamsimas_pelanggan p', 'p.id = l.user_id', 'left');
        $builder->join('jenis_aduan j', 'j.urut = l.jenis', 'left');
        $builder->join('penanganan_laporan png', 'png.id_laporan = l.id', 'left');

        $builder->where('l.petugas', $id_petugas);
        $builder->whereIn('l.status', ['Selesai', 'Ditolak']);
        $builder->orderBy('png.tgl_tindakan', 'DESC');
        $builder->orderBy('l.tanggal', 'DESC');

        return $builder->get()->getResultArray();
    }

    public function simpanPenanganan($data_penanganan, $id_laporan)
    {
        $db = \Config\Database::connect();
        
        $insert = $db->table('penanganan_laporan')->insert($data_penanganan);

        if ($insert) {
            $db->table('tabel_pengaduan')->where('id', $id_laporan)->update([
                'status' => 'Menunggu Verifikasi',
                'tanggal_status' => date('Y-m-d H:i:s')
            ]);
            return true;
        }
        
        return false;
    }
  
  // Tambahkan fungsi ini di dalam class Mapipetugas
    public function upsertPenanganan($id_penanganan, $data_penanganan, $status_laporan)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('penanganan_laporan');
        
        // Cek apakah data penanganan untuk ID ini sudah pernah dibuat
        $cek = $builder->where('id', $id_penanganan)->countAllResults();

        if ($cek > 0) {
            // Jika sudah ada (Update Progres)
            $builder->where('id', $id_penanganan)->update($data_penanganan);
        } else {
            // Jika belum ada (Insert Baru - Progres Awal)
            $data_penanganan['id'] = $id_penanganan;
            $builder->insert($data_penanganan);
        }

        // Update status di tabel pengaduan (Diproses / Menunggu Verifikasi)
        $db->table('tabel_pengaduan')->where('id', $data_penanganan['id_laporan'])->update([
            'status' => $status_laporan,
            'tanggal_status' => date('Y-m-d H:i:s')
        ]);

        return true;
    }
}
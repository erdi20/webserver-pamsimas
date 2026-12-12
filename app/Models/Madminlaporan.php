<?php
namespace App\Models;

use CodeIgniter\Model;

class Madminlaporan extends Model
{
    public function getData($bulan = null, $tahun = null)
    {
        $kondisi = "";
        if (!empty($bulan) && !empty($tahun)) {
            $kondisi = "WHERE MONTH(l.tanggal) = '$bulan' AND YEAR(l.tanggal) = '$tahun'";
        }

        $sql = "SELECT 
                    l.id, 
                    l.tanggal AS tgl_lapor, 
                    j.uraian AS kategori, 
                    l.foto AS foto_laporan, 
                    l.status, 
                    l.nama AS nama_guest,
                    p.nama AS nama_member, 
                    a.nama AS nama_petugas, 
                    pen.catatan_penanganan, 
                    pen.foto_perbaikan, 
                    pen.id AS id_penanganan 
                FROM tabel_pengaduan AS l 
                LEFT JOIN jenis_aduan AS j ON j.urut = l.jenis
                LEFT JOIN pamsimas_pelanggan AS p ON p.id = l.user_id 
                LEFT JOIN akses AS a ON a.id = l.petugas 
                LEFT JOIN penanganan_laporan AS pen ON pen.id_laporan = l.id 
                $kondisi
                ORDER BY l.tanggal DESC";
                
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : [];
    }

    public function getPetugas()
    {
        $sql = "SELECT * FROM akses WHERE id_level = '004'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : [];
    }

    public function Assign($id_laporan, $id_petugas, $idlogin)
    {
        $sql = "UPDATE tabel_pengaduan SET petugas='$id_petugas', status='Ditugaskan' WHERE id='$id_laporan'";
        $dt = db_connect()->query($sql);
        return $dt ? '1' : '0';
    }

    public function Verifikasi($id_laporan, $id_penanganan, $keputusan, $catatan, $idlogin)
    {
        $tgl = date('Y-m-d H:i:s');

        $sql1 = "UPDATE penanganan_laporan SET status_verifikasi='$keputusan', catatan_verifikasi_admin='$catatan', tgl_verifikasi='$tgl' WHERE id='$id_penanganan'";
        $dt1 = db_connect()->query($sql1);

        $status_baru = ($keputusan == 'Disetujui') ? 'Selesai' : 'Ditugaskan';
        $sql2 = "UPDATE tabel_pengaduan SET status='$status_baru', tanggal_status='$tgl' WHERE id='$id_laporan'";
        $dt2 = db_connect()->query($sql2);

        return ($dt1 && $dt2) ? '1' : '0';
    }

    public function Hapus($id_laporan)
    {
        $db = db_connect();

        // Ambil nama file foto sebelum data dihapus
        $laporan = $db->table('tabel_pengaduan')->select('foto')->where('id', $id_laporan)->get()->getRow();
        $penanganan = $db->table('penanganan_laporan')->select('foto_perbaikan')->where('id_laporan', $id_laporan)->get()->getRow();

        // Hapus file foto laporan awal jika ada
        if ($laporan && !empty($laporan->foto)) {
            $pathsAwal = [
                FCPATH . 'img_laporan/' . $laporan->foto,
                FCPATH . 'writable/uploads/laporan/' . $laporan->foto,
            ];
            foreach ($pathsAwal as $file) {
                if (is_file($file)) {
                    @unlink($file);
                }
            }
        }

        // Hapus file foto progres perbaikan (0%, 50%, 100%) jika ada
        if ($penanganan && !empty($penanganan->foto_perbaikan)) {
            $listFoto = json_decode($penanganan->foto_perbaikan, true);
            if (is_array($listFoto)) {
                foreach ($listFoto as $namaFile) {
                    $pathsPerbaikan = [
                        FCPATH . 'img_penanganan/' . $namaFile,
                        FCPATH . 'writable/uploads/penanganan/' . $namaFile,
                    ];
                    foreach ($pathsPerbaikan as $file) {
                        if (is_file($file)) {
                            @unlink($file);
                        }
                    }
                }
            }
        }

        // Hapus record database
        $db->table('penanganan_laporan')->where('id_laporan', $id_laporan)->delete();
        $hapusLaporan = $db->table('tabel_pengaduan')->where('id', $id_laporan)->delete();

        return $hapusLaporan ? '1' : '0';
    }
}
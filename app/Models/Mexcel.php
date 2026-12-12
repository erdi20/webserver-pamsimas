<?php namespace App\Models;
use CodeIgniter\Model;
class Mexcel extends Model
{
	protected $table = 'penduduk';
	protected $primaryKey = 'id';
	protected $allowedFields =['dusun','rt','rw','nama','no_kk','nik','jk','tempat_lahir','tgl_lahir','agama','pend_kk','pend_ditempuh','pekerjaan','status_kawin','status_hubungan','kewarganegaraan','nama_ayah','nama_ibu','golongan_darah','jamkesmas'];

	public function kosong(){
        $sql = "DELETE FROM penduduk";
        $dt = db_connect()->query($sql);
        if($dt){
            return "1";
        }else{
            return "0";
        }
    }

	public function tambah($dusun, $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas) {
        // Membangun query SQL
        $sql = "INSERT INTO penduduk (dusun, rt, rw, nama, no_kk, nik, jk, tempat_lahir, tgl_lahir, agama, pend_kk, pend_ditempuh, pekerjaan, status_kawin, status_hubungan, kewarganegaraan, nama_ayah, nama_ibu, golongan_darah, jamkesmas) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        // Menghubungkan dan mengeksekusi query dengan parameter yang diberikan
        $dt = db_connect()->query($sql, [
            $dusun, $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas
        ]);
    
        // Memeriksa hasil eksekusi
        if($dt) {
            return "1";
        } else {
            return "0";
        }
    }

	public function terjemahDusun($nama){
        $sql = "SELECT Indeks_Dusun FROM dusun WHERE Nama_Dusun = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahAgama($nama){
        $sql = "SELECT Indeks_Agama FROM agama WHERE Nama_Agama = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahPendkk($nama){
        $sql = "SELECT Indeks_Pendidikan FROM pendidikan_terakhir WHERE Nama_Pendidikan = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahPekerjaan($nama){
        $sql = "SELECT Indeks_Pekerjaan FROM kelompok_pekerjaan WHERE Nama_Pekerjaan = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahKawin($nama){
        $sql = "SELECT Indeks_Perkawinan FROM status_perkawinan WHERE Nama_Perkawinan = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahHubungan($nama){
        $sql = "SELECT Indeks_Hubungan FROM status_hubungan WHERE Nama_Hubungan = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahKewarganegaraan($nama){
        $sql = "SELECT Indeks_Kewarganegaraan FROM kewarganegaraan WHERE Nama_Kewarganegaraan = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
	public function terjemahDarah($nama){
        $sql = "SELECT Indeks_Darah FROM golongan_darah WHERE Nama_Darah = '$nama'";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
}
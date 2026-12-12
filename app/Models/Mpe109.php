<?php
namespace App\Models;
use CodeIgniter\Model;
class Mpe109 extends Model{
    protected $db2;

    public function __construct(){
        $this->db2 = \Config\Database::connect('db2');
    }
    public function getData(){
        $sql = "SELECT a.*, b.nama_provinsi, c.nama_kabupaten, d.nama_kecamatan, e.nama_desa, f.nama_dusun FROM pamsimas_pendaftaran AS a LEFT JOIN provinsi AS b ON a.id_provinsi = b.id LEFT JOIN kabupaten AS c ON a.id_kabupaten = c.id LEFT JOIN kecamatan AS d ON a.id_kecamatan = d.id LEFT JOIN desa AS e ON a.id_desa = e.id LEFT JOIN dusun AS f ON a.id_dusun = f.id";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_pendaftaran WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function AddPelanggan($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $status, $keterangan, $provinsi, $kabupaten, $kecamatan, $desa, $dusun, $jenis_data, $idlogin){
        $sql = "INSERT INTO pamsimas_pelanggan VALUES('$id', '$nama', '$tempat_lahir', '$tgl_lahir', '$jk', '$nik', '$no_hp', '$email', '$alamat', '$rt', '$rw', '$status', '$keterangan', '$provinsi', '$kabupaten', '$kecamatan', '$desa', '$dusun', '$jenis_data',NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
}
<?php
namespace App\Models;
use CodeIgniter\Model;
class Mpe190 extends Model{
    protected $db2;

    public function __construct(){
        $this->db2 = \Config\Database::connect('db2');
    }
    public function getData(){
        $sql = "SELECT a.*, b.nama_provinsi, c.nama_kabupaten, d.nama_kecamatan, e.nama_desa, f.nama_dusun FROM pamsimas_pelanggan AS a LEFT JOIN provinsi AS b ON a.id_provinsi = b.id LEFT JOIN kabupaten AS c ON a.id_kabupaten = c.id LEFT JOIN kecamatan AS d ON a.id_kecamatan = d.id LEFT JOIN desa AS e ON a.id_desa = e.id LEFT JOIN dusun AS f ON a.id_dusun = f.id";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_pelanggan WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function carinik($nik) {
		$sql = "SELECT a.NIK, a.KK, a.Nama_Lengkap, a.Jenis_Kelamin, a.Tempat_Lahir, a.Tgl_Lahir, a.Status_Kependudukan, b.Alamat, b.RT, b.RW, b.Status_KK, c.Kode_Dusun, c.nama_dusun FROM biodata AS a JOIN kartu_keluarga AS b ON a.KK = b.KK JOIN dusun AS c ON b.Kode_Dusun = c.Kode_Dusun WHERE a.NIK = '$nik' AND a.Status_Kependudukan = 'Aktif' AND b.Status_KK = 'Aktif' ORDER BY a.Nama_Lengkap";
		
		$dt = $this->db2->query($sql);
		return $dt ? $dt->getResult() : 0;
	}
    public function CekUse($id){
        $sql = "SELECT * FROM pamsimas_sambungan WHERE id_pelanggan = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Add1($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $dusun, $status, $keterangan, $idlogin){
        $sql = "INSERT INTO pamsimas_pelanggan VALUES('$id', '$nama', '$tempat_lahir', '$tgl_lahir', '$jk', '$nik', '$no_hp', '$email', '$alamat', '$rt', '$rw', '$status', '$keterangan', '35', '3517', '351719', '3517192007', '$dusun', 'Kode1',NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Add2($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $status, $keterangan, $provinsi, $kabupaten, $kecamatan, $desa, $dusun, $idlogin){
        $sql = "INSERT INTO pamsimas_pelanggan VALUES('$id', '$nama', '$tempat_lahir', '$tgl_lahir', '$jk', '$nik', '$no_hp', '$email', '$alamat', '$rt', '$rw', '$status', '$keterangan', '$provinsi', '$kabupaten', '$kecamatan', '$desa', '$dusun', 'Kode0',NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $dusun, $status, $keterangan, $idlogin){
        $sql = "UPDATE pamsimas_pelanggan SET nama='$nama', tempat_lahir='$tempat_lahir', tgl_lahir='$tgl_lahir', jk='$jk', nik='$nik', no_hp='$no_hp', email='$email', alamat='$alamat', rt='$rt', rw='$rw', id_dusun='$dusun', status='$status', keterangan='$keterangan', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex2($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $status, $keterangan, $provinsi, $kabupaten, $kecamatan, $desa, $dusun, $idlogin){
        $sql = "UPDATE pamsimas_pelanggan SET nama='$nama', tempat_lahir='$tempat_lahir', tgl_lahir='$tgl_lahir', jk='$jk', nik='$nik', no_hp='$no_hp', email='$email', alamat='$alamat', rt='$rt', rw='$rw', status='$status', keterangan='$keterangan', id_provinsi='$provinsi', id_kabupaten='$kabupaten', id_kecamatan='$kecamatan', id_desa='$desa', id_dusun='$dusun', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM pamsimas_pelanggan WHERE id = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function getProvinsi(){
        $sql = "SELECT * FROM provinsi ORDER BY nama_provinsi";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getDsn(){
        $sql = "SELECT * FROM dusun WHERE id_desa = '3517192007' ORDER BY nama_dusun";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getKab($id_provinsi){
        $sql = "SELECT * FROM kabupaten WHERE id_provinsi = '$id_provinsi'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getKec($id_kabupaten){
        $sql = "SELECT * FROM kecamatan WHERE id_kabupaten = '$id_kabupaten'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getDesa($id_kecamatan){
        $sql = "SELECT * FROM desa WHERE id_kecamatan = '$id_kecamatan'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getDusun($id_desa){
        $sql = "SELECT * FROM dusun WHERE id_desa = '$id_desa'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
}
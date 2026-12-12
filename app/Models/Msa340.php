<?php
namespace App\Models;
use CodeIgniter\Model;
class Msa340 extends Model{
    public function getData(){
        $sql = "SELECT a.*, b.nama, c.nama_jenis_tagihan FROM pamsimas_sambungan AS a LEFT JOIN pamsimas_pelanggan AS b ON a.id_pelanggan = b.id LEFT JOIN pamsimas_jenis_tagihan AS c ON a.id_jenis_tagihan = c.id";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_sambungan WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function CekUse($id){
        $sql = "SELECT * FROM pamsimas_bacameter WHERE id_sambungan = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Add($id, $pelanggan, $jtagihan, $no_sambungan, $status, $keterangan, $idlogin){
        $sql = "INSERT INTO pamsimas_sambungan VALUES('$id', '$pelanggan', '$jtagihan', '$no_sambungan', '$status', '$keterangan',NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $pelanggan, $jtagihan, $no_sambungan, $status, $keterangan, $idlogin){
        $sql = "UPDATE pamsimas_sambungan SET id_pelanggan='$pelanggan', id_jenis_tagihan='$jtagihan', no_sambungan='$no_sambungan', status='$status', keterangan='$keterangan', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM pamsimas_sambungan WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }

    public function getJenisTagihan(){
        $sql = "SELECT * FROM pamsimas_jenis_tagihan ORDER BY nama_jenis_tagihan";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
    public function getPelanggan(){
        $sql = "SELECT * FROM pamsimas_pelanggan ORDER BY nama";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
}
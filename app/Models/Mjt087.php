<?php namespace App\Models;
use CodeIgniter\Model;
class Mjt087 extends Model
{
    public function getDataJTagihan(){
        $sql = "SELECT * FROM pamsimas_jenis_tagihan";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function FilterJTagihan($id){
        $sql = "SELECT * FROM pamsimas_jenis_tagihan WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function CekUseJTagihan($id){
        $sql = "SELECT * FROM pamsimas_sambungan WHERE id_jenis_tagihan = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function AddJTagihan($id, $nama, $idlogin){
        $sql = "INSERT INTO pamsimas_jenis_tagihan VALUES('$id', '$nama', NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function UpdateJTagihan($id, $nama, $idlogin){
        $sql = "UPDATE pamsimas_jenis_tagihan SET nama_jenis_tagihan='$nama', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function DeleteJTagihan($id){
        $sql = "DELETE FROM pamsimas_jenis_tagihan WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
}
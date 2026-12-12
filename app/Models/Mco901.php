<?php
namespace App\Models;
use CodeIgniter\Model;
class Mco901 extends Model{
    public function getData(){
        $sql = "SELECT * FROM pamsimas_config";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_config WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function CekUse($id){
        $sql = "SELECT * FROM form WHERE id_sistem = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Add($id, $nilai, $keterangan, $idlogin){
        $sql = "INSERT INTO pamsimas_config VALUES('$id', '$nilai', '$keterangan', NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $nilai, $keterangan, $idlogin){
        $sql = "UPDATE pamsimas_config SET nilai='$nilai', keterangan='$keterangan', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM pamsimas_config WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
}
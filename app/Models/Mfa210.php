<?php namespace App\Models;
use CodeIgniter\Model;
class Mfa210 extends Model
{
    public function getData(){
        $sql = "SELECT a.*, b.nama_jenis_tagihan FROM pamsimas_fee_admin AS a LEFT JOIN pamsimas_jenis_tagihan as b on a.id_jenis_tagihan = b.id";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_fee_admin WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function CekUse($id){
        $sql = "SELECT * FROM pamsimas_tagihan WHERE id_fee_admin = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Add($id, $jtagihan, $nominal, $tgl_mulai, $tgl_akhir, $idlogin){
        $sql = "INSERT INTO pamsimas_fee_admin VALUES('$id', '$jtagihan', '$nominal', '$tgl_mulai', '$tgl_akhir', NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $jtagihan, $nominal, $tgl_mulai, $tgl_akhir, $idlogin){
        $sql = "UPDATE pamsimas_fee_admin SET id_jenis_tagihan='$jtagihan', nominal='$nominal', tgl_mulai='$tgl_mulai', tgl_akhir='$tgl_akhir', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM pamsimas_fee_admin WHERE id='$id'";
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
}
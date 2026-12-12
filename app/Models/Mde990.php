<?php namespace App\Models;
use CodeIgniter\Model;
class Mde990 extends Model
{
    public function getData(){
        $sql = "SELECT a.*, b.nama_jenis_tagihan FROM pamsimas_denda AS a LEFT JOIN pamsimas_jenis_tagihan as b on a.id_jenis_tagihan = b.id";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_denda WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function CekUseDenda($id){
        $sql = "SELECT * FROM pamsimas_tagihan WHERE id_denda = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Add($id, $jtagihan, $mulai_bulan, $sampai_bulan, $nominal, $tgl_mulai, $tgl_akhir, $idlogin){
        $sql = "INSERT INTO pamsimas_denda VALUES('$id', '$jtagihan', '$mulai_bulan', '$sampai_bulan', '$nominal', '$tgl_mulai', '$tgl_akhir', NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $jtagihan, $mulai_bulan, $sampai_bulan, $nominal, $tgl_mulai, $tgl_akhir, $idlogin){
        $sql = "UPDATE pamsimas_denda SET id_jenis_tagihan='$jtagihan', mulai_bulan='$mulai_bulan', sampai_bulan='$sampai_bulan', nominal='$nominal', tgl_mulai='$tgl_mulai', tgl_akhir='$tgl_akhir', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM pamsimas_denda WHERE id = '$id'";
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
<?php
namespace App\Models;
use CodeIgniter\Model;
class Mba234 extends Model{
    public function getData(){
        $sql = "SELECT a.*, b.no_sambungan, c.nama FROM pamsimas_bacameter AS a JOIN pamsimas_sambungan AS b ON a.id_sambungan = b.id JOIN pamsimas_pelanggan AS c ON b.id_pelanggan = c.id ";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Filter($id){
        $sql = "SELECT * FROM pamsimas_bacameter WHERE id = '$id' LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Add($id, $sambungan, $meter_kubik, $keterangan, $idlogin){
        $sql = "INSERT INTO pamsimas_bacameter VALUES('$id', '$sambungan', '$meter_kubik', '', 'N', '$keterangan', NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $sambungan, $meter_kubik, $periode, $status, $keterangan, $idlogin){
        $sql = "UPDATE pamsimas_bacameter SET id_sambungan='$sambungan', meter_kubik='$meter_kubik', periode='$periode', status='$status', keterangan='$keterangan', id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM pamsimas_bacameter WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function getSambungan(){
        $sql = "SELECT a.*, b.nama FROM pamsimas_sambungan AS a LEFT JOIN pamsimas_pelanggan AS b ON a.id_pelanggan = b.id ORDER BY no_sambungan";
        $dt = db_connect()->query($sql);
        if($dt){
            return $dt->getResult();
        }else{
            return 0;
        }
    }
}
<?php
namespace App\Models;
use CodeIgniter\Model;
class Msistem extends Model{
    public function UpdateProfil($id, $nama){
        $sql = "UPDATE akses SET nama='$nama', tgl_update=NOW(), id_update='$id' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }

    public function getSistem($status){
        $sql = "SELECT * FROM sistem WHERE status = '$status'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }

    public function getDashboard01(){
        $sql = "SELECT (SELECT COUNT(*) FROM pamsimas_pelanggan) AS pelanggan, (SELECT COUNT(*) FROM pamsimas_sambungan) AS sambungan, (SELECT COUNT(*) FROM pamsimas_tagihan WHERE status = 'Y') AS tagihan_lunas, (SELECT COUNT(*) FROM pamsimas_tagihan WHERE STATUS = 'N') AS tagihan_belum_lunas";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }

    public function getLogBulanan(){
        $sql = "SELECT DATE_FORMAT(tgl_buat, '%Y-%m') AS bulan, COUNT(CASE WHEN status = 'Y' THEN 1 END) AS lunas, COUNT(CASE WHEN status = 'N' THEN 1 END) AS belum_lunas, SUM(CASE WHEN status = 'Y' THEN (nominal1 + nominal2 + nominal3 + nominal4 + fee_admin + denda) ELSE 0 END) AS total_lunas, SUM(CASE WHEN status = 'N' THEN (nominal1 + nominal2 + nominal3 + nominal4 + fee_admin + denda) ELSE 0 END) AS total_belum_lunas, SUM(nominal1 + nominal2 + nominal3 + nominal4 + fee_admin + denda) AS total_seharusnya FROM pamsimas_tagihan WHERE YEAR(tgl_buat) = YEAR(CURDATE()) GROUP BY DATE_FORMAT(tgl_buat, '%Y-%m') ORDER BY DATE_FORMAT(tgl_buat, '%Y-%m')";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
}

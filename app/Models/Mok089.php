<?php namespace App\Models;
use CodeIgniter\Model;
class Mok089 extends Model
{
	public function getData($nama){
        $sql = "SELECT a.*, b.no_sambungan, c.nama, d.nama_jenis_tagihan, (a.nominal1 + a.nominal2 + a.nominal3 + a.nominal4 + a.fee_admin + a.denda) AS total_nominal FROM pamsimas_tagihan AS a LEFT JOIN pamsimas_sambungan AS b ON a.id_sambungan = b.id LEFT JOIN pamsimas_pelanggan AS c ON b.id_pelanggan = c.id LEFT JOIN pamsimas_jenis_tagihan AS d ON b.id_jenis_tagihan = d.id WHERE a.status = 'N' AND b.id_pelanggan = '$nama'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function Lunas($id, $idlogin) {
        $sql = "UPDATE pamsimas_tagihan SET status='Y', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'"; 
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function getPelanggan(){
        $sql = "SELECT a.*, b.no_sambungan, c.status FROM pamsimas_pelanggan AS a LEFT JOIN pamsimas_sambungan AS b ON a.id = b.id_pelanggan LEFT JOIN pamsimas_tagihan AS c ON b.id = c.id_sambungan WHERE c.status = 'N' ORDER BY nama";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getDataWa($id){
        $sql = "SELECT a.id, a.nama, a.no_hp, (c.nominal1 + c.nominal2 + c.nominal3 + c.nominal4 + c.fee_admin + c.denda) AS totalTagihan FROM pamsimas_pelanggan AS a LEFT JOIN pamsimas_sambungan AS b ON b.id_pelanggan = a.id LEFT JOIN pamsimas_tagihan AS c ON c.id_sambungan = b.id WHERE c.id = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getNota($id){
        $sql = "SELECT c.id, a.nama, b.no_sambungan, c.periode, d.nama_jenis_tagihan, (c.nominal1 + c.nominal2 + c.nominal3 + c.nominal4 + c.fee_admin + c.denda) AS totalTagihan FROM pamsimas_pelanggan AS a LEFT JOIN pamsimas_sambungan AS b ON b.id_pelanggan = a.id LEFT JOIN pamsimas_tagihan AS c ON c.id_sambungan = b.id LEFT JOIN pamsimas_jenis_tagihan AS d ON d.id = b.id_jenis_tagihan WHERE c.id = '$id'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getRow() : 0;
    }
}
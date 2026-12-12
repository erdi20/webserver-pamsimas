<?php namespace App\Models;
use CodeIgniter\Model;
class Mtr980 extends Model
{
	public function getData($periode, $nama){
        $sql = "SELECT a.*, b.no_sambungan, c.nama, d.nama_jenis_tagihan, (a.nominal1 + a.nominal2 + a.nominal3 + a.nominal4 + a.fee_admin + a.denda) AS total_nominal FROM pamsimas_tagihan AS a LEFT JOIN pamsimas_sambungan AS b ON a.id_sambungan = b.id LEFT JOIN pamsimas_pelanggan AS c ON b.id_pelanggan = c.id LEFT JOIN pamsimas_jenis_tagihan AS d ON b.id_jenis_tagihan = d.id WHERE (a.periode = '$periode' OR '$periode' = '') AND (c.nama LIKE '%$nama%' OR '$nama' = '')";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    // Generate Tagihan
    public function Generate($periode){
        $sql = "SELECT * FROM pamsimas_bacameter WHERE periode = '$periode'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function jenisTagihan(){
        $sql = "SELECT * FROM pamsimas_jenis_tagihan";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function cekFeeAdmin($tgl){
        $sql = "SELECT * FROM pamsimas_fee_admin WHERE tgl_mulai <= '$tgl' AND tgl_akhir >= '$tgl'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function cekTarif($tgl){
        $sql = "SELECT * FROM pamsimas_tarif WHERE tgl_mulai <= '$tgl' AND tgl_akhir >= '$tgl' GROUP BY id_jenis_tagihan, tgl_mulai, tgl_akhir";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function cekDenda($tgl){
        $sql = "SELECT * FROM pamsimas_denda WHERE tgl_mulai <= '$tgl' AND tgl_akhir >= '$tgl'  GROUP BY id_jenis_tagihan, tgl_mulai, tgl_akhir";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function bacameter($periode){
        $sql = "SELECT a.*, b.id_jenis_tagihan  FROM pamsimas_bacameter AS a JOIN pamsimas_sambungan AS b ON a.id_sambungan = b.id WHERE a.periode='$periode' AND a.`status` = 'Y'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function cekTagihan($sambungan, $periode){
        $sql = "SELECT * FROM pamsimas_tagihan WHERE id_sambungan = '$sambungan' AND periode = '$periode'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function addGenerateGagal($id, $sambungan, $periode, $ket){
        $sql = "INSERT INTO pamsimas_generate_gagal VALUE('$id','$sambungan','$periode','$ket')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function jenisTarif($id_jtagihan){
        $sql = "SELECT * FROM pamsimas_tarif WHERE id_jenis_tagihan = '$id_jtagihan'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getFeeAdmin($id_jtagihan){
        $sql = "SELECT * FROM pamsimas_fee_admin WHERE id_jenis_tagihan = '$id_jtagihan'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function getDenda($id_jtagihan){
        $sql = "SELECT * FROM pamsimas_denda WHERE id_jenis_tagihan = '$id_jtagihan'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function simpanTagihan($id, $sambungan, $id_tarif, $id_jtagihan, $id_fee_admin, $meterterakhir, $metersaatini, $meter1, $meter2, $meter3, $meter4, $tarif1, $tarif2, $tarif3, $tarif4, $nominal1, $nominal2, $nominal3, $nominal4, $fee_admin, $periode, $idlogin) {
        $sql = "INSERT INTO pamsimas_tagihan VALUES('$id', '$sambungan', '$id_tarif', '$id_fee_admin', '', '$meterterakhir', '$metersaatini', '$meter1', '$meter2', '$meter3', '$meter4', '$tarif1', '$tarif2', '$tarif3', '$tarif4', '$nominal1', '$nominal2', '$nominal3', '$nominal4', '$fee_admin', '0', 'N', '', '$periode',NOW(),'0000-00-00','$idlogin','')"; 
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    //Denda
    public function cekPengaturanDenda() {
        $sql = "SELECT * FROM pamsimas_denda";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function cekTagihan2($periode){
        $sql = "SELECT * FROM pamsimas_tagihan WHERE periode = '$periode' AND status = 'N'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function cekDendaTagihan($id_jt, $tgl){
        $sql = "SELECT * FROM pamsimas_denda WHERE tgl_mulai <= '$tgl' AND tgl_akhir >= '$tgl' AND id_jenis_tagihan = '$id_jt'  GROUP BY id_jenis_tagihan, tgl_mulai, tgl_akhir";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function jenis_denda($periode){
        $sql = "SELECT a.*, b.id_jenis_tagihan FROM pamsimas_tagihan AS a LEFT JOIN pamsimas_sambungan AS b ON a.id_sambungan = b.id WHERE a.periode = '$periode'  AND a.status = 'N'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function jt_denda($tgl, $id_jt, $jml_bulan){
        $sql = "SELECT * FROM pamsimas_denda WHERE (tgl_mulai <= '$tgl' AND tgl_akhir >= '$tgl') AND id_jenis_tagihan = '$id_jt' AND (mulai_bulan <= $jml_bulan AND sampai_bulan >= $jml_bulan) LIMIT 1";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
    public function simpanDenda($id_tg, $id_dnd, $nominal, $idlogin) {
        $sql = "UPDATE pamsimas_tagihan SET id_denda='$id_dnd', denda='$nominal', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id_tg'"; 
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
}
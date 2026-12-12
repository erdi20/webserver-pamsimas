<?php
namespace App\Models;
use CodeIgniter\Model;
class PelangganModel extends Model{
    public function getPelangganByLogin($idpelanggan){
        $sql = "SELECT * FROM pamsimas_pelanggan WHERE id = '$idpelanggan'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
  
  	public function getSambungan($idpelanggan){
        $sql = "SELECT a.*, b.nama_jenis_tagihan FROM pamsimas_sambungan AS a JOIN pamsimas_jenis_tagihan AS b ON a.id_jenis_tagihan = b.id 			WHERE a.id_pelanggan = '$idpelanggan'";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
  
  //code baru untuk pengaduan
   public function getJenisAduan(){
        $sql = "SELECT * FROM jenis_aduan WHERE publik IN ('2', '4')";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResultArray() : 0;
    }
  
  //untuk tagihan
	public function getTagihanPelanggan($id_pelanggan)
    {
        $db = db_connect();
        $sql = "SELECT t.*, s.id_pelanggan, s.no_sambungan, t.status, (CAST(t.nominal1 AS UNSIGNED) + CAST(t.nominal2 AS UNSIGNED) + CAST(t.nominal3 AS UNSIGNED) + CAST(t.nominal4 AS UNSIGNED) + CAST(t.fee_admin AS UNSIGNED) + CAST(t.denda AS UNSIGNED)) AS jumlah
                FROM pamsimas_tagihan AS t
                JOIN pamsimas_sambungan AS s ON t.id_sambungan = s.id
                WHERE s.id_pelanggan = " . $db->escape($id_pelanggan) . "
                ORDER BY t.periode DESC";

        $dt = $db->query($sql);
        return $dt ? $dt->getResultArray() : [];
    }

    public function hitungTotalTagihan($ids) {
        if (empty($ids)) return 0;
        $db = db_connect();
        
        // Amankan ID dengan casting integer untuk mencegah SQL Injection
        $idList = implode(',', array_map('intval', $ids));
        
        $sql = "SELECT SUM(
                    CAST(nominal1 AS UNSIGNED) + 
                    CAST(nominal2 AS UNSIGNED) + 
                    CAST(nominal3 AS UNSIGNED) + 
                    CAST(nominal4 AS UNSIGNED) + 
                    CAST(fee_admin AS UNSIGNED) + 
                    CAST(denda AS UNSIGNED)
                ) as total 
                FROM pamsimas_tagihan 
                WHERE id IN ($idList)";
                
        $dt = $db->query($sql)->getRow();
        return $dt ? $dt->total : 0;
    }

    public function simpanPembayaran($data) {
        $db = db_connect();
        return $db->table('pamsimas_pembayaran')->insert($data);
    }

    public function cekStatusLunas($ids)
    {
        $idList = implode(',', array_map('intval', (array)$ids));
        if ($idList === '') return false;

        $sql = "SELECT COUNT(*) as total
                FROM pamsimas_tagihan
                WHERE id IN ($idList)
                AND LOWER(TRIM(status)) NOT IN ('lunas', 'settlement', 'success', 'paid', 'y', 'l', 'sukses')";
        $dt = db_connect()->query($sql)->getRow();
        return ($dt && (int)$dt->total === 0);
    }

    public function batalkanPembayaran($ids) {
        $db = db_connect();
        $idList = "'" . implode("','", $ids) . "'";
        $sql = "UPDATE pamsimas_pembayaran SET status = 'DIBATALKAN' WHERE id_tagihan IN ($idList)";
        return $db->query($sql);
    }
  
  	    // BERITA 
	protected $table = 'tabel_berita';

    public function getBeritaAdmin()
    {
        return db_connect()->table('tabel_berita')
            ->orderBy('penting', 'DESC')
            ->orderBy('tgl_buat', 'DESC')
            ->get()->getResult();
    }

    public function getBeritaById($id)
    {
        return db_connect()->table('tabel_berita')->where('id', (int)$id)->get()->getRow();
    }

    public function getBeritaPublik($limit = 20)
    {
        return db_connect()->table('tabel_berita')
            ->select('id, judul, kategori, ringkasan, foto, penting, dibaca, tgl_terbit')
            ->where('status', 'Terbit')
            ->orderBy('penting', 'DESC')
            ->orderBy('tgl_terbit', 'DESC')
            ->limit((int)$limit)
            ->get()->getResultArray();
    }

    public function getBeritaPublikById($id)
    {
        return db_connect()->table('tabel_berita')
            ->where('id', (int)$id)
            ->where('status', 'Terbit')
            ->get()->getRowArray();
    }

    public function simpanBerita($id, $data)
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        if (empty($id)) {
            $data['tgl_buat']   = $now;
            $data['tgl_terbit'] = ($data['status'] === 'Terbit') ? $now : null;
            return $db->table('tabel_berita')->insert($data);
        }

        $lama = $this->getBeritaById($id);
        if ($lama && $data['status'] === 'Terbit' && empty($lama->tgl_terbit)) {
            $data['tgl_terbit'] = $now;
        }
        $data['tgl_update'] = $now;
        return $db->table('tabel_berita')->where('id', (int)$id)->update($data);
    }

    public function ubahStatusBerita($id, $status)
    {
        $db  = db_connect();
        $set = ['status' => $status, 'tgl_update' => date('Y-m-d H:i:s')];
        $lama = $this->getBeritaById($id);
        if ($status === 'Terbit' && $lama && empty($lama->tgl_terbit)) {
            $set['tgl_terbit'] = date('Y-m-d H:i:s');
        }
        return $db->table('tabel_berita')->where('id', (int)$id)->update($set);
    }

    public function hapusBerita($id)
    {
        return db_connect()->table('tabel_berita')->where('id', (int)$id)->delete();
    }

    public function tambahDibaca($id)
    {
        return db_connect()->table('tabel_berita')
            ->set('dibaca', 'dibaca + 1', false)
            ->where('id', (int)$id)
            ->update();
    }
  
  
  
  
    
    
    public function Add($id, $nama, $idlogin){
        $sql = "INSERT INTO kode_akses VALUES('$id','$nama',NOW(),'0000-00-00','$idlogin','')";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Updatex($id, $nama, $idlogin){
        $sql = "UPDATE kode_akses SET deskripsi='$nama', tgl_update=NOW(), id_update='$idlogin' WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
    public function Deletex($id){
        $sql = "DELETE FROM kode_akses WHERE id='$id'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
  
  	public function cek_polling(){
      	$sql = "SELECT * FROM pamsimas_pembayaran WHERE status = 'pending' ORDER BY tgl_expired";
        $dt = db_connect()->query($sql);
        return $dt ? $dt->getResult() : 0;
    }
  
  	public function update_status($orderid, $status, $kanal, $tgljambayar){
        $sql = "UPDATE pamsimas_pembayaran SET status = '$status', kanal = '$kanal', tgl_bayar = '$tgljambayar' WHERE order_id = '$orderid'";
        $dt = db_connect()->query($sql);
        return $dt ? "1" : "0";
    }
   
}






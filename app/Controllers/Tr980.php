<?php namespace App\Controllers;
class Tr980 extends BaseController
{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "tr980");
        $this->aksesc = $h[2];
        $this->hasilc = $h;
    }
	public function index(){
        if($this->hasilc[0]){
            $this->session->set("filter_tagihan", "xxx");
            $x["dtlogin"] = $this->hasilc[1];
            $x["akses"] = $this->hasilc[2];
            $x["dtmenu"] = $this->hasilc[3];
            $x["dtform"] = $this->hasilc[4];
            $x["ids"] = $this->hasilc[5];
            $x["idf"] = $this->hasilc[6];
            $x["hal"] = $this->hasilc[7];
            $x["hal"] = "tr980";
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}

    }
    public function setfilter() {
        $periode = $this->request->getPost('periodex');
        $nama = $this->request->getPost('namax');
        $this->session->set('filter_tagihan', "$periode|$nama");
    }
	public function json(){
        $filter = $this->session->get('filter_tagihan');
        if (empty($filter) || $filter == "xxx") {
            $data = '{"data": []}';
        } else {
            $dtJSON = '{"data": [xxx]}';
            list($periode, $nama) = explode('|', $filter);
            $dtisi = "";
            $dt = $this->mtr980->getData($periode, $nama);
            foreach ($dt as $k){
                $Id = $k->id;  // Menambahkan ID jika tidak ada
                $Id_sambungan = $k->id_sambungan;
                $Id_tarif = $k->id_tarif;
                $Id_fee_admin = $k->id_fee_admin;
                $Id_denda = $k->id_denda;
                $Meter1 = $k->meter1;
                $Meter2 = $k->meter2;
                $Meter3 = $k->meter3;
                $Meter4 = $k->meter4;
                $Tarif1 = $k->tarif1;
                $Tarif2 = $k->tarif2;
                $Tarif3 = $k->tarif3;
                $Tarif4 = $k->tarif4;
                $Nominal1 = $k->nominal1;
                $Nominal2 = $k->nominal2;
                $Nominal3 = $k->nominal3;
                $Nominal4 = $k->nominal4;
                $Fee_admin = $k->fee_admin;
                $Denda = $k->denda;
                $Status = $k->status;
                $Loket = $k->loket;
                $Periode = $k->periode;
                $jenis_tagihan = $k->nama_jenis_tagihan;
                $total = $k->total_nominal;
                $Nama = $k->nama;
                $status_html = ($Status == "Y") ? "Lunas" : "Belum Lunas";
                $blokdata = "<b>ID:</b> $Id <br> <b>Nama:</b> $Nama <br> <b>ID Sambungan:</b> $Id_sambungan <br> <b>Jenis Tagihan:</b> $jenis_tagihan";
                $blokmeter = "<b>Meter 1:</b> $Meter1 Kubik <br> <b>Meter 2:</b> $Meter2 Kubik <br> <b>Meter 3:</b> $Meter3 Kubik <br> <b>Meter 4:</b> $Meter4 Kubik";
                $bloktarif = "<b>ID Tarif:</b> $Id_tarif <br> <b>Tarif 1:</b> $Tarif1 <br> <b>Tarif 2:</b> $Tarif2 <br> <b>Tarif 3:</b> $Tarif3 <br> <b>Tarif 4:</b> $Tarif4";
                $bloknominal = "<b>Nominal 1:</b> $Nominal1 <br> <b>Nominal 2:</b> $Nominal2 <br> <b>Nominal 3:</b> $Nominal3 <br> <b>Nominal 4:</b> $Nominal4";
                $blokfeeadmin = "<b>ID Fee Admin:</b> $Id_fee_admin <br> <b>Fee Admin:</b> $Fee_admin";
                $blokdenda = "<b>ID Denda:</b> $Id_denda <br> <b>Denda:</b> $Denda";
                $dtisi .= sprintf('["%s","%s","%s","%s","%s","%s","%s","%s","%s","%s"],', 
                $Periode, $blokdata, $blokmeter, $bloktarif, $bloknominal, $blokfeeadmin, $blokdenda, $total, $status_html, $Loket);
            }
            $dtisifix = rtrim($dtisi, ",");
            $data = str_replace("xxx", $dtisifix, $dtJSON);
        }
        echo $data;
    }
    public function generate(){
        $periode = antiSQLi($this->request->getVar("periodex"));
        $jmljtagihan = $this->mtr980->jenisTagihan();
        $jmljenis = is_array($jmljtagihan) ? count($jmljtagihan) : 0;
        $tgl = substr($periode, 0, 4)."-".substr($periode, -2)."-01";
        
        $jmlfeeadmin = $this->mtr980->cekFeeAdmin($tgl);
        $jmlfee = 0;
        if(is_array($jmlfeeadmin)){
            $jmlfee = count($jmlfeeadmin);
        }
        if($jmlfee != $jmljenis){
            echo base64_encode('{"kode":"00","pesan":"Pengaturan Data Fee Admin Kurang Sesuai"}');
            return;
        }
        //-----------------------------------------------------------------------
        $denda = $this->mtr980->cekDenda($tgl);
        $jmldenda = 0;
        if(is_array($denda)){
            $jmldenda = count($denda);
        }
        if($jmldenda != $jmljenis){
            echo base64_encode('{"kode":"00","pesan":"Pengaturan Data Denda Kurang Sesuai"}');
            return;
        }
        //-----------------------------------------------------------------------
        $tarif = $this->mtr980->cekTarif($tgl);
        $jmltarif = 0;
        if(is_array($tarif)){
            $jmltarif = count($tarif);
        }
        if($jmltarif != $jmltarif){
            echo base64_encode('{"kode":"00","pesan":"Pengaturan Data Tarif Kurang Sesuai"}');
            return;
        }   
        $dtx = $this->mtr980->bacameter($periode);
        if (is_array($dtx) && count($dtx) > 0) {
            $no = 0;
            $jmlberhasil = 0;
            $jmlgagal = 0;
            foreach ($dtx as $x) {
                $no++;
                $sambungan = $x->id_sambungan;
                $periode = $x->periode;
                $metersaatini = $x->meter_kubik;
                $id_jtagihan = $x->id_jenis_tagihan;
                $operasi = $this->mtr980->cekTagihan($sambungan, $periode);
                $hasil = is_array($operasi) ? count($operasi) : 0;
    
                $hasil = 0;
                if(is_array($operasi)){
                    $hasil = count($operasi);
                }
                if($hasil>0){
                    $id = kodeotomatis1() + $no;
                    $ket = "Tagihan Sudah Ada di Transaksi";
                    $opr = $this->mtr980->addGenerateGagal($id, $sambungan, $periode, $ket);
                    $jmlgagal++;
                } else{
                    $meterterakhir = 0;
                    $periodelalu = tgl_terakhir_bulan_lalu($periode);
                    $cek = $this->mtr980->bacameter($periodelalu);
                    if(is_array($cek)){
                        if(count($cek)>0){
                            foreach($cek as $k){
                                $meterterakhir = $k->meter_akhir;
                            }
                        }
                    }
                    $selisihmeter = $metersaatini - $meterterakhir;
                    $jenistarif = $this->mtr980->jenisTarif($id_jtagihan);
                    if (is_array($jenistarif) && count($jenistarif) > 0) {
                        foreach ($jenistarif as $k) {
                            $id_tarif = $k->id;
                        }
                    }
                    $meter1 = $meter2 = $meter3 = $meter4 = 0;
                    $tarif1 = $tarif2 = $tarif3 = $tarif4 = 0;
                    $nominal1 = $nominal2 = $nominal3 = $nominal4 = 0;       
                    $sisa_meter = $selisihmeter;
                    $i = 0;
                    foreach ($jenistarif as $t) {
                        if ($i == 0) {
                            $batas_awal = $t->awal_kubik;
                            $batas_akhir = $t->akhir_kubik;
                            $harga = $t->nominal;
                            if ($batas_akhir === null || $sisa_meter <= ($batas_akhir - $batas_awal + 1)) {
                                $meter1 = $sisa_meter;
                                $tarif1 = $harga;
                                $nominal1 = $sisa_meter * $harga;
                                break;
                            } else {
                                $jumlah_meter = $batas_akhir - $batas_awal + 1;
                                $meter1 = $jumlah_meter;
                                $tarif1 = $harga;
                                $nominal1 = $jumlah_meter * $harga;
                                $sisa_meter -= $jumlah_meter;
                            }
                        } elseif ($i == 1) {
                            $meter2 = $sisa_meter;
                            $tarif2 = $t->nominal;
                            $nominal2 = $sisa_meter * $t->nominal;
                        } elseif ($i == 2) {
                            $meter3 = $sisa_meter;
                            $tarif3 = $t->nominal;
                            $nominal3 = $sisa_meter * $t->nominal;
                        } elseif ($i == 3) {
                            $meter4 = $sisa_meter;
                            $tarif4 = $t->nominal;
                            $nominal4 = $sisa_meter * $t->nominal;
                            break;
                        }
                        $i++;
                    }
                    $id = kodeotomatis2();
                    $id_fee_admin = $this->mtr980->getFeeAdmin($id_jtagihan);
                    if (is_array($id_fee_admin) && count($id_fee_admin) > 0) {
                        foreach ($id_fee_admin as $k) {
                            $id_feeadmin = $k->id;
                            $nominal_feeadmin = $k->nominal;
                        }
                    } 
                    $opr = $this->mtr980->simpanTagihan(
                        $id, $sambungan, $id_tarif, $id_jtagihan, $id_feeadmin, 
                        $meterterakhir, $metersaatini, $meter1, $meter2, $meter3, $meter4, 
                        $tarif1, $tarif2, $tarif3, $tarif4, $nominal1, $nominal2, 
                        $nominal3, $nominal4, $nominal_feeadmin, $periode, IdLogin()
                    );
                    if ($opr == "1") {
                        $ket = "Tagihan Berhasil Ditambahkan: ID Sambungan: $sambungan, Periode: $periode";
                        $this->mlog->LogHistory("Tagihan", "Tambah", $ket, IdLogin(), kodeotomatis2());
                        $jmlberhasil++;
                    } else {
                        $jmlgagal++;
                    }
                }
            }
            echo base64_encode('{"kode":"01","pesan":"Data Tagihan Berhasil di Generate, Berhasil: '.$jmlberhasil.', Gagal: '.$jmlgagal.'"}');
        }
    }
    public function hitungDenda() {
        $periode = antiSQLi($this->request->getVar("periodex"));
        $tgl = substr($periode, 0, 4) . "-" . substr($periode, -2) . "-01";
        // Cek data jenis tagihan
        $jenisTagihan = $this->mtr980->jenisTagihan();
        if (is_array($jenisTagihan)) {
            if (count($jenisTagihan) == 0){
                echo base64_encode('{"kode":"00","pesan":"Data Jenis Tagihan Tidak Ditemukan"}');
                return;
            } 
        }
        // Cek data denda
        $denda = $this->mtr980->cekPengaturanDenda();
        if (is_array($denda)) {
            if (count($denda) == 0){
                echo base64_encode('{"kode":"00","pesan":"Pengaturan Denda Tidak Ditemukan"}');
                return;
            } 
        }
        //Cek data denda Lunas
        $tagihan = $this->mtr980->cekTagihan2($periode);
        if (is_array($tagihan)) {
            if (count($tagihan) == 0){
                echo base64_encode('{"kode":"00","pesan":"Data Tagihan Untuk Periode Ini Sudah Lunas Semua"}');
                return;
            } 
        }
        //
        $jenis_tagihan = $this->mtr980->jenisTagihan();
        if (is_array($jenis_tagihan)) {
            if (count($jenis_tagihan) > 0){
                foreach($jenis_tagihan as $z){
                    $id_jt = $z->id;
                    $nm_jt = $z->nama_jenis_tagihan;
                    $dendaData = $this->mtr980->cekDendaTagihan($id_jt, $tgl);
                    if (is_array($dendaData)) {
                        if (count($dendaData) == 0){
                            echo base64_encode('{"kode":"00","pesan":"Jenis Tagihan '.$nm_jt.' Ini Belum Memiliki Pengaturan Denda di Periode Ini"}');
                            return;
                        }
                    }
                }
            } 
        }
        $jenis_denda = $this->mtr980->jenis_denda($periode);
        if(is_array($jenis_denda)) {
            if(count($jenis_denda) > 0){
                $telat = umurDalamBulan($tgl);
                $jmlberhasil = 0;
                $jmlgagal = 0;
                foreach ($jenis_denda as $e){
                    $id_tg = $e->id;
                    $id_j = $e->id_jenis_tagihan;
                    $jt_dnd = $this->mtr980->jt_denda($tgl, $id_j, $telat);
                    if (is_array($jt_dnd)){
                        if(count($jt_dnd) > 0){
                            foreach($jt_dnd as $c){
                                $id_dnd = $c->id;
                                $nominal = $c->nominal;
                                $opr = $this->mtr980->simpanDenda($id_tg, $id_dnd, $nominal, IdLogin());
                                if ($opr == "1") {
                                    $ket = "Denda Berhasil DiUpdate di Tagihan: ID Tagihan: $id_tg, ID Denda: $id_dnd, Nominal: $nominal";
                                    $this->mlog->LogHistory("Denda", "Update", $ket, IdLogin(), kodeotomatis2());
                                    $jmlberhasil++;
                                }else{
                                    $jmlgagal++;
                                }
                            }
                        }
                    }
                }
                echo base64_encode('{"kode":"01","pesan":"Denda telah dihitung, Berhasil: '.$jmlberhasil.' dan Gagal: '.$jmlgagal.'"}');
            } 
        }
    }
}
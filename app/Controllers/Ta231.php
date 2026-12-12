<?php
namespace App\Controllers;
class Ta231 extends BaseController{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "ta231");
        $this->aksesc = $h[2];
        $this->hasilc = $h;
    }
    public function index(){
        if($this->hasilc[0]){
            $x["dtlogin"] = $this->hasilc[1];
            $x["akses"] = $this->hasilc[2];
            $x["dtmenu"] = $this->hasilc[3];
            $x["dtform"] = $this->hasilc[4];
            $x["ids"] = $this->hasilc[5];
            $x["idf"] = $this->hasilc[6];
            $x["hal"] = $this->hasilc[7];
            $x["hal"] = "ta231";
            $x["dtjtagihan"]= $this->mta231->getJenisTagihan();
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}
    }

    public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->mta231->getData();
        foreach ($dt as $k){
            $id = $k->id;
            $jtagihan = $k->nama_jenis_tagihan;
            $awal_kubik = $k->awal_kubik;
            $akhir_kubik = $k->akhir_kubik;
            $nominal = $k->nominal;
            $tgl_mulai = tglindo($k->tgl_mulai);
            $tgl_akhir = tglindo($k->tgl_akhir);
            $tomboledit = "";
            $tombolhapus = "";
            if(strpos($this->aksesc, "002") !== false){
                $tomboledit = sprintf("<button type='button' class='btn btn-icon btn-round btn-primary btn-sm mr-1 mb-1' data-id='%s' onclick='filter(this)'><i class='icon-pencil'></i></button>", $id);
            }
            if(strpos($this->aksesc, "003") !== false) {
                $tombolhapus = sprintf("<button type='button' class='btn btn-icon btn-round btn-danger btn-sm mr-1 mb-1' data-id='%s' onclick='hapus(this)'><i class='icon-trash'></i></button>", $id);
            }
            $dtisi .= sprintf('["%s","%s","%s","%s","%s","%s","%s"],', $tomboledit.$tombolhapus, $jtagihan, $awal_kubik, $akhir_kubik, $nominal, $tgl_mulai, $tgl_akhir);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }
    public function filter(){
        $status = false;
        $id = antiSQLi($this->request->getVar("idx"));
        $dt = $this->mta231->Filter($id);
        if(is_array($dt)){
            if(count($dt)>0){
                $status = true;
                foreach($dt as $x){
                    $jtagihan = $x->id_jenis_tagihan;
                    $awal_kubik = $x->awal_kubik;
                    $akhir_kubik = $x->akhir_kubik;
                    $nominal = $x->nominal;
                    $tgl_mulai = $x->tgl_mulai;
                    $tgl_akhir = $x->tgl_akhir;
                }
            }
        }
        if($status){
            echo base64_encode(sprintf('{"kode":"01","pesan":"Data Tersedia","jtagihan":"%s","awal_kubik":"%s","akhir_kubik":"%s","nominal":"%s","tgl_mulai":"%s", "tgl_akhir":"%s"}', $jtagihan, $awal_kubik, $akhir_kubik, $nominal, $tgl_mulai, $tgl_akhir));
        }else{echo base64_encode('{"kode":"00","pesan":"Data Tidak di Temukan"}');}
    }
    public function add(){
        if(strpos($this->aksesc, "001") !== false){
            $id = kodeotomatis1();
            $jtagihan = antiSQLi($this->request->getVar("jtagihanx"));
            $awal_kubik = antiSQLi($this->request->getVar("awal_kubikx"));
            $akhir_kubik = antiSQLi($this->request->getVar("akhir_kubikx"));
            $nominal = antiSQLi($this->request->getVar("nominalx"));
            $tgl_mulai = antiSQLi($this->request->getVar("tgl_mulaix"));
            $tgl_akhir = antiSQLi($this->request->getVar("tgl_akhirx"));
            $hasilcek = true;
            $cek = $this->mta231->Filter($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->mta231->Add($id, $jtagihan, $awal_kubik, $akhir_kubik, $nominal, $tgl_mulai, $tgl_akhir, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nJenis_tagihan: $jtagihan,\nAwal_kubik: $awal_kubik,\nAkhir_kubik: $akhir_kubik,\nNominal: $nominal,\nTgl_mulai: $tgl_mulai,\nTgl_akhir: $tgl_akhir";
                    $this->mlog->LogHistory("Tagihan", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Tagihan Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Tagihan Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Tagihan yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function update(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $jtagihan = antiSQLi($this->request->getVar("jtagihanx"));
            $awal_kubik = antiSQLi($this->request->getVar("awal_kubikx"));
            $akhir_kubik = antiSQLi($this->request->getVar("akhir_kubikx"));
            $nominal = antiSQLi($this->request->getVar("nominalx"));
            $tgl_mulai = antiSQLi($this->request->getVar("tgl_mulaix"));
            $tgl_akhir = antiSQLi($this->request->getVar("tgl_akhirx"));
            $opr = $this->mta231->Updatex($id, $jtagihan, $awal_kubik, $akhir_kubik, $nominal, $tgl_mulai, $tgl_akhir, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nJenis_tagihan: $jtagihan,\nAwal_kubik: $awal_kubik,\nAkhir_kubik: $akhir_kubik,\nNominal: $nominal,\nTgl_mulai: $tgl_mulai,\nTgl_akhir: $tgl_akhir";
				$this->mlog->LogHistory("Tagihan", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Tagihan Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Tagihan Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function delete(){
        if(strpos($this->aksesc, "003") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $cek = $this->mta231->CekUse($id);
            $status = true;
            if(is_array($cek)){if(count($cek)>0){$status = false;}}
            if($status){
                $detail = false;
                $dt = $this->mta231->filter($id);
                if(is_array($dt)){
                    if(count($dt)>0){
                        foreach($dt as $x){
                            $jtagihan = $x->id_jenis_tagihan;
                            $awal_kubik = $x->awal_kubik;
                            $akhir_kubik = $x->akhir_kubik;
                            $nominal = $x->nominal;
                            $tgl_mulai = $x->tgl_mulai;
                            $tgl_akhir = $x->tgl_akhir;
                        }
                        $detail = true;
                    }
                }
                if($detail){
                    $opr = $this->mta231->Deletex($id);
                    if($opr == "1"){
                        $ket = "ID: $id,\nJenis_tagihan: $jtagihan,\nAwal_kubik: $awal_kubik,\nAkhir_kubik: $akhir_kubik,\nNominal: $nominal,\nTgl_mulai: $tgl_mulai,\nTgl_akhir: $tgl_akhir";
                        $this->mlog->LogHistory("Tagihan", "Hapus", $ket, IdLogin(), kodeotomatis2());
                        echo base64_encode('{"kode":"01","pesan":"Data Tagihan Berhasil di Hapus"}');
                    }else{echo base64_encode('{"kode":"02","pesan":"Data Tagihan Gagal Di Hapus"}');}
                }else{echo base64_encode('{"kode":"00","pesan":"Data Tagihan Ini Tidak Lengkap, Sehingga Tidak Dapat di Hapus"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Data Tagihan Ini Masih di Gunakan pada Data Tagihan, Sehingga Tidak Dapat di Hapus"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    }
}


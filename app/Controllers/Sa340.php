<?php
namespace App\Controllers;
class Sa340 extends BaseController{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "sa340");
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
            $x["hal"] = "sa340";
            $x["dtjtagihan"]= $this->msa340->getJenisTagihan();
            $x["dtpelanggan"]= $this->msa340->getPelanggan();
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}
    }

    public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->msa340->getData();
        foreach ($dt as $k){
            $id = $k->id;
            $pelanggan = $k->nama;
            $jtagihan = $k->nama_jenis_tagihan;
            $no_sambungan = $k->no_sambungan;
            $status = $k->status;
            $keterangan = $k->keterangan;
            $tomboledit = "";
            $tombolhapus = "";
            if(strpos($this->aksesc, "002") !== false){
                $tomboledit = sprintf("<button type='button' class='btn btn-icon btn-round btn-primary btn-sm mr-1 mb-1' data-id='%s' onclick='filter(this)'><i class='icon-pencil'></i></button>", $id);
            }
            if(strpos($this->aksesc, "003") !== false) {
                $tombolhapus = sprintf("<button type='button' class='btn btn-icon btn-round btn-danger btn-sm mr-1 mb-1' data-id='%s' onclick='hapus(this)'><i class='icon-trash'></i></button>", $id);
            }
            $dtisi .= sprintf('["%s","%s","%s","%s","%s","%s"],', $tomboledit.$tombolhapus, $pelanggan, $jtagihan, $no_sambungan, $status, $keterangan);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }
    public function filter(){
        $status = false;
        $id = antiSQLi($this->request->getVar("idx"));
        $dt = $this->msa340->Filter($id);
        if(is_array($dt)){
            if(count($dt)>0){
                $status = true;
                foreach($dt as $x){
                    $pelanggan = $x->id_pelanggan;
                    $jtagihan = $x->id_jenis_tagihan;
                    $no_sambungan = $x->no_sambungan;
                    $status = $x->status;
                    $keterangan = $x->keterangan;
                }
            }
        }
        if($status){
            echo base64_encode(sprintf('{"kode":"01","pesan":"Data Tersedia","pelanggan":"%s","jtagihan":"%s","no_sambungan":"%s","status":"%s","keterangan":"%s"}', $pelanggan, $jtagihan, $no_sambungan, $status, $keterangan));
        }else{echo base64_encode('{"kode":"00","pesan":"Data Tidak di Temukan"}');}
    }
    public function add(){
        if(strpos($this->aksesc, "001") !== false){
            $id = kodeotomatis1();
            $pelanggan = $this->request->getVar("pelangganx");
            $jtagihan = $this->request->getVar("jtagihanx");
            $no_sambungan = $this->request->getVar("no_sambunganx");
            $status = $this->request->getVar("statusx");
            $keterangan = $this->request->getVar("keteranganx");
            $hasilcek = true;
            $cek = $this->msa340->Filter($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->msa340->Add($id, $pelanggan, $jtagihan, $no_sambungan, $status, $keterangan, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nPelanggan: $pelanggan,\nJenis_tagihan: $jtagihan,\nNo_sambungan: $no_sambungan,\nStatus: $status,\nKeterangan: $keterangan";
                    $this->mlog->LogHistory("Sambungan", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Sambungan Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Sambungan Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Sambungan yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function update(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $pelanggan = antiSQLi($this->request->getVar("pelangganx"));
            $jtagihan = antiSQLi($this->request->getVar("jtagihanx"));
            $no_sambungan = antiSQLi($this->request->getVar("no_sambunganx"));
            $status = antiSQLi($this->request->getVar("statusx"));
            $keterangan = antiSQLi($this->request->getVar("keteranganx"));
            $opr = $this->msa340->Updatex($id, $pelanggan, $jtagihan, $no_sambungan, $status, $keterangan, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nPelanggan: $pelanggan,\nJenis_tagihan: $jtagihan,\nNo_sambungan: $no_sambungan, \nStatus: $status,\nKeterangan: $keterangan";
				$this->mlog->LogHistory("Sambungan", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Sambungan Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Sambungan Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function delete(){
        if(strpos($this->aksesc, "003") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $cek = $this->msa340->CekUse($id);
            $status = true;
            if(is_array($cek)){if(count($cek)>0){$status = false;}}
            if($status){
                $detail = false;
                $dt = $this->msa340->filter($id);
                if(is_array($dt)){
                    if(count($dt)>0){
                        foreach($dt as $x){
                            $pelanggan = $x->id_pelanggan;
                            $jtagihan = $x->id_jenis_tagihan;
                            $no_sambungan = $x->no_sambungan;
                            $status = $x->status;
                            $keterangan = $x->keterangan;
                        }
                        $detail = true;
                    }
                }
                if($detail){
                    $opr = $this->msa340->Deletex($id);
                    if($opr == "1"){
                        $ket = "ID: $id,\nPelanggan: $pelanggan,\nJenis_tagihan: $jtagihan,\nNo_sambungan: $no_sambungan, \nStatus: $status,\nKeterangan: $keterangan";
                        $this->mlog->LogHistory("Sambungan", "Hapus", $ket, IdLogin(), kodeotomatis2());
                        echo base64_encode('{"kode":"01","pesan":"Data Sambungan Berhasil di Hapus"}');
                    }else{echo base64_encode('{"kode":"02","pesan":"Data Sambungan Gagal Di Hapus"}');}
                }else{echo base64_encode('{"kode":"00","pesan":"Data Sambungan Ini Tidak Lengkap, Sehingga Tidak Dapat di Hapus"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Data Sambungan Ini Masih di Gunakan pada Data Baca Meter, Sehingga Tidak Dapat di Hapus"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    }
}


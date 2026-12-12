<?php
namespace App\Controllers;
class Ba234 extends BaseController{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "ba234");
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
            $x["hal"] = "ba234";
            $x["dtsambungan"]= $this->mba234->getSambungan();
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}
    }

    public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->mba234->getData();
        foreach ($dt as $k){
            $id = $k->id;
            $nama_pelanggan = $k->nama;
            $sambungan = $k->no_sambungan;
            $meter_kubik = $k->meter_kubik;
            $periode = $k->periode;
            $status = $k->status;
            $keterangan = $k->keterangan;
            $statushtml = ($status == "Y") ? "Terverifikasi" : "Belum Terverifikasi";
            $tomboledit = "";
            $tombolhapus = "";
            if(strpos($this->aksesc, "002") !== false){
                $tomboledit = sprintf("<button type='button' class='btn btn-icon btn-round btn-primary btn-sm mr-1 mb-1' data-id='%s' onclick='filter(this)'><i class='icon-pencil'></i></button>", $id);
            }
            if(strpos($this->aksesc, "003") !== false) {
                $tombolhapus = sprintf("<button type='button' class='btn btn-icon btn-round btn-danger btn-sm mr-1 mb-1' data-id='%s' onclick='hapus(this)'><i class='icon-trash'></i></button>", $id);
            }
            $dtisi .= sprintf('["%s","%s","%s","%s","%s","%s","%s"],', $tomboledit.$tombolhapus, $id, $sambungan." - ".$nama_pelanggan, $meter_kubik, $periode, $statushtml, $keterangan);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }

    public function add(){
        $eks = $this->request->getVar("ekstensi");
        $id = kodeotomatis1();
        $sambungan = antiSQLi($this->request->getVar("id_sambungan"));
        $meter_kubik = antiSQLi($this->request->getVar("meter_kubik"));
        $keterangan = antiSQLi($this->request->getVar("keterangan"));
        $lokasi = "writable/uploads/bacameter/".$id.".".$eks;
        $opr = $this->mba234->Add($id, $sambungan, $meter_kubik, $keterangan, IdLogin());
        if($opr == "1"){
            if(move_uploaded_file($_FILES["file"]["tmp_name"], $lokasi)){
                $ket = "ID: $id,\nid_sambungan: $sambungan,\nmeter_kubik: $meter_kubik,\nKeterangan: $keterangan";
                $this->mlog->LogHistory("Baca Meter", "Tambah", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Baca Meter Berhasil di Tambah"}');
            }else{echo base64_encode('{"kode":"00","pesan":"Data Baca Meter Berhasil di Tambah, Tetapi Gagal Upload Foto Baca Meter"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Data Baca Meter Gagal di Tambah"}');}
    }

    public function add2(){
        if(strpos($this->aksesc, "001") !== false){
            $id = kodeotomatis1();
            $sambungan = $this->request->getVar("id_sambunganx");
            $meter_kubik = $this->request->getVar("meter_kubikx");
            $keterangan = $this->request->getVar("keteranganx");
            $hasilcek = true;
            $cek = $this->mba234->Filter($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->mba234->Add($id, $sambungan, $meter_kubik, $keterangan, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nid_sambungan: $sambungan,\nmeter_kubik: $meter_kubik,\nKeterangan: $keterangan";
                    $this->mlog->LogHistory("Baca Meter", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Baca Meter Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Baca Meter Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Baca Meter yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function update(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $sambungan = antiSQLi($this->request->getVar("sambunganx"));
            $meter_kubik = antiSQLi($this->request->getVar("meter_kubikx"));
            $periode = antiSQLi($this->request->getVar("periodex"));
            $status = antiSQLi($this->request->getVar("statusx"));
            $keterangan = antiSQLi($this->request->getVar("keteranganx"));
            $opr = $this->mba234->Updatex($id, $sambungan, $meter_kubik, $periode, $status, $keterangan, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nSambungan: $sambungan,\nMeter kubik: $meter_kubik,\nPeriode: $periode, \nStatus: $status,\nKeterangan: $keterangan";
				$this->mlog->LogHistory("Baca Meter", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Baca Meter Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Baca Meter Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function filter(){
        $status = false;
        $id = antiSQLi($this->request->getVar("idx"));
        $dt = $this->mba234->Filter($id);
        if(is_array($dt)){
            if(count($dt)>0){
                $status = true;
                foreach($dt as $x){
                    $sambungan = $x->id_sambungan;
                    $meter_kubik = $x->meter_kubik;
                    $periode = $x->periode;
                    $status = $x->status;
                    $keterangan = $x->keterangan;
                }
            }
        }
        if($status){
            echo base64_encode(sprintf('{"kode":"01","pesan":"Data Tersedia","sambungan":"%s","meter_kubik":"%s","periode":"%s","status":"%s","keterangan":"%s"}', $sambungan, $meter_kubik, $periode, $status, $keterangan));
        }else{echo base64_encode('{"kode":"00","pesan":"Data Tidak di Temukan"}');}
    }
    public function delete(){
        if(strpos($this->aksesc, "003") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $detail = false;
            $dt = $this->mba234->filter($id);
            if(is_array($dt)){
                if(count($dt)>0){
                    foreach($dt as $x){
                        $sambungan = $x->id_sambungan;
                        $meter_kubik = $x->meter_kubik;
                        $periode = $x->periode;
                        $status = $x->status;
                        $keterangan = $x->keterangan;
                    }
                    $detail = true;
                }
            }
            if($detail){
                $opr = $this->mba234->Deletex($id);
                if($opr == "1"){
                    $ket = "ID: $id,\nSambungan: $sambungan,\nMeter Kubik: $meter_kubik,\nPeriode: $periode, \nStatus: $status,\nKeterangan: $keterangan";
                    $this->mlog->LogHistory("Baca Meter", "Hapus", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Baca Meter Berhasil di Hapus"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Baca Meter Gagal Di Hapus"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Data Baca Meter Ini Tidak Lengkap, Sehingga Tidak Dapat di Hapus"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    }
}
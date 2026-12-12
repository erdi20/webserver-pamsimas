<?php namespace App\Controllers;
class Kabupaten extends BaseController
{
	protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "kabupaten");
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
            $x["dtprovinsi"]= $this->master->getProvinsi();
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}

    }
	
	public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->master->getDataKabupaten();
        foreach ($dt as $k){
            $id = $k->id;
            $nama = $k->nama_kabupaten;
            $provinsi = $k->id_provinsi;
            $tomboledit = "";
            $tombolhapus = "";
            if(strpos($this->aksesc, "002") !== false){
                $tomboledit = sprintf("<button type='button' class='btn btn-icon btn-round btn-primary btn-sm mr-1 mb-1' data-id='%s' onclick='filter(this)'><i class='icon-pencil'></i></button>", $id);
            }
            if(strpos($this->aksesc, "003") !== false) {
                $tombolhapus = sprintf("<button type='button' class='btn btn-icon btn-round btn-danger btn-sm mr-1 mb-1' data-id='%s' onclick='hapus(this)'><i class='icon-trash'></i></button>", $id);
            }
            $dtisi .= sprintf('["%s","%s","%s","%s"],', $tomboledit.$tombolhapus, $id, $nama, $provinsi);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }
    public function filter(){
        $status = false;
        $id = antiSQLi($this->request->getVar("idx"));
        $dt = $this->master->FilterKabupaten($id);
        if(is_array($dt)){
            if(count($dt)>0){
                $status = true;
                foreach($dt as $x){
                    $nama = $x->nama_kabupaten;
                    $provinsi = $x->id_provinsi;
                }
            }
        }
        if($status){
            echo base64_encode(sprintf('{"kode":"01","pesan":"Data Tersedia","nama":"%s", "provinsi":"%s"}', $nama, $provinsi));
        }else{echo base64_encode('{"kode":"00","pesan":"Data Tidak di Temukan"}');}
    }
    public function add(){
        if(strpos($this->aksesc, "001") !== false){
            $id = $this->request->getVar("idx");
            $nama = $this->request->getVar("namax");
            $provinsi = $this->request->getVar("provinsix");
            $hasilcek = true;
            $cek = $this->master->FilterKabupaten($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->master->AddKabupaten($id, $nama, $provinsi, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nNama: $nama, \nProvinsi: $provinsi";
                    $this->mlog->LogHistory("Sistem", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Sistem Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Sistem Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Sistem yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function update(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $nama = antiSQLi($this->request->getVar("namax"));
            $provinsi = antiSQLi($this->request->getVar("provinsix"));
            $opr = $this->master->UpdateKabupaten($id, $nama, $provinsi, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nNama: $nama, \nProvinsi: $provinsi";
				$this->mlog->LogHistory("Sistem", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Sistem Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Sistem Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function delete(){
        if(strpos($this->aksesc, "003") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $cek = $this->master->CekUseKabupaten($id);
            $status = true;
            if(is_array($cek)){if(count($cek)>0){$status = false;}}
            if($status){
                $detail = false;
                $dt = $this->master->FilterKabupaten($id);
                if(is_array($dt)){
                    if(count($dt)>0){
                        foreach($dt as $x){
                            $nama = $x->nama_kabupaten;
                            $provinsi = $x->id_provinsi;
                        }
                        $detail = true;
                    }
                }
                if($detail){
                    $opr = $this->master->DeleteKabupaten($id);
                    if($opr == "1"){
                        $ket = "ID: $id,\nNama: $nama, \nProvinsi: $provinsi";
                        $this->mlog->LogHistory("Sistem", "Hapus", $ket, IdLogin(), kodeotomatis2());
                        echo base64_encode('{"kode":"01","pesan":"Data Sistem Berhasil di Hapus"}');
                    }else{echo base64_encode('{"kode":"02","pesan":"Data Sistem Gagal Di Hapus"}');}
                }else{echo base64_encode('{"kode":"00","pesan":"Data Sistem Ini Tidak Lengkap, Sehingga Tidak Dapat di Hapus"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Data Sistem Ini Masih di Gunakan pada Data Form, Sehingga Tidak Dapat di Hapus"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    }
}
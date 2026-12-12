<?php
namespace App\Controllers;
class Pe190 extends BaseController{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "pe190");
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
            $x["dtprov"]= $this->mpe190->getProvinsi();
            $x["dtdusun"]= $this->mpe190->getDsn();
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}
    }
    public function carinik() {
        $nik = antiSQLi($this->request->getVar("nikx"));
        $dt = $this->mpe190->carinik($nik);
        
        if (is_array($dt) && count($dt) > 0) {
            $status = false;
            foreach ($dt as $x) {
                if ($x->Status_Kependudukan == 'Aktif' && $x->Status_KK == 'Aktif') {
                    $status = true;
                    $nama = $x->Nama_Lengkap;
                    $tempat_lahir = $x->Tempat_Lahir;
                    $tgl_lahir = $x->Tgl_Lahir;
                    $jk = $x->Jenis_Kelamin;
                    $rt = $x->RT;
                    $rw = $x->RW;
                    $dusun = $x->Kode_Dusun;
                    $nama_dusun = $x->nama_dusun;
                    $alamat = $x->Alamat;
                }
            }
            if ($status) {
                echo base64_encode(json_encode([
                    "kode" => "01",
                    "nama" => $nama,
                    "tempat_lahir" => $tempat_lahir,
                    "tgl_lahir" => $tgl_lahir,
                    "jk" => $jk,
                    "alamat" => $alamat,
                    "rt" => $rt,
                    "rw" => $rw,
                    "dusun" => $dusun
                ]));
                return;
            }
        }
        
        echo base64_encode(json_encode(["kode" => "00", "pesan" => "Data sudah tidak aktif"]));
    }
    
    public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->mpe190->getData();
        foreach ($dt as $k){
            $id = $k->id;
            $nama = $k->nama;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $jk = $k->jk;
            $nik = $k->nik;
            $no_hp = $k->no_hp;
            $email = $k->email;
            $alamat = $k->alamat;
            $rt = $k->rt;
            $rw = $k->rw;
            $status = $k->status;
            $keterangan = $k->keterangan;
            $provinsi = $k->nama_provinsi;
            $kabupaten = $k->nama_kabupaten;
            $kecamatan = $k->nama_kecamatan;
            $desa = $k->nama_desa;
            $dusun = $k->nama_dusun;
            $jenis_data = $k->jenis_data;
            $onclick = ($jenis_data == 'Kode1') ? 'filter' : 'filter2';
            $tomboledit = "";
            $tombolhapus = "";
            if(strpos($this->aksesc, "002") !== false){
                $tomboledit = sprintf("<button type='button' class='btn btn-icon btn-round btn-primary btn-sm mr-1 mb-1' data-id='%s' onclick='".$onclick."(this)'><i class='icon-pencil'></i></button>", $id);
            }
            if(strpos($this->aksesc, "003") !== false) {
                $tombolhapus = sprintf("<button type='button' class='btn btn-icon btn-round btn-danger btn-sm mr-1 mb-1' data-id='%s' onclick='hapus(this)'><i class='icon-trash'></i></button>", $id);
            }
            $dtisi .= sprintf('["%s","%s","%s","%s","%s","%s","%s","%s"],', $tomboledit.$tombolhapus, $nama, $jk, $nik, $no_hp, $alamat, $rt, $rw);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }
    public function filter(){
        $status = false;
        $id = antiSQLi($this->request->getVar("idx"));
        $dt = $this->mpe190->Filter($id);
        if(is_array($dt)){
            if(count($dt)>0){
                $status = true;
                foreach($dt as $x){
                    $nama = $x->nama;
                    $tempat_lahir = $x->tempat_lahir;
                    $tgl_lahir = $x->tgl_lahir;
                    $jk = $x->jk;
                    $nik = $x->nik;
                    $no_hp = $x->no_hp;
                    $email = $x->email;
                    $alamat = $x->alamat;
                    $rt = $x->rt;
                    $rw = $x->rw;
                    $dusun = $x->id_dusun;
                    $status = $x->status;
                    $keterangan = $x->keterangan;
                }
            }
        }
        if($status){
            echo base64_encode(sprintf('{"kode":"01","pesan":"Data Tersedia","nama":"%s","tempat_lahir":"%s","tgl_lahir":"%s","jk":"%s","nik":"%s","no_hp":"%s","email":"%s","alamat":"%s","rt":"%s","rw":"%s","dusun":"%s","status":"%s","keterangan":"%s"}', $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $dusun, $status, $keterangan));
        }else{echo base64_encode('{"kode":"00","pesan":"Data Tidak di Temukan"}');}
    }
    public function filter2() {
        try {
            $id = trim($this->request->getVar("idx"));
            if (empty($id)) {
                throw new Exception("ID Tidak Valid");
            }
    
            $dt = $this->mpe190->Filter($id);
            if (!$dt || count($dt) === 0) {
                throw new Exception("Data Tidak Ditemukan");
            }
    
            $data = $dt[0];
            echo base64_encode(json_encode([
                "kode" => "01",
                "pesan" => "Data Tersedia",
                "nama" => $data->nama,
                "tempat_lahir" => $data->tempat_lahir,
                "tgl_lahir" => $data->tgl_lahir,
                "jk" => $data->jk,
                "nik" => $data->nik,
                "no_hp" => $data->no_hp,
                "email" => $data->email,
                "alamat" => $data->alamat,
                "rt" => $data->rt,
                "rw" => $data->rw,
                "status" => $data->status,
                "keterangan" => $data->keterangan,
                "provinsi" => $data->id_provinsi,
                "kabupaten" => $data->id_kabupaten,
                "kecamatan" => $data->id_kecamatan,
                "desa" => $data->id_desa,
                "dusun" => $data->id_dusun
            ]));
        } catch (Exception $e) {
            log_message("error", "Error di filter2: " . $e->getMessage());
            echo base64_encode(json_encode(["kode" => "00", "pesan" => $e->getMessage()]));
        }
    }
    
    public function add1(){
        if(strpos($this->aksesc, "001") !== false){
            $id = kodeotomatis1();
            $nama = $this->request->getVar("namax");
            $tempat_lahir = $this->request->getVar("tempat_lahirx");
            $tgl_lahir = $this->request->getVar("tgl_lahirx");
            $jk = $this->request->getVar("jkx");
            $nik = $this->request->getVar("nikx");
            $no_hp = $this->request->getVar("no_hpx");
            $email = $this->request->getVar("emailx");
            $alamat = $this->request->getVar("alamatx");
            $rt= $this->request->getVar("rtx");
            $rw = $this->request->getVar("rwx");
            $dusun = $this->request->getVar("dusunx");
            $status = $this->request->getVar("statusx");
            $keterangan = $this->request->getVar("keteranganx");
            $hasilcek = true;
            $cek = $this->mpe190->Filter($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->mpe190->Add1($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $dusun, $status, $keterangan, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nNama: $nama,\nTempat Lahir: $tempat_lahir,\nTanggal Lahir: $tgl_lahir, \nJenis Kelamin: $jk, \nNIK: $nik, \nNo HP: $no_hp, \nEmail: $email, \nAlamat: $alamat, \nRT: $rt,\nRW: $rw, \nDusun: $dusun,\nStatus: $status,\nKeterangan: $keterangan";
                    $this->mlog->LogHistory("Pelanggan", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Pelanggan Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Pelanggan Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Pelanggan yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function add2(){
        if(strpos($this->aksesc, "001") !== false){
            $id = kodeotomatis1();
            $nama = $this->request->getVar("namax");
            $tempat_lahir = $this->request->getVar("tempat_lahirx");
            $tgl_lahir = $this->request->getVar("tgl_lahirx");
            $jk = $this->request->getVar("jkx");
            $nik = $this->request->getVar("nikx");
            $no_hp = $this->request->getVar("no_hpx");
            $email = $this->request->getVar("emailx");
            $alamat = $this->request->getVar("alamatx");
            $rt= $this->request->getVar("rtx");
            $rw = $this->request->getVar("rwx");
            $status = $this->request->getVar("statusx");
            $keterangan = $this->request->getVar("keteranganx");
            $provinsi = $this->request->getVar("provinsix");
            $kabupaten = $this->request->getVar("kabupatenx");
            $kecamatan = $this->request->getVar("kecamatanx");
            $desa = $this->request->getVar("desax");
            $dusun = $this->request->getVar("dusunx");
            $hasilcek = true;
            $cek = $this->mpe190->Filter($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->mpe190->Add2($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $status, $keterangan, $provinsi, $kabupaten, $kecamatan, $desa, $dusun, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nNama: $nama,\nTempat Lahir: $tempat_lahir,\nTanggal Lahir: $tgl_lahir, \nJenis Kelamin: $jk, \nNIK: $nik, \nNo HP: $no_hp, \nEmail: $email, \nAlamat: $alamat, \nRT: $rt,\nRW: $rw,\nStatus: $status,\nKeterangan: $keterangan, \nProvinsi: $provinsi, \nKabupaten: $kabupaten, \nKecamatan: $kecamatan, \nDesa: $desa, \nDusun: $dusun";
                    $this->mlog->LogHistory("Pelanggan", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Pelanggan Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Pelanggan Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Pelanggan yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function update(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $nama = antiSQLi($this->request->getVar("namax"));
            $tempat_lahir = antiSQLi($this->request->getVar("tempat_lahirx"));
            $tgl_lahir = antiSQLi($this->request->getVar("tgl_lahirx"));
            $jk = antiSQLi($this->request->getVar("jkx"));
            $nik = antiSQLi($this->request->getVar("nikx"));
            $no_hp = antiSQLi($this->request->getVar("no_hpx"));
            $email = antiSQLi($this->request->getVar("emailx"));
            $alamat = antiSQLi($this->request->getVar("alamatx"));
            $rt= antiSQLi($this->request->getVar("rtx"));
            $rw = antiSQLi($this->request->getVar("rwx"));
            $dusun = antiSQLi($this->request->getVar("dusunx"));
            $status = antiSQLi($this->request->getVar("statusx"));
            $keterangan = antiSQLi($this->request->getVar("keteranganx"));
            $opr = $this->mpe190->Updatex($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $dusun, $status, $keterangan, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nNama: $nama,\nTempat Lahir: $tempat_lahir,\nTanggal Lahir: $tgl_lahir, \nJenis Kelamin: $jk, \nNIK: $nik, \nNo HP: $no_hp, \nEmail: $email, \nAlamat: $alamat, \nRT: $rt, \nRW: $rw, \nDusun: $dusun, \nStatus: $status,\nKeterangan: $keterangan";
				$this->mlog->LogHistory("Pelanggan", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Pelanggan Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Pelanggan Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function update2(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $nama = antiSQLi($this->request->getVar("namax"));
            $tempat_lahir = antiSQLi($this->request->getVar("tempat_lahirx"));
            $tgl_lahir = antiSQLi($this->request->getVar("tgl_lahirx"));
            $jk = antiSQLi($this->request->getVar("jkx"));
            $nik = antiSQLi($this->request->getVar("nikx"));
            $no_hp = antiSQLi($this->request->getVar("no_hpx"));
            $email = antiSQLi($this->request->getVar("emailx"));
            $alamat = antiSQLi($this->request->getVar("alamatx"));
            $rt= antiSQLi($this->request->getVar("rtx"));
            $rw = antiSQLi($this->request->getVar("rwx"));
            $status = antiSQLi($this->request->getVar("statusx"));
            $keterangan = antiSQLi($this->request->getVar("keteranganx"));
            $provinsi = antiSQLi($this->request->getVar("provinsix"));
            $kabupaten = antiSQLi($this->request->getVar("kabupatenx"));
            $kecamatan = antiSQLi($this->request->getVar("kecamatanx"));
            $desa = antiSQLi($this->request->getVar("desax"));
            $dusun = antiSQLi($this->request->getVar("dusunx"));
            $opr = $this->mpe190->Updatex2($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $status, $keterangan, $provinsi, $kabupaten, $kecamatan, $desa, $dusun, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nNama: $nama,\nTempat Lahir: $tempat_lahir,\nTanggal Lahir: $tgl_lahir, \nJenis Kelamin: $jk, \nNIK: $nik, \nNo HP: $no_hp, \nEmail: $email, \nAlamat: $alamat, \nRT: $rt,\nStatus: $status,\nKeterangan: $keterangan, \nProvinsi: $provinsi, \nKabupaten: $kabupaten, \nKecamatan: $kecamatan, \nDesa: $desa, \nDusun: $dusun";
				$this->mlog->LogHistory("Pelanggan", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Pelanggan Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Pelanggan Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function delete(){
        if(strpos($this->aksesc, "003") !== false){
            $id = antiSQLi($this->request->getVar("id"));
            $cek = $this->mpe190->CekUse($id);
            $status = true;
            if(is_array($cek)){if(count($cek)>0){$status = false;}}
            if($status){
                $detail = false;
                $dt = $this->mpe190->filter($id);
                if(is_array($dt)){
                    if(count($dt)>0){
                        foreach($dt as $x){
                            $nama = $x->nama;
                            $tempat_lahir = $x->tempat_lahir;
                            $tgl_lahir = $x->tgl_lahir;
                            $jk = $x->jk;
                            $nik = $x->nik;
                            $no_hp = $x->no_hp;
                            $email = $x->email;
                            $alamat = $x->alamat;
                            $rt = $x->rt;
                            $rw = $x->rw;
                            $status = $x->status;
                            $keterangan = $x->keterangan;
                            $provinsi = $x->id_provinsi;
                            $kabupaten = $x->id_kabupaten;
                            $kecamatan = $x->id_kecamatan;
                            $desa = $x->id_desa;
                            $dusun = $x->id_dusun;
                        }
                        $detail = true;
                    }
                }
                if($detail){
                    $opr = $this->mpe190->Deletex($id);
                    if($opr == "1"){
                        $ket = "ID: $id,\nNama: $nama,\nTempat Lahir: $tempat_lahir,\nTanggal Lahir: $tgl_lahir, \nJenis Kelamin: $jk, \nNIK: $nik, \nNo HP: $no_hp, \nEmail: $email, \nAlamat: $alamat, \nRT: $rt,\nStatus: $status,\nKeterangan: $keterangan, \nProvinsi: $provinsi, \nKabupaten: $kabupaten, \nKecamatan: $kecamatan, \nDesa: $desa, \nDusun: $dusun";
                        $this->mlog->LogHistory("Pelanggan", "Hapus", $ket, IdLogin(), kodeotomatis2());
                        echo base64_encode('{"kode":"01","pesan":"Data Pelanggan Berhasil di Hapus"}');
                    }else{echo base64_encode('{"kode":"02","pesan":"Data Pelanggan Gagal Di Hapus"}');}
                }else{echo base64_encode('{"kode":"00","pesan":"Data Pelanggan Tidak Lengkap, Sehingga Tidak Dapat di Hapus"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Data Pelanggan Ini Masih di Gunakan pada Data Sambungan, Sehingga Tidak Dapat di Hapus"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    } 

    //
    public function getkab(){
        $id_provinsi = $this->request->uri->getSegment(3);
        $dt = $this->mpe190->getKab($id_provinsi);
       echo json_encode($dt);
    }
    public function getkec(){
        $id_kabupaten = $this->request->uri->getSegment(3);
        $dt = $this->mpe190->getKec($id_kabupaten);
       echo json_encode($dt);
    }
    public function getdesa(){
        $id_kecamatan = $this->request->uri->getSegment(3);
        $dt = $this->mpe190->getDesa($id_kecamatan);
       echo json_encode($dt);
    }
    public function getdusun(){
        $id_desa = $this->request->uri->getSegment(3);
        $dt = $this->mpe190->getDusun($id_desa);
       echo json_encode($dt);
    }
}
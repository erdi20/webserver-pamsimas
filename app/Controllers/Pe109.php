<?php
namespace App\Controllers;
class Pe109 extends BaseController{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "pe109");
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
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}
    }
    
    public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->mpe109->getData();
        foreach ($dt as $k){
            $id = $k->id;
            $nama = $k->nama;
            $tgl_lahir = $k->tgl_lahir;
            $jk = $k->jk;
            $nik = $k->nik;
            $no_hp = $k->no_hp;
            $email = $k->email;
            $alamat = $k->alamat;
            $rt = $k->rt;
            $rw = $k->rw;
            $status = $k->status;
            $statushtml = ($status == 'N') ? 'Menunggu Persetujuan' : 'Sudah Terverifikasi';
            $dusun = $k->nama_dusun;
            $jenis_data = $k->jenis_data;
            $onclick = ($jenis_data == 'Kode1') ? 'filter' : 'filter2';
            $tombol = "";
            if(strpos($this->aksesc, "008") !== false){
                $tombol = sprintf("<button type='button' class='btn btn-round btn-primary' data-id='%s' onclick='".$onclick."(this)'>Verifikasi</button>", $id);
            }
            $dtisi .= sprintf('["%s","%s","%s","%s","%s","%s","%s","%s","%s","%s"],', $tombol, $nama, $jk, $nik, $no_hp, $alamat, $rt, $rw, $dusun,$statushtml);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }

    public function verifikasi(){
        if(strpos($this->aksesc, "008") !== false){
            $id = antiSQLi($this->request->getVar("id"));
                $dt = $this->mpe109->filter($id);
                if(is_array($dt)){
                    if(count($dt)>0){
                        foreach($dt as $x){
                            $id = kodeotomatis1();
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
                            $jenis_data = $x->jenis_data;
                        }
                    }
                }
                    $opr = $this->mpe109->AddPelanggan($id, $nama, $tempat_lahir, $tgl_lahir, $jk, $nik, $no_hp, $email, $alamat, $rt, $rw, $status, $keterangan, $provinsi, $kabupaten, $kecamatan, $desa, $dusun, IdLogin());
                    if($opr == "1"){
                        $ket = "ID: $id,\nNama: $nama,\nTempat Lahir: $tempat_lahir,\nTanggal Lahir: $tgl_lahir, \nJenis Kelamin: $jk, \nNIK: $nik, \nNo HP: $no_hp, \nEmail: $email, \nAlamat: $alamat, \nRT: $rt,\nRW: $rw,\nStatus: $status,\nKeterangan: $keterangan, \nProvinsi: $provinsi, \nKabupaten: $kabupaten, \nKecamatan: $kecamatan, \nDesa: $desa, \nDusun: $dusun";
                        $this->mlog->LogHistory("Pelanggan", "Tambah", $ket, IdLogin(), kodeotomatis2());
                        echo base64_encode('{"kode":"01","pesan":"Data Pelanggan Berhasil di Tambahkan"}');
                    }else{echo base64_encode('{"kode":"02","pesan":"Data Pelanggan Gagal Di Ditambahkan"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    } 
}
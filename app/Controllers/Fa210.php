<?php namespace App\Controllers;
class Fa210 extends BaseController
{
	protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "fa210");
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
            $x["hal"] = "fa210";
            $x["dtjtagihan"]= $this->mfa210->getJenisTagihan();
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}

    }
	
	public function json(){
        $dtJSON = '{"data": [xxx]}';
        $dtisi = "";
        $dt = $this->mfa210->getData();
        foreach ($dt as $k){
            $id = $k->id;
            $jtagihan = $k->nama_jenis_tagihan;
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
            $dtisi .= sprintf('["%s","%s","%s","%s","%s"],', $tomboledit.$tombolhapus, $jtagihan, $nominal, $tgl_mulai, $tgl_akhir);
        }
        $dtisifix = rtrim($dtisi, ",");
        $data = str_replace("xxx", $dtisifix, $dtJSON);
        echo $data;
    }
    public function filter(){
        $status = false;
        $id = antiSQLi($this->request->getVar("idx"));
        $dt = $this->mfa210->Filter($id);
        if(is_array($dt)){
            if(count($dt)>0){
                $status = true;
                foreach($dt as $x){
                    $jtagihan = $x->id_jenis_tagihan;
                    $nominal = $x->nominal;
                    $tgl_mulai = $x->tgl_mulai;
                    $tgl_akhir = $x->tgl_akhir;
                }
            }
        }
        if($status){
            echo base64_encode(sprintf('{"kode":"01","pesan":"Data Tersedia","jtagihan":"%s", "nominal":"%s", "tgl_mulai":"%s", "tgl_akhir":"%s"}', $jtagihan, $nominal, $tgl_mulai, $tgl_akhir));
        }else{echo base64_encode('{"kode":"00","pesan":"Data Tidak di Temukan"}');}
    }
    public function add(){
        if(strpos($this->aksesc, "001") !== false){
            $id = kodeotomatis1();
            $jtagihan = $this->request->getVar("jtagihanx");
            $nominal = $this->request->getVar("nominalx");
            $tgl_mulai = antiSQLi($this->request->getVar("tgl_mulaix"));
            $tgl_akhir = antiSQLi($this->request->getVar("tgl_akhirx"));
            $hasilcek = true;
            $cek = $this->mfa210->Filter($id);
            if(is_array($cek)){if(count($cek)>0){$hasilcek = false;}}
            if($hasilcek){
                $opr = $this->mfa210->Add($id, $jtagihan, $nominal, $tgl_mulai, $tgl_akhir, IdLogin());
                if($opr == "1"){
                    $ket = "ID: $id,\nId_jenis_tagihan: $jtagihan,\nNominal: $nominal,n\Tgl Mulai: $tgl_mulai,n\Tgl Akhir: $tgl_akhir";
                    $this->mlog->LogHistory("Fee Admin", "Tambah", $ket, IdLogin(), kodeotomatis2());
                    echo base64_encode('{"kode":"01","pesan":"Data Fee Admin Berhasil di Tambahkan"}');
                }else{echo base64_encode('{"kode":"02","pesan":"Data Fee Admin Gagal Ditambahkan, Periksa Kembali Isian Anda"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Kode Fee Admin yang Anda Masukkan Sudah Ada"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Menambah Data Pada Form Ini"}');}
    }
    public function update(){
        if(strpos($this->aksesc, "002") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $jtagihan = antiSQLi($this->request->getVar("jtagihanx"));
            $nominal = antiSQLi($this->request->getVar("nominalx"));
            $tgl_mulai = antiSQLi($this->request->getVar("tgl_mulaix"));
            $tgl_akhir = antiSQLi($this->request->getVar("tgl_akhirx"));
            $opr = $this->mfa210->Updatex($id, $jtagihan, $nominal, $tgl_mulai, $tgl_akhir, IdLogin());
            if($opr == "1"){
                $ket = "ID: $id,\nId_jenis_tagihan: $jtagihan,\nNominal: $nominal,n\Tgl Mulai: $tgl_mulai,n\Tgl Akhir: $tgl_akhir";
				$this->mlog->LogHistory("Fee Admin", "Update", $ket, IdLogin(), kodeotomatis2());
                echo base64_encode('{"kode":"01","pesan":"Data Fee Admin Berhasil di Update"}');
            }else{echo base64_encode('{"kode":"02","pesan":"Data Fee Admin Gagal Diupdate, Periksa Kembali Isian Anda"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"}');}
    }
    public function delete(){
        if(strpos($this->aksesc, "003") !== false){
            $id = antiSQLi($this->request->getVar("idx"));
            $cek = $this->mfa210->CekUse($id);
            $status = true;
            if(is_array($cek)){if(count($cek)>0){$status = false;}}
            if($status){
                $detail = false;
                $dt = $this->mfa210->Filter($id);
                if(is_array($dt)){
                    if(count($dt)>0){
                        foreach($dt as $x){
                            $jtagihan = $x->id_jenis_tagihan;
                            $nominal = $x->nominal;
                            $tgl_mulai = $x->tgl_mulai;
                            $tgl_akhir = $x->tgl_akhir;
                        }
                        $detail = true;
                    }
                }
                if($detail){
                    $opr = $this->mfa210->Deletex($id);
                    if($opr == "1"){
                        $ket = "ID: $id,\nId_jenis_tagihan: $jtagihan,\nNominal: $nominal,n\Tgl Mulai: $tgl_mulai,n\Tgl Akhir: $tgl_akhir";
                        $this->mlog->LogHistory("Fee Admin", "Hapus", $ket, IdLogin(), kodeotomatis2());
                        echo base64_encode('{"kode":"01","pesan":"Data Fee Admin Berhasil di Hapus"}');
                    }else{echo base64_encode('{"kode":"02","pesan":"Data Fee Admin Gagal Di Hapus"}');}
                }else{echo base64_encode('{"kode":"00","pesan":"Data Fee Admin Ini Tidak Lengkap, Sehingga Tidak Dapat di Hapus"}');}
            }else{echo base64_encode('{"kode":"00","pesan":"Data Fee Admin Ini Masih di Gunakan pada Data Tagihan, Sehingga Tidak Dapat di Hapus"}');}
        }else{echo base64_encode('{"kode":"00","pesan":"Anda Tidak Memiliki Hak Akses Hapus Data Pada Form Ini"}');}
    }
}
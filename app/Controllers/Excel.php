<?php namespace App\Controllers;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Libraries\SimpleXLSX;
use App\Libraries\SimpleXLSXGen;
use App\Models\Mexcel;
use App\Models\Mdata;
use App\Models\Mpenduduk;
use App\Models\Mngusikan;
use App\Models\Mkambingan;
use App\Models\Mtanjung;
use App\Models\Mjinggring;
use App\Models\Mbalongrejo;

class Excel extends BaseController
{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "ak755");
        $this->aksesc = $h[2];
        $this->hasilc = $h;
        $this->penduduk = new Mexcel();
        $this->rekap = new Mdata();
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
            $x["hal"] = "excel";

            $buttonHtml = "";
            if(strpos($this->aksesc, '002') !== false){
                $buttonHtml = sprintf('<button type="button" class="btn btn-primary" onclick="upload()">Impor</button>');
            }
            // Kirimkan tombol dan script ke view
            $x['buttonHtml'] = $buttonHtml;

            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}

    }

    public function upload(){
        $xls = new SimpleXLSX();
        $filename = $this->request->getVar("namafile");
        $kode = round(microtime(true) * 1000);
        $nama = str_replace("fileku", $kode, $filename);
        $location = "upload/".$nama;
        $extensi = pathinfo($location, PATHINFO_EXTENSION);
        $extensi = strtolower($extensi);
        $extvalid = array("xlsx");
        $response = 0;
        if(in_array($extensi, $extvalid)){
            if(move_uploaded_file($_FILES["file"]["tmp_name"],$location)){
                if($xlsx = SimpleXLSX::parse($location)){
                    $berhasil = 0;
                    $gagal = 0;
                    $baris = 0;
                    $this->penduduk->kosong();
                    foreach($xlsx->rows() as $d){
                        if($baris != 0){
                            $dusun = trim(str_replace("'","''",$d[0]));
                            $rt = trim(str_replace("'","''",$d[1]));
                            $rw = trim(str_replace("'","''",$d[2]));
                            $nama = trim(str_replace("'","''",$d[3]));
                            $no_kk = trim(str_replace("'","''",$d[4]));
                            $nik = trim(str_replace("'","''",$d[5]));
                            $jk = trim(str_replace("'","''",$d[6]));
                            $tempat_lahir = trim(str_replace("'","''",$d[7]));
                            $tgl_lahir = trim(str_replace("'","''",$d[8]));
                            $agama = trim(str_replace("'","''",$d[9]));
                            $pend_kk = trim(str_replace("'","''",$d[10]));
                            $pend_ditempuh = trim(str_replace("'","''",$d[11]));
                            $pekerjaan = trim(str_replace("'","''",$d[12]));
                            $status_kawin = trim(str_replace("'","''",$d[13]));
                            $status_hubungan = trim(str_replace("'","''",$d[14]));
                            $kewarganegaraan = trim(str_replace("'","''",$d[15]));
                            $nama_ayah = trim(str_replace("'","''",$d[16]));
                            $nama_ibu = trim(str_replace("'","''",$d[17]));
                            $golongan_darah = trim(str_replace("'","''",$d[18]));
                            $jamkesmas = trim(str_replace("'","''",$d[19]));
                            //------------------------------------------------
                            $z = $this->penduduk->terjemahDusun($dusun);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $dusun = $t->Indeks_Dusun;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahAgama($agama);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $agama = $t->Indeks_Agama;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahPendkk($pend_kk);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $pend_kk = $t->Indeks_Pendidikan;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahPekerjaan($pekerjaan);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $pekerjaan = $t->Indeks_Pekerjaan;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahKawin($status_kawin);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $status_kawin = $t->Indeks_Perkawinan;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahHubungan($status_hubungan);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $status_hubungan = $t->Indeks_Hubungan;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahKewarganegaraan($kewarganegaraan);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $kewarganegaraan = $t->Indeks_Kewarganegaraan;
                                    }
                                }
                            }
                            $z = $this->penduduk->terjemahDarah($golongan_darah);
                            if(is_array($z)){
                                if(count($z)>0){
                                    foreach($z as $t){
                                        $golongan_darah = $t->Indeks_Darah;
                                    }
                                }
                            }




                            $st = $this->penduduk->tambah($dusun, $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas);
                            if($st == "1"){$berhasil++;}else{$gagal++;}
                        }
                        $baris++;
                    }
                }
                unlink($location);
                $response = "1|$berhasil|$gagal";
            }
        }else{
            $response = "2|File Yang di Upload Salah Extensi";
        }
        echo base64_encode($response);
        exit;
    }

    public function cetakexcel(){
        $gen = new SimpleXLSXGen();
        $dtx = new Mpenduduk();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        $dtpenduduk = $dtx->getPenduduk();
        foreach ($dtpenduduk as $k){
            $dusun = $k->Nama_Dusun;
            $rt = $k->rt;
            $rw = $k->rw;
            $nama = $k->nama;
            $no_kk = $k->no_kk;
            $nik = $k->nik;
            $jk = $k->jk;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $agama = $k->Nama_Agama;
            $pend_kk = $k->Nama_Pendidikan;
            $pend_ditempuh = $k->pend_ditempuh;
            $pekerjaan = $k->Nama_Pekerjaan;
            $status_kawin = $k->Nama_Perkawinan;
            $status_hubungan = $k->Nama_Hubungan;
            $kewarganegaraan = $k->Nama_Kewarganegaraan;
            $nama_ayah = $k->nama_ayah;
            $nama_ibu = $k->nama_ibu;
            $golongan_darah = $k->Nama_Darah;
            $jamkesmas = $k->jamkesmas;

            array_push($dtk, ["<center>$dusun</center>", $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas]);
        }
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('data warga desa ngusikan.xlsx');
    }

    public function cetakformat(){
        $gen = new SimpleXLSXGen();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('format.xlsx');
    }

    public function exportNgusikan(){
        $gen = new SimpleXLSXGen();
        $dtx = new Mngusikan();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        $dtpenduduk = $dtx->getNgusikan();
        foreach ($dtpenduduk as $k){
            $dusun = $k->Nama_Dusun;
            $rt = $k->rt;
            $rw = $k->rw;
            $nama = $k->nama;
            $no_kk = $k->no_kk;
            $nik = $k->nik;
            $jk = $k->jk;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $agama = $k->Nama_Agama;
            $pend_kk = $k->Nama_Pendidikan;
            $pend_ditempuh = $k->pend_ditempuh;
            $pekerjaan = $k->Nama_Pekerjaan;
            $status_kawin = $k->status_kawin;
            $status_hubungan = $k->Nama_Hubungan;
            $kewarganegaraan = $k->Nama_Kewarganegaraan;
            $nama_ayah = $k->nama_ayah;
            $nama_ibu = $k->nama_ibu;
            $golongan_darah = $k->Nama_Darah;
            $jamkesmas = $k->jamkesmas;

            array_push($dtk, ["<center>$dusun</center>", $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas]);
        }
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('data warga dusun ngusikan.xlsx');
    }

    public function exportKambingan(){
        $gen = new SimpleXLSXGen();
        $dtx = new Mkambingan();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        $dtpenduduk = $dtx->getKambingan();
        foreach ($dtpenduduk as $k){
            $dusun = $k->Nama_Dusun;
            $rt = $k->rt;
            $rw = $k->rw;
            $nama = $k->nama;
            $no_kk = $k->no_kk;
            $nik = $k->nik;
            $jk = $k->jk;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $agama = $k->Nama_Agama;
            $pend_kk = $k->Nama_Pendidikan;
            $pend_ditempuh = $k->pend_ditempuh;
            $pekerjaan = $k->Nama_Pekerjaan;
            $status_kawin = $k->status_kawin;
            $status_hubungan = $k->Nama_Hubungan;
            $kewarganegaraan = $k->Nama_Kewarganegaraan;
            $nama_ayah = $k->nama_ayah;
            $nama_ibu = $k->nama_ibu;
            $golongan_darah = $k->Nama_Darah;
            $jamkesmas = $k->jamkesmas;

            array_push($dtk, ["<center>$dusun</center>", $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas]);
        }
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('data warga dusun kambingan.xlsx');
    }

    public function exportTanjung(){
        $gen = new SimpleXLSXGen();
        $dtx = new Mtanjung();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        $dtpenduduk = $dtx->getTanjung();
        foreach ($dtpenduduk as $k){
            $dusun = $k->Nama_Dusun;
            $rt = $k->rt;
            $rw = $k->rw;
            $nama = $k->nama;
            $no_kk = $k->no_kk;
            $nik = $k->nik;
            $jk = $k->jk;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $agama = $k->Nama_Agama;
            $pend_kk = $k->Nama_Pendidikan;
            $pend_ditempuh = $k->pend_ditempuh;
            $pekerjaan = $k->Nama_Pekerjaan;
            $status_kawin = $k->status_kawin;
            $status_hubungan = $k->Nama_Hubungan;
            $kewarganegaraan = $k->Nama_Kewarganegaraan;
            $nama_ayah = $k->nama_ayah;
            $nama_ibu = $k->nama_ibu;
            $golongan_darah = $k->Nama_Darah;
            $jamkesmas = $k->jamkesmas;

            array_push($dtk, ["<center>$dusun</center>", $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas]);
        }
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('data warga dusun tanjung.xlsx');
    }

    public function exportJinggring(){
        $gen = new SimpleXLSXGen();
        $dtx = new Mjinggring();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        $dtpenduduk = $dtx->getJinggring();
        foreach ($dtpenduduk as $k){
            $dusun = $k->Nama_Dusun;
            $rt = $k->rt;
            $rw = $k->rw;
            $nama = $k->nama;
            $no_kk = $k->no_kk;
            $nik = $k->nik;
            $jk = $k->jk;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $agama = $k->Nama_Agama;
            $pend_kk = $k->Nama_Pendidikan;
            $pend_ditempuh = $k->pend_ditempuh;
            $pekerjaan = $k->Nama_Pekerjaan;
            $status_kawin = $k->status_kawin;
            $status_hubungan = $k->Nama_Hubungan;
            $kewarganegaraan = $k->Nama_Kewarganegaraan;
            $nama_ayah = $k->nama_ayah;
            $nama_ibu = $k->nama_ibu;
            $golongan_darah = $k->Nama_Darah;
            $jamkesmas = $k->jamkesmas;

            array_push($dtk, ["<center>$dusun</center>", $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas]);
        }
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('data warga dusun jinggring.xlsx');
    }

    public function exportBalongrejo(){
        $gen = new SimpleXLSXGen();
        $dtx = new Mbalongrejo();
        $dtk = [];
        array_push($dtk, ["<b><center>Data Penduduk</center></b>"]);
        array_push($dtk, ["<b><center>Dusun</center></b>", "<b>RT</b>", "<b>RW</b>", "<b>Nama</b>", "<b>No KK</b>", "<b>NIK</b>", "<b>JK</b>", "<b>Tempat Lahir</b>", "<b>Tanggal Lahir</b>", "<b>Agama</b>", "<b>Pendidikan KK</b>", "<b>Pendidikan Ditempuh</b>", "<b>Pekerjaan</b>", "<b>Status Perkawinan</b>", "<b>Status Hubungan</b>", "<b>Kewarganegaraan</b>", "<b>Nama Ayah</b>", "<b>Nama Ibu</b>", "<b>Golongan Darah</b>", "<b>Jamkesmas</b>"]);
        $dtpenduduk = $dtx->getBalongrejo();
        foreach ($dtpenduduk as $k){
            $dusun = $k->Nama_Dusun;
            $rt = $k->rt;
            $rw = $k->rw;
            $nama = $k->nama;
            $no_kk = $k->no_kk;
            $nik = $k->nik;
            $jk = $k->jk;
            $tempat_lahir = $k->tempat_lahir;
            $tgl_lahir = $k->tgl_lahir;
            $agama = $k->Nama_Agama;
            $pend_kk = $k->Nama_Pendidikan;
            $pend_ditempuh = $k->pend_ditempuh;
            $pekerjaan = $k->Nama_Pekerjaan;
            $status_kawin = $k->status_kawin;
            $status_hubungan = $k->Nama_Hubungan;
            $kewarganegaraan = $k->Nama_Kewarganegaraan;
            $nama_ayah = $k->nama_ayah;
            $nama_ibu = $k->nama_ibu;
            $golongan_darah = $k->Nama_Darah;
            $jamkesmas = $k->jamkesmas;

            array_push($dtk, ["<center>$dusun</center>", $rt, $rw, $nama, $no_kk, $nik, $jk, $tempat_lahir, $tgl_lahir, $agama, $pend_kk, $pend_ditempuh, $pekerjaan, $status_kawin, $status_hubungan, $kewarganegaraan, $nama_ayah, $nama_ibu, $golongan_darah, $jamkesmas]);
        }
        $xlsx = $gen->fromArray($dtk);
        $xlsx->mergeCells('A1:T1');
        // $xlsx->setColWidth(2, 75);
        // $xlsx->setColWidth(3, 40);
        // $xlsx->setColWidth(4, 40);
        $xlsx->downloadAs('data warga dusun balongrejo.xlsx');
    }

}

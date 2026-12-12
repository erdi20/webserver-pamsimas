<?php namespace App\Controllers;
class Ok089 extends BaseController
{
    protected $hasilc;
    protected $aksesc;
    public function __construct(){
        $h = $this->CekLogin2("form", "ok089");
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
            $x["dtpelanggan"]= $this->mok089->getPelanggan();
            $x["hal"] = "ok089";
            return view("basis", $x);
        }else{return redirect()->to(BASEURLKU);}

    }

    public function filterData(){
        $nama_id = $this->request->getPost('namax');
        $dtisi = "";
        $status = false;
        $dt = $this->mok089->getData($nama_id);
        if (is_array($dt) && count($dt) > 0) {
            $x = $dt[0];
            $status = true;
            $res = [
                "kode" => "01",
                "pesan" => "Data Tersedia",
                "id" => $x->id,
                "nama" => $x->nama,
                "sambungan" => $x->no_sambungan,
                "periode" => $x->periode,
                "jenis_tagihan" => $x->nama_jenis_tagihan,
                "total_nominal" => $x->total_nominal,
            ];
        }
    
        if ($status) {
            echo base64_encode(json_encode($res));
        }
    }    

    public function bayar() {
        if (strpos($this->aksesc, "011") === false) {
            echo base64_encode(json_encode([
                "kode" => "00",
                "pesan" => "Anda Tidak Memiliki Hak Akses Update Data Pada Form Ini"
            ]));
            exit;
        }

        $id = antiSQLi($this->request->getVar("id"));
        $opr = $this->mok089->Lunas($id, IdLogin());

        if ($opr != "1") {
            echo base64_encode(json_encode([
                "kode" => "02",
                "pesan" => "Pembayaran Gagal"
            ]));
            exit;
        }

        $ket = "ID: $id,\nLunas";
        $this->mlog->LogHistory("Lunas", "Pembayaran", $ket, IdLogin(), kodeotomatis2());

        $idPel = $this->mok089->getDataWa($id);
        if (is_array($idPel) && count($idPel) > 0) {
            foreach ($idPel as $k) {
                $idx = $k->id;
                $nama = $k->nama;
                $noHp = $k->no_hp;
                $totalTagihan = $k->totalTagihan;
            }

            if (!empty($noHp)) {
                $url = "http://ftiunwaha.my.id:8333/kirimpesan";
                $pesan = "Kepada Yth. $nama dengan No Pelanggan $idx. Terimakasih telah melakukan pembayaran sebesar $totalTagihan tagihan bulanan PAMSIMAS";

                $data = [
                    "nomor" => $noHp,
                    "pesan" => $pesan
                ];

                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

                $response = curl_exec($ch);

                // if (curl_errno($ch)) {
                //     $error_msg = curl_error($ch);
                //     curl_close($ch);
                //     echo base64_encode(json_encode([
                //         "kode" => "03",
                //         "pesan" => "Gagal mengirim notifikasi WA: " . $error_msg,
                //         "hp" => $noHp,
                //         "pesan_wa" => $pesan
                //     ]));
                //     exit;
                // }

                curl_close($ch);
            }
        }
        $idf = $this->hasilc[6]; // <- fix penting
        echo base64_encode(json_encode([
            "kode" => "01",
            "pesan" => "Pembayaran Berhasil",
            "url_cetak" => BASEURLKU.ucfirst($idf) . "/nota/" . $id
        ]));
        exit;
    }

    public function nota($id){
        if (!$id) {
            return "Parameter ID tidak valid.";
        }

        $data = $this->mok089->getNota($id);

        if (!$data) {
            return "Data tidak ditemukan.";
        }

        return view('nota', ['data' => (array)$data]);
    }
}
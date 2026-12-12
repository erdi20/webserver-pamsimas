<?php
namespace App\Controllers;

class AdminLaporan extends BaseController {

    protected $hasilc;

    public function __construct(){
        $h = $this->CekLogin();
        $this->hasilc = $h;
    }

    public function index() {
        if($this->hasilc[0]){ 
            $bulan = $this->request->getVar('filter_bulan') ?? date('m');
            $tahun = $this->request->getVar('filter_tahun') ?? date('Y');

            $data['dtlogin'] = $this->hasilc[1]; 
            $data['hal'] = 'admin_laporan';
            
            $data['dtlaporan'] = $this->madminlaporan->getData($bulan, $tahun);
            $data['dtpetugas'] = $this->madminlaporan->getPetugas();
            
            $data['filter_bulan'] = $bulan;
            $data['filter_tahun'] = $tahun;
            
            return view('home', $data); 
        } else {
            return redirect()->to(BASEURLKU);
        }
    }

    public function assign() {
        if($this->hasilc[0]){ 
            $id_laporan = antiSQLi($this->request->getVar('id_laporan'));
            $id_petugas = antiSQLi($this->request->getVar('id_petugas'));

            $opr = $this->madminlaporan->Assign($id_laporan, $id_petugas, IdLogin());

            if($opr == "1"){
                $ket = "Menugaskan Laporan ID: $id_laporan \nKepada Petugas ID: $id_petugas";
                $this->mlog->LogHistory("Admin Laporan", "Assign Petugas", $ket, IdLogin(), kodeotomatis2());
                
                return redirect()->to(base_url('Admin_laporan'))->with('pesan', 'Petugas berhasil ditugaskan!');
            } else {
                return redirect()->to(base_url('Admin_laporan'))->with('pesan', 'Gagal menugaskan petugas, silakan coba lagi.');
            }
        } else {
            return redirect()->to(BASEURLKU);
        }
    }

    public function verifikasi() {
        if($this->hasilc[0]){ 
            $id_laporan = antiSQLi($this->request->getVar('id_laporan'));
            $id_penanganan = antiSQLi($this->request->getVar('id_penanganan'));
            $keputusan = antiSQLi($this->request->getVar('keputusan')); 
            $catatan = antiSQLi($this->request->getVar('catatan_admin'));

            $opr = $this->madminlaporan->Verifikasi($id_laporan, $id_penanganan, $keputusan, $catatan, IdLogin());

            if($opr == "1"){
                $ket = "Laporan ID: $id_laporan \nPenanganan ID: $id_penanganan \nKeputusan: $keputusan";
                $this->mlog->LogHistory("Admin Laporan", "Verifikasi", $ket, IdLogin(), kodeotomatis2());
                
                return redirect()->to(base_url('Admin_laporan'))->with('pesan', 'Verifikasi berhasil disimpan!');
            } else {
                return redirect()->to(base_url('Admin_laporan'))->with('pesan', 'Gagal memverifikasi laporan.');
            }
        } else {
            return redirect()->to(BASEURLKU);
        }
    }

    public function hapus() {
        if($this->hasilc[0]){ 
            $id_laporan = antiSQLi($this->request->getVar('id_laporan'));

            if (empty($id_laporan)) {
                return redirect()->to(base_url('Admin_laporan'))->with('pesan_error', 'ID Laporan tidak valid.');
            }

            $opr = $this->madminlaporan->Hapus($id_laporan);

            if($opr == "1"){
                $ket = "Menghapus Laporan ID: $id_laporan";
                $this->mlog->LogHistory("Admin Laporan", "Hapus Laporan", $ket, IdLogin(), kodeotomatis2());
                
                return redirect()->to(base_url('Admin_laporan'))->with('pesan', 'Data laporan berhasil dihapus!');
            } else {
                return redirect()->to(base_url('Admin_laporan'))->with('pesan_error', 'Gagal menghapus data laporan.');
            }
        } else {
            return redirect()->to(BASEURLKU);
        }
    }
}
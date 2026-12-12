<?php
namespace App\Controllers;

use App\Models\Mpe199;

class Pe199 extends BaseController
{
    protected $hasilc;
    protected $aksesc;
    protected $berita;

    protected $kategoriOk = ['Informasi', 'Pengumuman', 'Gangguan Air', 'Tips', 'Promo'];
    protected $folderFoto;

    public function __construct()
    {
        $h = $this->CekLogin2("form", "pe199");
        $this->hasilc = $h;
        $this->aksesc = $h[2];
        $this->berita = new Mpe199();
        $this->folderFoto = FCPATH . 'uploads/berita';
    }

    public function index()
    {
        if (!$this->hasilc[0]) {
            return redirect()->to(BASEURLKU);
        }
        $x["dtlogin"]  = $this->hasilc[1];
        $x["akses"]    = $this->hasilc[2];
        $x["dtmenu"]   = $this->hasilc[3];
        $x["dtform"]   = $this->hasilc[4];
        $x["ids"]      = $this->hasilc[5];
        $x["idf"]      = $this->hasilc[6];
        $x["hal"]      = $this->hasilc[7];
        $x["dtberita"] = $this->berita->getAdmin();
        return view("basis", $x);
    }

    public function simpan()
    {
        $id = (int)$this->request->getPost('id');

        $kode = $id ? "002" : "001";
        if (strpos($this->aksesc, $kode) === false) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak memiliki hak akses untuk aksi ini.']);
        }

        $judul     = trim((string)$this->request->getPost('judul'));
        $isi       = trim((string)$this->request->getPost('isi'));
        $kategori  = (string)$this->request->getPost('kategori');
        $status    = $this->request->getPost('status') === 'Terbit' ? 'Terbit' : 'Draft';
        $ringkasan = trim((string)$this->request->getPost('ringkasan'));
        $penting   = $this->request->getPost('penting') ? 1 : 0;

        if ($judul === '' || $isi === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Judul dan isi berita wajib diisi.']);
        }
        if (!in_array($kategori, $this->kategoriOk, true)) {
            $kategori = 'Informasi';
        }
        if ($ringkasan === '') {
            $ringkasan = $this->buatRingkasan($isi);
        }

        $lama = $id ? $this->berita->getById($id) : null;
        if ($id && !$lama) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Berita tidak ditemukan.']);
        }

        $data = [
            'judul'     => mb_substr($judul, 0, 200),
            'kategori'  => $kategori,
            'ringkasan' => mb_substr($ringkasan, 0, 300),
            'isi'       => $isi,
            'status'    => $status,
            'penting'   => $penting,
        ];
        if (!$id) {
            $data['penulis'] = $this->namaPenulis();
        }

        // Foto
        $fotoLama = $lama->foto ?? null;
        $file     = $this->request->getFile('foto');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $mime = $file->getMimeType();
            if (!in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Format foto harus JPG, PNG, atau WEBP.']);
            }
            if ($file->getSize() > 5 * 1024 * 1024) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Ukuran foto maksimal 5 MB.']);
            }
            if (!is_dir($this->folderFoto)) {
                mkdir($this->folderFoto, 0775, true);
            }
            $nama = $file->getRandomName();
            $file->move($this->folderFoto, $nama);
            $data['foto'] = $nama;
            $this->hapusFile($fotoLama);
        } elseif ($this->request->getPost('hapus_foto') === '1') {
            $data['foto'] = null;
            $this->hapusFile($fotoLama);
        }

        // Simpan ke database
        $this->berita->simpan($id, $data);
        
        // Set pesan flashdata untuk sesi
        session()->setFlashdata('pesan', $id ? 'Berita berhasil diperbarui.' : 'Berita berhasil disimpan.');
        return $this->response->setJSON(['status' => 'success']);
    }

    public function status()
    {
        if (strpos($this->aksesc, "002") === false) {
            return redirect()->to(base_url('Pe199'))->with('pesan_error', 'Akses ditolak.');
        }
        $id     = (int)$this->request->getPost('id');
        $status = $this->request->getPost('status') === 'Terbit' ? 'Terbit' : 'Draft';

        if ($this->berita->getById($id)) {
            $this->berita->ubahStatus($id, $status);
        }
        return redirect()->to(base_url('Pe199'))->with('pesan', 'Status berita diubah.');
    }

    public function delete()
    {
        if (strpos($this->aksesc, "003") === false) {
            return redirect()->to(base_url('Pe199'))->with('pesan_error', 'Akses ditolak.');
        }
        $id   = (int)$this->request->getPost('id');
        $lama = $this->berita->getById($id);
        if ($lama) {
            $this->hapusFile($lama->foto);
            $this->berita->hapus($id);
        }
        return redirect()->to(base_url('Pe199'))->with('pesan', 'Berita dihapus.');
    }

    private function hapusFile($nama)
    {
        if (!empty($nama)) {
            $path = $this->folderFoto . '/' . basename($nama);
            if (is_file($path)) {
                @unlink($path);
            }
        }
    }

    private function buatRingkasan($isi)
    {
        $teks = trim(preg_replace('/\s+/', ' ', strip_tags($isi)));
        return mb_strlen($teks) > 150 ? rtrim(mb_substr($teks, 0, 147)) . '...' : $teks;
    }

    private function namaPenulis()
    {
        $d = $this->hasilc[1] ?? null;
        if (is_array($d) && isset($d[0]->nama) && $d[0]->nama !== '') {
            return mb_substr($d[0]->nama, 0, 100);
        }
        if (is_object($d) && !empty($d->nama)) {
            return mb_substr($d->nama, 0, 100);
        }
        return 'Admin PAMSIMAS';
    }
}
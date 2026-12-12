<?php namespace App\Controllers;

class ApiPublic extends BaseController
{
    public function __construct(){
        // Konstruktor bawaan
    }

    public function login(){
        $idpelanggan = $this->request->getVar("id_pelanggan");
        $dtx = $this->pelangganmodel->getPelangganByLogin($idpelanggan);
        $pelanggan = false;
        if(is_array($dtx) && count($dtx)>0){
            $pelanggan = true;
        }
        if($pelanggan){
            $sambungan = false;
            $dtx2 = $this->pelangganmodel->getSambungan($idpelanggan);
            if(is_array($dtx2) && count($dtx2)>0){
                $sambungan = true;
            }
            $token = md5($idpelanggan.time());
            if($sambungan){
                echo json_encode(["token"=>$token, "pelanggan"=>$dtx, "sambungan"=>$dtx2]);
            }else{
                echo json_encode(["token"=>$token, "pelanggan"=>$dtx, "sambungan"=>""]);
            }
        }else{
            echo json_encode(["message"=>"Pelanggan Tidak Ditemukan"]);
        }
    }

    // 1. Mengambil data jenis aduan
    public function getJenisAduan(){
        $result = $this->pelangganmodel->getJenisAduan();
        echo json_encode($result);
    }

    // 2. Mengambil riwayat pengaduan
    public function getPengaduan(){
        $db = \Config\Database::connect();
        $userId   = $this->request->getGet('user_id');
        $deviceId = $this->request->getGet('device_id');

        $builder = $db->table('tabel_pengaduan');

        if (!empty($userId)) {
            // Jika login, filter berdasarkan user_id akun tersebut
            $builder->where('user_id', $userId);
        } elseif (!empty($deviceId)) {
            // Jika pengguna umum, filter berdasarkan device_id HP mereka sendiri
            $builder->where('device_id', $deviceId);
        } else {
            // Jika tidak ada data sama sekali, kembalikan kosong
            return $this->response->setJSON([]);
        }

        $builder->orderBy('tanggal', 'DESC');
        $result = $builder->get()->getResultArray();

        return $this->response->setJSON($result);
    }

    // 3. Menyimpan laporan pengaduan baru
	public function storePengaduan(){
        try {
            $db = \Config\Database::connect();

            // Tangkap data dari POST / FormData
            $jenis        = $this->request->getPost('jenis');
            $keterangan   = $this->request->getPost('keterangan');
            $latitude     = $this->request->getPost('latitude');
            $longitude    = $this->request->getPost('longitude');
            $userId       = $this->request->getPost('user_id');
            $id_perangkat = $this->request->getPost('id_perangkat');

            if (empty($jenis) || empty($keterangan)) {
                $json       = $this->request->getJSON(true);
                $jenis      = $json['jenis'] ?? $jenis;
                $keterangan = $json['keterangan'] ?? $keterangan;
                $latitude   = $json['latitude'] ?? $latitude;
                $longitude  = $json['longitude'] ?? $longitude;
                $userId     = $json['user_id'] ?? $userId;
            }

            if (empty($jenis) || empty($keterangan)) {
                return $this->response->setJSON(["status" => "error", "message" => "Jenis aduan dan keterangan wajib diisi"]);
            }

            $namaFoto = null;
            $fileFoto = $this->request->getFile('foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $namaFoto = $fileFoto->getRandomName();

                $tujuanFolder = WRITEPATH . 'uploads/laporan';
                if (!is_dir($tujuanFolder)) {
                    mkdir($tujuanFolder, 0775, true);
                }
                $fileFoto->move($tujuanFolder, $namaFoto);
            }

            $dtx = $this->pelangganmodel->getPelangganByLogin($userId);
            $nama = "";
            $telp = "";
            if(is_array($dtx) && count($dtx)>0){
                foreach($dtx as $f){
                    $nama = $f->nama;
                    $telp = $f->no_hp;
                }
            }

            $idBaru = $this->generateNextIdPengaduan($db);   // <-- BARU

            $dataSimpan = [
                'id'           => $idBaru,                    // <-- BERUBAH
                'jenis'        => $jenis,
                'keterangan'   => $keterangan,
                'latitude'     => !empty($latitude) ? $latitude : null,
                'longitude'    => !empty($longitude) ? $longitude : null,
                'foto'         => $namaFoto,
                'status'       => 'Menunggu',
                'tanggal'      => date('Y-m-d H:i:s'),
                'user_id'      => !empty($userId) ? $userId : null,
                'nama'         => $nama,
                'no_telp'      => $telp,
                'id_perangkat' => $id_perangkat
            ];

            $db->table('tabel_pengaduan')->insert($dataSimpan);

            return $this->response->setJSON([
                "status"  => "success",
                "id"      => $idBaru,                         // <-- BARU
                "message" => "Pengaduan berhasil disimpan ke database"
            ]);

        } catch (\Throwable $e) {
            return $this->response->setJSON(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
        }
    }

    public function storePengaduanUmum(){
        try {
            $db = \Config\Database::connect();

            $jenis        = $this->request->getPost('jenis');
            $keterangan   = $this->request->getPost('keterangan');
            $latitude     = $this->request->getPost('latitude');
            $longitude    = $this->request->getPost('longitude');
            $nama         = $this->request->getPost('nama');
            $no_telp      = $this->request->getPost('no_telp');
            $id_perangkat = $this->request->getPost('id_perangkat');

            if (empty($jenis) || empty($keterangan)) {
                $json       = $this->request->getJSON(true);
                $jenis      = $json['jenis'] ?? $jenis;
                $keterangan = $json['keterangan'] ?? $keterangan;
                $latitude   = $json['latitude'] ?? $latitude;
                $longitude  = $json['longitude'] ?? $longitude;
                $nama       = $json['nama'] ?? $nama;
                $no_telp    = $json['no_telp'] ?? $no_telp;
            }

            if (empty($jenis) || empty($keterangan)) {
                return $this->response->setJSON(["status" => "error", "message" => "Jenis aduan dan keterangan wajib diisi"]);
            }

            $namaFoto = null;
            $fileFoto = $this->request->getFile('foto');
            if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
                $namaFoto = $fileFoto->getRandomName();

                $tujuanFolder = WRITEPATH . 'uploads/laporan';
                if (!is_dir($tujuanFolder)) {
                    mkdir($tujuanFolder, 0775, true);
                }
                $fileFoto->move($tujuanFolder, $namaFoto);
            }

            $idBaru = $this->generateNextIdPengaduan($db);   // <-- BARU

            $dataSimpan = [
                'id'           => $idBaru,                    // <-- BERUBAH
                'jenis'        => $jenis,
                'keterangan'   => $keterangan,
                'latitude'     => !empty($latitude) ? $latitude : null,
                'longitude'    => !empty($longitude) ? $longitude : null,
                'foto'         => $namaFoto,
                'status'       => 'Menunggu',
                'tanggal'      => date('Y-m-d H:i:s'),
                'user_id'      => null,
                'nama'         => $nama,
                'no_telp'      => $no_telp,
                'id_perangkat' => $id_perangkat
            ];

            $db->table('tabel_pengaduan')->insert($dataSimpan);

            return $this->response->setJSON([
                "status"  => "success",
                "id"      => $idBaru,                         // <-- BARU
                "message" => "Pengaduan berhasil disimpan ke database"
            ]);

        } catch (\Throwable $e) {
            return $this->response->setJSON(["status" => "error", "message" => "DB Error: " . $e->getMessage()]);
        }
    }
  	
  	// 4. Membatalkan pengaduan (hanya boleh jika status masih 'Menunggu')
    public function batalPengaduan()
    {
        $json = $this->request->getJSON(true) ?: [];

        // Ambil nilai hanya jika berupa teks/angka; array/objek dianggap kosong
        $ambil = function ($v) {
            return is_scalar($v) ? trim((string)$v) : '';
        };

        $id           = preg_replace('/\D/', '', $ambil($json['id'] ?? ''));
        $userId       = $ambil($json['user_id'] ?? '');
        $id_perangkat = $ambil($json['id_perangkat'] ?? '');

        if ($id === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID pengaduan tidak valid']);
        }

        $db  = \Config\Database::connect();
        $row = $db->table('tabel_pengaduan')->where('id', $id)->get()->getRow();
        if (!$row) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pengaduan tidak ditemukan']);
        }

        // Pastikan pengaduan ini milik yang meminta pembatalan
        if (!empty($row->user_id)) {
            $milik = ($userId !== '' && (string)$row->user_id === $userId);
        } else {
            $milik = ($id_perangkat !== '' && (string)$row->id_perangkat === $id_perangkat);
        }
        if (!$milik) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Anda tidak berhak membatalkan pengaduan ini']);
        }

        // Update atomik: hanya berhasil kalau status MASIH 'Menunggu'
        $db->table('tabel_pengaduan')
           ->where('id', $id)
           ->where('status', 'Menunggu')
           ->update(['status' => 'Dibatalkan']);

        if ($db->affectedRows() === 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pengaduan sudah diproses dan tidak bisa dibatalkan lagi'
            ]);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Pengaduan berhasil dibatalkan']);
    }
  
  	private function generateNextIdPengaduan($db): string
    {
        $row = $db->query("
            SELECT COALESCE(MAX(CAST(id AS UNSIGNED)), 0) AS max_id
            FROM `tabel_pengaduan`
            WHERE id REGEXP '^[0-9]+$'
        ")->getRow();

        $next = ((int) ($row->max_id ?? 0)) + 1;
        return (string) $next;
    }

    // ================== PEMBAYARAN: Midtrans Payment Link, cek status manual ==================

    private function midtransKey()  { return 'SB-Mid-server-CRf5W2ysiE~fxdZXYORTo2lD'; }
    private function midtransBase() { return 'https://api.sandbox.midtrans.com'; }

    // Hanya angka (id tagihan), buang yang lain
    private function bersihkanIds($ids)
    {
        $out = [];
        foreach ((array)$ids as $v) {
            $v = preg_replace('/\D/', '', (string)$v);
            if ($v !== '') $out[] = $v;
        }
        return array_values(array_unique($out));
    }

    // Panggil API Midtrans. Hasil: [kode_http, data_array]
    private function midtransCall($method, $path, $body = null)
    {
        $header = [
            'Accept: application/json',
            'Authorization: Basic ' . base64_encode($this->midtransKey() . ':'),
        ];
        $opt = [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
        ];
        if ($body !== null) {
            $header[] = 'Content-Type: application/json';
            $opt[CURLOPT_POSTFIELDS] = json_encode($body);
        }
        $opt[CURLOPT_HTTPHEADER] = $header;

        $ch = curl_init($this->midtransBase() . $path);
        curl_setopt_array($ch, $opt);
        $res  = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err  = curl_error($ch);
        curl_close($ch);

        if ($res === false) {
            throw new \Exception('Koneksi ke Midtrans gagal: ' . $err);
        }
        return [$code, json_decode($res, true) ?: [], $res];
    }

    // Ambil Transaction ID Midtrans (mis. c5415882-d871-...) dari order_id milik
    // transaksi/purchase (mis. PAMSIMAS-1794971033-5810-1794971037142).
    // Transaction ID baru ada setelah pelanggan memilih metode bayar.
    private function ambilTransactionId($purchaseOrderId)
    {
        if (empty($purchaseOrderId)) return null;
        try {
            list($code, $d) = $this->midtransCall('GET', '/v2/' . rawurlencode($purchaseOrderId) . '/status');
            if ($code >= 200 && $code < 300 && !empty($d['transaction_id'])) {
                return (string)$d['transaction_id'];
            }
        } catch (\Throwable $e) {
            log_message('error', 'Ambil transaction_id gagal: ' . $e->getMessage());
        }
        return null;
    }

    // Tanya Midtrans untuk satu baris pamsimas_pembayaran lalu perbarui database.
    // Hasil: 'lunas' | 'pending' | 'gagal'
    private function sinkronPembayaran($row)
    {
        $db      = db_connect();
        $orderId = $row->bill_no;   // order_id milik payment link

        list($code, $data) = $this->midtransCall('GET', '/v1/payment-links/' . rawurlencode($orderId));
        if ($code < 200 || $code >= 300) {
            return 'pending';
        }

        $statusSukses = ['SETTLEMENT', 'CAPTURE', 'PAID', 'SUCCESS'];
		$statusGagal  = ['EXPIRE', 'EXPIRED', 'DENY', 'CANCEL', 'CANCELLED', 'FAILURE', 'FAILED'];

        $adaSukses  = false;
        $adaPending = false;
        $metode     = null;
        $poSukses   = null;   // order_id transaksi (purchase) yang sukses
        $poPending  = null;   // order_id transaksi (purchase) yang sedang berjalan
        foreach (($data['purchases'] ?? []) as $p) {
            $st = strtoupper((string)($p['payment_status'] ?? ''));

            // SEMENTARA untuk uji coba: lihat nilai asli di writable/logs. Hapus setelah yakin.
            log_message('error', 'MIDTRANS ' . $orderId . ' purchase=' . ($p['order_id'] ?? '-') . ' status=' . $st);

            if (in_array($st, $statusSukses, true)) {
                $adaSukses = true;
                $metode    = $p['payment_method'] ?? $metode;
                $poSukses  = $p['order_id'] ?? $poSukses;
            } elseif (!in_array($st, $statusGagal, true)) {
                $adaPending = true;
                $poPending  = $p['order_id'] ?? $poPending;
            }
        }

        if ($adaSukses) {
            $sekarang = date('Y-m-d H:i:s');
            $upd = [
                'status'     => 'Settlement',
                'kanal'      => $metode ? substr((string)$metode, 0, 50) : null,
                'tgl_bayar'  => $sekarang,
                'tgl_update' => $sekarang,
            ];
            // Simpan Transaction ID Midtrans di kolom order_id
            $trxId = $this->ambilTransactionId($poSukses);
            if ($trxId) $upd['order_id'] = $trxId;

            $db->table('pamsimas_pembayaran')->where('bill_no', $row->bill_no)->update($upd);
            $db->table('pamsimas_tagihan')->whereIn('id', explode(',', $row->id_tagihan))->update(['status' => 'lunas']);
            return 'lunas';
        }

        // Pelanggan sudah memilih metode bayar (masih PENDING) -> simpan Transaction ID lebih awal
        if ($adaPending && $row->order_id === $row->bill_no) {
            $trxId = $this->ambilTransactionId($poPending);
            if ($trxId) {
                $db->table('pamsimas_pembayaran')->where('bill_no', $row->bill_no)
                   ->update(['order_id' => $trxId, 'tgl_update' => date('Y-m-d H:i:s')]);
            }
        }

        // Link berlaku 1 hari. Lewat batas dan tidak ada transaksi berjalan -> gagal
        $batas = !empty($row->tgl_expired) ? strtotime($row->tgl_expired) : strtotime($row->tgl_buat) + 86400;
        if ($batas < time() && !$adaPending) {
            $db->table('pamsimas_pembayaran')->where('bill_no', $row->bill_no)->update(['status' => 'FAILED', 'tgl_update' => date('Y-m-d H:i:s')]);
            return 'gagal';
        }
        return 'pending';
    }

    // Baris PENDING (3 hari terakhir) yang memuat salah satu id tagihan
    private function pendingByTagihan(array $ids, $limit = 5)
    {
        $rows = db_connect()->table('pamsimas_pembayaran')
            ->where('status', 'pending')
            ->where('tgl_buat >=', date('Y-m-d H:i:s', strtotime('-3 days')))
            ->orderBy('tgl_buat', 'DESC')->limit(50)
            ->get()->getResult();

        $out = [];
        foreach ($rows as $r) {
            if (array_intersect($ids, explode(',', $r->id_tagihan))) {
                $out[] = $r;
                if (count($out) >= $limit) break;
            }
        }
        return $out;
    }

    private function sinkronPendingByTagihan(array $ids)
    {
        foreach ($this->pendingByTagihan($ids) as $r) {
            $this->sinkronPembayaran($r);
        }
    }
  

    // ----- Daftar tagihan -----
    public function getTagihan()
    {
        try {
            service('response')->setHeader('Content-Type', 'application/json');

            $id_pelanggan = $this->request->getGet('id_pelanggan');
            if (empty($id_pelanggan)) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'ID Pelanggan kosong']);
            }
          

            $result = $this->pelangganmodel->getTagihanPelanggan($id_pelanggan);

            // 1) Cek ke Midtrans pembayaran yang masih PENDING untuk tagihan belum lunas
            $belumIds = [];
            foreach ($result as $t) {
                if (($t['status'] ?? '') === 'belum') {
                    $belumIds[] = (string)$t['id'];
                }
            }
            if ($belumIds) {
                try {
                    $this->sinkronPendingByTagihan($belumIds);
                    $result = $this->pelangganmodel->getTagihanPelanggan($id_pelanggan);
                } catch (\Throwable $e) {
                    log_message('error', 'Sinkron Midtrans gagal: ' . $e->getMessage());
                }
            }

            // 2) Tagihan yang masih 'belum' dan punya transaksi PENDING tampil sebagai 'menunggu'
            $aktifBelumIds = [];
            foreach ($result as $t) {
                if (($t['status'] ?? '') === 'belum') {
                    $aktifBelumIds[] = (string)$t['id'];
                }
            }

            $peta = [];
            if ($aktifBelumIds) {
                foreach ($this->pendingByTagihan($aktifBelumIds, 20) as $p) {
                    foreach (explode(',', (string)$p->id_tagihan) as $tid) {
                        $tid = trim($tid);
                        if ($tid !== '' && !isset($peta[$tid])) {
                            $peta[$tid] = $p;
                        }
                    }
                }
            }

            foreach ($result as &$t) {
                $tid = (string)$t['id'];
                if (($t['status'] ?? '') === 'belum' && isset($peta[$tid])) {
                    $p = $peta[$tid];
                    $t['status']       = 'menunggu';
                    $t['order_id']     = $p->bill_no;
                    $t['redirect_url'] = $p->redirect_url ?? '';
                    $t['batas']        = date('d/m/Y H:i', !empty($p->tgl_expired) ? strtotime($p->tgl_expired) : strtotime($p->tgl_buat) + 86400);
                }
            }
            unset($t);

            return $this->response->setJSON($result);
        } catch (\Throwable $e) {
            return $this->response->setJSON(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
    // ----- Buat payment link -----
    public function buatPembayaran() {
        service('response')->setHeader('Content-Type', 'application/json');

        try {
            $json         = $this->request->getJSON(true);
            $id_pelanggan = $json['id_pelanggan'] ?? null;
            $tagihan_ids  = $this->bersihkanIds($json['ids'] ?? $json['tagihan_ids'] ?? []);

            if (empty($tagihan_ids)) {
                return $this->response->setJSON(['message' => 'Data tagihan tidak boleh kosong'])->setStatusCode(400);
            }

            // Tagihan yang masih diproses tidak boleh dibayar dua kali
            $this->sinkronPendingByTagihan($tagihan_ids);       // siapa tahu sudah dibayar
            if ($this->pendingByTagihan($tagihan_ids, 1)) {
                return $this->response->setJSON([
                    'message' => 'Sebagian tagihan ini sedang diproses. Buka tab "Diproses" untuk melanjutkan atau membatalkan.'
                ])->setStatusCode(409);
            }

            if (strlen(implode(',', $tagihan_ids)) > 255) {
                return $this->response->setJSON(['message' => 'Terlalu banyak tagihan dalam satu pembayaran. Pilih lebih sedikit.'])->setStatusCode(400);
            }

            $totalNominal = (int) $this->pelangganmodel->hitungTotalTagihan($tagihan_ids);
            if ($totalNominal <= 0) {
                return $this->response->setJSON(['message' => 'Total nominal tagihan tidak valid'])->setStatusCode(400);
            }

            $nama = 'Pelanggan';
            $telp = '';
            if ($id_pelanggan) {
                $dtx = $this->pelangganmodel->getPelangganByLogin($id_pelanggan);
                if (is_array($dtx) && count($dtx) > 0) {
                    $nama = $dtx[0]->nama ?? $nama;
                    $telp = $dtx[0]->no_hp ?? '';
                }
            }

            $orderId = 'PAMSIMAS-' . time() . '-' . rand(1000, 9999);

            $payload = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => $totalNominal,
                ],
                'usage_limit' => 1,
                'expiry' => ['duration' => 1, 'unit' => 'days'],
                'item_details' => [[
                    'id'       => 'TAGIHAN-' . $orderId,
                    'name'     => 'Tagihan PAMSIMAS',
                    'price'    => $totalNominal,
                    'quantity' => 1,
                ]],
                'customer_details' => [
                    'first_name' => $nama,
                    'phone'      => $telp,
                    'email'      => 'pelanggan@pamsimas.com',
                ],
            ];

            list($httpCode, $result, $raw) = $this->midtransCall('POST', '/v1/payment-links', $payload);

            if ($httpCode < 200 || $httpCode >= 300 || empty($result['payment_url'])) {
                $msg = $result['error_messages'][0] ?? $result['status_message'] ?? $result['error'] ?? $raw;
                throw new \Exception($msg . ' (HTTP ' . $httpCode . ')');
            }

            $this->pelangganmodel->simpanPembayaran([
                'bill_no'      => $orderId,                 // kunci pencarian (order_id payment link)
                'id_tagihan'   => implode(',', $tagihan_ids),
                'id_pelanggan' => $id_pelanggan ?? '0',
                // Nilai sementara. Transaction ID Midtrans baru ada setelah pelanggan memilih
                // metode bayar, lalu akan menimpa kolom ini di sinkronPembayaran().
                'order_id'     => $orderId,
                'redirect_url' => $result['payment_url'],
                'tgl_expired'  => date('Y-m-d H:i:s', time() + 86400),
                'nominal'      => $totalNominal,
                'status'       => 'pending',
                'tgl_buat'     => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'payment_url' => $result['payment_url'],
                'order_id'    => $orderId,
                'total'       => $totalNominal,
            ]);

        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'message' => 'Gagal Midtrans: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    // ----- Cek status lewat order_id (dipakai halaman bayar di aplikasi) -----
    public function cekPembayaran() {
        service('response')->setHeader('Content-Type', 'application/json');

        $json    = $this->request->getJSON(true);
        $orderId = trim((string)($json['order_id'] ?? ''));

        if (!preg_match('/^PAMSIMAS-\d+-\d+$/', $orderId)) {
            return $this->response->setJSON(['status' => 'tidak_ada', 'lunas' => false])->setStatusCode(400);
        }

        $db  = db_connect();
        $row = $db->table('pamsimas_pembayaran')->where('bill_no', $orderId)->get()->getRow();
        if (!$row) {
            return $this->response->setJSON(['status' => 'tidak_ada', 'lunas' => false])->setStatusCode(404);
        }

        if ($row->status === 'PENDING') {
            try {
                $this->sinkronPembayaran($row);
                $row = $db->table('pamsimas_pembayaran')->where('bill_no', $orderId)->get()->getRow();
            } catch (\Throwable $e) {
                log_message('error', 'Cek order gagal: ' . $e->getMessage());
            }
        }

        $peta   = ['Settlement' => 'Settlement', 'Pending' => 'Pending', 'Failed' => 'Failed', 'Dibatalkan' => 'Cancel'];
        $status = $peta[$row->status] ?? 'pending';

        return $this->response->setJSON([
            'status'   => $status,
            'lunas'    => $status === 'lunas',
            'order_id' => $orderId,
            'ids'      => explode(',', $row->id_tagihan),
        ]);
    }

    // ----- Cek status lewat id tagihan (dipakai tombol di halaman Tagihan) -----
    public function statusPembayaran() {
        $json = $this->request->getJSON(true);
        $ids  = $this->bersihkanIds($json['tagihan_ids'] ?? $json['ids'] ?? []);

        if (empty($ids)) {
            return $this->response->setJSON(['lunas' => false]);
        }

        try {
            $this->sinkronPendingByTagihan($ids);
        } catch (\Throwable $e) {
            log_message('error', 'Cek status Midtrans gagal: ' . $e->getMessage());
        }

        return $this->response->setJSON(['lunas' => $this->pelangganmodel->cekStatusLunas($ids)]);
    }

    // ----- Batalkan pembayaran yang sedang berjalan -----
    public function batalPembayaran() {
        $json = $this->request->getJSON(true);
        $ids  = $this->bersihkanIds($json['tagihan_ids'] ?? []);

        if (empty($ids)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID Tagihan kosong']);
        }

        $db = db_connect();
        foreach ($this->pendingByTagihan($ids, 10) as $r) {
            try {
                // Pastikan belum dibayar dulu
                if ($this->sinkronPembayaran($r) === 'lunas') {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Pembayaran ini sudah lunas dan tidak bisa dibatalkan']);
                }
                // Coba nonaktifkan link di Midtrans (jika gagal, link tetap kedaluwarsa sendiri)
                $this->midtransCall('DELETE', '/v1/payment-links/' . rawurlencode($r->bill_no));
            } catch (\Throwable $e) {
                log_message('error', 'Batal link gagal: ' . $e->getMessage());
            }
            $db->table('pamsimas_pembayaran')->where('bill_no', $r->bill_no)->update(['status' => 'DIBATALKAN', 'tgl_update' => date('Y-m-d H:i:s')]);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Pembayaran dibatalkan']);
    }

    // updateStatusLunas() dan notification() dihapus: status kini diambil langsung dari Midtrans.

    // ================== BERITA (hanya baca, untuk aplikasi pelanggan) ==================
    public function berita()
    {
        $rows = $this->pelangganmodel->getBeritaPublik(30);
        foreach ($rows as &$r) {
            $r['foto_url'] = !empty($r['foto']) ? base_url('uploads/berita/' . $r['foto']) : '';
            unset($r['foto']);
        }
        return $this->response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setHeader('Cache-Control', 'no-cache')
            ->setJSON($rows);
    }

    public function beritaDetail($id = 0)
    {
        $row = $this->pelangganmodel->getBeritaPublikById($id);
        if (!$row) {
            return $this->response->setStatusCode(404)
                ->setHeader('Access-Control-Allow-Origin', '*')
                ->setJSON(['message' => 'Berita tidak ditemukan']);
        }
        $this->pelangganmodel->tambahDibaca($id);
        $row['dibaca']   = (int)$row['dibaca'] + 1;
        $row['foto_url'] = !empty($row['foto']) ? base_url('uploads/berita/' . $row['foto']) : '';
        unset($row['foto']);
        return $this->response
            ->setHeader('Access-Control-Allow-Origin', '*')
            ->setJSON($row);
    }
  //untuk mengakses tanpa login
    public function polling(){
        return view('halo');
    }
  
  	public function cek_polling(){
      	$dt = $this->pelangganmodel->cek_polling();
      	if(is_array($dt) && count($dt) > 0){
          	foreach($dt as $k){
              	$orderid = $k->order_id;
              	$header = ['Accept: application/json', 'Authorization: Basic ' . base64_encode($this->midtransKey() . ':')];
        		$opt = [
                    CURLOPT_CUSTOMREQUEST  => "GET",
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 30,
                    CURLOPT_CONNECTTIMEOUT => 10,
                    CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4,
                ];
                $opt[CURLOPT_HTTPHEADER] = $header;
                $ch = curl_init("https://api.sandbox.midtrans.com/v2/$orderid/status");
                curl_setopt_array($ch, $opt);
                $res  = curl_exec($ch);
                $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $err  = curl_error($ch);
                curl_close($ch);
                $respon = json_decode($res, true);
              	$this->pelangganmodel->update_status($orderid, $respon["transaction_status"], $respon["payment_type"], $respon["settlement_time"]);
            }
        }
      	$data = ["kode"=>"01", "tgljam"=>date("d-m-Y H:i:s")];
      	return base64_encode(json_encode($data));
    }
  
  	
  
}
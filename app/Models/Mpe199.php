<?php
namespace App\Models;

use CodeIgniter\Model;

class Mpe199 extends Model
{
    protected $table = 'tabel_berita';

    // ===== Admin =====
    public function getAdmin()
    {
        return db_connect()->table($this->table)
            ->orderBy('penting', 'DESC')
            ->orderBy('tgl_buat', 'DESC')
            ->get()->getResult();
    }

    public function getById($id)
    {
        return db_connect()->table($this->table)->where('id', (int)$id)->get()->getRow();
    }

    public function simpan($id, array $data)
    {
        $db  = db_connect();
        $now = date('Y-m-d H:i:s');

        if (empty($id)) {
            $data['tgl_buat']   = $now;
            $data['tgl_terbit'] = ($data['status'] === 'Terbit') ? $now : null;
            return $db->table($this->table)->insert($data);
        }

        $lama = $this->getById($id);
        if ($lama && $data['status'] === 'Terbit' && empty($lama->tgl_terbit)) {
            $data['tgl_terbit'] = $now;
        }
        $data['tgl_update'] = $now;
        return $db->table($this->table)->where('id', (int)$id)->update($data);
    }

    public function ubahStatus($id, $status)
    {
        $set  = ['status' => $status, 'tgl_update' => date('Y-m-d H:i:s')];
        $lama = $this->getById($id);
        if ($status === 'Terbit' && $lama && empty($lama->tgl_terbit)) {
            $set['tgl_terbit'] = date('Y-m-d H:i:s');
        }
        return db_connect()->table($this->table)->where('id', (int)$id)->update($set);
    }

    public function hapus($id)
    {
        return db_connect()->table($this->table)->where('id', (int)$id)->delete();
    }

    // ===== Publik (aplikasi pelanggan) =====
    public function getPublik($limit = 30)
    {
        return db_connect()->table($this->table)
            ->select('id, judul, kategori, ringkasan, foto, penting, dibaca, tgl_terbit')
            ->where('status', 'Terbit')
            ->orderBy('penting', 'DESC')
            ->orderBy('tgl_terbit', 'DESC')
            ->limit((int)$limit)
            ->get()->getResultArray();
    }

    public function getPublikById($id)
    {
        return db_connect()->table($this->table)
            ->where('id', (int)$id)
            ->where('status', 'Terbit')
            ->get()->getRowArray();
    }

    public function tambahDibaca($id)
    {
        return db_connect()->table($this->table)
            ->set('dibaca', 'dibaca + 1', false)
            ->where('id', (int)$id)
            ->update();
    }
}
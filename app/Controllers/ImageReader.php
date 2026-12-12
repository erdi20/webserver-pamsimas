<?php
namespace App\Controllers;

use CodeIgniter\Controller;

class ImageReader extends Controller
{
    public function penanganan($filename)
    {
        // Lokasi asli file di folder writable
        $path = WRITEPATH . 'uploads/penanganan/' . $filename;
        
        // Cek apakah file ada
        if (file_exists($path)) {
            $mime = mime_content_type($path);
            header('Content-Type: ' . $mime);
            header('Content-Length: ' . filesize($path));
            readfile($path);
            exit;
        } else {
            // Jika file tidak ditemukan, kembalikan error 404
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
  
  public function laporan($filename)
    {
        // Membaca dari folder writable/uploads/laporan/
        $path = WRITEPATH . 'uploads/laporan/' . $filename;
        
        if (file_exists($path)) {
            $mime = mime_content_type($path);
            header('Content-Type: ' . $mime);
            header('Content-Length: ' . filesize($path));
            readfile($path);
            exit;
        } else {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
    }
}
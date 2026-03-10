<?php
/**
 * File Uploader Utility
 * 
 * @package PandeCanang\Utils
 */

namespace PandeCanang\Utils;

class FileUploader {
    
    private $targetDir;
    private $maxSize = 5000000; // 5MB
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    
    public function __construct() {
        // Tentukan path absolute ke folder uploads
        $this->targetDir = $_SERVER['DOCUMENT_ROOT'] . '/PandeCanang/uploads/';
        
        // Buat folder jika belum ada
        if (!file_exists($this->targetDir)) {
            mkdir($this->targetDir, 0777, true);
        }
    }
    
    public function upload($file) {
        // Validasi file
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Tidak ada file yang diupload atau terjadi error'];
        }
        
        // Generate nama file unik
        $extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $fileName = time() . '_' . uniqid() . '.' . $extension;
        $targetFile = $this->targetDir . $fileName;
        
        // Validasi gambar
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            return ['success' => false, 'message' => 'File bukan gambar'];
        }
        
        // Validasi ukuran
        if ($file["size"] > $this->maxSize) {
            return ['success' => false, 'message' => 'Ukuran file terlalu besar (maks 5MB)'];
        }
        
        // Validasi format
        if (!in_array($extension, $this->allowedTypes)) {
            return ['success' => false, 'message' => 'Format file harus JPG, JPEG, PNG, atau GIF'];
        }
        
        // Upload file
        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return [
                'success' => true, 
                'filename' => $fileName,
                'filepath' => 'uploads/' . $fileName
            ];
        } else {
            return ['success' => false, 'message' => 'Gagal upload file'];
        }
    }
    
    public function delete($filename) {
        if (empty($filename)) {
            return false;
        }
        
        $file = $this->targetDir . $filename;
        if (file_exists($file)) {
            return unlink($file);
        }
        return true;
    }
}
?>
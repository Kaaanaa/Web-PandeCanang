<?php
/**
 * CRUD Interface
 * 
 * @package PandeCanang\Interfaces
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Interfaces;

/**
 * Interface untuk operasi CRUD dasar
 */
interface CrudInterface {
    
    /**
     * Mendapatkan semua data
     * 
     * @return mixed Hasil query
     */
    public function getAll();
    
    /**
     * Mendapatkan data berdasarkan ID
     * 
     * @param int $id ID record
     * @return mixed Data record
     */
    public function getById($id);
    
    /**
     * Menyimpan data baru
     * 
     * @return bool True jika berhasil
     */
    public function create();
    
    /**
     * Mengupdate data
     * 
     * @return bool True jika berhasil
     */
    public function update();
    
    /**
     * Menghapus data
     * 
     * @param int $id ID record
     * @return bool True jika berhasil
     */
    public function delete($id);
}
?>
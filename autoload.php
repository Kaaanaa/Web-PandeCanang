<?php
/**
 * Autoloader untuk PandeCanang
 * 
 * @package PandeCanang
 */

spl_autoload_register(function ($class) {
    // Base directory
    $base_dir = __DIR__ . '/';
    
    // Hapus namespace prefix
    $prefix = 'PandeCanang\\';
    if (strpos($class, $prefix) === 0) {
        $class = substr($class, strlen($prefix));
    }
    
    // Ganti backslash dengan directory separator
    $file = $base_dir . str_replace('\\', '/', $class) . '.php';
    
    // Debug mode - uncomment untuk melihat pencarian file
    // echo "Mencari class: $class -> $file<br>";
    
    if (file_exists($file)) {
        require_once $file;
        return true;
    }
    
    // Coba dengan huruf kecil semua
    $file_lower = $base_dir . str_replace('\\', '/', strtolower($class)) . '.php';
    if (file_exists($file_lower)) {
        require_once $file_lower;
        return true;
    }
    
    // Coba di folder models/ (untuk class model)
    if (strpos($class, 'Models\\') !== false) {
        $model_name = str_replace('Models\\', '', $class);
        $model_file = $base_dir . 'models/' . $model_name . '.php';
        if (file_exists($model_file)) {
            require_once $model_file;
            return true;
        }
    }
    
    // Coba di folder controllers/ (untuk class controller)
    if (strpos($class, 'Controllers\\') !== false) {
        $controller_name = str_replace('Controllers\\', '', $class);
        $controller_file = $base_dir . 'controllers/' . $controller_name . '.php';
        if (file_exists($controller_file)) {
            require_once $controller_file;
            return true;
        }
    }
    
    return false;
});

// Debug: tampilkan semua file yang sudah di-load
// echo "<pre>Loaded files: " . print_r(get_included_files(), true) . "</pre>";
?>
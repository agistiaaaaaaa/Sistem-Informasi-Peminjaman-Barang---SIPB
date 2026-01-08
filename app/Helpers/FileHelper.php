<?php
namespace App\Helpers;

class FileHelper
{
    /**
     * Get absolute path untuk file upload
     */
    public static function getUploadPath(string $subfolder = 'profil'): string
    {
        $publicPath = realpath(__DIR__ . '/../../public');
        if ($publicPath) {
            return $publicPath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $subfolder . DIRECTORY_SEPARATOR;
        }
        // Fallback
        return __DIR__ . '/../../public/uploads/' . $subfolder . '/';
    }
    
    /**
     * Get URL path untuk menampilkan file
     */
    public static function getFileUrl(string $filename, string $subfolder = 'profil'): string
    {
        if (empty($filename)) {
            return '';
        }
        // Pastikan path selalu dimulai dengan /
        $path = '/uploads/' . $subfolder . '/' . $filename;
        // Remove double slashes
        $path = preg_replace('#/+#', '/', $path);
        return $path;
    }
    
    /**
     * Cek apakah file ada
     */
    public static function fileExists(string $filename, string $subfolder = 'profil'): bool
    {
        if (empty($filename)) {
            return false;
        }
        
        $uploadPath = self::getUploadPath($subfolder);
        $filePath = $uploadPath . $filename;
        
        return file_exists($filePath) && is_readable($filePath);
    }
    
    /**
     * Get full path file
     */
    public static function getFilePath(string $filename, string $subfolder = 'profil'): ?string
    {
        if (empty($filename)) {
            return null;
        }
        
        $uploadPath = self::getUploadPath($subfolder);
        $filePath = $uploadPath . $filename;
        
        if (file_exists($filePath) && is_readable($filePath)) {
            return $filePath;
        }
        
        return null;
    }
}


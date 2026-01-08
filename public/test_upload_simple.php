<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

use App\Core\Session;

Session::start();

echo "<h2>Test Upload Simple</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    echo "POST Data:\n";
    print_r($_POST);
    echo "\nFILES Data:\n";
    print_r($_FILES);
    echo "\n";
    
    if (isset($_FILES['foto_profil'])) {
        $file = $_FILES['foto_profil'];
        echo "File Info:\n";
        echo "  Name: " . $file['name'] . "\n";
        echo "  Type: " . $file['type'] . "\n";
        echo "  Size: " . $file['size'] . " bytes\n";
        echo "  Error: " . $file['error'] . "\n";
        echo "  Temp: " . $file['tmp_name'] . "\n";
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads/profil/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = 'TEST_' . time() . '_' . basename($file['name']);
            $destination = $uploadDir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $destination)) {
                echo "\n✅ Upload BERHASIL!\n";
                echo "File tersimpan di: " . $destination . "\n";
                echo "File size: " . filesize($destination) . " bytes\n";
                echo "File readable: " . (is_readable($destination) ? 'Yes' : 'No') . "\n";
                echo "\n<img src='/uploads/profil/" . htmlspecialchars($filename) . "' style='max-width: 300px; border: 1px solid #ccc;'>\n";
            } else {
                echo "\n❌ Upload GAGAL!\n";
                $error = error_get_last();
                echo "Error: " . ($error ? $error['message'] : 'Unknown') . "\n";
            }
        } else {
            echo "\n❌ Upload Error Code: " . $file['error'] . "\n";
        }
    } else {
        echo "❌ File 'foto_profil' tidak ditemukan di \$_FILES\n";
    }
    echo "</pre>";
    echo "<a href='test_upload_simple.php'>Kembali</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Upload Simple</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 500px; }
        input[type="file"] { margin: 10px 0; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Upload Foto Profil</h1>
    <form method="post" enctype="multipart/form-data">
        <div>
            <label>Foto Profil:</label><br>
            <input type="file" name="foto_profil" accept="image/*" required>
        </div>
        <button type="submit">Upload</button>
    </form>
</body>
</html>


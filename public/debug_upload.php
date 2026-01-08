<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

use App\Core\Session;

Session::start();

echo "<h2>Debug Upload Foto Profil</h2>";
echo "<pre>";

echo "=== REQUEST METHOD ===\n";
echo "Method: " . $_SERVER['REQUEST_METHOD'] . "\n\n";

echo "=== POST DATA ===\n";
print_r($_POST);
echo "\n";

echo "=== FILES DATA ===\n";
if (isset($_FILES['foto_profil'])) {
    print_r($_FILES['foto_profil']);
    echo "\n";
    echo "Error Code: " . $_FILES['foto_profil']['error'] . "\n";
    echo "Is Uploaded File: " . (is_uploaded_file($_FILES['foto_profil']['tmp_name']) ? 'Yes' : 'No') . "\n";
} else {
    echo "❌ File 'foto_profil' TIDAK ADA di \$_FILES\n";
}
echo "\n";

echo "=== SESSION USER ===\n";
if (isset($_SESSION['user'])) {
    echo "User ID: " . ($_SESSION['user']['id'] ?? 'N/A') . "\n";
    echo "Foto Profil: " . ($_SESSION['user']['foto_profil'] ?? 'N/A') . "\n";
} else {
    echo "❌ User tidak login\n";
}
echo "\n";

echo "=== UPLOAD DIRECTORY ===\n";
$uploadDir = __DIR__ . '/uploads/profil/';
echo "Path: " . $uploadDir . "\n";
echo "Exists: " . (is_dir($uploadDir) ? 'Yes' : 'No') . "\n";
echo "Writable: " . (is_writable($uploadDir) ? 'Yes' : 'No') . "\n";
echo "\n";

echo "=== PHP UPLOAD SETTINGS ===\n";
echo "upload_max_filesize: " . ini_get('upload_max_filesize') . "\n";
echo "post_max_size: " . ini_get('post_max_size') . "\n";
echo "max_file_uploads: " . ini_get('max_file_uploads') . "\n";
echo "file_uploads: " . (ini_get('file_uploads') ? 'On' : 'Off') . "\n";

echo "</pre>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto_profil'])) {
    echo "<h3>Processing Upload...</h3>";
    echo "<pre>";
    
    $file = $_FILES['foto_profil'];
    
    if ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
        $uploadDir = __DIR__ . '/uploads/profil/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $filename = 'DEBUG_' . time() . '_' . basename($file['name']);
        $destination = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            echo "✅ Upload BERHASIL!\n";
            echo "File: " . $filename . "\n";
            echo "Size: " . filesize($destination) . " bytes\n";
            echo "Path: " . $destination . "\n";
            echo "\n<img src='/uploads/profil/" . htmlspecialchars($filename) . "' style='max-width: 300px; border: 1px solid #ccc;'>\n";
        } else {
            echo "❌ Upload GAGAL!\n";
            $error = error_get_last();
            echo "Error: " . ($error ? $error['message'] : 'Unknown') . "\n";
        }
    } else {
        echo "❌ Upload Error Code: " . $file['error'] . "\n";
    }
    
    echo "</pre>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Debug Upload</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 500px; margin-top: 20px; padding: 20px; border: 1px solid #ddd; }
        input[type="file"] { margin: 10px 0; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <div>
            <label>Foto Profil:</label><br>
            <input type="file" name="foto_profil" accept="image/*" required>
        </div>
        <button type="submit">Test Upload</button>
    </form>
</body>
</html>


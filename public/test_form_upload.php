<?php
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

use App\Core\Session;

Session::start();

// Simulasi user login untuk test
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = ['id' => 5, 'nama' => 'Test User', 'username' => 'test', 'role' => 'peminjam'];
}

echo "<h2>Test Form Upload (Simulasi Edit Profil)</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    echo "=== POST DATA ===\n";
    print_r($_POST);
    echo "\n";
    
    echo "=== FILES DATA ===\n";
    if (isset($_FILES['foto_profil'])) {
        print_r($_FILES['foto_profil']);
        echo "\n";
        echo "Error Code: " . $_FILES['foto_profil']['error'] . "\n";
        echo "Is Uploaded File: " . (is_uploaded_file($_FILES['foto_profil']['tmp_name']) ? 'Yes' : 'No') . "\n";
        
        if ($_FILES['foto_profil']['error'] === UPLOAD_ERR_OK && is_uploaded_file($_FILES['foto_profil']['tmp_name'])) {
            $uploadDir = __DIR__ . '/uploads/profil/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            
            $filename = 'TEST_FORM_' . time() . '_' . basename($_FILES['foto_profil']['name']);
            $destination = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $destination)) {
                echo "\n✅ Upload BERHASIL!\n";
                echo "File: " . $filename . "\n";
                echo "Size: " . filesize($destination) . " bytes\n";
                echo "Path: " . $destination . "\n";
                echo "\n<img src='/uploads/profil/" . htmlspecialchars($filename) . "' style='max-width: 300px; border: 1px solid #ccc;'>\n";
            } else {
                echo "\n❌ Upload GAGAL!\n";
                $error = error_get_last();
                echo "Error: " . ($error ? $error['message'] : 'Unknown') . "\n";
            }
        } else {
            echo "\n❌ Upload Error Code: " . $_FILES['foto_profil']['error'] . "\n";
        }
    } else {
        echo "❌ File 'foto_profil' TIDAK ADA di \$_FILES\n";
    }
    echo "</pre>";
    echo "<a href='test_form_upload.php'>Kembali</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Form Upload</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        form { max-width: 500px; margin-top: 20px; padding: 20px; border: 1px solid #ddd; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="file"] { width: 100%; padding: 8px; margin-top: 5px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Form Upload (Simulasi Edit Profil)</h1>
    <p>Form ini mensimulasikan form edit profil dengan field yang sama</p>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Lengkap:</label>
            <input type="text" name="nama" value="Test User" required>
        </div>
        
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" value="test" required>
        </div>
        
        <div class="form-group">
            <label>Foto Profil:</label>
            <input type="file" name="foto_profil" accept="image/*">
        </div>
        
        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>


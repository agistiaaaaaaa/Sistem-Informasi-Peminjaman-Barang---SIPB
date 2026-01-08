<?php
// Test upload dengan logging detail
session_start();
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/autoload.php';

use App\Core\Session;
use App\Models\User;

Session::start();

// Simulasi user login
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = ['id' => 5, 'nama' => 'Test User', 'username' => 'test', 'role' => 'peminjam'];
}

echo "<h2>Test Upload dengan Debug Detail</h2>";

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
            
            $userId = $_SESSION['user']['id'];
            $ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
            $filename = 'PROFIL_' . $userId . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            $destination = $uploadDir . $filename;
            
            echo "\n=== UPLOAD PROCESS ===\n";
            echo "User ID: " . $userId . "\n";
            echo "Filename: " . $filename . "\n";
            echo "Destination: " . $destination . "\n";
            
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $destination)) {
                echo "\n✅ Upload BERHASIL!\n";
                echo "File size: " . filesize($destination) . " bytes\n";
                echo "File readable: " . (is_readable($destination) ? 'Yes' : 'No') . "\n";
                
                // Test update database
                echo "\n=== DATABASE UPDATE TEST ===\n";
                $userModel = new User();
                $updateData = [
                    'id' => $userId,
                    'foto_profil' => $filename,
                ];
                echo "Update data: ";
                print_r($updateData);
                echo "\n";
                
                $userModel->updateUser($updateData);
                
                // Verify
                $checkUser = $userModel->find($userId);
                echo "After update - foto_profil: " . ($checkUser['foto_profil'] ?? 'NULL') . "\n";
                
                if ($checkUser && $checkUser['foto_profil'] === $filename) {
                    echo "✅ Database update BERHASIL!\n";
                } else {
                    echo "❌ Database update GAGAL!\n";
                }
                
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
    echo "<a href='test_upload_debug.php'>Kembali</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Upload Debug</title>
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
    <h1>Test Upload dengan Debug Detail</h1>
    <p>Form ini akan test upload dan update database secara langsung</p>
    
    <form method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label>Foto Profil:</label>
            <input type="file" name="foto_profil" accept="image/*" required>
        </div>
        
        <button type="submit">Test Upload & Update Database</button>
    </form>
</body>
</html>


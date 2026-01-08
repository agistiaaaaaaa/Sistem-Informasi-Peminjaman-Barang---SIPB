<?php
// Test upload file
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_file'])) {
    $file = $_FILES['test_file'];
    echo "<h2>File Upload Test</h2>";
    echo "<pre>";
    echo "File Name: " . htmlspecialchars($file['name']) . "\n";
    echo "File Size: " . $file['size'] . " bytes\n";
    echo "File Type: " . htmlspecialchars($file['type']) . "\n";
    echo "Error Code: " . $file['error'] . "\n";
    echo "Temp Name: " . htmlspecialchars($file['tmp_name']) . "\n";
    
    $uploadDir = __DIR__ . '/uploads/profil/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $filename = 'TEST_' . time() . '_' . basename($file['name']);
        $destination = $uploadDir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            echo "\n✅ Upload BERHASIL!\n";
            echo "File tersimpan di: " . htmlspecialchars($destination) . "\n";
            echo "File size setelah upload: " . filesize($destination) . " bytes\n";
            echo "File readable: " . (is_readable($destination) ? 'Yes' : 'No') . "\n";
        } else {
            echo "\n❌ Upload GAGAL!\n";
            echo "Error: " . error_get_last()['message'] . "\n";
        }
    } else {
        echo "\n❌ Upload Error: " . $file['error'] . "\n";
    }
    echo "</pre>";
    echo "<a href='test_upload.php'>Kembali</a>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Upload</title>
</head>
<body>
    <h1>Test Upload File</h1>
    <form method="post" enctype="multipart/form-data">
        <input type="file" name="test_file" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>


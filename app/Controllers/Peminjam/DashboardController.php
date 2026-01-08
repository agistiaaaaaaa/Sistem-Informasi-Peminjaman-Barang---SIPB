<?php
namespace App\Controllers\Peminjam;

use App\Core\BaseController;
use App\Core\Session;
use App\Models\Peminjaman;
use App\Models\Barang;
use App\Models\User;
use App\Helpers\FileHelper;

class DashboardController extends BaseController
{
    private string $uploadDir;
    
    public function __construct($request)
    {
        parent::__construct($request);
        // Gunakan FileHelper untuk mendapatkan path upload
        $this->uploadDir = FileHelper::getUploadPath('profil');
    }
    public function index(): void
    {
        $user = $this->request->user();
        $peminjamanModel = new Peminjaman();
        
        $list = $peminjamanModel->byUser($user['id']);
        
        // Count statistics - hanya hitung status yang sesuai
        $activeCount = 0;
        $returnedCount = 0;
        foreach ($list as $row) {
            if ($row['status'] === 'dipinjam') {
                $activeCount++;
            } elseif ($row['status'] === 'dikembalikan') {
                $returnedCount++;
            }
            // Status 'menunggu_verifikasi' tidak dihitung di kedua statistik
        }
        
        $this->view('peminjam/dashboard', [
            'list' => $list,
            'activeCount' => $activeCount,
            'returnedCount' => $returnedCount
        ]);
    }

    public function barang(): void
    {
        $barangModel = new Barang();
        $barang = $barangModel->allWithKategori();
        
        $this->view('peminjam/barang/index', ['barang' => $barang]);
    }

    public function profil(): void
    {
        $user = $this->request->user();
        $peminjamanModel = new Peminjaman();
        $list = $peminjamanModel->byUser($user['id']);
        
        // Count statistics - hanya hitung status yang sesuai
        $activeCount = 0;
        $returnedCount = 0;
        foreach ($list as $row) {
            if ($row['status'] === 'dipinjam') {
                $activeCount++;
            } elseif ($row['status'] === 'dikembalikan') {
                $returnedCount++;
            }
            // Status 'menunggu_verifikasi' tidak dihitung di kedua statistik
        }
        
        $this->view('peminjam/profil', [
            'activeCount' => $activeCount,
            'returnedCount' => $returnedCount
        ]);
    }

    public function editProfil(): void
    {
        $user = $this->request->user();
        $this->view('peminjam/profil/edit', ['user' => $user]);
    }

    public function updateProfil(): void
    {
        $user = $this->request->user();
        $userId = $user['id'];
        
        $nama = trim($this->request->input('nama'));
        $username = trim($this->request->input('username'));
        $password = trim($this->request->input('password') ?? '');
        $passwordConfirm = trim($this->request->input('password_confirm') ?? '');
        
        // Validasi
        if (empty($nama) || empty($username)) {
            Session::set('error', 'Nama dan username wajib diisi');
            header('Location: /peminjam/profil/edit');
            return;
        }
        
        // Cek username sudah digunakan oleh user lain
        $userModel = new User();
        $existingUser = $userModel->findByUsername($username);
        if ($existingUser && $existingUser['id'] != $userId) {
            Session::set('error', 'Username sudah digunakan');
            header('Location: /peminjam/profil/edit');
            return;
        }
        
        // Validasi password - hanya jika KEDUANYA diisi
        // Jika kedua field kosong, skip validasi (password tidak diubah)
        if (!empty($password) || !empty($passwordConfirm)) {
            // Jika salah satu diisi tapi yang lain kosong, error
            if (empty($password) || empty($passwordConfirm)) {
                Session::set('error', 'Jika ingin mengubah password, isi kedua field password');
                header('Location: /peminjam/profil/edit');
                return;
            }
            
            // Jika kedua field diisi, validasi panjang dan kesamaan
            if (strlen($password) < 6) {
                Session::set('error', 'Password minimal 6 karakter');
                header('Location: /peminjam/profil/edit');
                return;
            }
            
            if ($password !== $passwordConfirm) {
                Session::set('error', 'Password dan konfirmasi password tidak sama');
                header('Location: /peminjam/profil/edit');
                return;
            }
        }
        // Jika kedua field kosong, tidak perlu validasi (password tidak diubah)
        
        // Handle foto profil upload - SEDERHANAKAN LOGIKA
        $fotoProfil = null;
        
        // Cek apakah ada file yang diupload
        if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] !== UPLOAD_ERR_NO_FILE) {
            // Proses upload langsung
            $fotoProfil = $this->handleFotoUpload($userId);
            
            // Jika upload gagal atau return null, redirect dengan error
            if ($fotoProfil === null || empty($fotoProfil)) {
                // Error sudah diset di handleFotoUpload
                header('Location: /peminjam/profil/edit');
                return;
            }
        }
        
        // Update profil
        $data = [
            'id' => $userId,
            'nama' => $nama,
            'username' => $username,
        ];
        
        if (!empty($password)) {
            $data['password'] = $password;
        }
        
        // PASTIKAN foto_profil terisi jika ada - GUNAKAN isset untuk memastikan
        if (isset($fotoProfil) && $fotoProfil !== null && $fotoProfil !== '') {
            $data['foto_profil'] = $fotoProfil;
        }
        
        // Update profil ke database
        $userModel->updateUser($data);
        
        // Jika ada foto_profil, PASTIKAN terupdate di database dengan double check
        if (isset($fotoProfil) && $fotoProfil !== null && $fotoProfil !== '') {
            // Ambil data dari database untuk verifikasi
            $checkUser = $userModel->find($userId);
            if ($checkUser && ($checkUser['foto_profil'] !== $fotoProfil)) {
                // Jika tidak sama, update lagi secara eksplisit
                $updateFoto = [
                    'id' => $userId,
                    'foto_profil' => $fotoProfil,
                ];
                $userModel->updateUser($updateFoto);
            }
        }
        
        // Update session dengan data baru - PASTIKAN foto_profil terupdate
        // Selalu ambil data terbaru dari database
        $updatedUser = $userModel->find($userId);
        if ($updatedUser) {
            // Jika ada foto baru yang diupload, pastikan nilainya sama dengan yang di database
            if (isset($fotoProfil) && $fotoProfil !== null && $fotoProfil !== '') {
                $updatedUser['foto_profil'] = $fotoProfil;
            }
            // Update session dengan data terbaru
            Session::set('user', $updatedUser);
        }
        
        // Pesan sukses
        $successMsg = 'Profil berhasil diperbarui';
        if (isset($fotoProfil) && $fotoProfil !== null && $fotoProfil !== '') {
            $successMsg .= ' dan foto profil berhasil diupload';
        }
        Session::set('success', $successMsg);
        header('Location: /peminjam/profil');
    }

    private function handleFotoUpload(int $userId): ?string
    {
        if (!isset($_FILES['foto_profil'])) {
            Session::set('error', 'File foto tidak ditemukan. Pastikan form memiliki enctype="multipart/form-data".');
            return null;
        }

        $file = $_FILES['foto_profil'];
        
        // Cek apakah file benar-benar diupload
        if (!is_uploaded_file($file['tmp_name'])) {
            Session::set('error', 'File tidak valid atau tidak diupload dengan benar.');
            return null;
        }
        
        // Cek error upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errorMessages = [
                UPLOAD_ERR_INI_SIZE => 'Ukuran foto melebihi batas server.',
                UPLOAD_ERR_FORM_SIZE => 'Ukuran foto terlalu besar.',
                UPLOAD_ERR_PARTIAL => 'Foto hanya terupload sebagian.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder temporary tidak ditemukan.',
                UPLOAD_ERR_CANT_WRITE => 'Gagal menulis file ke disk.',
                UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh ekstensi PHP.',
            ];
            $errorMsg = $errorMessages[$file['error']] ?? 'Terjadi kesalahan saat upload foto.';
            Session::set('error', $errorMsg);
            return null;
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (!in_array($file['type'], $allowedTypes)) {
            Session::set('error', 'Format foto tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.');
            return null;
        }

        // Max 10MB
        $maxSize = 10 * 1024 * 1024; // 10MB
        if ($file['size'] > $maxSize) {
            Session::set('error', 'Ukuran foto terlalu besar. Maksimal 10MB.');
            return null;
        }

        // Cek apakah file benar-benar gambar
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            Session::set('error', 'File yang diupload bukan gambar yang valid.');
            return null;
        }

        // Generate unique filename
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        // Pastikan extension valid
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            Session::set('error', 'Format file tidak didukung.');
            return null;
        }
        
        $filename = 'PROFIL_' . $userId . '_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        
        // Gunakan uploadDir yang sudah diset di constructor (dari FileHelper)
        $uploadDirNormalized = rtrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $this->uploadDir), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        $destination = $uploadDirNormalized . $filename;
        
        // Create upload directory if not exists
        if (!is_dir($uploadDirNormalized)) {
            if (!@mkdir($uploadDirNormalized, 0755, true)) {
                Session::set('error', 'Gagal membuat folder upload: ' . $uploadDirNormalized);
                return null;
            }
        }
        
        // Cek apakah direktori writable
        if (!is_writable($uploadDirNormalized)) {
            // Coba set permission
            @chmod($uploadDirNormalized, 0755);
            if (!is_writable($uploadDirNormalized)) {
                Session::set('error', 'Folder upload tidak memiliki izin menulis: ' . $uploadDirNormalized);
                return null;
            }
        }

        // Hapus foto lama jika ada
        $userModel = new User();
        $currentUser = $userModel->find($userId);
        if ($currentUser && !empty($currentUser['foto_profil'])) {
            $oldFotoPath = $uploadDirNormalized . $currentUser['foto_profil'];
            if (file_exists($oldFotoPath)) {
                @unlink($oldFotoPath);
            }
        }
        
        // Upload file
        if (!@move_uploaded_file($file['tmp_name'], $destination)) {
            $error = error_get_last();
            $errorMsg = $error ? $error['message'] : 'Unknown error';
            Session::set('error', 'Gagal menyimpan foto. Error: ' . $errorMsg . ' | Destination: ' . $destination);
            return null;
        }

        // Set permission file
        @chmod($destination, 0644);
        
        // Verifikasi file berhasil tersimpan dan bisa dibaca
        if (!file_exists($destination)) {
            Session::set('error', 'Foto gagal disimpan. File tidak ditemukan di: ' . $destination);
            return null;
        }
        
        if (!is_readable($destination)) {
            Session::set('error', 'Foto tidak bisa dibaca. Periksa permission file.');
            return null;
        }
        
        // Verifikasi ukuran file setelah upload
        $fileSize = filesize($destination);
        if ($fileSize === 0) {
            @unlink($destination);
            Session::set('error', 'File yang diupload kosong atau rusak.');
            return null;
        }
        
        // Verifikasi file adalah gambar yang valid
        $imageInfo = @getimagesize($destination);
        if ($imageInfo === false) {
            @unlink($destination);
            Session::set('error', 'File yang disimpan bukan gambar yang valid.');
            return null;
        }

        // Pastikan filename dikembalikan (hanya nama file, bukan path lengkap)
        // Verifikasi sekali lagi bahwa file benar-benar ada
        if (!file_exists($destination) || !is_readable($destination)) {
            Session::set('error', 'File berhasil diupload tapi tidak bisa diakses. Silakan coba lagi.');
            return null;
        }
        
        // Return filename (hanya nama file, bukan path lengkap)
        return $filename;
    }
}

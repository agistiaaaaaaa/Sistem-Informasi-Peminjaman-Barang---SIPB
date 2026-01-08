<?php

use App\Controllers\AuthController;
use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\UserController as AdminUserController;
use App\Controllers\Admin\BarangController as AdminBarangController;
use App\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Controllers\Petugas\PeminjamanController as PetugasPeminjamanController;
use App\Controllers\Petugas\PengembalianController as PetugasPengembalianController;
use App\Controllers\Petugas\LaporanController as PetugasLaporanController;
use App\Controllers\Petugas\VerifikasiController as PetugasVerifikasiController;
use App\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Controllers\Peminjam\PeminjamanController as PeminjamPeminjamanController;

$router->get('/', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout'], ['auth']);
$router->get('/forbidden', [AuthController::class, 'forbidden']);

// Admin
$router->get('/admin/dashboard', [AdminDashboardController::class, 'index'], ['auth', 'role:admin']);
$router->get('/admin/user', [AdminUserController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/user/store', [AdminUserController::class, 'store'], ['auth', 'role:admin']);
$router->post('/admin/user/update', [AdminUserController::class, 'update'], ['auth', 'role:admin']);
$router->post('/admin/user/delete', [AdminUserController::class, 'delete'], ['auth', 'role:admin']);

$router->get('/admin/barang', [AdminBarangController::class, 'index'], ['auth', 'role:admin']);
$router->post('/admin/barang/store', [AdminBarangController::class, 'store'], ['auth', 'role:admin']);
$router->post('/admin/barang/update', [AdminBarangController::class, 'update'], ['auth', 'role:admin']);
$router->post('/admin/barang/delete', [AdminBarangController::class, 'delete'], ['auth', 'role:admin']);

$router->get('/admin/laporan/peminjaman', [AdminLaporanController::class, 'peminjaman'], ['auth', 'role:admin']);
$router->get('/admin/laporan/pengembalian', [AdminLaporanController::class, 'pengembalian'], ['auth', 'role:admin']);
$router->get('/admin/laporan/keterlambatan', [AdminLaporanController::class, 'keterlambatan'], ['auth', 'role:admin']);
$router->post('/admin/laporan/delete', [AdminLaporanController::class, 'delete'], ['auth', 'role:admin']);

// Petugas
$router->get('/petugas/dashboard', [PetugasDashboardController::class, 'index'], ['auth', 'role:petugas']);
$router->get('/petugas/verifikasi', [PetugasVerifikasiController::class, 'index'], ['auth', 'role:petugas']);
$router->post('/petugas/verifikasi/approve', [PetugasVerifikasiController::class, 'approve'], ['auth', 'role:petugas']);
$router->post('/petugas/verifikasi/reject', [PetugasVerifikasiController::class, 'reject'], ['auth', 'role:petugas']);
$router->get('/petugas/peminjaman', [PetugasPeminjamanController::class, 'index'], ['auth', 'role:petugas']);
$router->get('/petugas/peminjaman/create', [PetugasPeminjamanController::class, 'create'], ['auth', 'role:petugas']);
$router->post('/petugas/peminjaman/store', [PetugasPeminjamanController::class, 'store'], ['auth', 'role:petugas']);
$router->get('/petugas/pengembalian', [PetugasPengembalianController::class, 'index'], ['auth', 'role:petugas']);
$router->post('/petugas/pengembalian/store', [PetugasPengembalianController::class, 'store'], ['auth', 'role:petugas']);
$router->get('/petugas/laporan', [PetugasLaporanController::class, 'index'], ['auth', 'role:petugas']);

// Peminjam
$router->get('/peminjam/dashboard', [PeminjamDashboardController::class, 'index'], ['auth', 'role:peminjam']);
$router->get('/peminjam/barang', [PeminjamDashboardController::class, 'barang'], ['auth', 'role:peminjam']);
$router->get('/peminjam/profil', [PeminjamDashboardController::class, 'profil'], ['auth', 'role:peminjam']);
$router->get('/peminjam/profil/edit', [PeminjamDashboardController::class, 'editProfil'], ['auth', 'role:peminjam']);
$router->post('/peminjam/profil/update', [PeminjamDashboardController::class, 'updateProfil'], ['auth', 'role:peminjam']);
$router->get('/peminjam/peminjaman', [PeminjamPeminjamanController::class, 'index'], ['auth', 'role:peminjam']);
$router->get('/peminjam/peminjaman/create', [PeminjamPeminjamanController::class, 'create'], ['auth', 'role:peminjam']);
$router->post('/peminjam/peminjaman/store', [PeminjamPeminjamanController::class, 'store'], ['auth', 'role:peminjam']);


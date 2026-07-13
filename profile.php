<?php
/**
 * Halaman Profil User - Toko D'Snack
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Process update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_profile') {
        $nama_lengkap = escape($_POST['nama_lengkap'] ?? '');
        $no_telepon = escape($_POST['no_telepon'] ?? '');
        $alamat = escape($_POST['alamat'] ?? '');
        $kota = escape($_POST['kota'] ?? '');
        $provinsi = escape($_POST['provinsi'] ?? '');
        $kode_pos = escape($_POST['kode_pos'] ?? '');
        
        if (empty($nama_lengkap)) {
            $_SESSION['error'] = 'Nama lengkap harus diisi!';
        } else {
            $conn->query("UPDATE users SET 
                nama_lengkap = '$nama_lengkap',
                no_telepon = '$no_telepon',
                alamat = '$alamat',
                kota = '$kota',
                provinsi = '$provinsi',
                kode_pos = '$kode_pos'
                WHERE id = $user_id");
            
            $_SESSION['nama_lengkap'] = $nama_lengkap;
            $_SESSION['success'] = 'Profil berhasil diperbarui!';
            redirect('profile.php');
        }
    } elseif ($action === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (!password_verify($current_password, $user['password'])) {
            $_SESSION['error'] = 'Password saat ini salah!';
        } elseif (strlen($new_password) < 6) {
            $_SESSION['error'] = 'Password baru minimal 6 karakter!';
        } elseif ($new_password !== $confirm_password) {
            $_SESSION['error'] = 'Konfirmasi password tidak cocok!';
        } else {
            $hashed = password_hash($new_password, PASSWORD_DEFAULT);
            $conn->query("UPDATE users SET password = '$hashed' WHERE id = $user_id");
            $_SESSION['success'] = 'Password berhasil diubah!';
            redirect('profile.php');
        }
    }
    
    // Refresh user data
    $user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();
}

$pageTitle = 'Profil Saya';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Profil Saya</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0"><i class="bi bi-person"></i> Profil Saya</h2>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px; font-size: 2.5rem;">
                                <?= strtoupper(substr($user['nama_lengkap'], 0, 1)) ?>
                            </div>
                        </div>
                        <h5 class="fw-bold"><?= htmlspecialchars($user['nama_lengkap']) ?></h5>
                        <p class="text-muted mb-0">@<?= htmlspecialchars($user['username']) ?></p>
                        <p class="text-muted small"><?= htmlspecialchars($user['email']) ?></p>
                        
                        <hr>
                        
                        <div class="text-start">
                            <p class="mb-2"><i class="bi bi-calendar3"></i> Bergabung: <?= date('d M Y', strtotime($user['created_at'])) ?></p>
                            <p class="mb-0"><i class="bi bi-shield-check"></i> Status: 
                                <span class="badge bg-success">Aktif</span>
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="list-group mt-3">
                    <a href="orders.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-box"></i> Pesanan Saya
                    </a>
                    <a href="cart.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-cart"></i> Keranjang
                    </a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Profile Form -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-person-gear"></i> Edit Profil</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                                    <small class="text-muted">Username tidak dapat diubah</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                    <small class="text-muted">Email tidak dapat diubah</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon</label>
                                    <input type="text" class="form-control" name="no_telepon" value="<?= htmlspecialchars($user['no_telepon']) ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" rows="3"><?= htmlspecialchars($user['alamat']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kota</label>
                                    <input type="text" class="form-control" name="kota" value="<?= htmlspecialchars($user['kota']) ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Provinsi</label>
                                    <input type="text" class="form-control" name="provinsi" value="<?= htmlspecialchars($user['provinsi']) ?>">
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" class="form-control" name="kode_pos" value="<?= htmlspecialchars($user['kode_pos']) ?>">
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Change Password -->
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-key"></i> Ubah Password</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <input type="hidden" name="action" value="change_password">
                            
                            <div class="mb-3">
                                <label class="form-label">Password Saat Ini</label>
                                <input type="password" class="form-control" name="current_password" required>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Password Baru</label>
                                    <input type="password" class="form-control" name="new_password" required>
                                    <small class="text-muted">Minimal 6 karakter</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-secondary">
                                <i class="bi bi-key"></i> Ubah Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

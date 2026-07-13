<?php
/**
 * Upload Bukti Pembayaran - Toko D'Snack
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$order_id = (int)($_GET['id'] ?? 0);

if (!$order_id) {
    $_SESSION['error'] = 'ID Pesanan tidak valid!';
    redirect('orders.php');
}

// Get order (check ownership)
$order = $conn->query("SELECT * FROM pemesanan WHERE id = $order_id AND user_id = $user_id")->fetch_assoc();

if (!$order) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan!';
    redirect('orders.php');
}

// Check if order is still pending
if ($order['status'] !== 'pending') {
    $_SESSION['info'] = 'Pesanan ini sudah tidak memerlukan upload bukti pembayaran.';
    redirect('order-detail.php?id=' . $order_id);
}

// Handle upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['bukti_pembayaran']) && $_FILES['bukti_pembayaran']['error'] === 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['bukti_pembayaran']['name'];
        $filesize = $_FILES['bukti_pembayaran']['size'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        // Validasi ekstensi
        if (!in_array($ext, $allowed)) {
            $_SESSION['error'] = 'Format file tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.';
        }
        // Validasi ukuran (max 5MB)
        elseif ($filesize > 5 * 1024 * 1024) {
            $_SESSION['error'] = 'Ukuran file terlalu besar! Maksimal 5MB.';
        }
        else {
            // Buat folder jika belum ada
            $upload_dir = 'uploads/payments/';
            if (!file_exists($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            // Generate unique filename
            $new_filename = 'payment_' . $order['kd_pemesanan'] . '_' . time() . '.' . $ext;
            $upload_path = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['bukti_pembayaran']['tmp_name'], $upload_path)) {
                // Hapus bukti lama jika ada
                if ($order['bukti_pembayaran'] && file_exists($upload_dir . $order['bukti_pembayaran'])) {
                    unlink($upload_dir . $order['bukti_pembayaran']);
                }
                
                // Update database
                $conn->query("UPDATE pemesanan SET bukti_pembayaran = '$new_filename' WHERE id = $order_id");
                
                $_SESSION['success'] = 'Bukti pembayaran berhasil diupload! Silakan tunggu konfirmasi dari admin.';
                redirect('order-detail.php?id=' . $order_id);
            } else {
                $_SESSION['error'] = 'Gagal mengupload file. Silakan coba lagi.';
            }
        }
    } else {
        $_SESSION['error'] = 'Pilih file bukti pembayaran terlebih dahulu!';
    }
}

$pageTitle = 'Upload Bukti Pembayaran';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="orders.php">Pesanan Saya</a></li>
                <li class="breadcrumb-item"><a href="order-detail.php?id=<?= $order_id ?>"><?= $order['kd_pemesanan'] ?></a></li>
                <li class="breadcrumb-item active">Upload Bukti Bayar</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0"><i class="bi bi-upload"></i> Upload Bukti Pembayaran</h2>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['error']); endif; ?>
                
                <div class="row">
                    <!-- Payment Info -->
                    <div class="col-md-5 mb-4">
                        <div class="card border-primary h-100">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="bi bi-credit-card"></i> Informasi Pembayaran</h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="text-muted small">Nomor Pesanan</label>
                                    <p class="fw-bold mb-0"><?= $order['kd_pemesanan'] ?></p>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="text-muted small">Total Pembayaran</label>
                                    <h3 class="text-primary fw-bold mb-0"><?= formatRupiah($order['total_harga']) ?></h3>
                                </div>
                                
                                <hr>
                                
                                <p class="mb-2 fw-bold">Transfer ke Rekening:</p>
                                <div class="bg-light p-3 rounded">
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia.svg/1200px-Bank_Central_Asia.svg.png" alt="BCA" style="height: 25px;" class="me-2">
                                        <strong>Bank BCA</strong>
                                    </div>
                                    <table class="table table-sm table-borderless mb-0">
                                        <tr>
                                            <td class="text-muted">No. Rekening</td>
                                            <td class="fw-bold">1234567890</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Atas Nama</td>
                                            <td class="fw-bold">Toko D'Snack</td>
                                        </tr>
                                    </table>
                                </div>
                                
                                <div class="alert alert-warning mt-3 mb-0 small">
                                    <i class="bi bi-info-circle"></i> Transfer sesuai dengan total pembayaran untuk mempercepat proses verifikasi.
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Upload Form -->
                    <div class="col-md-7 mb-4">
                        <div class="card h-100">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="bi bi-cloud-upload"></i> Upload Bukti Transfer</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">Pilih File Bukti Pembayaran <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control form-control-lg" name="bukti_pembayaran" accept="image/*" required onchange="previewImage(this)">
                                        <div class="form-text">
                                            <i class="bi bi-info-circle"></i> Format: JPG, PNG, GIF, WEBP. Maksimal 5MB.
                                        </div>
                                    </div>
                                    
                                    <!-- Preview -->
                                    <div class="mb-4">
                                        <label class="form-label">Preview:</label>
                                        <div id="preview-container" class="border rounded p-3 text-center bg-light" style="min-height: 200px;">
                                            <img id="preview" src="" alt="Preview" class="img-fluid rounded" style="max-height: 300px; display: none;">
                                            <p id="preview-text" class="text-muted mb-0 py-5">
                                                <i class="bi bi-image" style="font-size: 3rem;"></i><br>
                                                Preview gambar akan muncul di sini
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <?php if ($order['bukti_pembayaran']): ?>
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle"></i> Anda sudah pernah mengupload bukti pembayaran. Upload ulang akan mengganti bukti sebelumnya.
                                    </div>
                                    <?php endif; ?>
                                    
                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="bi bi-upload"></i> Upload Bukti Pembayaran
                                        </button>
                                        <a href="order-detail.php?id=<?= $order_id ?>" class="btn btn-outline-secondary">
                                            <i class="bi bi-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Tips -->
                <div class="card border-0 bg-light">
                    <div class="card-body">
                        <h6 class="fw-bold"><i class="bi bi-lightbulb"></i> Tips Upload Bukti Pembayaran:</h6>
                        <ul class="mb-0 small">
                            <li>Pastikan bukti transfer terlihat jelas dan tidak blur</li>
                            <li>Pastikan nominal transfer, tanggal, dan rekening tujuan terlihat</li>
                            <li>Screenshot dari mobile banking atau internet banking direkomendasikan</li>
                            <li>Jangan edit atau manipulasi bukti pembayaran</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
function previewImage(input) {
    const preview = document.getElementById('preview');
    const previewText = document.getElementById('preview-text');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            previewText.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
        previewText.style.display = 'block';
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

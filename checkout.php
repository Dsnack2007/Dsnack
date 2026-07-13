<?php
/**
 * Halaman Checkout - Toko D'Snack
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get user info
$user = $conn->query("SELECT * FROM users WHERE id = $user_id")->fetch_assoc();

// Get cart items
$cart_query = $conn->query("SELECT k.*, b.nama_barang, b.harga, b.stok, b.berat 
    FROM keranjang k 
    JOIN barang b ON k.barang_id = b.id 
    WHERE k.user_id = $user_id");

if ($cart_query->num_rows == 0) {
    $_SESSION['error'] = 'Keranjang belanja kosong!';
    redirect('cart.php');
}

$cart_items = [];
$total = 0;
$total_berat = 0;
while ($item = $cart_query->fetch_assoc()) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $item['subtotal'] = $subtotal;
    $cart_items[] = $item;
    $total += $subtotal;
    $total_berat += $item['berat'] * $item['jumlah'];
}

// Process checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = escape($_POST['nama_lengkap'] ?? '');
    $no_telepon = escape($_POST['no_telepon'] ?? '');
    $alamat = escape($_POST['alamat'] ?? '');
    $kota = escape($_POST['kota'] ?? '');
    $provinsi = escape($_POST['provinsi'] ?? '');
    $kode_pos = escape($_POST['kode_pos'] ?? '');
    $metode_pembayaran = escape($_POST['metode_pembayaran'] ?? 'transfer');
    $catatan = escape($_POST['catatan'] ?? '');
    
    // Validate
    if (empty($nama_lengkap) || empty($no_telepon) || empty($alamat) || empty($kota) || empty($provinsi)) {
        $_SESSION['error'] = 'Mohon lengkapi semua data pengiriman!';
    } else {
        // Generate order code
        $kd_pemesanan = generateOrderCode();
        
        // Full address
        $alamat_pengiriman = "$nama_lengkap\n$no_telepon\n$alamat\n$kota, $provinsi $kode_pos";
        
        // Insert order
        $insert = $conn->query("INSERT INTO pemesanan (kd_pemesanan, user_id, total_harga, metode_pembayaran, catatan, alamat_pengiriman) 
            VALUES ('$kd_pemesanan', $user_id, $total, '$metode_pembayaran', '$catatan', '$alamat_pengiriman')");
        
        if ($insert) {
            $pemesanan_id = $conn->insert_id;
            
            // Insert order details
            foreach ($cart_items as $item) {
                $conn->query("INSERT INTO detail_pemesanan (pemesanan_id, barang_id, jumlah, harga_satuan, subtotal) 
                    VALUES ($pemesanan_id, {$item['barang_id']}, {$item['jumlah']}, {$item['harga']}, {$item['subtotal']})");
                
                // Update stock
                $conn->query("UPDATE barang SET stok = stok - {$item['jumlah']} WHERE id = {$item['barang_id']}");
            }
            
            // Clear cart
            $conn->query("DELETE FROM keranjang WHERE user_id = $user_id");
            
            // Update user address if empty
            if (empty($user['alamat'])) {
                $conn->query("UPDATE users SET alamat = '$alamat', kota = '$kota', provinsi = '$provinsi', kode_pos = '$kode_pos' WHERE id = $user_id");
            }
            
            $_SESSION['success'] = 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.';
            redirect("order-detail.php?id=$pemesanan_id");
        } else {
            $_SESSION['error'] = 'Terjadi kesalahan. Silakan coba lagi.';
        }
    }
}

$pageTitle = 'Checkout';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="cart.php">Keranjang</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0"><i class="bi bi-credit-card"></i> Checkout</h2>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <form method="POST" action="">
            <div class="row">
                <!-- Shipping Info -->
                <div class="col-lg-8 mb-4">
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">No. Telepon <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="no_telepon" value="<?= htmlspecialchars($user['no_telepon']) ?>" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="alamat" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required><?= htmlspecialchars($user['alamat']) ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kota <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="kota" value="<?= htmlspecialchars($user['kota']) ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="provinsi" value="<?= htmlspecialchars($user['provinsi']) ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Kode Pos</label>
                                    <input type="text" class="form-control" name="kode_pos" value="<?= htmlspecialchars($user['kode_pos']) ?>">
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Catatan (Opsional)</label>
                                <textarea class="form-control" name="catatan" rows="2" placeholder="Catatan untuk penjual atau kurir"></textarea>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Payment Method -->
                    <div class="card">
                        <div class="card-header bg-secondary text-white">
                            <h5 class="mb-0"><i class="bi bi-wallet2"></i> Metode Pembayaran</h5>
                        </div>
                        <div class="card-body">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="metode_pembayaran" value="transfer" id="transfer" checked>
                                <label class="form-check-label" for="transfer">
                                    <strong>Transfer Bank</strong>
                                    <p class="text-muted mb-0 small">Transfer ke rekening Bank BCA / Mandiri / BRI</p>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metode_pembayaran" value="cod" id="cod">
                                <label class="form-check-label" for="cod">
                                    <strong>COD (Cash on Delivery)</strong>
                                    <p class="text-muted mb-0 small">Bayar saat barang diterima</p>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="card sticky-top" style="top: 100px;">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="bi bi-receipt"></i> Ringkasan Pesanan</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($cart_items as $item): ?>
                            <div class="d-flex justify-content-between mb-2">
                                <span><?= htmlspecialchars($item['nama_barang']) ?> (x<?= $item['jumlah'] ?>)</span>
                                <span><?= formatRupiah($item['subtotal']) ?></span>
                            </div>
                            <?php endforeach; ?>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal</span>
                                <span><?= formatRupiah($total) ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Total Berat</span>
                                <span><?= number_format($total_berat) ?> gram</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Ongkos Kirim</span>
                                <span class="text-success">Gratis*</span>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total Pembayaran</strong>
                                <strong class="text-primary" style="font-size: 1.25rem;"><?= formatRupiah($total) ?></strong>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 btn-lg">
                                <i class="bi bi-check-circle"></i> Buat Pesanan
                            </button>
                            
                            <p class="text-muted small mt-3 mb-0">
                                <i class="bi bi-info-circle"></i> *Gratis ongkir untuk wilayah tertentu. Ongkir akan dikonfirmasi oleh admin.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

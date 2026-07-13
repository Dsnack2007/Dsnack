<?php
/**
 * Halaman Detail Pesanan - Toko D'Snack
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$order_id = (int)($_GET['id'] ?? 0);

if (!$order_id) {
    redirect('orders.php');
}

// Get order (check ownership for non-admin)
$where = isAdmin() ? "" : " AND user_id = $user_id";
$order = $conn->query("SELECT p.*, u.nama_lengkap as customer_name, u.email as customer_email 
    FROM pemesanan p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.id = $order_id $where")->fetch_assoc();

if (!$order) {
    $_SESSION['error'] = 'Pesanan tidak ditemukan!';
    redirect('orders.php');
}

// Get order items
$items = $conn->query("SELECT dp.*, b.nama_barang, b.gambar, b.kd_barang 
    FROM detail_pemesanan dp 
    JOIN barang b ON dp.barang_id = b.id 
    WHERE dp.pemesanan_id = $order_id");

$pageTitle = 'Detail Pesanan #' . $order['kd_pemesanan'];
require_once 'includes/header.php';

function getStatusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="badge bg-warning fs-6">Menunggu Pembayaran</span>';
        case 'confirmed': return '<span class="badge bg-info fs-6">Pembayaran Dikonfirmasi</span>';
        case 'processing': return '<span class="badge bg-primary fs-6">Diproses</span>';
        case 'shipped': return '<span class="badge bg-success fs-6">Dikirim</span>';
        case 'delivered': return '<span class="badge bg-success fs-6">Selesai</span>';
        case 'cancelled': return '<span class="badge bg-danger fs-6">Dibatalkan</span>';
        default: return '<span class="badge bg-secondary fs-6">-</span>';
    }
}
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="orders.php">Pesanan Saya</a></li>
                <li class="breadcrumb-item active"><?= $order['kd_pemesanan'] ?></li>
            </ol>
        </nav>
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="fw-bold mb-0"><i class="bi bi-receipt"></i> Detail Pesanan</h2>
            <?= getStatusBadge($order['status']) ?>
        </div>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Order Info -->
            <div class="col-lg-8 mb-4">
                <!-- Order Status -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Nomor Pesanan</label>
                                <p class="fw-bold mb-0"><?= $order['kd_pemesanan'] ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Tanggal Pesanan</label>
                                <p class="fw-bold mb-0"><?= date('d F Y, H:i', strtotime($order['tanggal_pesan'])) ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Metode Pembayaran</label>
                                <p class="fw-bold mb-0"><?= $order['metode_pembayaran'] === 'transfer' ? 'Transfer Bank' : 'COD' ?></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="text-muted">Status</label>
                                <p class="mb-0"><?= getStatusBadge($order['status']) ?></p>
                            </div>
                        </div>
                        
                        <?php if ($order['catatan']): ?>
                        <div class="mt-2">
                            <label class="text-muted">Catatan</label>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($order['catatan'])) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Order Items -->
                <div class="card mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-box"></i> Produk Dipesan</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($item = $items->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($item['gambar'] && file_exists("uploads/products/" . $item['gambar'])): ?>
                                                <img src="uploads/products/<?= $item['gambar'] ?>" alt="" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                <img src="https://via.placeholder.com/50" alt="" class="rounded me-3">
                                                <?php endif; ?>
                                                <div>
                                                    <strong><?= htmlspecialchars($item['nama_barang']) ?></strong>
                                                    <br><small class="text-muted"><?= $item['kd_barang'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle"><?= formatRupiah($item['harga_satuan']) ?></td>
                                        <td class="text-center align-middle"><?= $item['jumlah'] ?></td>
                                        <td class="text-end align-middle fw-bold"><?= formatRupiah($item['subtotal']) ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Total</strong></td>
                                        <td class="text-end"><strong class="text-primary" style="font-size: 1.2rem;"><?= formatRupiah($order['total_harga']) ?></strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Shipping Address -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-geo-alt"></i> Alamat Pengiriman</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="white-space: pre-line;"><?= htmlspecialchars($order['alamat_pengiriman']) ?></p>
                    </div>
                </div>
                
                <!-- Payment Info -->
                <?php if ($order['status'] === 'pending'): ?>
                <div class="card mb-4 border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h6 class="mb-0"><i class="bi bi-credit-card"></i> Informasi Pembayaran</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-2">Silakan transfer ke rekening berikut:</p>
                        <div class="bg-light p-3 rounded mb-3">
                            <strong>Bank BCA</strong><br>
                            No. Rek: <strong>1234567890</strong><br>
                            A.n: <strong>Toko D'Snack</strong>
                        </div>
                        <p class="mb-2">Total yang harus dibayar:</p>
                        <h4 class="text-primary fw-bold"><?= formatRupiah($order['total_harga']) ?></h4>
                        
                        <hr>
                        
                        <a href="upload-payment.php?id=<?= $order['id'] ?>" class="btn btn-success w-100">
                            <i class="bi bi-upload"></i> Upload Bukti Bayar
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Payment Proof -->
                <?php if ($order['bukti_pembayaran']): ?>
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-image"></i> Bukti Pembayaran</h6>
                    </div>
                    <div class="card-body text-center">
                        <img src="uploads/payments/<?= $order['bukti_pembayaran'] ?>" alt="Bukti Bayar" class="img-fluid rounded" style="max-height: 300px;">
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Actions -->
                <div class="card">
                    <div class="card-body">
                        <a href="orders.php" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Pesanan
                        </a>
                        <a href="products.php" class="btn btn-primary w-100">
                            <i class="bi bi-shop"></i> Belanja Lagi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
/**
 * Halaman Daftar Pesanan - Toko D'Snack
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get orders
$orders_query = $conn->query("SELECT * FROM pemesanan WHERE user_id = $user_id ORDER BY created_at DESC");

$pageTitle = 'Pesanan Saya';
require_once 'includes/header.php';

// Status badge colors
function getStatusBadge($status) {
    switch($status) {
        case 'pending': return '<span class="badge bg-warning">Menunggu Pembayaran</span>';
        case 'confirmed': return '<span class="badge bg-info">Pembayaran Dikonfirmasi</span>';
        case 'processing': return '<span class="badge bg-primary">Diproses</span>';
        case 'shipped': return '<span class="badge bg-success">Dikirim</span>';
        case 'delivered': return '<span class="badge bg-success">Selesai</span>';
        case 'cancelled': return '<span class="badge bg-danger">Dibatalkan</span>';
        default: return '<span class="badge bg-secondary">-</span>';
    }
}
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Pesanan Saya</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0"><i class="bi bi-box"></i> Pesanan Saya</h2>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <?php if ($orders_query->num_rows > 0): ?>
        <div class="row">
            <?php while ($order = $orders_query->fetch_assoc()): ?>
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <strong><?= $order['kd_pemesanan'] ?></strong>
                            <span class="text-muted ms-2"><?= date('d M Y H:i', strtotime($order['tanggal_pesan'])) ?></span>
                        </div>
                        <?= getStatusBadge($order['status']) ?>
                    </div>
                    <div class="card-body">
                        <?php
                        // Get order items
                        $items = $conn->query("SELECT dp.*, b.nama_barang, b.gambar 
                            FROM detail_pemesanan dp 
                            JOIN barang b ON dp.barang_id = b.id 
                            WHERE dp.pemesanan_id = {$order['id']}");
                        ?>
                        
                        <?php while ($item = $items->fetch_assoc()): ?>
                        <div class="d-flex align-items-center mb-2 pb-2 border-bottom">
                            <?php if ($item['gambar'] && file_exists("uploads/products/" . $item['gambar'])): ?>
                            <img src="uploads/products/<?= $item['gambar'] ?>" alt="" class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/50" alt="" class="rounded me-3">
                            <?php endif; ?>
                            <div class="flex-grow-1">
                                <h6 class="mb-0"><?= htmlspecialchars($item['nama_barang']) ?></h6>
                                <small class="text-muted"><?= $item['jumlah'] ?> x <?= formatRupiah($item['harga_satuan']) ?></small>
                            </div>
                            <div class="text-end">
                                <strong><?= formatRupiah($item['subtotal']) ?></strong>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted">Total Pesanan:</span>
                            <strong class="ms-2 text-primary" style="font-size: 1.2rem;"><?= formatRupiah($order['total_harga']) ?></strong>
                        </div>
                        <div>
                            <?php if ($order['status'] === 'pending'): ?>
                            <a href="upload-payment.php?id=<?= $order['id'] ?>" class="btn btn-success btn-sm">
                                <i class="bi bi-upload"></i> Upload Bukti Bayar
                            </a>
                            <?php endif; ?>
                            <a href="order-detail.php?id=<?= $order['id'] ?>" class="btn btn-primary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-box text-muted" style="font-size: 5rem;"></i>
            <h4 class="mt-4">Belum Ada Pesanan</h4>
            <p class="text-muted">Anda belum memiliki pesanan. Yuk mulai belanja!</p>
            <a href="products.php" class="btn btn-primary btn-lg">
                <i class="bi bi-shop"></i> Mulai Belanja
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

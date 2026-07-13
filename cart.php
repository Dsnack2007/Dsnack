<?php
/**
 * Halaman Keranjang Belanja - Toko D'Snack
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];

// Get cart items
$cart_query = $conn->query("SELECT k.*, b.nama_barang, b.harga, b.stok, b.gambar, b.kd_barang 
    FROM keranjang k 
    JOIN barang b ON k.barang_id = b.id 
    WHERE k.user_id = $user_id");

$cart_items = [];
$total = 0;
while ($item = $cart_query->fetch_assoc()) {
    $subtotal = $item['harga'] * $item['jumlah'];
    $item['subtotal'] = $subtotal;
    $cart_items[] = $item;
    $total += $subtotal;
}

$pageTitle = 'Keranjang Belanja';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Keranjang</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0"><i class="bi bi-cart3"></i> Keranjang Belanja</h2>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <?php if (count($cart_items) > 0): ?>
        <div class="row">
            <!-- Cart Items -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Produk (<?= count($cart_items) ?> item)</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 50%;">Produk</th>
                                        <th>Harga</th>
                                        <th>Jumlah</th>
                                        <th>Subtotal</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <?php if ($item['gambar'] && file_exists("uploads/products/" . $item['gambar'])): ?>
                                                <img src="uploads/products/<?= $item['gambar'] ?>" alt="<?= htmlspecialchars($item['nama_barang']) ?>" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                                <?php else: ?>
                                                <img src="https://via.placeholder.com/60?text=P" alt="<?= htmlspecialchars($item['nama_barang']) ?>" class="rounded me-3">
                                                <?php endif; ?>
                                                <div>
                                                    <h6 class="mb-0"><?= htmlspecialchars($item['nama_barang']) ?></h6>
                                                    <small class="text-muted"><?= $item['kd_barang'] ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle"><?= formatRupiah($item['harga']) ?></td>
                                        <td class="align-middle">
                                            <form action="cart-action.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                                <div class="input-group" style="width: 120px;">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateQty(this, -1)">-</button>
                                                    <input type="number" class="form-control form-control-sm text-center" name="quantity" value="<?= $item['jumlah'] ?>" min="1" max="<?= $item['stok'] ?>" onchange="this.form.submit()">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="updateQty(this, 1)">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="align-middle fw-bold"><?= formatRupiah($item['subtotal']) ?></td>
                                        <td class="align-middle">
                                            <form action="cart-action.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="cart_id" value="<?= $item['id'] ?>">
                                                <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus produk ini dari keranjang?')">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white">
                        <div class="d-flex justify-content-between">
                            <a href="products.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Lanjut Belanja
                            </a>
                            <form action="cart-action.php" method="POST">
                                <input type="hidden" name="action" value="clear">
                                <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Kosongkan keranjang?')">
                                    <i class="bi bi-trash"></i> Kosongkan Keranjang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-receipt"></i> Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal (<?= count($cart_items) ?> item)</span>
                            <span><?= formatRupiah($total) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim</span>
                            <span class="text-muted">Dihitung saat checkout</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total</strong>
                            <strong class="text-primary" style="font-size: 1.25rem;"><?= formatRupiah($total) ?></strong>
                        </div>
                        <a href="checkout.php" class="btn btn-primary w-100 btn-lg">
                            <i class="bi bi-credit-card"></i> Checkout
                        </a>
                    </div>
                </div>
                
                <!-- Promo Code -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="mb-3"><i class="bi bi-tag"></i> Kode Promo</h6>
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Masukkan kode promo">
                            <button class="btn btn-outline-primary">Terapkan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size: 5rem;"></i>
            <h4 class="mt-4">Keranjang Anda Kosong</h4>
            <p class="text-muted">Belum ada produk di keranjang. Yuk mulai belanja!</p>
            <a href="products.php" class="btn btn-primary btn-lg">
                <i class="bi bi-shop"></i> Mulai Belanja
            </a>
        </div>
        <?php endif; ?>
    </div>
</section>

<script>
function updateQty(btn, delta) {
    const input = btn.parentElement.querySelector('input[name="quantity"]');
    const newVal = parseInt(input.value) + delta;
    const max = parseInt(input.max);
    if (newVal >= 1 && newVal <= max) {
        input.value = newVal;
        input.form.submit();
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

<?php
/**
 * Halaman Detail Produk - Toko D'Snack
 */
require_once 'includes/config.php';

$id = (int)($_GET['id'] ?? 0);

if (!$id) {
    $_SESSION['error'] = 'Produk tidak ditemukan!';
    redirect('products.php');
}

$product = $conn->query("SELECT b.*, k.nama_kategori FROM barang b 
    LEFT JOIN kategori k ON b.kategori_id = k.id 
    WHERE b.id = $id AND b.status = 'active'")->fetch_assoc();

if (!$product) {
    $_SESSION['error'] = 'Produk tidak ditemukan!';
    redirect('products.php');
}

$pageTitle = $product['nama_barang'];

// Get related products
$related = $conn->query("SELECT b.*, k.nama_kategori FROM barang b 
    LEFT JOIN kategori k ON b.kategori_id = k.id 
    WHERE b.kategori_id = {$product['kategori_id']} AND b.id != $id AND b.status = 'active' 
    LIMIT 4");

require_once 'includes/header.php';
?>

<!-- Breadcrumb -->
<section class="bg-white py-3">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item"><a href="products.php">Produk</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($product['nama_barang']) ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Detail -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-lg-5 mb-4">
                <div class="card">
                    <?php if ($product['gambar'] && file_exists("uploads/products/" . $product['gambar'])): ?>
                    <img src="uploads/products/<?= $product['gambar'] ?>" class="card-img-top" alt="<?= htmlspecialchars($product['nama_barang']) ?>" style="object-fit: cover; height: 400px;">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/500x400?text=<?= urlencode($product['nama_barang']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['nama_barang']) ?>">
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Product Info -->
            <div class="col-lg-7">
                <span class="badge badge-category mb-3"><?= htmlspecialchars($product['nama_kategori'] ?? 'Lainnya') ?></span>
                <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['nama_barang']) ?></h2>
                <p class="text-muted mb-3">Kode: <?= htmlspecialchars($product['kd_barang']) ?></p>
                
                <h3 class="price-tag mb-4" style="font-size: 2rem;"><?= formatRupiah($product['harga']) ?></h3>
                
                <div class="row mb-4">
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-box fs-4 text-primary me-2"></i>
                            <div>
                                <small class="text-muted d-block">Stok</small>
                                <strong><?= $product['stok'] > 0 ? $product['stok'] . ' pcs' : '<span class="text-danger">Habis</span>' ?></strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-speedometer fs-4 text-primary me-2"></i>
                            <div>
                                <small class="text-muted d-block">Berat</small>
                                <strong><?= $product['berat'] ? $product['berat'] . ' gram' : '-' ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if ($product['deskripsi']): ?>
                <div class="mb-4">
                    <h6 class="fw-bold">Deskripsi Produk</h6>
                    <p class="text-muted"><?= nl2br(htmlspecialchars($product['deskripsi'])) ?></p>
                </div>
                <?php endif; ?>
                
                <?php if ($product['stok'] > 0): ?>
                <form action="cart-action.php" method="POST" class="mb-4">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    
                    <div class="row align-items-center mb-3">
                        <div class="col-auto">
                            <label class="form-label mb-0">Jumlah:</label>
                        </div>
                        <div class="col-auto">
                            <div class="input-group" style="width: 150px;">
                                <button type="button" class="btn btn-outline-secondary" onclick="decreaseQty()">-</button>
                                <input type="number" class="form-control text-center" name="quantity" id="quantity" value="1" min="1" max="<?= $product['stok'] ?>">
                                <button type="button" class="btn btn-outline-secondary" onclick="increaseQty()">+</button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                        <a href="products.php" class="btn btn-outline-secondary btn-lg">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
                <?php else: ?>
                <div class="alert alert-warning mb-4">
                    <i class="bi bi-exclamation-triangle"></i> Maaf, stok produk ini sedang habis.
                </div>
                <a href="products.php" class="btn btn-outline-secondary btn-lg">
                    <i class="bi bi-arrow-left"></i> Lihat Produk Lain
                </a>
                <?php endif; ?>
                
                <!-- Share -->
                <div class="mt-4 pt-4 border-top">
                    <span class="me-2">Bagikan:</span>
                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-info"><i class="bi bi-twitter"></i></a>
                    <a href="#" class="btn btn-sm btn-outline-success"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products -->
<?php if ($related->num_rows > 0): ?>
<section class="py-5 bg-white">
    <div class="container">
        <h4 class="fw-bold mb-4">Produk Terkait</h4>
        <div class="row">
            <?php while ($rel = $related->fetch_assoc()): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card product-card h-100">
                    <?php if ($rel['gambar'] && file_exists("uploads/products/" . $rel['gambar'])): ?>
                    <img src="uploads/products/<?= $rel['gambar'] ?>" class="card-img-top" alt="<?= htmlspecialchars($rel['nama_barang']) ?>">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/300x200?text=<?= urlencode($rel['nama_barang']) ?>" class="card-img-top" alt="<?= htmlspecialchars($rel['nama_barang']) ?>">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <h6 class="card-title mb-2"><?= htmlspecialchars($rel['nama_barang']) ?></h6>
                        <p class="price-tag mb-2"><?= formatRupiah($rel['harga']) ?></p>
                        <a href="product-detail.php?id=<?= $rel['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-eye"></i> Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<script>
function increaseQty() {
    const qty = document.getElementById('quantity');
    const max = parseInt(qty.max);
    if (parseInt(qty.value) < max) {
        qty.value = parseInt(qty.value) + 1;
    }
}

function decreaseQty() {
    const qty = document.getElementById('quantity');
    if (parseInt(qty.value) > 1) {
        qty.value = parseInt(qty.value) - 1;
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>

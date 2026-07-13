<?php
/**
 * Halaman Utama - Toko D'Snack
 * Menampilkan hero section, produk unggulan, dan kategori
 */
require_once 'includes/config.php';

$pageTitle = 'Beranda';

// Get featured products
$featured_query = $conn->query("SELECT b.*, k.nama_kategori FROM barang b 
    LEFT JOIN kategori k ON b.kategori_id = k.id 
    WHERE b.status = 'active' 
    ORDER BY b.created_at DESC LIMIT 8");

// Get categories
$categories_query = $conn->query("SELECT k.*, COUNT(b.id) as total_products 
    FROM kategori k 
    LEFT JOIN barang b ON k.id = b.kategori_id AND b.status = 'active'
    GROUP BY k.id");

// Check if queries failed
if (!$featured_query || !$categories_query) {
    die("Database error: Pastikan database 'db_dsnack' sudah dibuat dan file database.sql sudah diimport. Error: " . $conn->error);
}

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Makanan Ringan Tradisional Berkualitas</h1>
                <p class="lead mb-4">Nikmati kelezatan camilan tradisional Indonesia. Kuping Gajah, Pisang Nangka, Emping Jagung, dan berbagai snack lezat lainnya!</p>
                <div class="d-flex gap-3">
                    <a href="products.php" class="btn btn-light btn-lg px-4">
                        <i class="bi bi-grid"></i> Lihat Produk
                    </a>
                    <a href="#featured" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-star"></i> Produk Unggulan
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1621939514649-280e2ee25f60?w=500" alt="Snacks" class="img-fluid rounded-4 shadow" style="max-height: 400px; object-fit: cover;">
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-4">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-3">
                <div class="card py-4">
                    <i class="bi bi-box-seam text-primary fs-1"></i>
                    <h3 class="fw-bold mt-2">50+</h3>
                    <p class="text-muted mb-0">Produk</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card py-4">
                    <i class="bi bi-people text-success fs-1"></i>
                    <h3 class="fw-bold mt-2">1000+</h3>
                    <p class="text-muted mb-0">Pelanggan</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card py-4">
                    <i class="bi bi-truck text-warning fs-1"></i>
                    <h3 class="fw-bold mt-2">5000+</h3>
                    <p class="text-muted mb-0">Pengiriman</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3">
                <div class="card py-4">
                    <i class="bi bi-calendar-check text-info fs-1"></i>
                    <h3 class="fw-bold mt-2">17+</h3>
                    <p class="text-muted mb-0">Tahun</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Kategori Produk</h2>
            <p class="text-muted">Temukan berbagai kategori camilan favorit Anda</p>
        </div>
        <div class="row justify-content-center">
            <?php while ($cat = $categories_query->fetch_assoc()): ?>
            <div class="col-lg-3 col-md-4 col-6 mb-4">
                <a href="products.php?kategori=<?= $cat['id'] ?>" class="text-decoration-none">
                    <div class="card text-center py-4 h-100">
                        <div class="card-body">
                            <i class="bi bi-box2-heart text-primary fs-1"></i>
                            <h5 class="mt-3 mb-2"><?= htmlspecialchars($cat['nama_kategori']) ?></h5>
                            <span class="badge bg-secondary"><?= $cat['total_products'] ?> Produk</span>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="py-5" id="featured">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1">Produk Terbaru</h2>
                <p class="text-muted mb-0">Camilan terbaru dari Toko D'Snack</p>
            </div>
            <a href="products.php" class="btn btn-outline-primary">
                Lihat Semua <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="row">
            <?php while ($product = $featured_query->fetch_assoc()): ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card product-card h-100">
                    <?php if ($product['gambar'] && file_exists("uploads/products/" . $product['gambar'])): ?>
                    <img src="uploads/products/<?= $product['gambar'] ?>" class="card-img-top" alt="<?= htmlspecialchars($product['nama_barang']) ?>">
                    <?php else: ?>
                    <img src="https://via.placeholder.com/300x200?text=<?= urlencode($product['nama_barang']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['nama_barang']) ?>">
                    <?php endif; ?>
                    
                    <div class="card-body">
                        <span class="badge badge-category mb-2"><?= htmlspecialchars($product['nama_kategori'] ?? 'Lainnya') ?></span>
                        <h6 class="card-title mb-2"><?= htmlspecialchars($product['nama_barang']) ?></h6>
                        <p class="price-tag mb-2"><?= formatRupiah($product['harga']) ?></p>
                        <p class="text-muted small mb-3">
                            <i class="bi bi-box"></i> Stok: <?= $product['stok'] > 0 ? $product['stok'] : '<span class="text-danger">Habis</span>' ?>
                        </p>
                        <div class="d-grid gap-2">
                            <a href="product-detail.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <?php if ($product['stok'] > 0): ?>
                            <form action="cart-action.php" method="POST">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="bi bi-cart-plus"></i> Tambah
                                </button>
                            </form>
                            <?php else: ?>
                            <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Keunggulan berbelanja di Toko D'Snack</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-award text-primary fs-2"></i>
                    </div>
                    <h5>Kualitas Terjamin</h5>
                    <p class="text-muted">Produk berkualitas dengan bahan pilihan dan proses produksi higienis.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-truck text-success fs-2"></i>
                    </div>
                    <h5>Pengiriman Cepat</h5>
                    <p class="text-muted">Layanan pengiriman cepat ke seluruh Indonesia dengan packing aman.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-headset text-warning fs-2"></i>
                    </div>
                    <h5>Layanan 24/7</h5>
                    <p class="text-muted">Tim support kami siap membantu kapanpun Anda membutuhkan.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
    <div class="container text-center text-white">
        <h2 class="fw-bold mb-3">Siap Berbelanja?</h2>
        <p class="lead mb-4">Daftar sekarang dan dapatkan penawaran menarik dari kami!</p>
        <?php if (!isLoggedIn()): ?>
        <a href="register.php" class="btn btn-light btn-lg px-5">
            <i class="bi bi-person-plus"></i> Daftar Sekarang
        </a>
        <?php else: ?>
        <a href="products.php" class="btn btn-light btn-lg px-5">
            <i class="bi bi-cart"></i> Belanja Sekarang
        </a>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

<?php
/**
 * Halaman Daftar Produk - Toko D'Snack
 */
require_once 'includes/config.php';

$pageTitle = 'Produk';

// Get filter parameters
$search = escape($_GET['search'] ?? '');
$kategori = (int)($_GET['kategori'] ?? 0);
$sort = escape($_GET['sort'] ?? 'newest');

// Build query
$where = "WHERE b.status = 'active'";
if ($search) {
    $where .= " AND (b.nama_barang LIKE '%$search%' OR b.deskripsi LIKE '%$search%')";
}
if ($kategori) {
    $where .= " AND b.kategori_id = $kategori";
}

// Sort
switch($sort) {
    case 'price_low':
        $orderBy = 'b.harga ASC';
        break;
    case 'price_high':
        $orderBy = 'b.harga DESC';
        break;
    case 'name':
        $orderBy = 'b.nama_barang ASC';
        break;
    default:
        $orderBy = 'b.created_at DESC';
}

// Get products
$products_query = $conn->query("SELECT b.*, k.nama_kategori FROM barang b 
    LEFT JOIN kategori k ON b.kategori_id = k.id 
    $where 
    ORDER BY $orderBy");

// Get categories for filter
$categories_query = $conn->query("SELECT * FROM kategori ORDER BY nama_kategori");

require_once 'includes/header.php';
?>

<!-- Page Header -->
<section class="bg-white py-4 mb-4">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                <li class="breadcrumb-item active">Produk</li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-0">Daftar Produk</h2>
        <p class="text-muted">Temukan berbagai camilan tradisional lezat</p>
    </div>
</section>

<section class="py-4">
    <div class="container">
        <div class="row">
            <!-- Sidebar Filter -->
            <div class="col-lg-3 mb-4">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-funnel"></i> Filter Produk
                    </div>
                    <div class="card-body">
                        <form action="" method="GET">
                            <!-- Search -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Cari Produk</label>
                                <input type="text" class="form-control" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Nama produk...">
                            </div>
                            
                            <!-- Category -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kategori</label>
                                <select class="form-select" name="kategori">
                                    <option value="">Semua Kategori</option>
                                    <?php while ($cat = $categories_query->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>" <?= $kategori == $cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['nama_kategori']) ?>
                                    </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            
                            <!-- Sort -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Urutkan</label>
                                <select class="form-select" name="sort">
                                    <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Terbaru</option>
                                    <option value="price_low" <?= $sort == 'price_low' ? 'selected' : '' ?>>Harga Terendah</option>
                                    <option value="price_high" <?= $sort == 'price_high' ? 'selected' : '' ?>>Harga Tertinggi</option>
                                    <option value="name" <?= $sort == 'name' ? 'selected' : '' ?>>Nama A-Z</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> Terapkan Filter
                            </button>
                            
                            <?php if ($search || $kategori || $sort != 'newest'): ?>
                            <a href="products.php" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="bi bi-x"></i> Reset Filter
                            </a>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
                
                <!-- Quick Categories -->
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <i class="bi bi-grid"></i> Kategori
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="products.php" class="list-group-item list-group-item-action <?= !$kategori ? 'active' : '' ?>">
                            Semua Produk
                        </a>
                        <?php 
                        $categories_query->data_seek(0);
                        while ($cat = $categories_query->fetch_assoc()): 
                        ?>
                        <a href="products.php?kategori=<?= $cat['id'] ?>" class="list-group-item list-group-item-action <?= $kategori == $cat['id'] ? 'active' : '' ?>">
                            <?= htmlspecialchars($cat['nama_kategori']) ?>
                        </a>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="col-lg-9">
                <?php if ($search): ?>
                <div class="alert alert-info">
                    <i class="bi bi-search"></i> Hasil pencarian untuk: <strong>"<?= htmlspecialchars($search) ?>"</strong>
                    (<?= $products_query->num_rows ?> produk ditemukan)
                </div>
                <?php endif; ?>
                
                <?php if ($products_query->num_rows > 0): ?>
                <div class="row">
                    <?php while ($product = $products_query->fetch_assoc()): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card product-card h-100">
                            <?php if ($product['gambar'] && file_exists("uploads/products/" . $product['gambar'])): ?>
                            <img src="uploads/products/<?= $product['gambar'] ?>" class="card-img-top" alt="<?= htmlspecialchars($product['nama_barang']) ?>">
                            <?php else: ?>
                            <img src="https://via.placeholder.com/300x200?text=<?= urlencode($product['nama_barang']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['nama_barang']) ?>">
                            <?php endif; ?>
                            
                            <?php if ($product['stok'] <= 0): ?>
                            <span class="position-absolute top-0 end-0 badge bg-danger m-2">Habis</span>
                            <?php elseif ($product['stok'] <= 10): ?>
                            <span class="position-absolute top-0 end-0 badge bg-warning m-2">Stok Terbatas</span>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <span class="badge badge-category mb-2"><?= htmlspecialchars($product['nama_kategori'] ?? 'Lainnya') ?></span>
                                <h6 class="card-title mb-2"><?= htmlspecialchars($product['nama_barang']) ?></h6>
                                <p class="price-tag mb-2"><?= formatRupiah($product['harga']) ?></p>
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-box"></i> Stok: <?= $product['stok'] > 0 ? $product['stok'] : '<span class="text-danger">Habis</span>' ?>
                                    <?php if ($product['berat']): ?>
                                    | <i class="bi bi-speedometer"></i> <?= $product['berat'] ?>g
                                    <?php endif; ?>
                                </p>
                                <div class="d-grid gap-2">
                                    <a href="product-detail.php?id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-eye"></i> Lihat Detail
                                    </a>
                                    <?php if ($product['stok'] > 0): ?>
                                    <form action="cart-action.php" method="POST">
                                        <input type="hidden" name="action" value="add">
                                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary btn-sm w-100">
                                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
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
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Tidak ada produk ditemukan</h4>
                    <p class="text-muted">Coba ubah filter atau kata kunci pencarian Anda</p>
                    <a href="products.php" class="btn btn-primary">Lihat Semua Produk</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

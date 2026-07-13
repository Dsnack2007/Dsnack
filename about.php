<?php
/**
 * Halaman Tentang Kami - Toko D'Snack
 */
require_once 'includes/config.php';
$pageTitle = 'Tentang Kami';
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section" style="padding: 60px 0;">
    <div class="container text-center">
        <h1 class="display-5 fw-bold mb-3">Tentang Toko D'Snack</h1>
        <p class="lead">Makanan Ringan Tradisional Berkualitas Sejak 2007</p>
    </div>
</section>

<!-- About Content -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1599490659213-e2b9527bd087?w=600" alt="Toko D'Snack" class="img-fluid rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <h2 class="fw-bold mb-4">Sejarah Kami</h2>
                <p class="text-muted">
                    Toko D'Snack didirikan pada tanggal 4 Juni 2007, berawal dari kecintaan terhadap makanan ringan tradisional Indonesia. 
                    Kami memulai bisnis ini dengan misi untuk melestarikan dan memperkenalkan berbagai camilan tradisional kepada generasi muda.
                </p>
                <p class="text-muted">
                    Dengan komitmen pada kualitas dan cita rasa autentik, kami memproduksi berbagai macam snack tradisional seperti 
                    Kuping Gajah, Pisang Nangka, Emping Jagung, Marning Jagung, Opak Medan, dan masih banyak lagi.
                </p>
                <p class="text-muted">
                    Seiring berjalannya waktu, Toko D'Snack terus berkembang dan kini hadir secara online untuk memudahkan pelanggan 
                    di seluruh Indonesia menikmati produk-produk kami.
                </p>
            </div>
        </div>
        
        <!-- Vision Mission -->
        <div class="row mb-5">
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-primary">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-eye fs-4"></i>
                            </div>
                            <h4 class="mb-0">Visi</h4>
                        </div>
                        <p class="text-muted mb-0">
                            Menjadi toko makanan ringan tradisional terdepan yang mampu melestarikan cita rasa autentik Indonesia 
                            sekaligus mengembangkan inovasi untuk menjangkau pasar yang lebih luas.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-success">
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                <i class="bi bi-bullseye fs-4"></i>
                            </div>
                            <h4 class="mb-0">Misi</h4>
                        </div>
                        <ul class="text-muted mb-0">
                            <li>Menyediakan produk makanan ringan berkualitas tinggi</li>
                            <li>Memberikan pelayanan terbaik kepada pelanggan</li>
                            <li>Memperluas jangkauan pasar melalui platform digital</li>
                            <li>Melestarikan resep tradisional warisan leluhur</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Struktur Organisasi</h2>
            <p class="text-muted">Tim kami yang berdedikasi</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-person fs-2"></i>
                        </div>
                        <h6 class="fw-bold">Owner</h6>
                        <p class="text-muted small mb-0">Pemilik & Pengambil Keputusan</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-cash-stack fs-2"></i>
                        </div>
                        <h6 class="fw-bold">Bendahara</h6>
                        <p class="text-muted small mb-0">Pengelolaan Keuangan</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="bg-warning text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-box-seam fs-2"></i>
                        </div>
                        <h6 class="fw-bold">Bagian Gudang</h6>
                        <p class="text-muted small mb-0">Pengelolaan Stok Barang</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="bg-info text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-truck fs-2"></i>
                        </div>
                        <h6 class="fw-bold">Kurir</h6>
                        <p class="text-muted small mb-0">Pengiriman Barang</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Hubungi Kami</h2>
            <p class="text-muted">Kami siap melayani Anda</p>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-geo-alt text-primary fs-1 mb-3"></i>
                        <h5>Alamat</h5>
                        <p class="text-muted mb-0">Jl. Snack No. 123<br>Jakarta, Indonesia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-telephone text-success fs-1 mb-3"></i>
                        <h5>Telepon</h5>
                        <p class="text-muted mb-0">081234567890<br>Senin - Sabtu: 08.00 - 17.00</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="bi bi-envelope text-warning fs-1 mb-3"></i>
                        <h5>Email</h5>
                        <p class="text-muted mb-0">info@dsnack.com<br>cs@dsnack.com</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>

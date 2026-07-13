<?php
/**
 * Aksi Keranjang - Toko D'Snack
 * Handles: add, update, remove, clear
 */
require_once 'includes/config.php';

if (!isLoggedIn()) {
    $_SESSION['error'] = 'Silakan login terlebih dahulu!';
    redirect('login.php');
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

switch ($action) {
    case 'add':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if (!$product_id || $quantity < 1) {
            $_SESSION['error'] = 'Data tidak valid!';
            redirect('products.php');
        }
        
        // Check product exists and has stock
        $product = $conn->query("SELECT * FROM barang WHERE id = $product_id AND status = 'active'")->fetch_assoc();
        
        if (!$product) {
            $_SESSION['error'] = 'Produk tidak ditemukan!';
            redirect('products.php');
        }
        
        if ($product['stok'] < $quantity) {
            $_SESSION['error'] = 'Stok tidak mencukupi!';
            redirect("product-detail.php?id=$product_id");
        }
        
        // Check if already in cart
        $existing = $conn->query("SELECT * FROM keranjang WHERE user_id = $user_id AND barang_id = $product_id")->fetch_assoc();
        
        if ($existing) {
            // Update quantity
            $new_qty = $existing['jumlah'] + $quantity;
            if ($new_qty > $product['stok']) {
                $new_qty = $product['stok'];
            }
            $conn->query("UPDATE keranjang SET jumlah = $new_qty WHERE id = {$existing['id']}");
            $_SESSION['success'] = 'Jumlah produk di keranjang diperbarui!';
        } else {
            // Add new item
            $conn->query("INSERT INTO keranjang (user_id, barang_id, jumlah) VALUES ($user_id, $product_id, $quantity)");
            $_SESSION['success'] = 'Produk berhasil ditambahkan ke keranjang!';
        }
        
        redirect($_SERVER['HTTP_REFERER'] ?? 'cart.php');
        break;
        
    case 'update':
        $cart_id = (int)($_POST['cart_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if (!$cart_id || $quantity < 1) {
            $_SESSION['error'] = 'Data tidak valid!';
            redirect('cart.php');
        }
        
        // Verify ownership and get product info
        $cart_item = $conn->query("SELECT k.*, b.stok FROM keranjang k 
            JOIN barang b ON k.barang_id = b.id 
            WHERE k.id = $cart_id AND k.user_id = $user_id")->fetch_assoc();
        
        if (!$cart_item) {
            $_SESSION['error'] = 'Item tidak ditemukan!';
            redirect('cart.php');
        }
        
        if ($quantity > $cart_item['stok']) {
            $quantity = $cart_item['stok'];
            $_SESSION['error'] = 'Jumlah disesuaikan dengan stok yang tersedia!';
        }
        
        $conn->query("UPDATE keranjang SET jumlah = $quantity WHERE id = $cart_id");
        $_SESSION['success'] = 'Keranjang diperbarui!';
        redirect('cart.php');
        break;
        
    case 'remove':
        $cart_id = (int)($_POST['cart_id'] ?? 0);
        
        if (!$cart_id) {
            $_SESSION['error'] = 'Data tidak valid!';
            redirect('cart.php');
        }
        
        // Verify ownership
        $conn->query("DELETE FROM keranjang WHERE id = $cart_id AND user_id = $user_id");
        $_SESSION['success'] = 'Produk dihapus dari keranjang!';
        redirect('cart.php');
        break;
        
    case 'clear':
        $conn->query("DELETE FROM keranjang WHERE user_id = $user_id");
        $_SESSION['success'] = 'Keranjang dikosongkan!';
        redirect('cart.php');
        break;
        
    default:
        redirect('cart.php');
}

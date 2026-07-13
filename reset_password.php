<?php
/**
 * Reset Password - Toko D'Snack
 * Hapus file ini setelah digunakan!
 */
require_once 'includes/config.php';

// Generate password hash
$admin_password = password_hash('admin', PASSWORD_DEFAULT);
$user_password = password_hash('user', PASSWORD_DEFAULT);

// Update password admin
$result1 = $conn->query("UPDATE users SET password = '$admin_password' WHERE username = 'admin'");

// Update password user
$result2 = $conn->query("UPDATE users SET password = '$user_password' WHERE username = 'user'");

// Cek apakah user ada
$check_admin = $conn->query("SELECT * FROM users WHERE username = 'admin'");
$check_user = $conn->query("SELECT * FROM users WHERE username = 'user'");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Toko D'Snack</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">✅ Reset Password Berhasil</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr>
                                    <th>Role</th>
                                    <th>Username</th>
                                    <th>Password</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge bg-danger">Admin</span></td>
                                    <td><strong>admin</strong></td>
                                    <td><strong>admin</strong></td>
                                    <td>
                                        <?php if ($check_admin && $check_admin->num_rows > 0): ?>
                                            <span class="badge bg-success">✓ Ready</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">✗ User tidak ditemukan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-primary">Customer</span></td>
                                    <td><strong>user</strong></td>
                                    <td><strong>user</strong></td>
                                    <td>
                                        <?php if ($check_user && $check_user->num_rows > 0): ?>
                                            <span class="badge bg-success">✓ Ready</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning">✗ User tidak ditemukan</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        
                        <div class="alert alert-warning">
                            <strong>⚠️ Penting:</strong> Hapus file <code>reset_password.php</code> ini setelah selesai digunakan demi keamanan!
                        </div>
                        
                        <div class="d-grid gap-2">
                            <a href="login.php" class="btn btn-primary btn-lg">
                                🔐 Coba Login Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

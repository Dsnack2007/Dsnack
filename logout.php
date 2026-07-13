<?php
/**
 * Logout - Toko D'Snack
 */
session_start();
session_destroy();
header('Location: index.php');
exit();

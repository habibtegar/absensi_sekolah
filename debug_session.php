<?php
require_once 'app/config/config.php';
echo "USER FOTO: " . ($_SESSION['user_foto'] ?? 'NOT SET') . "<br>";
echo "USER DATA: <pre>";
print_r(AuthController::user());
echo "</pre>";
echo "ALL SESSION: <pre>";
print_r($_SESSION);
echo "</pre>";

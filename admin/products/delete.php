<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashError('Invalid security token.');
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

$db = getDB();

// Fetch product + related images
$product = $db->prepare('SELECT * FROM products WHERE id = ?');
$product->execute([$id]);
$product = $product->fetch();

if (!$product) {
    flashError('Product not found.');
    header('Location: index.php');
    exit;
}

// Delete gallery images from filesystem
$images = $db->prepare('SELECT image FROM product_images WHERE product_id = ?');
$images->execute([$id]);
foreach ($images->fetchAll() as $img) {
    deleteUploadedImage($img['image']);
}

// Delete main image
if ($product['main_image']) {
    deleteUploadedImage($product['main_image']);
}

// Delete DB rows (specs and images cascade via FK, but we'll be explicit)
$db->prepare('DELETE FROM product_specs  WHERE product_id = ?')->execute([$id]);
$db->prepare('DELETE FROM product_images WHERE product_id = ?')->execute([$id]);
$db->prepare('DELETE FROM products       WHERE id = ?')        ->execute([$id]);

flashSuccess('Product deleted successfully.');
header('Location: index.php');
exit;

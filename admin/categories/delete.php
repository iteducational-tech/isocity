<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    flashError('Invalid security token.');
    header('Location: index.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$db  = getDB();
$cat = $db->prepare('SELECT * FROM categories WHERE id = ?');
$cat->execute([$id]);
$cat = $cat->fetch();

if (!$cat) { flashError('Category not found.'); header('Location: index.php'); exit; }

if ($cat['image']) deleteUploadedImage($cat['image']);
// Products will have category_id set to NULL via FK ON DELETE SET NULL
$db->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);

flashSuccess('Category deleted.');
header('Location: index.php');
exit;

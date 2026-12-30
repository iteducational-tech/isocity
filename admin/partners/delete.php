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
$db = getDB();

$partner = $db->prepare('SELECT * FROM partners WHERE id = ?');
$partner->execute([$id]);
$partner = $partner->fetch();

if (!$partner) { flashError('Partner not found.'); header('Location: index.php'); exit; }

if ($partner['logo']) deleteUploadedImage($partner['logo']);
$db->prepare('DELETE FROM partners WHERE id = ?')->execute([$id]);

flashSuccess('Partner deleted.');
header('Location: index.php');
exit;

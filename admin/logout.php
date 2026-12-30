<?php
require_once __DIR__ . '/../app/helpers/auth.php';
adminLogout();
header('Location: login.php');
exit;

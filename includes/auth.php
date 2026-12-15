<?php
require_once __DIR__ . '/functions.php';

if (empty($_SESSION['admin_id'])) {
    setFlash('danger', 'Silakan login terlebih dahulu.');
    redirect(basePath() . 'auth/login.php');
}

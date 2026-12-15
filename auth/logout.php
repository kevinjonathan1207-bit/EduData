<?php
require_once __DIR__ . '/../includes/functions.php';

$_SESSION = [];
session_regenerate_id(true);
setFlash('success', 'Anda berhasil keluar.');
redirect('login.php');

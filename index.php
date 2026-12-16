<?php require_once 'koneksi.php'; header('Location: '.(empty($_SESSION['admin_id'])?'login.php':'dashboard.php')); exit;

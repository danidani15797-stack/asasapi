<?php
function require_login(): void { if(empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; } }
function csrf_token(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')) { http_response_code(419); exit('Token keamanan tidak valid. Muat ulang halaman.'); } }
function e($value): string { return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8'); }

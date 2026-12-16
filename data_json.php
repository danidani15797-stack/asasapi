<?php
require_once 'koneksi.php'; header('Content-Type: application/json; charset=utf-8');
try { $rows=$pdo->query('SELECT id,kode_buku,judul,penulis,kategori,CAST(tahun_terbit AS CHAR) tahun_terbit,penerbit FROM books ORDER BY id DESC')->fetchAll(); echo json_encode($rows,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES); }
catch(Throwable $e) { http_response_code(500); echo json_encode(['error'=>'Gagal mengambil data buku.']); }

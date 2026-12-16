<?php
require_once 'koneksi.php'; require_login(); header('Content-Type: application/json; charset=utf-8');
function respond($data,$status=200){http_response_code($status);echo json_encode($data,JSON_UNESCAPED_UNICODE);exit;}
if($_SERVER['REQUEST_METHOD']!=='POST')respond(['error'=>'Metode tidak diizinkan.'],405); verify_csrf();
$f=[]; foreach(['kode_buku','judul','penulis','kategori','tahun_terbit','penerbit'] as $k)$f[$k]=trim($_POST[$k]??'');
if(in_array('', $f,true)||strlen($f['kode_buku'])>20||strlen($f['judul'])>150||strlen($f['penulis'])>100||strlen($f['kategori'])>50||strlen($f['penerbit'])>100||!ctype_digit($f['tahun_terbit'])||(int)$f['tahun_terbit']<1000||(int)$f['tahun_terbit']>(int)date('Y')) respond(['error'=>'Periksa kembali kelengkapan dan format semua input.'],422);
try{$q=$pdo->prepare('INSERT INTO books(kode_buku,judul,penulis,kategori,tahun_terbit,penerbit) VALUES(?,?,?,?,?,?)');$q->execute([$f['kode_buku'],$f['judul'],$f['penulis'],$f['kategori'],$f['tahun_terbit'],$f['penerbit']]);respond(['success'=>true]);}catch(PDOException $e){respond(['error'=>$e->getCode()==='23000'?'Kode buku sudah digunakan.':'Gagal menyimpan data.'],400);}

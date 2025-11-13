<?php

$host   = 'localhost';
$port   = '5432';
$dbname = 'portofolio_ubaid';
$user   = 'postgres';
$pass   = 'Rahasiaku1';

ini_set('display_errors', 1);
error_reporting(E_ALL);

$connectionString = "host=$host port=$port dbname=$dbname user=$user password=$pass";
$koneksi = @pg_connect($connectionString);

if (!$koneksi) {
    die('Koneksi gagal: pastikan Postgres berjalan dan kredensial benar. pg_last_error: ' . pg_last_error());
}

pg_set_client_encoding($koneksi, 'UTF8');
?>
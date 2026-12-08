<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "bukutamu_db";
$koneksi = mysqli_connect($host, $user, $pass, $db);
//Host, username, password, nama database
if($koneksi == false) {
    die("Koneksi ke database gagal:");
}
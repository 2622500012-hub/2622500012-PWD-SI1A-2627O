<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_pwd_2622500012"
);

if (!$koneksi) {
    die("Koneksi ke basis data gagal.");
}

echo "Koneksi berhasil!";
?>
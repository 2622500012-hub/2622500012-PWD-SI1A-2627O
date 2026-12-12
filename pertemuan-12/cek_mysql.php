<?php
$koneksi = mysqli_connect(
    "127.0.0.1",
    "root",
    "",
    "",
    3306
);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

echo "Koneksi MySQL berhasil!<br><br>";

$query = mysqli_query($koneksi, "SHOW DATABASES");

while ($data = mysqli_fetch_row($query)) {
    $namaDatabase = $data[0];

    echo "Nama: [" . htmlspecialchars($namaDatabase) . "]<br>";
    echo "Kode HEX: " . bin2hex($namaDatabase) . "<br>";

    if (trim($namaDatabase) === "db_pwd_2622500012") {
        echo "<strong>Database ditemukan!</strong><br>";

        try {
            mysqli_select_db($koneksi, $namaDatabase);
            echo "<strong>Database berhasil dipilih!</strong>";
        } catch (mysqli_sql_exception $e) {
            echo "Gagal memilih database: " .
                htmlspecialchars($e->getMessage());
        }
    }

    echo "<hr>";
}
?>
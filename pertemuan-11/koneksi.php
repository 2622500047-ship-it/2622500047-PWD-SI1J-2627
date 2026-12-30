<?php
$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_kontak_2622500047"
);

if (!$koneksi) { 
    die("koneksi gagal: " .
mysqli_connect_error());
}
?>
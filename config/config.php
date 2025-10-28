<?php
$koneksi = mysqli_connect("localhost", "xirpl1-18", "3087045478", "db_xirpl1-18_2");

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>

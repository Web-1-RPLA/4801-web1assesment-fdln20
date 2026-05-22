<?php
require_once "koneksi.php";

$kodeB = mysqli_real_escape_string($conn,$_POST['kode']);
$namaB = mysqli_real_escape_string($conn, $_POST['judul']);
$pengarangB = mysqli_real_escape_string($conn, $_POST['pengarang']);
$tahun = mysqli_real_escape_string($conn,  $_POST['tt']);
$jumlah = mysqli_real_escape_string($conn, $_POST['jt']);

$sql = "INSERT INTO buku (id, kode_buku, judul, pengarang, tahun_terbit, jumlah_stok) 
        VALUES ('$kodeB' , '$namaB' , '$pengarangB' , '$tahun' , '$jumlah')";

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=index.php");
    echo "<P>Data berhasil disimpan.</p>";
}
else {
    echo "<p>Ups, data gagal disimpan :(</p>";
}
?>














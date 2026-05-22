<?php
require_once "koneksi.php";

$nama = mysqli_real_escape_string($conn,$_POST['nama']);
$nim = mysqli_real_escape_string($conn, $_POST['nim']);
$jurusan =mysqli_real_escape_string($conn,  $_POST['jurusan']);
$telp = mysqli_real_escape_string($conn, $_POST['telp']);

$sql = "INSERT INTO anggota (nama, nim_nip, jurusan_prodi, no_telepon) 
        VALUES ('$nama' , '$nim' , '$jurusan' , '$telp')";

if (mysqli_query($conn, $sql)) {
    header("refresh:3;url=index.php");
    echo "<P>Data berhasil disimpan.</p>";
}
else {
    echo "<p>Ups, data gagal disimpan :(</p>";
}
?>














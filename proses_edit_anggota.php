<?php

require_once "koneksi.php";

$sql = "UPDATE berita SET

        nama='$_POST[nama]',
        nim='$_POST[nim]',
        jurusan='$_POST[jurusan]',
        telp='$_POST[telp]'

        WHERE id=$_GET[id]";

if(mysqli_query($conn, $sql)){

    header("refresh:2;url=index.php");

    echo "<p>Data berhasil disimpan.</p>";

} else {

    echo "<p>Ups, data gagal disimpan :(</p>";

}

?>
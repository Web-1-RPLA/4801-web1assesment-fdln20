<?php

require_once "koneksi.php";

$sql = "SELECT * FROM berita WHERE id=$_GET[id]";

$result = mysqli_query($conn, $sql);

$data = mysqli_fetch_array($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Edit Berita</title>

</head>


<body>
     <h1 style="color:blue; text-align:center;">
        Edit
    </h1>
</body>

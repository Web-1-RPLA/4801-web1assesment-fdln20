<!DOCTYPE html>

<html lang="eng">


    <head>
        <
        <title>Fadlan setiadi 607062500057</title>
        <style>

            table, th {
             border: 1px solid black;
             border-collapse: collapse;
            }
        </style>

    </head>

    <body style="background-color: #904747;">


        <a href="index.php">Home</a><br>


        <h1>Data Anggota</h1>

        <a href="tambahAnggota.php">Tambah Anggota</a><br>

        
       <table>
           <tr>
            <th>id</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>No.Telpon</th>
            <th>aksi</th>
           </tr>


       </table>
       <?php
       require_once "koneksi.php";

       $sql = "SELECT * FROM anggota ORDER BY id DESC";
       $result = mysqli_query($conn, $sql);

         if(!$result) {
        die("Error: " . mysqli_error($conn));
    }
    
    if (mysqli_num_rows($result) > 0) {
    ?>
     <table>
        <tr>
            <th>Nama.</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>No.Telpon</th>
        </tr>
    <?php
    $nomor = 0;
    while ($row = mysqli_fetch_array($result)) {
        $nomor++;
    ?>
     <tr>
        <td><b><?php echo $row[1] ?></td>
        <td><b><?php echo $row[2]; ?></b>
        <br/><?php echo $row[3]; ?></td>
        <td><?php echo $row[4]; ?></td>
    </tr>
    <?php
    }
     ?>
    </table>
    <?php
    } else{
        echo '<div class="empty-message">Data tabel atau diary kosong</div>';
    }
    ?>
    



       


     
    </body>
</html>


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

    <body style="background-color: blue;">
        
        <a href="index.php">Home</a><br>
        <h1>Buku</h1>
        <a href="tambahBuku.php">Tambah Buku</a><br>

         <?php
       require_once "koneksi.php";

       $sql = "SELECT * FROM buku ORDER BY id DESC";
       $result = mysqli_query($conn, $sql);

         if(!$result) {
        die("Error: " . mysqli_error($conn));
         }

    ?>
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

        
        


    </body>

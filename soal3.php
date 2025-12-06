<?php
     $conn = new mysqli("localhost", "root", "", "testdb");

     $nama = $_GET['nama'] ?? '';
     $alamat = $_GET['alamat'] ?? '';
     $hobi = $_GET['hobi'] ?? '';

     $where = [];

     if (!empty($nama)) {
          $where[] = "p.nama LIKE '%" . $conn->real_escape_string($nama) . "%'";
     }

     if (!empty($alamat)) {
          $where[] = "p.alamat LIKE '%" . $conn->real_escape_string($alamat) . "%'";
     }

     if (!empty($hobi)) {
          $where[] = "p.id IN (
               SELECT person_id FROM hobi 
               WHERE hobi LIKE '%" . $conn->real_escape_string($hobi) . "%'
          )";
     }

     $whereSql = "";
     if (!empty($where)) {
          $whereSql = "WHERE " . implode(" AND ", $where);
     }

     $sql = "
          SELECT p.id, p.nama, p.alamat, 
               GROUP_CONCAT(h.hobi SEPARATOR ', ') AS hobinya
          FROM person p
          LEFT JOIN hobi h ON p.id = h.person_id
          $whereSql
          GROUP BY p.id
     ";

     $result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
     <head>
          <title>SOAL 3 - Person & Hobi</title>
          <style>
               table { 
                    border-collapse: collapse; margin-top: 10px; 
               }

               th, td { 
                    border:1px solid black; padding:5px 10px; 
               }

               .box { 
                    border:1px solid #000; padding:10px; width:300px; margin-top:20px;
               }
          </style>
     </head>
     <body>

          <h2>Data Person dan Hobinya</h2>

          <table>
               <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Hobi</th>
               </tr>

               <?php while ($row = $result->fetch_assoc()) { ?>
                    <tr>
                         <td><?= $row['nama'] ?></td>
                         <td><?= $row['alamat'] ?></td>
                         <td><?= $row['hobinya'] ?></td>
                    </tr>
               <?php } ?>
          </table>

          <div class="box">
               <form method="GET">
                    <label>Nama :</label><br>
                    <input type="text" name="nama" value="<?= $nama ?>"><br><br>

                    <label>Alamat :</label><br>
                    <input type="text" name="alamat" value="<?= $alamat ?>"><br><br>

                    <label>Hobi :</label><br>
                    <input type="text" name="hobi" value="<?= $hobi ?>"><br><br>

                    <button type="submit">SEARCH</button>
               </form>
          </div>

     </body>
</html>

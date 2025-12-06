<?php
     $step = isset($_POST['step']) ? intval($_POST['step']) : 1;

     $nama = $_POST['nama'] ?? '';
     $umur = $_POST['umur'] ?? '';
     $hobi = $_POST['hobi'] ?? '';
?>

<!DOCTYPE html>
<html>
     <head>
          <title>Soal 2</title>
          <style>
               .box {
                    border: 1px solid black;
                    width: 300px;
                    padding: 15px;
               }
               .input-box {
                    width: 150px;
                    height: 20px;
               }
               .btn {
                    margin-top: 10px;
               }
          </style>
     </head>
     <body>
          <?php
          // step 1
          if ($step == 1) {
          ?>
               <div class="box">
                    <form method="POST">
                         <b>Nama Anda :</b> <input type="text" name="nama" class="input-box" required>
                         <br><br>
                         <input type="hidden" name="step" value="2">
                         <button type="submit" class="btn">SUBMIT</button>
                    </form>
               </div>
          <?php
          }

          // step 2
          if ($step == 2) {
          ?>
               <div class="box">
                    <form method="POST">
                         <b>Umur Anda :</b> <input type="text" name="umur" class="input-box" required>
                         <br><br>

                         <!-- teruskan data sebelumnya -->
                         <input type="hidden" name="nama" value="<?= htmlspecialchars($nama) ?>">
                         <input type="hidden" name="step" value="3">

                         <button type="submit" class="btn">SUBMIT</button>
                    </form>
               </div>
          <?php
          }

          // step 3
          if ($step == 3) {
          ?>
               <div class="box">
                    <form method="POST">
                         <b>Hobi Anda :</b> <input type="text" name="hobi" class="input-box" required>
                         <br><br>

                         <input type="hidden" name="nama" value="<?= htmlspecialchars($nama) ?>">
                         <input type="hidden" name="umur" value="<?= htmlspecialchars($umur) ?>">
                         <input type="hidden" name="step" value="4">

                         <button type="submit" class="btn">SUBMIT</button>
                    </form>
               </div>
          <?php
          }

          // step 4
          if ($step == 4) {
          ?>
               <div class="box">
                    <b>Nama: </b><?= htmlspecialchars($nama) ?><br>
                    <b>Umur: </b><?= htmlspecialchars($umur) ?><br>
                    <b>Hobi: </b><?= htmlspecialchars($hobi) ?><br>
               </div>
          <?php
          }
          ?>

     </body>
</html>

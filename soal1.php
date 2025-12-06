<style>
     table {
          border-collapse: collapse; 
     }
     td {
          width: 40px;
          height: 30px;
          text-align: center;
          border: 1px solid black;
     }
</style>

<?php
     $jml = isset($_GET['jml']) ? intval($_GET['jml']) : 0;
     echo "<table>";

     for ($a = $jml; $a > 0; $a--) {
          $total = array_sum(range(1, $a));

          echo "<tr>";
          echo "<td colspan='$jml'><b>TOTAL: $total</b></td>";
          echo "</tr>";
          echo "<tr>";

          for ($b = $a; $b > 0; $b--) {
               echo "<td>$b</td>";
          }

          for ($empty = 0; $empty < ($jml - $a); $empty++) {
               echo "<td></td>";
          }

          echo "</tr>";
     }

     echo "</table>";
?>


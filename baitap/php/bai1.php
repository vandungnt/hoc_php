<!DOCTYPE html>
<html>
<body>
    <h1>Tài liệu học Lập trình Web</h1>
    <?php
         echo "<hr>";
    ?>
    <p>Tài liệu học HTML<p>
    <p>Tài liệu học CSS</p>
    <?php
         echo "<h2>Tài liệu học JavaScript</h2>";
         echo "<h3>Tài liệu học MySQL</h3>";
         echo "<h4>Tài liệu học PHP</h4>";
    ?>
    <hr>
    <?php
    $text = "Từ cơ bản" . " " . "đến nâng cao";
    echo $text;
    ?>

    <?php
        function showValue()
        {
          $a=5;
          echo $a; //phạm vi cục bộ
        }
          Test(); //->5
          echo $a; //không có
     ?>
     <!-- $a = 1;
     $b = 2;
     function Sum()
     {
          global $a, $b;
          $b = $a + $b;
     }
     Sum();
     echo $b; //3 -->
</body>
</html>
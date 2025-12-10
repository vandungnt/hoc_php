<?php
echo "<h2>In dãy số từ 1 đến 100</h2>";
for($i=1;$i<=100;$i++){
    if ($i % 2 == 0) {
        ?>
        <b style = 'color:red'><?php 
            echo $i;
        ?>
        <?php
    } else {
        ?>
        <b style = 'color:green; font-style: italic'>
        <?php 
            echo $i;
        ?>
        <?php
    }
}
?>
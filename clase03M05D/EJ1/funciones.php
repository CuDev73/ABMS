<?php


function tabla($num){

    echo '<table border="1" style="border-collapse:collapse;">';
    echo '<tr><th colspan = "2">TABLA DEL'.$num.'</th></tr>';



    for($i=1;$i<=10;$i++){
        
        echo "<tr>";
        echo "<td>".$num."x".$i."</td>";
        echo "<td>".$num*$i."</td>";
        echo "</tr>";
    }

    echo '</table>';

    
}

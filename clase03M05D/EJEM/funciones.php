<?php


function tabla($num){

    echo '<table border="1" style="border-collapse:collapse;margin:center;">';
    echo '<tr><th colspan = "2">TABLA DEL'.$num.'</th></tr>';



    for($i=1;$i<=10;$i++){
        fila($num,$i);
    }

    echo '</table>';

}

function fila($num,$i){
    $mul = $num * $i;
    echo "<tr>";
    echo '<td style="text-align:center;">'.$num."x".$i."</td>";
    echo '<td style="text-align:center;">'.$mul."</td>";
    echo "</tr>";
}

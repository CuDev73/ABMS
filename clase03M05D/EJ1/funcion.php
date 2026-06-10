<?php

function tabla($cantidad){
    echo '<tr><th> TABLA DEL '.$cantidad .' </th><th> RESULTADO </th></tr>';
    for($i = 1;$i <= 100;$i++){
    
        echo '<tr>';
        echo '<td>';

        echo $cantidad.'x'.$i ;

        echo '</td>';
        echo '<td>';

        echo $cantidad*$i ;

        echo '</td>';
        echo '</tr>';
    }
}

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */


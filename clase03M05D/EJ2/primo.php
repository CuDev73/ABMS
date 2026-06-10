
<html>
    <head>
        <meta charset="UTF-8">
        <title></title>
    </head>
    <body>
        <?php
            function primo($valor){
                $contador = 0;
                for($i = 1;$i<=$valor;$i++){
                    
                    $num = $valor%$i;
                    if($num == 0){
                        $contador = $contador + 1;
                        
                    }
                }
                if ($contador == 2){
                    echo "$valor - P";
                }else{
                    echo "$valor - NP";
                }
            }
            for ($i = 0 ; $i < 10000;$i++){
                echo "<br>";
                primo($i);
            }
        ?>
    </body>
</html>

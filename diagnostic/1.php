
<?php

$tab = [8000, 5000, 15000, 3000, 12000] ;
$total = 0;
$i=0;

$max = 0;
while(count($tab)> $i)
    {

        $total += $tab[$i];

        if($tab[$i]>$max){
            $max = $tab[$i];
        }
        $i++;
    }

    echo $max . " " . $total ;
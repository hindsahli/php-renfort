<?php
function formatPrix($centimes){
    return $centimes/100 ;
}

echo formatPrix(8000) ;
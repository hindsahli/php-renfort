<?php 
$infos = $_POST ;

function validation($num){
    if(filter_var($num, FILTER_VALIDATE_INT, ["options"=> ["min_range" => 1000 ,"max_range" => 50000]]) == true)
        return true ;
    return false;
}
if(!empty($infos['num']) && validation($infos['num']))
           echo $infos['num'];
else if ($_SERVER['REQUEST_METHOD'] == 'POST')
    echo "Invalid price";

?>

<!DOCTYPE html>
<html>
<body>
<form action="4.php" method="POST">
<input type="text" name="num"/>
<button type ="submit">submit </button>
</form>
</body>
</html>
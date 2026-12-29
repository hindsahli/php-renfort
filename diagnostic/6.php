<?php
require_once '5.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
$infos = $_POST ;

$modele = $infos['modele'];
$reference = $infos['reference'];
$prix = $infos['prix'];

if(!empty($infos['modele']) && !empty($infos['reference']) && !empty($infos['prix']))
{
    $stmt = $connection->prepare("INSERT INTO velos (modele, reference, prix_jour)
             VALUES (:modele, :reference, :prix)") ;
    $stmt->execute([':modele' => $modele ,
                    ':reference' => $reference ,
                    ':prix' => $prix
                  ]);

    header("Location: 5.php"); 
    exit;
}
}

?>

<!DOCTYPE html>
<html>
<body>
<form action="6.php" method="POST">
<label for="modele">modele</label>
<input type="text" id="modele" name="modele"/>

<label for="reference">reference</label>
<input type="text" id="reference" name="reference"/>

<label for="prix">prix</label>
<input type="prix" id="prix" name="prix"/>

<button type ="submit">submit </button>
</form>
</body>
</html>
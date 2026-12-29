<?php

//À faire : L’adresse edit.php?id=4 ouvre un formulaire avec le prix du vélo 4. 
// L’envoi enregistre le nouveau prix dans la base.

require '5.php' ;
// edit.php?id=4

$ID = null ;
if(isset($_GET['id']))
    {
    $ID = $_GET['id'] ;
    }
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $infos = $_POST ;
    if(!empty($infos['prix_jour']))
        {
            $stmt = $connection->prepare("UPDATE velos SET prix_jour = :prix_jour where id = :ID ");
            $stmt->execute([
                ':prix_jour' => $infos['prix_jour'] ,
                ':ID'  => $ID
            ]);
        }
        header("Location : 5.php");
        exit;
}


?>

<!DOCTYPE html>
<body>
    <h2>Modifier le prix du vélo  </h2>
        <form method="POST">
            <label>Prix par jour :</label>
            <input
                type="number"
                name="prix_jour" />
            <button type="submit">Modifier</button>
        </form>
</body>
</html>
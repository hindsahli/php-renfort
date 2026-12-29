<?php 
$dsn = 'mysql:host=localhost;dbname=velo_nador' ;
$user = 'root' ;
$passwd = 'Mysql123' ;
$connection = new PDO($dsn, $user, $passwd) ;

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $stmt = $connection->prepare("SELECT * FROM velos WHERE id = ?");
    $stmt->execute([$id]);

    $velo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (isset($_POST['prix_jour'])) {

        $prix = $_POST['prix_jour'];

        $stmt = $connection->prepare("UPDATE velos SET prix_jour = ? WHERE id = ?");
        $stmt->execute([$prix, $id]);

        echo "Prix modifié avec succès";

        $velo['prix_jour'] = $prix;
    }
}
?>

<!DOCTYPE html>
<body>
    <h1>Modifier velo</h1>
    <h2>Modifier le prix du vélo</h2>
        <form method="POST">
            <label>Prix par jour :</label>
            <input
                type="number"
                name="prix_jour"
                value="<?= htmlspecialchars($velo['prix_jour']) ?>"/>
            <button type="submit">Modifier</button>
        </form>
</body>
</html>
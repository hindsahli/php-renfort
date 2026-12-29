<?php
$dsn = 'mysql:host=localhost;dbname=velo_nador' ;
$user = 'root' ;
$passwd = 'Mysql123' ;
 $connection = new PDO($dsn, $user, $passwd) ;

$stmt = $connection->query("SELECT client, modele, prix_total FROM locations LEFT JOIN velos ON locations.velo_id = velos.id LIMIT 4") ;
$infos = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<body>
<table border="2">
    <thead>
        <td>client</td>
        <td>modele</td>
        <td>prix_total</td>
    </thead>
    <tbody>
        <?php foreach($infos as $info){ ?>
        <tr>
            <td><?= htmlspecialchars($info['client']) ?></td>
            <td><?= htmlspecialchars($info['modele']) ?></td>
            <td><?= htmlspecialchars($info['prix_total']) ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</body>
</html>
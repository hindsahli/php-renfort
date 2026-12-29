<?php 
$dsn = 'mysql:host=localhost;dbname=velo_nador' ;
$user = 'root' ;
$passwd = 'Mysql123' ;
 $connection = new PDO($dsn, $user, $passwd) ;

 $stmt = $connection->query("SELECT modele, reference, prix_jour FROM velos") ;
$infos = $stmt->fetchAll(PDO::FETCH_ASSOC);
 

?>
<!DOCTYPE html>
<html>
<body>
<table border="2">
    <thead>
        <td>modele</td>
        <td>reference</td>
        <td>prix_jour</td>
    </thead>
    <tbody>
        <?php foreach($infos as $info){ ?>
        <tr>
            <td><?= htmlspecialchars($info['modele']) ?></td>
            <td><?= htmlspecialchars($info['reference']) ?></td>
            <td><?= htmlspecialchars($info['prix_jour']) ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>
</body>
</html>


<?php

 require "../config/database.php";
    $succes="";
    $err="";
 
$sql = "SELECT sujets.id, sujets.titre, sujets.categorie, sujets.difficulte, formateurs.nom_prenom FROM sujets
INNER JOIN formateurs ON formateurs.id = sujets.formateur_id";
$stmt = $pdo-> prepare($sql);
$stmt ->execute();
$resulte=$stmt->fetchAll();


if(isset($_GET['deleted']) && $_GET['deleted']=="ok"){
     $succes="Sujet supprimé avec succès.";
}else if(isset($_GET['deleted']) && $_GET['deleted']=="notok"){
    $err="Ce sujet a déjà été présenté : il ne peut pas être supprimé.";
}

// suppression 
// if($_SERVER["REQUEST_METHOD"]=="POST"){
//     $id=$_POST["id"];
//     $sql=" SELECT COUNT(*) FROM sujets INNER JOIN presentations 
//     ON presentations.sujet_id=sujets.id WHERE sujets.id=$id";
//     $exit=$pdo->query($sql)->fetchColumn();
//     // echo "jkdgioze". $exit;
//     if($exit !=0){
//         $err="Ce sujet a déjà été présenté : il ne peut pas être supprimé.";
//         $succes="";
        
//     }else{
//         echo ("laa");
//         $sql="DELETE FROM sujets WHERE id=$id";
//         $stmt=$pdo->prepare($sql);
//         $stmt->execute();
//         $succes="Sujet supprimé avec succès.";
//         $err="";
//         header ("Location: index.php?deleted=ok");
//         exit;

//     };


// }


?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>

<!-- Message de succès -->
<?php if($succes!==""): ?>
    <div class="alert alert-success">
        <?= htmlspecialchars($succes) ?>
    </div>
<?php endif; ?>

<!-- Message d'erreur -->
<?php if($err !== ""): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($err) ?>
    </div>
<?php endif; ?>

<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resulte as $resulte):?>

            <?php
            switch ($resulte["difficulte"]) {
                case 1:
                    $difficulte = "Facile";
                    $class = "badge-green";
                    break;

                case 2:
                    $difficulte = "Moyenne";
                    $class = "badge-amber";
                    break;

                case 3:
                    $difficulte = "Difficile";
                    $class = "badge-red";
                    break;

            }
              ?>
            <tr>

                <td><?= htmlspecialchars($resulte["titre"])?></td>
                <td><span class="badge"><?= htmlspecialchars($resulte["categorie"])?></span></td>
                <td><span class="badge <?=htmlspecialchars($class)?>"><?=htmlspecialchars($difficulte)?></span></td>
                <td><?= htmlspecialchars($resulte["nom_prenom"])?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=<?=htmlspecialchars($resulte["id"])?>">Modifier</a>
                    <form method="post" action="./delete.php">
                        
                        <input type="hidden" name="id" value="<?=htmlspecialchars($resulte["id"])?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>
            <!-- <tr>
                <td>Les jointures SQL</td>
                <td><span class="badge">Base de données</span></td>
                <td><span class="badge badge-amber">Moyen</span></td>
                <td>Nadia Chraibi</td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../sujets/edit.php?id=2">Modifier</a>
                    <form method="post" action="#">
                        <input type="hidden" name="id" value="2">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr> -->
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

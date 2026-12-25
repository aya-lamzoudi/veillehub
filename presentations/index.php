<?php 
 require __DIR__ . "/../config/database.php";
  session_start();
    $succes="";
    $err="";
$sql = "SELECT presentations.id, presentations.date_presentation as date,ROUND(presentations.note) as note, presentations.feedback, 
apprenants.username, sujets.titre FROM presentations
LEFT JOIN sujets ON sujets.id = presentations.sujet_id
LEFT JOIN apprenants ON apprenants.id=presentations.apprenant_id";
$stmt = $pdo-> prepare($sql);
$stmt ->execute();
$presentations=$stmt->fetchAll();
// print_r($presentations);


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Présentations · VeilleHub</title>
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
        <h1>Présentations</h1>
        <p class="subtitle">Qui présente quelle veille, quand, et avec quelle note.</p>
    </div>
    <a class="btn" href="../presentations/create.php">+ Planifier une présentation</a>
</div>
<?php if(!empty($_SESSION["success"])):?>
<!-- Message de succès -->
<div class="alert alert-success"><?=$_SESSION["success"]?></div>

<?php session_unset(); endif;?>
<!-- Tableau des présentations -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Apprenant</th>
                <th>Sujet</th>
                <th>Note</th>
                <th>Feedback</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php  foreach($presentations as $presentation):?>
            <tr>
                <td><?= htmlspecialchars($presentation["date"])?></td>
                <td><?= htmlspecialchars($presentation["username"])?></td>
                <td><?= htmlspecialchars($presentation["titre"])?></td>
                <td><span class="badge badge-green <?php if(!isset($presentation["note"])) echo"badge-amber"?>"><?= $presentation["note"]? htmlspecialchars($presentation["note"] . "/20"):"Pas encore notée" ?></span></td>
                <td><?= htmlspecialchars($presentation["feedback"] ??"-")?></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../presentations/edit.php?id=<?= htmlspecialchars($presentation["id"])?>">Noter</a>
                    <form method="post" action="../presentations/delete.php">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($presentation["id"])?>">
                        <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
            <?php endforeach;?>

        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

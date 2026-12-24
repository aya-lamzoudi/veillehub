<?php 
  
  require __DIR__ . "/../config/database.php";

  $sql="SELECT * FROM apprenants";
  $apprenants= $pdo->query($sql)->fetchAll();
  $succes="";
  $err="";

  if(isset($_GET['deleted']) && $_GET['deleted']=="ok"){
     $succes="apprenant supprimé avec succès.";
  }

if(isset($_GET['update']) && $_GET['update']=="ok"){
     $succes="apprenant modifier avec succès.";
} 

if(isset($_GET['add']) && $_GET['add']=="ok"){
     $succes="apprenant ajouter avec succès.";
}elseif(isset($_GET['add']) && $_GET['add']=="existe"){
    $err="cette apprenant deja exit";
    
}


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>
<!-- Message d'erreur -->
<?php if($err !== ""): ?>
    <div class="alert alert-error">
        <?= htmlspecialchars($err) ?? ''?>
    </div>
<?php endif; ?>

<!-- Message de succès -->
 <?php if($succes !== ""):?>
<div class="alert alert-success"><?= htmlspecialchars($succes)?></div>
<?php endif;?>

<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>username</th>
                <!-- <th>Prénom</th> -->
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($apprenants as $apprenant):?>
            <tr>
                <td><?= htmlspecialchars($apprenant["username"])?></td>
                <!-- <td>Salma</td> -->
                <td><?= htmlspecialchars($apprenant["email"])?></td>
                <td><span class="badge"><?= htmlspecialchars($apprenant["classe"])?></span></td>
                <td class="actions">
                    <a class="btn btn-light btn-sm" href="../apprenants/edit.php?id=<?= htmlspecialchars($apprenant["id"])?>">Modifier</a>
                    <form method="post" action="../apprenants/delete.php">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($apprenant["id"])?>">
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

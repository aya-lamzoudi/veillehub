<?php
  require "./config/database.php";
    
         //   Statistiques
  $sql_apprenant="SELECT COUNT(*) FROM apprenants";
  $sql_sujet="SELECT COUNT(*) FROM sujets";
  $sql_presentation="SELECT COUNT(*) FROM presentations";
  $sql_moynne_note="SELECT ROUND(AVG(note),2) FROM presentations WHERE note IS NOT NULL";

  $number_apprenant=$pdo -> query($sql_apprenant) -> fetchColumn();
  $number_sujet=$pdo -> query($sql_sujet) -> fetchColumn();
  $number_presentation=$pdo -> query($sql_presentation) -> fetchColumn();
  $number_moynne_note=$pdo -> query($sql_moynne_note) -> fetchColumn();

    //   Top 3 des apprenants
 $sql="SELECT apprenants.username, presentations.note FROM apprenants
  INNER JOIN presentations ON presentations.apprenant_id = apprenants.id 
  ORDER BY presentations.note DESC LIMIT 3 " ;
  $top_3=$pdo ->query($sql) ->fetchAll();

// Note moyenne par sujet

$sql="SELECT titre ,ROUND(AVG(presentations.note),2) AS moynne FROM sujets
JOIN presentations ON presentations.sujet_id= sujets.id
WHERE presentations.note IS NOT NULL
GROUP BY titre";

$sujets= $pdo-> query($sql)->fetchAll();


//   Présentations par catégorie

$sql="SELECT categorie ,COUNT(*) AS total FROM sujets
JOIN presentations ON presentations.sujet_id= sujets.id
GROUP BY categorie";

$categories= $pdo-> query($sql)->fetchAll();

// Sujets jamais présentés

$sql ="SELECT titre, difficulte FROM sujets
LEFT JOIN presentations ON presentations.sujet_id= sujets.id
WHERE presentations.sujet_id IS NULL";

$sujet_not_presenter= $pdo-> query($sql)->fetchAll();

//Apprenants sans présentation 

$sql="SELECT username FROM apprenants
LEFT JOIN presentations ON presentations.apprenant_id = apprenants.id 
WHERE presentations.apprenant_id IS NULL";
$apprenants = $pdo-> query($sql)->fetchAll();

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistiques · VeilleHub</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="index.html">Statistiques</a>
            <a href="sujets/index.html">Sujets</a>
            <a href="apprenants/index.html">Apprenants</a>
            <a href="presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Statistiques</h1>
        <p class="subtitle">Le suivi des veilles de la classe en un coup d'œil.</p>
    </div>
</div>

<!-- Chiffres clés -->
<section class="kpis">
    <div class="kpi">
        <div class="kpi-value"> <?= htmlspecialchars($number_apprenant) ?> </div>
        <div class="kpi-label">Apprenants</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= htmlspecialchars($number_sujet) ?></div>
        <div class="kpi-label">Sujets de veille</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= htmlspecialchars($number_presentation) ?></div>
        <div class="kpi-label">Présentations</div>
    </div>
    <div class="kpi">
        <div class="kpi-value"><?= htmlspecialchars($number_moynne_note) ?></div>
        <div class="kpi-label">Note moyenne / 20</div>
    </div>
</section>

<!-- Statistiques détaillées -->
<div class="grid-2">
    <section class="card">
        <h2>Note moyenne par sujet</h2>
        <ul class="list">
            <?php foreach($sujets as $sujet):?>
            <li><span><?= htmlspecialchars($sujet["titre"])?></span><strong><?= htmlspecialchars($sujet["moynne"])?></strong></li>
            <!-- <li><span>Les jointures SQL</span><strong>15.0</strong></li>
            <li><span>Git : les branches</span><strong>13.8</strong></li> -->
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="card">
        <h2>Top 3 des apprenants</h2>
        <ul class="list">
            <?php foreach ($top_3 as $index => $apprenant):?>
            <li><span><?=$index +1 . "." . $apprenant["username"]?></span><strong><?=$apprenant["note"]?></strong></li>
            <!-- <li><span>2. Yassine Amrani</span><strong>16.0</strong></li>
            <li><span>3. Hiba Ouali</span><strong>15.5</strong></li> -->
          <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Présentations par catégorie</h2>
        <ul class="list">
            <?php foreach($categories AS $categorie):?>
            <li><span><?=$categorie["categorie"]?></span><strong><?= htmlspecialchars($categorie["total"]) ?></strong></li>
            <!-- <li><span>Base de données</span><strong>7</strong></li>
            <li><span>Outils</span><strong>5</strong></li>
            <li><span>Frontend</span><strong>4</strong></li> -->
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Sujets jamais présentés</h2>
        <ul class="list">
            <?php foreach($sujet_not_presenter as $sujet):?>
            <?php
            switch ($sujet["difficulte"]) {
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

        <li>
            <span><?= htmlspecialchars($sujet["titre"]) ?></span>

            <span class="badge <?= $class ?>">
                <?= $difficulte ?>
            </span>
        </li>
            <!-- <li><span>Accessibilité web</span><span class="badge badge-green">Facile</span></li> -->
            <?php endforeach;?>
        </ul>
    </section>

    <section class="card">
        <h2>Apprenants sans présentation</h2>
        <ul class="list">
            <?php foreach($apprenants as $apprenant):?>
            <li><span><?=htmlspecialchars($apprenant["username"]) ?></span><span class="badge badge-red">0 présentation</span></li>
            <?php endforeach; ?>
        </ul>
    </section>
</div>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

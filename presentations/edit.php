<?php 

require __DIR__ . "/../config/database.php";

 
 $id=$_GET["id"];
 $sql="SELECT apprenants.username,sujets.titre,presentations.date_presentation as date,ROUND(presentations.note) as note, presentations.feedback
 FROM presentations
 INNER JOIN apprenants ON apprenants.id=presentations.apprenant_id
 INNER JOIN sujets ON sujets.id = presentations.sujet_id
 WHERE presentations.id= :id ";

 $stmt= $pdo->prepare($sql);
 $stmt -> execute([":id"=>$id]);
 $data=$stmt->fetch();
//  print_r($data);
 $err=[];

 $note=$data["note"]?? "";
 $feedback=$data["feedback"]??"";

 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $note=$_POST["note"]?? "";
    $feedback=$_POST["feedback"]??"";
    if($note >20 || $note <0){
    $err[]="La note doit être un nombre entre 0 et 20.";
    }
    if(empty($err)){
    $sql = "UPDATE presentations SET note=:note,feedback=:feedback WHERE id=:id ";
    $stmt=$pdo->prepare($sql);
    $stmt ->execute([
        ":note"=>$note,
        ":feedback"=>$feedback,
        "id" => $id,
    ]);   
    session_start();
    $_SESSION["success"]="La présentation a bien été enregistrée.";
   
    // var_dump($_SESSION);
    header("Location: ./index.php");
    exit;
    }
   
 }




?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.html">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.html">Statistiques</a>
            <a href="../sujets/index.html">Sujets</a>
            <a href="../apprenants/index.html">Apprenants</a>
            <a href="../presentations/index.html">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if(COUNT($err)!=0):?> 
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
       <?php foreach($err as $err_message): ?>
        <li><?=$err_message?></li>
    <?php endforeach ?>
    </ul>
</div>
<?php endif;?>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="2">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly"><?= htmlspecialchars($data["username"])?></div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly"><?= htmlspecialchars($data["titre"])?></div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly"><?= htmlspecialchars($data["date"])?></div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="<?= $note?>" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…"><?= $feedback ?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

<?php
 require __DIR__ . "/../config/database.php";

 $apprenants=$pdo->query("SELECT id , username FROM apprenants")->fetchAll();
 $sujets=$pdo->query("SELECT id, titre FROM sujets")->fetchAll();

  $apprenant="";
  $sujet="";
  $date="";
$err=[];
 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $apprenant= trim($_POST["apprenant_id"]) ?? "";
    $sujet=$_POST["sujet_id"] ?? "";
    $date=$_POST["date_presentation"]??"";
    echo $date."hh";

    $err=[];

    if($apprenant===""){
            $err[]=" apprenant est obligatoire.";
    }
    if($sujet==""){
        $err[]="sujet est obligatoire.";
    }
    if($date==""){
        echo $date."hh";
        $err[]="la date est obligatoire.";
    }

    if(COUNT($err)==0){
     $exist="";
       $sql="SELECT COUNT(*) FROM presentations 
       WHERE apprenant_id=:apprenant AND sujet_id=:sujet";
    $s=$pdo->prepare($sql);
    $s->execute([
        ":apprenant" => $apprenant,
        ":sujet" => $sujet,
    ]);
    $exist=$s->fetchColumn();
    //  print_r($exist);
    echo $exist;
    if(empty($exist)){
       $sql="INSERT INTO presentations(apprenant_id,sujet_id,date_presentation)
        VALUES(:apprenant_id,:sujet_id,:date_presentation)";
        // echo $apprenant . $sujet . $date;
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ":apprenant_id"=>$apprenant,
            ":sujet_id"=>$sujet,
            ":date_presentation"=>$date,
           
        ]); 
        session_start();
        $_SESSION["success"] = "Présentation ajoutée avec succès";
        header ("Location: ./index.php");
        exit;
    }else{

     $err["sujet"]="Cet apprenant a déjà présenté ce sujet.";
    }
   
    }
 }


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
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
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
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
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">— Choisir un apprenant —</option>
                    <?php foreach($apprenants as $apprenant):?>
                    <option value="<?= htmlspecialchars($apprenant["id"])?>"><?= htmlspecialchars($apprenant["username"])?></option>
                    <?php endforeach;?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">— Choisir un sujet —</option>
                    <?php foreach($sujets as $sujet):?>
                    <option value="<?= htmlspecialchars($sujet["id"])?>"><?= htmlspecialchars($sujet["titre"])?></option>
                    <?php endforeach;?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>


<?php
  require __DIR__ . "/../config/database.php";

 $formateurs=$pdo->query("SELECT id, nom_prenom FROM formateurs")->fetchAll();

$err=[];
 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $titre= trim($_POST["titre"]);
    $categorie=$_POST["categorie"];
    $difficulte=$_POST["difficulte"];
    $formateur_id=$_POST["formateur_id"];
    $description = trim($_POST["description"] ?? "");
    $description = $description === "" ? NULL : $description;
    $err=[];

    if($titre===""){
            $err[]="Le titre est obligatoire.";
    }elseif(strlen($titre)<3){
         $err[]="invalid titre";
    }
    if($categorie==""){
        $err[]="categorie est obligatoire.";
    }
    if($difficulte==""){
        $err[]="difficulte est obligatoire.";
    }
    if($formateur_id==""){
          $err[]="le formateure est obligatoire.";
    }
    if(COUNT($err)==0){
       $sql="INSERT INTO sujets(titre,categorie,difficulte,description,formateur_id)
        VALUES(:titre,:categorie,:difficulte,:description,:formateur_id)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ":titre"=>$titre,
            ":categorie"=>$categorie,
            ":difficulte"=>$difficulte,
            ":description"=>$description,
            ":formateur_id"=>$formateur_id,
        ]); 
        header ("Location: ./index.php?add=ok");
        exit;
    }
    
 }


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un sujet · VeilleHub</title>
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
        <h1>Ajouter un sujet</h1>
        <p class="subtitle">Un nouveau sujet de veille pour la classe.</p>
    </div>
    <a class="btn btn-light" href="../sujets/index.php">← Retour à la liste</a>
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
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="" placeholder="Ex. Docker pour les débutants">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                    <option value="">— Choisir —</option>
                    <option value="front" <?php if($Categorie == "bdd" )echo "selected" ?>>Frontend</option>
                    <option value="back">Backend</option>
                    <option value="bdd">Base de données</option>
                    <option value="outils">Outils</option>
                    <option value="soft_skills">Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="">— Choisir —</option>
                    <option value="1">1 · Facile</option>
                    <option value="2">2 · Moyen</option>
                    <option value="3">3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <option value="">— Choisir un formateur —</option>
                <?php foreach($formateurs as $formateur):?>
                <option value="<?=htmlspecialchars($formateur["id"])?>"><?=htmlspecialchars($formateur["nom_prenom"])?></option>
                <?php endforeach;?>
               
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description" placeholder="Ce que la veille doit couvrir…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../sujets/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

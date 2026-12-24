<?php
require __DIR__ . "/../config/database.php";

$formateurs=$pdo->query("SELECT id, nom_prenom FROM formateurs")->fetchAll();
//  print_r($formateurs);
 
 $id=$_GET["id"];
 $sql="SELECT titre,categorie,difficulte,description,formateur_id 
       FROM sujets WHERE id= $id ";


 $data= $pdo->query($sql)->fetch();
 $err=[];

 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $titre= trim($_POST["titre"]);
    $categorie=$_POST["categorie"];
    $difficulte=$_POST["difficulte"];
    $formateur_id=(int)$_POST["formateur_id"];
    $description=$_POST["description"];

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
       $sql="UPDATE sujets SET 
        titre=:titre,categorie=:categorie,difficulte=:difficulte,description=:description,formateur_id=:formateur_id
        WHERE id=$id";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ":titre"=>$titre,
            ":categorie"=>$categorie,
            ":difficulte"=>$difficulte,
            ":description"=>$description,
            ":formateur_id"=>$formateur_id,
        ]); 
        header ("Location: ./index.php?update=ok");
        exit;
    }
 }




?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un sujet · VeilleHub</title>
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
        <h1>Modifier un sujet</h1>
        <p class="subtitle">Mettre à jour les informations du sujet.</p>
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
        <input type="hidden" name="id" value="1">
      
        <div>
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($data["titre"])?>">
        </div>

        <div class="form-row">
            <div>
                <label for="categorie">Catégorie</label>
                <select id="categorie" name="categorie">
                     <?php //if($data["categorie"]=="front" echo "selected";) ?>
                    <option value="front" <?php echo( isset($data["categorie"]) && $data["categorie"]=="front") ? "selected":"" ; ?> >Frontend</option>
                    <option value="back" <?php echo( isset($data["categorie"]) && $data["categorie"]=="back") ? "selected":"" ; ?>>Backend</option>
                    
                    <option value="bdd" <?php echo( isset($data["categorie"]) && $data["categorie"]=="bdd") ? "selected":"" ; ?>>Base de données</option>
                    <option value="outils" <?php echo( isset($data["categorie"]) && $data["categorie"]=="outils") ? "selected":"" ; ?>>Outils</option>
                    <option value="soft_skills" <?php echo( isset($data["categorie"]) && $data["categorie"]=="soft_skills") ? "selected":"" ; ?>>Soft skills</option>
                </select>
            </div>
            <div>
                <label for="difficulte">Difficulté</label>
                <select id="difficulte" name="difficulte">
                    <option value="1" <?php echo( isset($data["difficulte"]) && $data["difficulte"]==1) ? "selected":"" ; ?>>1 · Facile</option>
                    <option value="2" <?php echo( isset($data["difficulte"]) && $data["difficulte"]==2) ? "selected":"" ; ?>>2 · Moyen</option>
                    <option value="3" <?php echo( isset($data["difficulte"]) && $data["difficulte"]==3) ? "selected":"" ; ?>>3 · Difficile</option>
                </select>
            </div>
        </div>

        <div>
            <label for="formateur_id">Proposé par</label>
            <select id="formateur_id" name="formateur_id">
                <?php foreach($formateurs as $formateur):?>
                      <?php 
                       $formateur_value = $formateur["id"];
                       $formateur_name = $formateur["nom_prenom"];
                             
                       $selected = (
                        isset($data['formateur_id']) 
                        && isset($formateur['id']) 
                        && (int)$data['formateur_id'] === (int)$formateur['id']
                        ) ? 'selected' : '';
                        
                       ?>   
                <option value="<?=htmlspecialchars($formateur_value)?>" <?=$selected?>><?=htmlspecialchars($formateur_name)?></option>
                <?php endforeach;?>
                <!-- <option value="2">Nadia Chraibi</option> -->
            </select>
        </div>

        <div>
            <label for="description">Description <span class="hint">(facultatif)</span></label>
            <textarea id="description" name="description"><?= ($data["description"])?></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../sujets/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

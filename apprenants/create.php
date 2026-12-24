<?php
 require __DIR__ . "/../config/database.php";

//  $emails=$pdo->query("SELECT email FROM apprenants")->fetchAll();
  $username="";
  $email="";
  $classe;
$err=[];
 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username= trim($_POST["username"]) ?? "";
    $email=$_POST["email"] ?? "";
    $classe=$_POST["classe"] ?? "A1";

    $err=[];

    if($username===""){
            $err[]=" username est obligatoire.";
    }elseif(!preg_match('/^[A-Z a-z]{3,100}$/', $username)){
         $err[]="invalid username. ";
    }
    if($email==""){
        $err[]="email est obligatoire.";
    }elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)){
          $err[]="Invalid email format.";
    }
    if(strlen($classe)>20){
        $err[]="invalid class name";
    }

    if(COUNT($err)==0){
  $exist="";
       $sql="SELECT COUNT(email) FROM apprenants WHERE email=:email";
    $s=$pdo->prepare($sql);
    $s->execute([":email"=>$email]);
    $exist=$s->fetchColumn();

    if(empty($exist)){
       $sql="INSERT INTO apprenants(username,email,classe)
        VALUES(:username,:email,:classe)";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ":username"=>$username,
            ":email"=>$email,
            ":classe"=>$classe,
           
        ]); 
        header ("Location: ./index.php?add=ok");
        exit;
    }else{
    //    header ("Location: ./index.php?add=existe");
    //     exit;
     $err["email"]="this email already exist";
    }
   
    }

 }


?>




<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un apprenant · VeilleHub</title>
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
        <h1>Ajouter un apprenant</h1>
        <p class="subtitle">Inscrire un apprenant dans VeilleHub.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.html">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<?php if(!empty($err)):?>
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
                <label for="username">username</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($username)?? '';?>" placeholder="aya lamzoudi">
            </div>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars($email)?? '';?>" placeholder="prenom.nom@example.com">
        </div>

        <div>
            <label for="classe">Classe <span class="hint">(A1 par défaut)</span></label>
            <input type="text" id="classe" name="classe" value="<?= htmlspecialchars($username)?? 'A1';?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-light" href="../apprenants/index.html">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

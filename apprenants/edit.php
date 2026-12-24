<?php

require __DIR__ . "/../config/database.php";
 
 $id=$_GET["id"];
 $sql="SELECT username,email,classe
       FROM apprenants WHERE id= $id ";


 $data= $pdo->query($sql)->fetch();
 $err=[];

 if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username= trim($_POST["username"]) ;
    $email=$_POST["email"] ;
    $classe=$_POST["classe"] ;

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

    $oldemail = $pdo->query("SELECT email from apprenants WHERE email='$email'")->fetchColumn();
    // echo $email . " -------". $oldemail;
     if(empty($oldemail) || $email === $oldemail){
       $sql="UPDATE apprenants SET username=:username,email=:email,classe=:classe
        WHERE id=:id";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([
            ":username"=>$username,
            ":email"=>$email,
            ":classe"=>$classe,
            ":id"=>$id,
        ]); 
        header ("Location: ./index.php?update=ok");
        exit;
    }else{
         $err[]="this email already exist.";
    }
 }
 }

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un apprenant · VeilleHub</title>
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
        <h1>Modifier un apprenant</h1>
        <p class="subtitle">Mettre à jour les informations de l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../apprenants/index.php">← Retour à la liste</a>
</div>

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

        <div class="form-row">
            <div>
                <label for="username">username</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars(isset($usename) && $username? $username : $data["username"]) ?>">
            </div>
            
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= htmlspecialchars(isset($email) && $email? $email : $data["email"]) ?>">
        </div>

        <div>
            <label for="classe">Classe</label>
            <input type="text" id="classe" name="classe" value="<?= htmlspecialchars(isset($classe) && $classe? $classe :$data["classe"]) ?>">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer les modifications</button>
            <a class="btn btn-light" href="../apprenants/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>

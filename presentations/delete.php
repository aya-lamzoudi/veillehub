<?php 
  
 require __DIR__ . "/../config/database.php";
// suppression 
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $id=$_POST["id"];
        
        $sql="DELETE FROM presentations WHERE id=:id";
        $stmt=$pdo->prepare($sql);
        $stmt->execute([":id"=>$id]);

        session_start();
        $_SESSION["success"]="presentation supprimé avec succès.";
        
        header ("Location: index.php");
        exit;

 


}
?>
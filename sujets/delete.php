<?php 
  
 require __DIR__ . "/../config/database.php";
// suppression 
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $id=$_POST["id"];
    $sql=" SELECT COUNT(*) FROM sujets INNER JOIN presentations 
    ON presentations.sujet_id=sujets.id WHERE sujets.id=$id";
    $exit=$pdo->query($sql)->fetchColumn();
    // echo "jkdgioze". $exit;
    if($exit !=0){
      
        header ("Location: index.php?deleted=notok");
        
    }else{
        
        $sql="DELETE FROM sujets WHERE id=$id";
        $stmt=$pdo->prepare($sql);
        $stmt->execute();
        
        header ("Location: index.php?deleted=ok");
        exit;

    };


}
?>
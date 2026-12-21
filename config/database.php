<?php 


  
  $hostname="localhost";
  $dbname="veillehub";
  $port=3037;
  $user="root";
  $password="";
  

  try{
  $pdo= new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,[
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
  );

  }catch(EXCEPTION $err){
    die('Connexion impossible : '. $err->getMessage() );
  }


?>
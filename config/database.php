<?php 

  $hostname="127.0.0.1";
  $dbname="veillehub";
  $port=3307;
  $user="root";
  $password="root";

  try{
  $pdo= new PDO(
        "mysql:host=$hostname;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,[
          PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
          PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
  );
//   echo "ghj";
  }catch(PDOEXCEPTION $err){
    die('Connexion impossible : '. $err->getMessage() );
  }


?>
<?php
$host = "localhost";//l'adresse du serveur
$dbname = "gestiontache";
$user = "root";//nom de l'utilisateur par defaut
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);//$pdo objet pdo est une classe chaine de connexion
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);//activation 
} 
catch (PDOException $e) {//une erreur de connexion genere une exceeption
    die("Erreur connexion : " . $e->getMessage());//chaque exception a un message d'erreur asoocie
}
?>

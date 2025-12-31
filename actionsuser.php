<?php
include 'db.php';
include 'menu.php';

// 1. AJOUTER
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    extract($_POST);
    if(!empty($prenom) && !empty($nom) && !empty($login) && !empty($password) && !empty($profil) )
    {
        $password=sha1($password);
        $sql="INSERT INTO utilisateur(prenom,nom,login, password,profil) VALUES (:prenom, :nom, :login, :password, :profil)";
       $requete=$pdo->prepare($sql);
        $requete->execute(
             [":prenom" =>$prenom,":nom"=>$nom, ":login"=>$login, ":password"=>$password, ":profil"=>$profil]
        );
    }
   
    header("Location: gestionutilisateur.php");
    exit;
}

// // 2. SUPPRIMER
 if (isset($_GET['supprimer'])) {
    $iduser=$_GET['supprimer'];
    $requete=$pdo->prepare("DELETE FROM utilisateur WHERE iduser=:id");
    $requete->execute(["id"=>$iduser]);
    
    header("Location: gestionutilisateur.php");
    exit;
}

// // 3. RÉCUPÉRER POUR MODIFIER
 $user_a_modifier = null;

 if (isset($_GET['modifier'])) {
    $iduser=$_GET['modifier'];
    $requete=$pdo->prepare("SELECT * FROM utilisateur WHERE iduser=:id");
    $requete->execute(["id"=>$iduser]);
    $user_a_modifier=$requete->fetch(PDO::FETCH_ASSOC);
}

// // 4. MODIFIER
 if (isset($_POST['action']) && $_POST['action'] === 'modifier') {

    extract($_POST);
    if(!empty($prenom) && !empty($nom) && !empty($login) && !empty($password)  && !empty($profil))
    {
        $sql="UPDATE utilisateur SET prenom=:prenom ,nom=:nom, login=:login, password=:password, profil=:profil  WHERE iduser=:id";
       $requete=$pdo->prepare($sql);
        $requete->execute(
             [":prenom" =>$prenom,":nom"=>$nom, ":login"=>$login, ":password"=>$password, ":profil"=>$profil, ":id"=>$iduser]
        );
    }
         header("Location: gestionutilisateur.php");
        exit;
 }

// // 5. RÉCUPÉRER LISTE DES UTILISATEURS
 $utilisateurs = $pdo->query("SELECT * FROM utilisateur ORDER BY  iduser  DESC")->fetchAll();

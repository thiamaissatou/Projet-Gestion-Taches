<?php
include 'db.php';
include 'menu.php';
// 1. AJOUTER
if (isset($_POST['action']) && $_POST['action'] === 'ajouter') {
    extract($_POST);
    if(!empty($titre) && !empty($description) && !empty($statut) && !empty($iduser) )
    {
        $sql="INSERT INTO tache(titre,description,statut,iduser) VALUES (:titre, :description, :statut, :iduser)";
       $requete=$pdo->prepare($sql);
        $requete->execute(
             [":titre" =>$titre,":description"=>$description, ":statut"=>$statut, ":iduser"=>$iduser]
        );
    }
   
    header("Location: index.php");
    exit;
}
$sql = "Select *from utilisateur ORDER BY nom ASC";
$requete=$pdo->prepare($sql);
$requete->execute();
$utilisateurs = $requete->fetchAll(PDO::FETCH_ASSOC);


// 2. SUPPRIMER
if (isset($_GET['supprimer'])) {
    $idtache=$_GET['supprimer'];
    $requete=$pdo->prepare("DELETE FROM tache WHERE idtache=:id");
    $requete->execute(["id"=>$idtache]);
    
    header("Location: index.php");
    exit;
}

// 3. RÉCUPÉRER POUR MODIFIER
$tache_a_modifier = null;

if (isset($_GET['modifier'])) {
    $idtache=$_GET['modifier'];
    $requete=$pdo->prepare("SELECT * FROM tache WHERE idtache=:id");
    $requete->execute(["id"=>$idtache]);
    $tache_a_modifier=$requete->fetch(PDO::FETCH_ASSOC);
}

// 4. MODIFIER
if (isset($_POST['action']) && $_POST['action'] === 'modifier') {

    extract($_POST);
    if(!empty($titre) && !empty($description) && !empty($statut) )
    {
        $sql="UPDATE tache SET titre=:titre ,description=:description, statut=:statut WHERE idtache=:id";
       $requete=$pdo->prepare($sql);
        $requete->execute(
             [":titre" =>$titre,":description"=>$description, ":statut"=>$statut, ":id"=>$idtache]
        );
    }
    header("Location: index.php");
    exit;
}

// 5. RÉCUPÉRER LISTE DES TACHES
$taches = $pdo->query("SELECT * FROM tache ORDER BY  idtache  DESC")->fetchAll();

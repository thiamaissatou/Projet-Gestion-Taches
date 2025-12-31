<?php
session_start();
include 'db.php';
if(isset($_POST["connexion"]))
{
    $login=$_POST['login'];
    $password=$_POST['password'];
    
    $sql="SELECT * FROM utilisateur WHERE login=:login";
    $requete=$pdo->prepare($sql);
    $requete->execute(["login"=>$login]);
    $user = $requete->fetch(PDO::FETCH_ASSOC);

    if ($user && sha1($password===$user['password']) )
    {
        $_SESSION['iduser']=$user['iduser'];
        $_SESSION['login']=$user['login'];
        $_SESSION['profil']=$user['profil'];

        header("Location: acceuil.php");
        exit;
    }else{
        header("Location: pageconnexion.php");
    }

}
?>
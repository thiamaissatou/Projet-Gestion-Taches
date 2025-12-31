<?php
session_start();
include 'db.php';
// redirection si non connecté
if (!isset($_SESSION['login'])) {
    header("Location: pageconnexion.php");
    exit;
}
//recuperation des informations de l'utilisateur
$login = $_SESSION['login'];
$profil = $_SESSION['profil'];
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
        
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" >Gestion </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link" href="Acceuil.php">Accueil</a>
        </li>

        <?php if ($_SESSION['profil'] === 'admin'): ?>
            <li class="nav-item">
                 <a class="nav-link" href="index.php">Tâches</a>
            </li>
        <?php endif; ?>   

        <?php if ($_SESSION['profil'] === 'admin'): ?>
          <li class="nav-item">
            <a class="nav-link" href=gestionutilisateur.php>Utilisateurs</a>
          </li>
        <?php endif; ?>

        <?php if ($_SESSION['profil'] === 'user'): ?>
          <li class="nav-item">
            <a class="nav-link" href="tacheuser.php">Voir mes taches</a>
          </li>
        <?php endif; ?>

        <li class="nav-item">
          <a class="nav-link" href="deconnexion.php">Déconnexion</a>
        </li>

      </ul>

      <span class="navbar-text text-white">
        <?= htmlspecialchars($_SESSION['login']) ?> (<?= $_SESSION['profil'] ?>)
      </span>
    </div>
  </div>
</nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


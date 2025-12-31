<?php
include 'db.php';
include 'menu.php';

$iduser=$_SESSION['iduser'];

//Recuperer uniquement les taches de l'utilisateur connecter
$sql="SELECT * FROM tache WHERE iduser=:iduser";
$requete=$pdo->prepare($sql);
$requete->execute(['iduser'=>$iduser]);
$taches=$requete->fetchAll(PDO::FETCH_ASSOC);

?>
<h2>Mes Tâches</h2>

<div class="row">
<?php if (!empty($taches)): ?>
    <?php foreach ($taches as $tache): ?>
        <div class="col-md-4">
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($tache['titre']) ?></h5>
                    <p class="card-text"><?= htmlspecialchars($tache['description']) ?></p>
                    <span class="badge bg-<?= $tache['statut'] == "terminée" ? "success" : "warning" ?>">
                        <?= $tache['statut'] ?>
                    </span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="col-12">
        <h5 class="text-center">Aucune tâche disponible.</h5>
    </div>
<?php endif; ?>
</div>


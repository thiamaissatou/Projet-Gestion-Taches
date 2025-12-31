<?php include 'actionsuser.php'; ?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateur</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <h1 class="text-center mb-4">Gestion des utilisateurs</h1>

        <!-- ==== FORMULAIRE AJOUT / MODIFICATION ==== -->
        <div class="card mb-4 col-md-6 offset-3">
            <div class="card-header bg-primary text-white">
                <?= $user_a_modifier ? "Modifier un utilisateur" : "Ajouter un utilisateur" ?>
            </div>

            <div class="card-body">
                <form method="POST" action="actionsuser.php" id="formulaire">

                    <input type="hidden" name="action" value="<?= $user_a_modifier ? "modifier" : "ajouter" ?>">

                    <?php if ($user_a_modifier): ?>
                        <input type="hidden" name="iduser" value="<?= $user_a_modifier['iduser'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label">Prenom</label>
                        <input type="text" class="form-control" name="prenom" id="prenom" required
                            value="<?= $user_a_modifier['prenom'] ?? '' ?>">
                             <span class="error"  id="prenomError"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nom</label>
                         <input type="text" class="form-control" name="nom"  id="nom"required
                            value="<?= $user_a_modifier['nom'] ?? '' ?>">
                             <span class="error"  id="nomError"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Login</label>
                         <input type="text" class="form-control" name="login"  id="login"required
                            value="<?= $user_a_modifier['login'] ?? '' ?>">
                             <span class="error"  id="loginError"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                         <input type="password" class="form-control" name="password" required
                            value="<?= $user_a_modifier['password'] ?? '' ?>">
                    </div>

                    <div class="mb-3">
                        <select class="form-select" name="profil" id="profil">
                            <option value=""> Selectionner un profil</option>
                            <option value="admin" <?= isset($user_a_modifier) && $user_a_modifier['profil'] == "admin" ? "selected" : "" ?>>Admin</option>
                            <option value="user" <?= isset($user_a_modifier) && $user_a_modifier['profil'] == "user" ? "selected" : "" ?>>User</option>
                             <span class="error"  id="profilError"></span>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">
                        <?= $user_a_modifier ? "Enregistrer les modifications" : "Ajouter l'utilisateur" ?>
                    </button>

                    <?php if ($user_a_modifier): ?>
                        <a href="gestionutilisateur.php" class="btn btn-secondary">Annuler</a>
                    <?php endif; ?>

                </form>
            </div>
        </div>

        <!-- ==== LISTE DES UTILISATEURS ==== -->
        <h2 class="mb-3">Liste des utilisateurs</h2>

        <div class="row">
            <?php foreach ($utilisateurs as $u): ?>
                <div class="col-md-4">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">

                            <h5 class="card-title">
                                <?= htmlspecialchars($u['prenom']) ?>
                            </h5>

                            <p class="card-text">
                                <?= htmlspecialchars($u['nom']) ?>
                            </p>

                            <span class="badge bg-<?= $u['profil'] == "admin" ? "success" : "warning" ?>">
                                <?= $u['profil'] ?>
                            </span>

                            <hr>

                            <a href="gestionutilisateur.php?modifier=<?= $u['iduser'] ?>" class="btn btn-sm btn-primary">
                                Modifier
                            </a>

                            <a href="actionsuser.php?supprimer=<?= $u['iduser'] ?>"
                                class="btn btn-sm btn-danger"
                                onclick="return confirm('Supprimer cette utilisateur ?');">
                                Supprimer
                            </a>

                        </div>
                      </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="controle.js"></script>

</body>

</html>
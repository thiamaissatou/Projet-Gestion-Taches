<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="background"></div>
    <div class="form-container">
        <h2>Connexion</h2>
        <form action="action_connexion.php" method="post" id="formulaire">
            <div class="input-group">
                <input type="text" required name="login" id="login">
                <label for="">Login</label>
                <span class="error"  id="loginError"></span>
            </div>
            
            <div class="input-group">
                <input type="password" required name="password" id="password">
                <label for="">Password</label>
                <span class="error"  id="passwordError"></span>
            </div>
            <button type="submit" name="connexion">Se connecter</button>
        </form>
    </div>
     <script src="controle.js"></script>
</body>
</html>
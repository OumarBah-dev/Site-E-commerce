<?php
session_start();
require_once('../includes/db_connect.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $mdp = trim($_POST['mdp'] ?? '');

    if (empty($nom) || empty($mdp)) {
        $error = "Veuillez remplir tous les champs";
    } else {
        try {
            $connection = connecter();
            $stmt = $connection->prepare("SELECT * FROM Admin WHERE nom = ?");
            $stmt->execute([$nom]);
            
            if ($stmt->rowCount() === 1) {
                $admin = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if (password_verify($mdp, $admin['mot_de_passe'])) {
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_nom'] = $admin['nom'];
                    header('Location: dashboard.php');
                    exit();
                }
            }
            $error = "Identifiants incorrects";
        } catch (PDOException $e) {
            $error = "Erreur système : Veuillez réessayer plus tard";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="../style/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-container shadow">
                    <h2 class="text-center mb-4">Connexion Administrateur</h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" name="nom" class="form-control" required autofocus>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Mot de passe</label>
                            <input type="password" name="mdp" class="form-control" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Se connecter</button>
                            <a href="login_inscription.php" class="btn btn-link">Créer un compte</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
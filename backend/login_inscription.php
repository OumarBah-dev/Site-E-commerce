<?php
require_once('../includes/db_connect.php');

$erreurs = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mdp = trim($_POST['mdp'] ?? '');
    $confirmation = trim($_POST['confirmation'] ?? '');

    // Validation
    $erreurs= [];
    if (empty($nom)) $erreurs[] = "Le nom est obligatoire";
    if (empty($email)) $erreurs[] = "L'email est obligatoire";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erreurs[] = "Email invalide";
    if (strlen($mdp) < 8) $erreurs[] = "Le mot de passe doit faire 8 caractères minimum";
    if ($mdp !== $confirmation) $erreurs[] = "Les mots de passe ne correspondent pas";

    if (empty($erreurs)) {
        try {
            $connection = connecter();
            
            // Vérification existence
            $stmt = $connection->prepare("SELECT id FROM Admin WHERE nom = ? OR email = ?");
            $stmt->execute([$nom, $email]);
            
            if ($stmt->rowCount() > 0) {
                $erreurs = "Nom ou email déjà utilisé";
            } else {
                $hash = password_hash($mdp, PASSWORD_DEFAULT);
                $stmt = $connection->prepare("INSERT INTO Admin (nom, email, mot_de_passe) VALUES (?, ?, ?)");
                $stmt->execute([$nom, $email, $hash]);
                
                $success = "Compte créé avec succès ! <a href='login.php' class='alert-link'>Se connecter</a>";
            }
        } catch (PDOException $e) {
            $erreurs = "Erreur lors de la création du compte : " . $e->getMessage();
        }
    } else {
        $erreurs = implode("<br>", $erreurs);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="../style/css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="form-container shadow">
                    <h2 class="text-center mb-4">Création de compte</h2>
                    
                    <?php if ($erreurs): ?>
                        <div class="alert alert-danger"><?= $erreurs ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= $success ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nom d'utilisateur</label>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Adresse email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Mot de passe (8 caractères min)</label>
                            <input type="password" name="mdp" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Confirmation</label>
                            <input type="password" name="confirmation" class="form-control" required>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success">Créer le compte</button>
                            <a href="login.php" class="btn btn-link">Déjà un compte ? Se connecter</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
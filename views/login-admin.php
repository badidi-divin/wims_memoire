<?php
    include '../controllers/userControllers.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: linear-gradient(to right, #007bff, #6c757d);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: white;
        }
        .login-box {
            background: white;
            border-radius: 1rem;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }
        .login-box h3 {
            margin-bottom: 30px;
            font-weight: bold;
            color: #007bff;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #007bff;
        }
        .btn-login {
            width: 100%;
            border-radius: 20px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3 class="text-center">Connexion Administrateur</h3>
    <form method="POST" action="">
        <?php
            if (isset($erreur)) {?>
            <div class="alert alert-danger">
                <?php echo $erreur; ?>
            </div>  
         <?php  }

        ?>
        <!-- Matricule -->
        <div class="mb-3">
            <label for="matricule" class="form-label" style="color:black">Matricule de l'agent</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-id-badge"></i></span>
                <input type="text" class="form-control"  name="matricule" placeholder="Ex: ADM12345" required>
            </div>
        </div>

        <!-- Mot de passe -->
        <div class="mb-4">
            <label for="password" class="form-label" style="color:black">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" class="form-control"  name="password" placeholder="********" required>
            </div>
        </div>
        

        <!-- Bouton de connexion -->
        <button type="submit" class="btn btn-primary btn-login" name="envoie">Se connecter</button>
    </form>

    <!-- Lien de retour -->
    <div class="text-center mt-3">
        <a href="index.php" class="text-decoration-none">← Retour à l'accueil</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

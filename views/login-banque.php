<?php
include '../controllers/banqueControllers.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Admin - Université</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-box {
            background: #ffffff;
            border-radius: 1rem;
            padding: 40px 30px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .login-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.4);
        }

        .login-box h3 {
            text-align: center;
            margin-bottom: 30px;
            color: #0d6efd;
            font-weight: 700;
        }

        .form-label {
            font-weight: 500;
        }

        .input-group-text {
            background-color: #0d6efd;
            color: #fff;
            border-radius: 0.5rem 0 0 0.5rem;
            border: none;
        }

        .form-control, .form-select {
            border-radius: 0.5rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13,110,253,.25);
        }

        .btn-login {
            width: 100%;
            border-radius: 50px;
            padding: 10px;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 0.5rem;
        }

        .text-center a {
            color: #0d6efd;
            font-weight: 500;
            transition: color 0.3s;
            text-decoration: none;
        }

        .text-center a:hover {
            color: #6610f2;
            text-decoration: underline;
        }

        @media (max-width: 576px) {
            .login-box {
                padding: 30px 20px;
            }
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3>Connexion Admin (Université)</h3>
    <form method="POST" action="">
        <?php if (isset($erreur)) : ?>
            <div class="alert alert-danger text-center"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <!-- Matricule -->
        <div class="mb-3">
            <label class="form-label">Matricule Agent</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-id-badge"></i></span>
                <input type="text" name="matricule" class="form-control" placeholder="Ex: ADM12345" required>
            </div>
        </div>

        <!-- Mot de passe -->
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                <input type="password" name="mdp" class="form-control" placeholder="********" required>
            </div>
        </div>

        <!-- Université -->
        <div class="mb-4">
            <label class="form-label">Université</label>
            <select name="universite" class="form-select" required>
                <option selected disabled>Choisissez une université</option>
                <?php
                $ps = $pdo->prepare("SELECT * FROM enseignant");
                $ps->execute();
                while ($s = $ps->fetch(PDO::FETCH_OBJ)) {
                    echo "<option value=\"".htmlspecialchars($s->universite)."\">".htmlspecialchars($s->universite)."</option>";
                }
                ?>
            </select>
        </div>

        <!-- Bouton -->
        <button type="submit" name="envoieconnect" class="btn btn-primary btn-login">Se connecter</button>
    </form>

    <!-- Lien vers l'accueil -->
    <div class="text-center mt-4">
        <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Retour à l'accueil</a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

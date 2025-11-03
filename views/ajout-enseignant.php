<?php 
        include '../models/connexion.php';
        // Ajout------------******
    if (isset($_POST['envoie'])) {
        $matricule=htmlspecialchars($_POST['matricule']);
        $nom=htmlspecialchars($_POST['nom']);
        $prenom=htmlspecialchars($_POST['prenom']);
        $email=htmlspecialchars($_POST['email']);
        $password=htmlspecialchars($_POST['password']);
        $universite=htmlspecialchars($_POST['universite']);
       
        $requete="INSERT INTO enseignant SET matricule='$matricule',nom='$nom',prenom='$prenom',email='$email',mdp='$password',universite='$universite'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Enregistrement effectué avec succès!!!!!")
       
        </script>
<?php
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gestion de présence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            background-color: #343a40;
            padding-top: 20px;
        }
        .sidebar .sidebar-header {
            text-align: center;
            margin-bottom: 30px;
            color: white;
        }
        .sidebar .sidebar-header i {
            font-size: 2.5rem;
            margin-bottom: 10px;
            color: #ffc107;
        }
        .sidebar a {
            color: white;
            padding: 15px 20px;
            display: block;
            text-decoration: none;
            font-size: 1rem;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .dashboard {
            margin-left: 260px;
            padding: 30px;
        }
        .card {
            margin-bottom: 20px;
        }
        .panel {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .panel .panel-header {
            font-size: 1.5rem;
            margin-bottom: 20px;
            text-align: center;
            color: #343a40;
        }
        .panel .panel-body {
            margin-top: 20px;
        }
        .panel .form-label {
            font-weight: bold;
        }
        .form-control {
            margin-bottom: 15px;
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>
    <button id="mobile-menu-toggle">
        <i class="fas fa-bars"></i>
    </button>
    <!-- Sidebar menu -->
    <?php include 'menu.php'; ?>

    <!-- Dashboard content -->
    <div class="dashboard">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="panel">
                    <div class="panel-header">
                        <h3>Ajout utilisateur</h3>
                    </div>

                    <div class="panel-body">
                        <form method="POST" action="">
                            <?php if (isset($erreur)) : ?>
                                <div class="alert alert-danger">
                                    <?php echo $erreur; ?>
                                </div>
                            <?php endif; ?>

                            <!-- Matricule -->
                            <div class="mb-3">
                                <label for="matricule" class="form-label">Matricule</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-id-badge"></i></span>
                                    <input type="text" class="form-control" name="matricule" placeholder="Ex: ENS12345" required>
                                </div>
                            </div>

                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control" name="nom" placeholder="Nom" required>
                                </div>
                            </div>

                            <!-- Prénom -->
                            <div class="mb-3">
                                <label for="prenom" class="form-label">Prénom</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control" name="prenom" placeholder="Prénom" required>
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" class="form-control" name="email" placeholder="exemple@univ.cd" required>
                                </div>
                            </div>


                        
                            <!-- Mot de passe -->
                            <div class="mb-4">
                                <label for="password" class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="password" class="form-control" name="password" placeholder="********" required>
                                </div>
                            </div>
                            <div class="form-group">
																	<label class="control-label">Etablissement</label>
																    <input class="form-control" type="text" name="universite">
																</div>

                            <!-- Bouton -->
                            <button type="submit" class="btn btn-primary" name="envoie">Enregistrer</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

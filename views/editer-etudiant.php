<?php 
        include '../controllers/etudiantControllers.php';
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
                        <h3>Edition de l'Etudiant</h3>
                    </div>

                    <div class="panel-body">
                        <form method="POST" action="">
                            <?php if (isset($erreur)) : ?>
                                <div class="alert alert-danger">
                                    <?php echo $erreur; ?>
                                </div>
                            <?php endif; ?>
                            <!-- Nom -->
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom Complet</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" class="form-control" name="nomcomplet" placeholder="Nom de l'etudiant"  value="<?php echo $infoenseignant['nomcomplet'];?>" required>
                                </div>
                            </div>

                            <!-- Prénom -->
                            <!-- Sexe -->
                            <div class="mb-3">
                                <label for="sexe" class="form-label">Sexe</label>
                                <select name="sexe" class="form-select" required>
                                    <option value="">-- Sélectionner --</option>
                                    <option value="M" <?php if($infoenseignant['sexe'] == 'M') echo 'selected'; ?> >Masculin</option>
                                    <option value="F" <?php if($infoenseignant['sexe'] == 'F') echo 'selected'; ?>>Féminin</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sexe" class="form-label">Option</label>
                                <select name="option" class="form-select" required>
                                    <option value="">-- Sélectionner --</option>
                                    <option value="Informatique de Gestion" <?php if($infoenseignant['option'] == 'Informatique de Gestion') echo 'selected'; ?>>Informatique de Gestion</option>
                                    <option value="Informatique Industriel" <?php if($infoenseignant['option'] == 'Informatique Industriel') echo 'selected'; ?>>Informatique Industriel</option>
                                    <option value="Mecanique Agricole" <?php if($infoenseignant['option'] == 'Mecanique Agricole') echo 'selected'; ?>>Mecanique Agricole</option>
                                    <option value="Mecanique de production" <?php if($infoenseignant['option'] == 'Mecanique de production') echo 'selected'; ?>>Mecanique de production</option>
                                </select>
                            </div>

                            <!-- Date de naissance -->
                            <div class="mb-3">
                                <label for="sexe" class="form-label">Promotion</label>
                                <select name="promotion" class="form-select" required>
                                    <option value="">-- Sélectionner --</option>
                                    <option value="LPTA1" <?php if($infoenseignant['promotion'] == 'LPTA1') echo 'selected'; ?>>LPTA1</option>
                                    <option value="LPTA2" <?php if($infoenseignant['promotion'] == 'LPTA2') echo 'selected'; ?>>LPTA2</option>
                                    <option value="LPTA3" <?php if($infoenseignant['promotion'] == 'LPTA3') echo 'selected'; ?>>LPTA3</option>
                                    <option value="LPTA4" <?php if($infoenseignant['promotion'] == 'LPTA4') echo 'selected'; ?>>LPTA4</option>
                                </select>
                            </div>
                            <!-- Téléphone -->
                            <div class="mb-3">
                                <label for="telephone" class="form-label">Mot de passe</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-phone"></i></span>
                                    <input type="password" class="form-control" value="<?php echo $infoenseignant['mpd'];?>" name="mdp" placeholder="1234..." required>
                                </div>
                            </div>
                            <!-- Nombre de cours -->
                            <!-- Mot de passe -->
                            <div class="mb-4">
                                <label for="password" class="form-label">Année Academique</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                    <input type="text" class="form-control" value="<?php echo $infoenseignant['annee_academique'];?>" name="annee_academique" placeholder="********" required>
                                </div>
                            </div>

                            <!-- Bouton -->
                            <button type="submit" class="btn btn-primary" name="envoie2">Edition</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

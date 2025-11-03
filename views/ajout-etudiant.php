<?php
session_start();
include '../models/connexion.php';
$universite=$_SESSION['universite'];

if (isset($_POST['envoie'])) {
    $code = htmlspecialchars($_POST['matricule']);
    $nomcomplet = htmlspecialchars($_POST['nomcomplet']);
    $sexe = htmlspecialchars($_POST['sexe']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $option = htmlspecialchars($_POST['option']);
    $promotion = htmlspecialchars($_POST['promotion']);
    $annee_academique = htmlspecialchars($_POST['annee_academique']);
    $universite = $_SESSION['universite'];

    // Gestion du fichier photo
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === 0) {
        $photoTmp = $_FILES['photo']['tmp_name'];
        $photoNom = uniqid('photo_') . '.' . pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $dossier = "../uploads/photos/";
        if (!is_dir($dossier)) mkdir($dossier, 0777, true);
        move_uploaded_file($photoTmp, $dossier . $photoNom);
    } else {
        $photoNom = ''; // Si aucune photo
    }

    // Préparation de la requête avec backticks pour `option`
    $stmt = $pdo->prepare("INSERT INTO etudiant 
        (code, nomcomplet, sexe, telephone, `option`, promotion, annee_academique, universite, photo) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->execute([$code, $nomcomplet, $sexe, $telephone, $option, $promotion, $annee_academique, $universite, $photoNom]);

    echo "<script>
        alert('Enregistrement effectué avec succès !');
        window.location.href='../views/etudiant.php';
    </script>";
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement Étudiant</title>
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
    <?php include 'menu-universite.php'; ?>

    <!-- Dashboard content -->
    <div class="dashboard">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="panel">
                        <h3 class="text-center mb-4">Enregistrement de l'Étudiant</h3>

    <?php if(isset($erreur)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Matricule</label>
            <input type="text" class="form-control" name="matricule" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nom Complet</label>
            <input type="text" class="form-control" name="nomcomplet" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Sexe</label>
            <select name="sexe" class="form-select" required>
                <option value="">-- Sélectionner --</option>
                <option value="M">Masculin</option>
                <option value="F">Féminin</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input type="text" class="form-control" name="telephone" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Option</label>
            <select name="option" class="form-select" required>
                <option value="">-- Choisissez une option --</option>
                <?php
                $ps = $pdo->prepare("SELECT * FROM option WHERE universite = ?");
                $ps->execute([$universite]);
                while ($s = $ps->fetch(PDO::FETCH_ASSOC)) {
                    echo '<option>'.htmlspecialchars($s['designation']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Promotion</label>
            <select name="promotion" class="form-select" required>
                <option value="">-- Choisissez une promotion --</option>
                <?php
                $ps = $pdo->prepare("SELECT * FROM promotion WHERE universite = ?");
                $ps->execute([$universite]);
                while ($s = $ps->fetch(PDO::FETCH_ASSOC)) {
                    echo '<option>'.htmlspecialchars($s['designation']).'</option>';
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Année Académique</label>
            <input type="text" class="form-control" name="annee_academique" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Photo Passeport</label>
            <input type="file" class="form-control" name="photo" required>
        </div>

        <button type="submit" class="btn btn-primary" name="envoie">Enregistrer</button>
    </form>
</div>
</body>
</html>

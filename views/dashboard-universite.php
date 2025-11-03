<?php
session_start();

// Vérifie si l'université est définie
if (!isset($_SESSION['universite'])) {
    die("Erreur : université non définie dans la session.");
}

$universite = $_SESSION['universite'];

// Connexion à la base wims
$host = 'localhost';
$dbname = 'wims';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

// Statistiques
$etudiants = $pdo->prepare("SELECT * FROM etudiant WHERE universite = ? ORDER BY promotion, option");
$etudiants->execute([$universite]);
$listeEtudiants = $etudiants->fetchAll(PDO::FETCH_ASSOC);
$nbEtudiants = count($listeEtudiants);

$promotions = $pdo->prepare("SELECT DISTINCT promotion FROM etudiant WHERE universite = ?");
$promotions->execute([$universite]);
$nbPromotions = $promotions->rowCount();

$options = $pdo->prepare("SELECT DISTINCT option FROM etudiant WHERE universite = ?");
$options->execute([$universite]);
$nbOptions = $options->rowCount();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord - Université</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        body {
            background-color: #f8f9fa;
        }
        .page-wrapper {
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            min-height: 100vh;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 15px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            margin-left: 250px;
            padding: 30px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="page-wrapper">
    <!-- Menu latéral -->
    <div class="sidebar" id="sidebar">
        <?php include 'menu-universite.php'; ?>
    </div>

    <!-- Contenu principal -->
    <div class="content">
        <h2 class="mb-4">Bienvenue, <?= htmlspecialchars($_SESSION['nom'] . ' ' . $_SESSION['prenom']) ?> (<?= htmlspecialchars($universite) ?>)</h2>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Étudiants</h5>
                        <p class="card-text display-6"><?= $nbEtudiants ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-body text-center">
                        <h5 class="card-title">Promotions</h5>
                        <p class="card-text display-6"><?= $nbPromotions ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <h5 class="card-title">Options</h5>
                        <p class="card-text display-6"><?= $nbOptions ?></p>
                    </div>
                </div>
            </div>
        </div>

       

    </div>
</div>

</body>
</html>

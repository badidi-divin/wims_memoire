<?php
// Ajout-fichier.php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier que l’université est dans la session
if (!isset($_SESSION['universite'])) {
    header("Location: login.php");
    exit;
}

// Connexion à la base
$host = 'localhost';
$dbname = 'wims';
$user = 'root';
$pass = ''; // change si besoin

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

$message = "";
$tailleMax = 10 * 1024 * 1024; // 10 Mo max
$extensionsAutorisees = ['zip']; // ✅ uniquement ZIP

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] === 0) {
        
        $nomOriginal = basename($_FILES['fichier']['name']); // sécuriser le nom
        $tmpFichier  = $_FILES['fichier']['tmp_name'];
        $tailleFichier = $_FILES['fichier']['size'];

        $extension = strtolower(pathinfo($nomOriginal, PATHINFO_EXTENSION));

        // Vérifier l’extension
        if (!in_array($extension, $extensionsAutorisees)) {
            $message = "<div class='alert alert-warning text-center'>Seuls les fichiers ZIP sont autorisés.</div>";
        }
        // Vérifier la taille
        elseif ($tailleFichier > $tailleMax) {
            $message = "<div class='alert alert-danger text-center'>Le fichier est trop volumineux (10 Mo max).</div>";
        }
        else {
            $nouveauNom = uniqid("file_") . "." . $extension;
            $dossierDestination = "../uploads/";

            if (!is_dir($dossierDestination)) {
                mkdir($dossierDestination, 0777, true);
            }

            if (move_uploaded_file($tmpFichier, $dossierDestination . $nouveauNom)) {
                $codeEnseignant = htmlspecialchars($_POST['code_enseignant']);
                $universiteId   = $_SESSION['universite'];
                $dateFichier    = date("Y-m-d H:i:s");

                $stmt = $pdo->prepare("INSERT INTO fichier (code_enseignant, universite_id, fichier, date_fichier) 
                                       VALUES (?, ?, ?, ?)");
                $stmt->execute([$codeEnseignant, $universiteId, $nouveauNom, $dateFichier]);

                $message = "<div class='alert alert-success text-center'>✅ Fichier ZIP ajouté avec succès !</div>";
            } else {
                $message = "<div class='alert alert-danger text-center'>❌ Erreur lors de l'upload.</div>";
            }
        }
    } else {
        $message = "<div class='alert alert-danger text-center'>Veuillez choisir un fichier ZIP.</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajout Fichier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #007bff, #6c757d);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card {
            width: 100%;
            max-width: 480px;
            border-radius: 15px;
        }
    </style>
</head>
<body>
<div class="card shadow-lg p-4">
    <h3 class="mb-4 text-center">📂 Ajouter un Fichier ZIP</h3>
    <?= $message ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Utilisateur</label>
            <input type="text" class="form-control text-center fw-bold" 
                   value="<?= htmlspecialchars($_SESSION['matricule']) ?>" disabled>
            <input type="hidden" name="code_enseignant" value="<?= htmlspecialchars($_SESSION['matricule']) ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Choisir un fichier ZIP</label>
            <input type="file" name="fichier" accept=".zip" class="form-control text-center" required>
            <small class="text-muted d-block mt-1 text-center">Taille max : 10 Mo</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Université</label>
            <input type="text" class="form-control text-center fw-bold" 
                   value="<?= htmlspecialchars($_SESSION['universite']) ?>" disabled>
            <input type="hidden" name="universite_id" value="<?= htmlspecialchars($_SESSION['universite']) ?>">
        </div>

        <button type="submit" class="btn btn-primary w-100">📥 Ajouter le fichier</button>
        <a href="fichier.php">Retour</a>
    </form>
</div>
</body>
</html>

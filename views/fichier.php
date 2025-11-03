<?php
session_start();
include '../models/connexion.php'; // Assure-toi que $pdo est défini ici

// Vérifier si l'université est dans la session
if (!isset($_SESSION['universite'])) {
    die("Université non définie dans la session !");
}

$universite_id = $_SESSION['universite'];

// Gestion de la recherche
$recherche = '';
$params = [$universite_id]; // pour la requête préparée
$sql = "SELECT * 
        FROM fichier f
        INNER JOIN universite u ON f.universite_id = u.nom_universite
        WHERE f.universite_id = ?";

if (isset($_GET['recherche']) && !empty(trim($_GET['recherche']))) {
    $recherche = trim($_GET['recherche']);
    $sql .= " AND f.fichier LIKE ?";
    $params[] = "%$recherche%";
}

$sql .= " ORDER BY f.date_fichier DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$fichiers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fichiers Université</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body { background-color: #f8f9fa; overflow-x: hidden; }
    .sidebar { height: 100vh; position: fixed; left: 0; top: 0; width: 250px; background-color: #343a40; padding-top: 20px; overflow-y: auto; }
    .sidebar .sidebar-header { text-align: center; margin-bottom: 30px; color: white; }
    .sidebar .sidebar-header i { font-size: 2.5rem; margin-bottom: 10px; color: #ffc107; }
    .sidebar a { color: white; padding: 15px 20px; display: block; text-decoration: none; font-size: 1rem; }
    .sidebar a:hover { background-color: #495057; }
    .dashboard { margin-left: 260px; padding: 30px; }
    .card { margin-bottom: 20px; }
    .table-responsive { background-color: white; border-radius: 8px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .table th { background-color: #343a40; color: white; }
    #mobile-menu-toggle { display: none; position: fixed; top: 10px; left: 10px; z-index: 1000; background-color: #343a40; color: white; border: none; padding: 10px 15px; border-radius: 5px; }
    @media (max-width: 768px) {
        .sidebar { transform: translateX(-260px); }
        .sidebar.active { transform: translateX(0); }
        .dashboard { margin-left: 0; padding: 80px 20px 20px 20px; }
        #mobile-menu-toggle { display: block; }
    }
</style>
</head>
<body>

<button id="mobile-menu-toggle"><i class="fas fa-bars"></i></button>

<?php include 'menu-universite.php'; ?>

<div class="dashboard">
    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <h4 class="mb-3">
                    Liste des fichiers de l'université
                </h4>

                <!-- Formulaire de recherche -->
                <form method="GET" class="mb-3">
                    <div class="input-group">
                        <input type="text" name="recherche" class="form-control" placeholder="Rechercher un fichier..." value="<?= htmlspecialchars($recherche) ?>">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Recherche</button>
                        <a href="Ajout-fichier.php" class="btn btn-primary">Ajouter</a>
                      

                    </div>
                </form>

                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code Enseignant</th>
                            <th>Nom Fichier</th>
                            <th>Date</th>
                            <th>Université</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($fichiers) > 0): ?>
                            <?php foreach ($fichiers as $fichier): ?>
                                <tr>
                                    <td><?= htmlspecialchars($fichier['id']) ?></td>
                                    <td><?= htmlspecialchars($fichier['code_enseignant']) ?></td>
                                    <td><?= htmlspecialchars($fichier['fichier']) ?></td>
                                    <td><?= htmlspecialchars($fichier['date_fichier']) ?></td>
                                    <td><?= htmlspecialchars($fichier['nom_universite']) ?></td>
                                    <td>
                                        <a href="../uploads/<?= urlencode($fichier['fichier']) ?>" class="btn btn-success" target="_blank"><i class="fas fa-download me-2"></i>Ouvrir</a>
                                        <a onclick="return confirm('Supprimer ce fichier ?')" href="../controllers/banqueControllers.php?delete_id=<?= $fichier['id'] ?>" class="btn btn-danger"><i class="fas fa-trash me-2"></i>Supprimer</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center">Aucun fichier trouvé.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>

<script>
    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const sidebar = document.querySelector('.sidebar');
    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

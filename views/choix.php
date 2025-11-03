<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Choix de Connexion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- FontAwesome (icônes) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(135deg, #007bff, #6c757d);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Poppins', sans-serif;
      color: white;
    }
    h2 {
      font-weight: 600;
    }
    .card {
      border: none;
      border-radius: 1rem;
      box-shadow: 0 10px 20px rgba(0,0,0,0.25);
      transition: all 0.3s ease;
      height: 100%;
    }
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 30px rgba(0,0,0,0.35);
    }
    .login-option i {
      font-size: 3.5rem;
      margin-bottom: 15px;
      color: #007bff;
      transition: color 0.3s ease;
    }
    .card:hover i {
      color: #0056b3;
    }
    .card-title {
      font-weight: bold;
      margin-bottom: 10px;
    }
    .btn-login {
      border-radius: 30px;
      font-weight: bold;
      padding: 10px 20px;
      transition: all 0.3s ease;
    }
    .btn-login:hover {
      background-color: #0056b3;
      transform: scale(1.05);
    }
    .back-link {
      font-size: 20px;
      text-decoration: none;
      color: #fff;
      font-weight: 600;
      transition: color 0.3s;
    }
    .back-link:hover {
      color: #ffd700;
    }
  </style>
</head>
<body>

<div class="container text-center">
  <h2 class="mb-3">🔐 Choisissez votre type de connexion</h2>
  <p><a href="accueil.php" class="back-link"><i class="fas fa-arrow-left"></i> Retour</a></p>
  
  <div class="row justify-content-center g-4">

    <!-- Admin Ministère -->
    <div class="col-md-4">
      <div class="card p-4 bg-white text-dark login-option">
        <i class="fas fa-user-shield"></i>
        <h4 class="card-title">Administrateurs Ministère</h4>
        <p class="text-muted">Accès aux paramètres avancés et à la gestion globale du système.</p>
        <a href="login-admin.php" class="btn btn-primary btn-login mt-2">
          <i class="fas fa-sign-in-alt"></i> Se connecter
        </a>
      </div>
    </div>

    <!-- Admin Université -->
    <div class="col-md-4">
      <div class="card p-4 bg-white text-dark login-option">
        <i class="fas fa-university"></i>
        <h4 class="card-title">Administrateurs Université</h4>
        <p class="text-muted">Accès aux paramètres internes et à la gestion universitaire.</p>
        <a href="login-banque.php" class="btn btn-primary btn-login mt-2">
          <i class="fas fa-sign-in-alt"></i> Se connecter
        </a>
      </div>
    </div>

    <!-- Exemple d’ajout futur : Étudiants -->
   

  </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Bootstrap JS (nécessaire pour les modales) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

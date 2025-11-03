<style>
    .bottom-nav {
  position: fixed;
  bottom: 0;
  width: 100%;
  height: 60px;
  background-color: #ffffff;
  display: flex;
  justify-content: space-around;
  align-items: center;
  box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.1);
  z-index: 1000;
  border-top: 1px solid #ddd;
}

.bottom-nav .nav-item {
  flex: 1;
  text-align: center;
  font-size: 12px;
  color: #555;
  padding-top: 5px;
  text-decoration: none;
  transition: all 0.2s ease-in-out;
}

.bottom-nav .nav-item i {
  font-size: 20px;
  display: block;
  margin-bottom: 2px;
}

.bottom-nav .nav-item.active,
.bottom-nav .nav-item:hover {
  color: #007bff;
}
.bottom-nav {
    position: fixed;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    background-color: white;
    border-radius: 30px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px 20px;
    z-index: 1000;
}

.bottom-nav .nav-item {
    text-decoration: none;
    color: #444;
    margin: 0 15px;
    font-size: 20px;
}

.bottom-nav .nav-item.active {
    color: #007bff;
}

.logout-btn {
    position: fixed;
    bottom: 80px; /* au-dessus du menu mobile */
    right: 20px;
    background-color: #dc3545; /* Rouge Bootstrap */
    color: white;
    border-radius: 50%;
    padding: 12px 14px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    font-size: 18px;
    z-index: 1050;
    text-align: center;
    transition: background-color 0.3s ease;
}

.logout-btn:hover {
    background-color: #c82333;
    color: white;
    text-decoration: none;
}


</style>
<?php
$current_page = basename($_SERVER['PHP_SELF']); // récupère le nom de la page en cours (ex: bordereaux.php)
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="bottom-nav">
  <a href="dashboard-etudiant.php" title="Page d'Accueil" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'dashboard-etudiant.php' ? 'active' : '' ?>">
    <i class="fas fa-home"></i>
  </a>
  <a href="bordereaux.php" title="Bordereaux" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'bordereaux.php' ? 'active' : '' ?>">
    <i class="fas fa-file-alt"></i>
  </a>
  <a href="logout-mobile.php" onclick="return confirm('Confirmez-vous la deconnexion?')" title="Se déconnecter" class="nav-item">
      <i class="fas fa-sign-out-alt"></i>
  </a>
</div>



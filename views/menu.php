<style>
.sidebar {
    width: 250px;
    background-color: #343a40;
    color: white;
    position: fixed;
    height: 100%;
    overflow-y: auto;
    left: 0;
    top: 0;
    transition: transform 0.3s ease;
    z-index: 1000;
}

.sidebar a {
    display: block;
    padding: 10px 20px;
    color: white;
    text-decoration: none;
}

.sidebar a.active {
    background-color: #495057;
    font-weight: bold;
}

.menu-toggle {
    display: none;
    position: fixed;
    top: 15px;
    left: 15px;
    z-index: 1100;
    background-color: #343a40;
    color: white;
    border: none;
    padding: 10px;
    font-size: 20px;
    cursor: pointer;
}

/* Mode mobile */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.open {
        transform: translateX(0);
    }
    .menu-toggle {
        display: block;
    }
}

</style>

<?php
    $currentPage = basename($_SERVER['PHP_SELF']);
?>
<!-- Bouton hamburger -->
<button class="menu-toggle" id="menuToggle">
    <i class="fas fa-bars"></i>
</button>

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-calendar-check"></i>
        <h4>Identification Nationale des Etudiants</h4>
    </div>
    <a href="dashboard.php" class="<?= ($currentPage == 'dashboard.php') ? 'active' : '' ?>">
        <i class="fas fa-chart-line me-2"></i>Tableau de bord
    </a>
   
    <a href="gestion_utilisateurs.php" class="<?= ($currentPage == 'gestion_utilisateurs.php') ? 'active' : '' ?>">
        <i class="fas fa-chalkboard-teacher me-2"></i>Utilisateurs(Université)
    </a>
    <a href="fichier-admin.php" class="<?= ($currentPage == 'fichier-admin.php') ? 'active' : '' ?>">
        <i class="fas fa-chalkboard-teacher me-2"></i>Fichier(Université)
    </a>




     
    
    <a href="logout.php" onclick="return confirm('Confirmez-vous la deconnexion?')">
        <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
    </a>
    <div class="scroll-indicator">
        <i class="fas fa-angle-down fa-bounce"></i>
    </div>
</div>

<script>
    document.getElementById('menuToggle').addEventListener('click', function () {
        document.getElementById('sidebar').classList.toggle('open');
    });
</script>

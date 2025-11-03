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
        <h4>Identification Etudiant</h4>
    </div>
    <a href="dashboard-universite.php" class="<?= ($currentPage == 'dashboard-universite.php') ? 'active' : '' ?>">
        <i class="fas fa-chart-line me-2"></i>Tableau de bord
    </a>

      <a href="option.php" class="<?= ($currentPage == 'option.php') ? 'active' : '' ?>">
            <i class="fas fa-check-circle me-2"></i>Option
        </a>
          <a href="promotion.php" class="<?= ($currentPage == 'promotion.php') ? 'active' : '' ?>">
            <i class="fas fa-check-circle me-2"></i>Promotion
        </a>
    
        <a href="etudiant.php" class="<?= ($currentPage == 'etudiant.php') ? 'active' : '' ?>">
            <i class="fas fa-check-circle me-2"></i>Etudiant
        </a>
          <a href="fichier.php" class="<?= ($currentPage == 'fichier.php') ? 'active' : '' ?>">
            <i class="fas fa-check-circle me-2"></i>Fichier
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

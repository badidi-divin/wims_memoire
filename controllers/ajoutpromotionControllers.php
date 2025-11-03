 <?php
    include '../models/connexion.php';

 if (isset($_POST['save'])) {
        $libelle=htmlspecialchars($_POST['libelle']);
        $universite=$_SESSION['universite'];
        

        $requete="INSERT INTO promotion SET designation='$libelle',universite='$universite'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Enregistrement effectué avec succès!!!!!")
            window.open('../views/promotion.php','_self')
        </script>
<?php
    }
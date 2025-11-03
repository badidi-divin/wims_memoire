 <?php
    include '../models/connexion.php';

 if (isset($_POST['save'])) {
        $libelle=htmlspecialchars($_POST['libelle']);
        $universite=$_SESSION['universite'];
        

        $requete="INSERT INTO option SET designation='$libelle',universite='$universite'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Enregistrement effectué avec succès!!!!!")
            window.open('../views/option.php','_self')
        </script>
<?php
    }
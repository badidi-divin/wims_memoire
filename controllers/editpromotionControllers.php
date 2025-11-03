  <?php
    include '../models/connexion.php';
    $id=$_GET['id'];
    $requete="SELECT * FROM promotion WHERE id='$id'";
    $req=$pdo->query($requete);
    $infoenseignant=$req->fetch();

    if (isset($_POST['save'])) {
        $libelle=htmlspecialchars($_POST['libelle']);
 
        

        $requete="UPDATE promotion SET designation='$libelle' WHERE id='$id'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Modification effectuée avec succès!!!!!")
            window.open('../views/promotion.php','_self')
        </script>
<?php
    }
    
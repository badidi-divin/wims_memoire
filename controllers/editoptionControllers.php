  <?php
    include '../models/connexion.php';
    $id=$_GET['id'];
    $requete="SELECT * FROM option WHERE id='$id'";
    $req=$pdo->query($requete);
    $infoenseignant=$req->fetch();

    if (isset($_POST['save'])) {
        $libelle=htmlspecialchars($_POST['libelle']);
 
        

        $requete="UPDATE option SET designation='$libelle' WHERE id='$id'";
        $req=$pdo->query($requete)
        ?>
        <script>
            alert("Modification effectuée avec succès!!!!!")
            window.open('../views/option.php','_self')
        </script>
<?php
    }
    
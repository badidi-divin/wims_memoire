<?php
// Suppression
    include '../models/connexion.php';
    $id3=$_SESSION['matricule'];
    $requete2="SELECT * FROM presence_etudiant WHERE code_etudiant='$id3'  ORDER BY code_etudiant ASC";
    $req=$pdo->query($requete2);

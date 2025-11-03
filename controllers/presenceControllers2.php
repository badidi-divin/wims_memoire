<?php
    
    include '../models/connexion.php';
    $code=$_SESSION['code'];
    $requete2="SELECT * FROM presence_etudiant WHERE code_etudiant='$code'  ORDER BY dates DESC";
    $req=$pdo->query($requete2);
    
<?php
require '../models/connexion.php';
require './fpdf/fpdf.php';

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, utf8_decode('Liste des paiements (filtrés)'), 0, 1, 'C');

// En-têtes
$pdf->SetFont('Arial', 'B', 10);
$headers = ['ID', 'Étudiant', 'Type Frais', 'Frais', 'Payé', 'Reste', 'État', 'Date Paiement'];
foreach ($headers as $h) {
    $pdf->Cell(35, 10, utf8_decode($h), 1);
}
$pdf->Ln();

// Appliquer les mêmes filtres que précédemment
$conditions = [];
$params = [];

if (!empty($_GET['id_paiement'])) {
    $conditions[] = "id_paiement LIKE :id_paiement";
    $params[':id_paiement'] = '%' . $_GET['id_paiement'] . '%';
}
if (!empty($_GET['etudiant'])) {
    $conditions[] = "etudiant LIKE :etudiant";
    $params[':etudiant'] = '%' . $_GET['etudiant'] . '%';
}
if (!empty($_GET['type_frais'])) {
    $conditions[] = "type_frais LIKE :type_frais";
    $params[':type_frais'] = '%' . $_GET['type_frais'] . '%';
}
if (!empty($_GET['a_payer'])) {
    $conditions[] = "a_payer = :a_payer";
    $params[':a_payer'] = $_GET['a_payer'];
}
if (!empty($_GET['date_paiement'])) {
    $conditions[] = "date_paiement = :date_paiement";
    $params[':date_paiement'] = $_GET['date_paiement'];
}

$sql = "SELECT * FROM paiement";
if ($conditions) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

// Données
$pdf->SetFont('Arial', '', 10);
while ($data = $stmt->fetch()) {
    $pdf->Cell(35, 10, utf8_decode($data['id_paiement']), 1);
    $pdf->Cell(35, 10, utf8_decode($data['etudiant']), 1);
    $pdf->Cell(35, 10, utf8_decode($data['type_frais']), 1);
    $pdf->Cell(35, 10, utf8_decode($data['frais']), 1);
    $pdf->Cell(35, 10, utf8_decode($data['a_payer']), 1);
    $pdf->Cell(35, 10, utf8_decode($data['reste']), 1);
    $etat = $data['etat'] == 1 ? 'En ordre' : 'Pas en ordre';
    $pdf->Cell(35, 10, utf8_decode($etat), 1);
    $pdf->Cell(35, 10, utf8_decode($data['date_paiement']), 1);
    $pdf->Ln();
}

$pdf->Output('I', 'paiements.pdf');
exit;

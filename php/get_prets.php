<?php
require_once 'config.php';
$conn = getConnection();
$sql = "SELECT id, n_compte, nom_client, nom_banque, montant,
               DATE_FORMAT(date_pret, '%Y-%m-%d') AS date_pret,
               taux_pret,
               ROUND(montant * (1 + taux_pret), 2) AS montant_a_payer
        FROM Pret_bancaire ORDER BY id DESC";
$result = $conn->query($sql);
$prets = [];
while ($row = $result->fetch_assoc()) { $prets[] = $row; }

$stats = [];
if (!empty($prets)) {
    $montants = array_column($prets, 'montant_a_payer');
    $stats = [
        'total' => round(array_sum($montants), 2),
        'min'   => round(min($montants), 2),
        'max'   => round(max($montants), 2),
        'count' => count($prets)
    ];
}
echo json_encode(['success' => true, 'data' => $prets, 'stats' => $stats]);
$conn->close();
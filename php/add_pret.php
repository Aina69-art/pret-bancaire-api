<?php
require 'config.php';
$data = json_decode(file_get_contents("php://input"), true);
$stmt = $pdo->prepare("INSERT INTO pret_bancaire 
    (n_compte, nom_client, nom_banque, montant, date_pret, taux_pret) 
    VALUES (:n_compte, :nom_client, :nom_banque, :montant, :date_pret, :taux_pret)");
$stmt->execute([
    ':n_compte'   => $data['n_compte'],
    ':nom_client' => $data['nom_client'],
    ':nom_banque' => $data['nom_banque'],
    ':montant'    => $data['montant'],
    ':date_pret'  => $data['date_pret'],
    ':taux_pret'  => $data['taux_pret']
]);
echo json_encode(["success" => true]);
?>
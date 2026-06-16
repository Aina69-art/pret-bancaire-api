<?php
require 'config.php';
$data = json_decode(file_get_contents("php://input"), true);
$stmt = $pdo->prepare("UPDATE pret_bancaire SET 
    n_compte=:n_compte, nom_client=:nom_client, nom_banque=:nom_banque,
    montant=:montant, date_pret=:date_pret, taux_pret=:taux_pret 
    WHERE id=:id");
$stmt->execute([
    ':id'         => $data['id'],
    ':n_compte'   => $data['n_compte'],
    ':nom_client' => $data['nom_client'],
    ':nom_banque' => $data['nom_banque'],
    ':montant'    => $data['montant'],
    ':date_pret'  => $data['date_pret'],
    ':taux_pret'  => $data['taux_pret']
]);
echo json_encode(["success" => true]);
?>
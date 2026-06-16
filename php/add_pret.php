<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success'=>false,'message'=>'Méthode non autorisée']); exit(); }
$data = json_decode(file_get_contents('php://input'), true);
$required = ['n_compte','nom_client','nom_banque','montant','date_pret','taux_pret'];
foreach ($required as $field) {
    if (empty($data[$field])) { echo json_encode(['success'=>false,'message'=>"Champ manquant: $field"]); exit(); }
}
$conn = getConnection();
$stmt = $conn->prepare("INSERT INTO Pret_bancaire (n_compte,nom_client,nom_banque,montant,date_pret,taux_pret) VALUES (?,?,?,?,?,?)");
$stmt->bind_param('sssdss', $data['n_compte'],$data['nom_client'],$data['nom_banque'],$data['montant'],$data['date_pret'],$data['taux_pret']);
if ($stmt->execute()) {
    echo json_encode(['success'=>true,'message'=>'Prêt ajouté','id'=>$conn->insert_id]);
} else {
    echo json_encode(['success'=>false,'message'=>$stmt->error]);
}
$stmt->close(); $conn->close();
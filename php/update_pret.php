<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'PUT') { echo json_encode(['success'=>false,'message'=>'Méthode non autorisée']); exit(); }
$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['id'])) { echo json_encode(['success'=>false,'message'=>'ID manquant']); exit(); }
$conn = getConnection();
$stmt = $conn->prepare("UPDATE Pret_bancaire SET n_compte=?,nom_client=?,nom_banque=?,montant=?,date_pret=?,taux_pret=? WHERE id=?");
$stmt->bind_param('sssdssi', $data['n_compte'],$data['nom_client'],$data['nom_banque'],$data['montant'],$data['date_pret'],$data['taux_pret'],$data['id']);
if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Prêt modifié']); }
else { echo json_encode(['success'=>false,'message'=>$stmt->error]); }
$stmt->close(); $conn->close();
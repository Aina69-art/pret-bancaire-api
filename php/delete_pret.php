<?php
require_once 'config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') { echo json_encode(['success'=>false,'message'=>'Méthode non autorisée']); exit(); }
$data = json_decode(file_get_contents('php://input'), true);
if (empty($data['id'])) { echo json_encode(['success'=>false,'message'=>'ID manquant']); exit(); }
$conn = getConnection();
$stmt = $conn->prepare("DELETE FROM Pret_bancaire WHERE id=?");
$stmt->bind_param('i', $data['id']);
if ($stmt->execute()) { echo json_encode(['success'=>true,'message'=>'Prêt supprimé']); }
else { echo json_encode(['success'=>false,'message'=>$stmt->error]); }
$stmt->close(); $conn->close();
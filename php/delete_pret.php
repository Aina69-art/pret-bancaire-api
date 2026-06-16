<?php
require 'config.php';
$data = json_decode(file_get_contents("php://input"), true);
$stmt = $pdo->prepare("DELETE FROM pret_bancaire WHERE id=:id");
$stmt->execute([':id' => $data['id']]);
echo json_encode(["success" => true]);
?>
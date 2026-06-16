<?php
require 'config.php';
$stmt = $pdo->query("SELECT * FROM pret_bancaire ORDER BY id DESC");
$prets = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($prets);
?>
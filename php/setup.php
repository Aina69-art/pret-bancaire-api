<?php
require 'config.php';

$sql = "CREATE TABLE IF NOT EXISTS pret_bancaire (
    id          SERIAL PRIMARY KEY,
    n_compte    VARCHAR(20)   NOT NULL UNIQUE,
    nom_client  VARCHAR(100)  NOT NULL,
    nom_banque  VARCHAR(100)  NOT NULL,
    montant     DECIMAL(15,2) NOT NULL,
    date_pret   DATE          NOT NULL,
    taux_pret   DECIMAL(5,4)  NOT NULL
)";

$pdo->exec($sql);
echo json_encode(["success" => "Table créée avec succès !"]);
?>
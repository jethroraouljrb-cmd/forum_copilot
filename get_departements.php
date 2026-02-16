<?php
// return JSON list of departments for a given faculty (faculte)
require_once __DIR__ . '/config/database.php';

header('Content-Type: application/json; charset=utf-8');
$fid = isset($_GET['faculte_id']) ? intval($_GET['faculte_id']) : 0;
if($fid > 0){
    $stmt = $pdo->prepare('SELECT id, nom_departement FROM departements WHERE faculte_id = ?');
    $stmt->execute([$fid]);
    $deps = $stmt->fetchAll();
    echo json_encode($deps);
} else {
    echo json_encode([]);
}

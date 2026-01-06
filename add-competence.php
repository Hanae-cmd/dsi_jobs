<?php
require_once '../config/database.php';

$poste_id = intval($_POST['poste_id'] ?? 0);
$nom = trim($_POST['nom'] ?? '');
$niveau_id = intval($_POST['niveau_id'] ?? 0);

if (!$poste_id || !$niveau_id || $nom === '') {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$sql = "INSERT INTO competences (poste_id, nom, niveau_id) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('isi', $poste_id, $nom, $niveau_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}

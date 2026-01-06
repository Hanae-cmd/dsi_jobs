<?php
require_once '../config/database.php';

$id = intval($_POST['id'] ?? 0);
$poste_id = intval($_POST['poste_id'] ?? 0);
$nom = trim($_POST['nom'] ?? '');
$niveau_id = intval($_POST['niveau_id'] ?? 0);

if (!$id || !$poste_id || !$nom || !$niveau_id) {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$sql = "UPDATE competences SET nom = ?, niveau_id = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sii', $nom, $niveau_id, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}
?>

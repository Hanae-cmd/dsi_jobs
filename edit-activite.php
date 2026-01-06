<?php
require_once '../config/database.php';

$id = intval($_POST['id'] ?? 0);
$description = trim($_POST['description'] ?? '');
$poste_id = intval($_POST['poste_id'] ?? 0);

header('Content-Type: application/json');

if ($id <= 0 || $poste_id <= 0 || $description === '') {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$sql = "UPDATE activites SET description = ? WHERE id = ? AND poste_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sii', $description, $id, $poste_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}
?>

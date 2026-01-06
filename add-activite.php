<?php
require_once '../config/database.php';

$description = trim($_POST['description'] ?? '');
$poste_id = intval($_POST['poste_id'] ?? 0);

header('Content-Type: application/json');

if ($poste_id <= 0 || $description === '') {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$sql = "INSERT INTO activites (poste_id, description) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param('is', $poste_id, $description);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}
?>

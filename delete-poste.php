<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID invalide']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM postes WHERE id = ?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Poste non trouvé']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression']);
}

$stmt->close();
$conn->close();
?>

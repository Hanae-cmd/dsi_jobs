<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$intitule = trim($_POST['intitule'] ?? '');

if ($id <= 0 || $intitule === '') {
    echo json_encode(['success' => false, 'message' => 'ID ou intitulé manquant']);
    exit;
}

// Préparation de la requête de mise à jour
$stmt = $conn->prepare("UPDATE emploi_type SET intitule = ? WHERE id = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Erreur préparation requête']);
    exit;
}

$stmt->bind_param('si', $intitule, $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo json_encode(['success' => true]);
    } else {
        // Pas de ligne modifiée (peut-être même si données identiques)
        echo json_encode(['success' => true, 'message' => 'Aucune modification détectée']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
}

$stmt->close();
$conn->close();
?>


<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);
$nom = trim($_POST['nom'] ?? '');

if ($id <= 0 || $nom === '') {
    echo json_encode(['success' => false, 'message' => 'Données invalides']);
    exit;
}

$stmt = $conn->prepare("UPDATE sous_familles SET nom = ? WHERE id = ?");
$stmt->bind_param("si", $nom, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
}

$stmt->close();
?>





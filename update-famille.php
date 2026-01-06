<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $nom = trim($_POST['nom'] ?? '');
    if ($id <= 0 || $nom === '') {
        echo json_encode(['success' => false, 'message' => 'Données invalides.']);
        exit;
    }

    $stmt = $conn->prepare("UPDATE familles SET nom = ? WHERE id = ?");
    $stmt->bind_param("si", $nom, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur mise à jour base.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}

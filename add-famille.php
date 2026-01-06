<?php
header('Content-Type: application/json');
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    if ($nom === '') {
        echo json_encode(['success' => false, 'message' => 'Le nom ne peut pas être vide.']);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO familles (nom) VALUES (?)");
    $stmt->bind_param("s", $nom);
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur base de données.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Méthode non autorisée.']);
}

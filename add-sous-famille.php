<?php
require_once '../config/database.php';

$nom = trim($_POST['nom'] ?? '');
$famille_id = (int) ($_POST['famille_id'] ?? 0);

header('Content-Type: application/json');

if (empty($nom) || !$famille_id) {
    echo json_encode(['success' => false, 'message' => 'Nom ou famille manquant']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO sous_familles (nom, famille_id) VALUES (?, ?)");
$stmt->bind_param("si", $nom, $famille_id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur insertion BDD']);
}

$stmt->close();

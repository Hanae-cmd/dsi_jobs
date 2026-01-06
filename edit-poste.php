<?php
session_start();
header('Content-Type: application/json');
require_once '../config/database.php';

// Vérifie que l'utilisateur est connecté (optionnel selon ton système)
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non autorisé']);
    exit;
}

// Récupère et sécurise les données POST
$id = intval($_POST['id'] ?? 0);
$emploi_type_id = intval($_POST['emploi_type_id'] ?? 0);
$titre = trim($_POST['titre'] ?? '');
$mission = trim($_POST['mission'] ?? '');
$postes_afferents = trim($_POST['postes_afferents'] ?? '');
$conditions_acces = trim($_POST['conditions_acces'] ?? '');

// Validation simple
if ($id <= 0 || $emploi_type_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID invalide']);
    exit;
}

if ($titre === '') {
    echo json_encode(['success' => false, 'message' => 'Le titre du poste est obligatoire']);
    exit;
}

// Mise à jour en base
$sql = "UPDATE postes SET titre = ?, mission = ?, postes_afferents = ?, conditions_acces = ?, emploi_type_id = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Erreur préparation requête']);
    exit;
}

$stmt->bind_param('ssssii', $titre, $mission, $postes_afferents, $conditions_acces, $emploi_type_id, $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la mise à jour']);
}

$stmt->close();
$conn->close();

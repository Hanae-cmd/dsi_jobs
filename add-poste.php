<?php
require_once '../config/database.php';

header('Content-Type: application/json');

// Récupération et nettoyage des données POST
$titre = trim($_POST['titre'] ?? '');
$mission = trim($_POST['mission'] ?? '');
$postes_afferents = trim($_POST['postes_afferents'] ?? '');
$conditions_acces = trim($_POST['conditions_acces'] ?? '');
$emploi_type_id = intval($_POST['emploi_type_id'] ?? 0);

// Vérification des données essentielles
if ($titre === '' || $emploi_type_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Le titre et l\'emploi type sont obligatoires.']);
    exit;
}

// Préparation de la requête
$stmt = $conn->prepare("INSERT INTO postes (titre, mission, postes_afferents, conditions_acces, emploi_type_id) VALUES (?, ?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Erreur préparation requête : ' . $conn->error]);
    exit;
}

$stmt->bind_param("ssssi", $titre, $mission, $postes_afferents, $conditions_acces, $emploi_type_id);

// Exécution de la requête
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'insertion : ' . $stmt->error]);
}

$stmt->close();
$conn->close();
?>


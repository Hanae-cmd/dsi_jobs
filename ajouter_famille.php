<?php
require_once '../config/database.php'; // qui définit $conn (mysqli)

header('Content-Type: application/json');

if (!isset($_POST['nom']) || empty(trim($_POST['nom']))) {
    echo json_encode(['success' => false, 'message' => 'Nom de famille requis']);
    exit;
}

$nom = trim($_POST['nom']);

// Vérifier si famille existe déjà
$stmtCheck = $conn->prepare("SELECT id FROM familles WHERE nom = ?");
$stmtCheck->bind_param("s", $nom);
$stmtCheck->execute();
$stmtCheck->store_result();

if ($stmtCheck->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'Cette famille existe déjà']);
    $stmtCheck->close();
    exit;
}
$stmtCheck->close();

// Insérer nouvelle famille
$stmtInsert = $conn->prepare("INSERT INTO familles (nom) VALUES (?)");
$stmtInsert->bind_param("s", $nom);

if ($stmtInsert->execute()) {
    echo json_encode(['success' => true, 'id' => $stmtInsert->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur base de données']);
}

$stmtInsert->close();
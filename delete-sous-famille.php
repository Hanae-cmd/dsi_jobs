<?php
require_once '../config/database.php';

$id = intval($_POST['id'] ?? 0);
$response = ['success' => false];

if ($id <= 0) {
    $response['message'] = "ID invalide";
    echo json_encode($response);
    exit;
}

// Vérifie s'il existe des emplois types associés
$check = $conn->prepare("SELECT COUNT(*) FROM emploi_type WHERE sous_famille_id = ?");
$check->bind_param("i", $id);
$check->execute();
$check->bind_result($count);
$check->fetch();
$check->close();

if ($count > 0) {
    $response['message'] = "Impossible de supprimer : des emplois types sont liés à cette sous-famille.";
    echo json_encode($response);
    exit;
}

// Sinon, suppression
$stmt = $conn->prepare("DELETE FROM sous_famille WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['message'] = "Erreur lors de la suppression.";
}

echo json_encode($response);




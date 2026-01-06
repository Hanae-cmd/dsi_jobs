<?php
require_once '../config/database.php';  // connexion $conn

header('Content-Type: application/json');

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID famille invalide']);
    exit;
}

// Vérifier s'il existe des sous-familles liées
$stmt = $conn->prepare("SELECT COUNT(*) AS nb FROM sous_familles WHERE famille_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['nb'] > 0) {
    // La famille a des sous-familles, suppression impossible
    echo json_encode(['success' => false, 'message' => 'Suppression impossible : la famille contient des sous-familles.']);
    $stmt->close();
    exit;
}
$stmt->close();

// Pas de sous-familles, suppression possible
$stmtDel = $conn->prepare("DELETE FROM familles WHERE id = ?");
$stmtDel->bind_param("i", $id);
if ($stmtDel->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression.']);
}
$stmtDel->close();
?>


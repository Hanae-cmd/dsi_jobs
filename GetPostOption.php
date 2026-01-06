<?php
require_once '../config/database.php';

$results = [];

if (isset($_GET['emploi_type_id']) && is_numeric($_GET['emploi_type_id'])) {
    $emploi_type_id = intval($_GET['emploi_type_id']);

    $sql = "SELECT id, titre FROM postes WHERE emploi_type_id = ? ORDER BY titre ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $emploi_type_id);

    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $results[] = [
            'id' => $row['id'],
            'nom' => $row['titre']  // On renomme 'titre' en 'nom' pour correspondre au JS
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($results);
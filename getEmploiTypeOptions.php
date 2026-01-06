<?php
require_once '../config/database.php';

$results = [];

if (isset($_GET['sous_famille_id']) && is_numeric($_GET['sous_famille_id'])) {
    $sous_famille_id = intval($_GET['sous_famille_id']);

    if (isset($_GET['search']) && $_GET['search'] !== '') {
        $search = '%' . $conn->real_escape_string($_GET['search']) . '%';
        $sql = "SELECT id, intitule FROM emploi_type WHERE sous_famille_id = ? AND intitule LIKE ? ORDER BY intitule ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('is', $sous_famille_id, $search);
    } else {
        $sql = "SELECT id, intitule FROM emploi_type WHERE sous_famille_id = ? ORDER BY intitule ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $sous_famille_id);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $results[] = [
            'id' => $row['id'],
            'nom' => $row['intitule']  // On renomme ici pour correspondre à ton JS
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($results);
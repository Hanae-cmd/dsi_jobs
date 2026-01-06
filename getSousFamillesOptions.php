<?php
require_once '../config/database.php';

$results = [];

if (isset($_GET['famille_id']) && is_numeric($_GET['famille_id'])) {
    $famille_id = intval($_GET['famille_id']);

    if (isset($_GET['query']) && $_GET['query'] !== '') {
        $search = '%' . $conn->real_escape_string($_GET['query']) . '%';
        $sql = "SELECT id, nom FROM sous_familles WHERE famille_id = ? AND nom LIKE ? ORDER BY nom ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('is', $famille_id, $search);
    } else {
        $sql = "SELECT id, nom FROM sous_familles WHERE famille_id = ? ORDER BY nom ASC";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('i', $famille_id);
    }

    $stmt->execute();
    $res = $stmt->get_result();

    while ($row = $res->fetch_assoc()) {
        $results[] = $row;
    }
}

header('Content-Type: application/json');
echo json_encode($results);
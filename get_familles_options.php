<?php
require_once '../config/database.php';

$results = [];

if (isset($_GET['query']) && $_GET['query'] !== '') {
    $search = '%' . $conn->real_escape_string($_GET['query']) . '%';
    $sql = "SELECT id, nom FROM familles WHERE nom LIKE ? ORDER BY nom ASC";
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param('s', $search);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res) {
            while ($row = $res->fetch_assoc()) {
                $results[] = $row;
            }
        }
        $stmt->close();
    }
} else {
    $sql = "SELECT id, nom FROM familles ORDER BY nom ASC";
    $res = $conn->query($sql);

    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $results[] = $row;
        }
    }
}

header('Content-Type: application/json');
echo json_encode($results);
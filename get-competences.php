<?php
require_once '../config/database.php';

$poste_id = intval($_GET['poste_id'] ?? 0);
if (!$poste_id) {
    echo '<p>ID poste invalide.</p>';
    exit;
}

$sql = "SELECT c.id, c.nom, n.nom AS niveau
        FROM competences c
        LEFT JOIN niveaux n ON c.niveau_id = n.id
        WHERE c.poste_id = ?
        ORDER BY c.id";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $poste_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="d-flex align-items-center mb-2" data-competence-id="' . intval($row['id']) . '">';
        echo '<span class="flex-grow-1">' . htmlspecialchars($row['nom']) . ' (' . htmlspecialchars($row['niveau']) . ')</span>';
        echo '<button class="btn btn-info btn-sm ms-2 btn-edit-competence" data-id="' . intval($row['id']) . '">✏</button>';
        echo '<button class="btn btn-danger btn-sm ms-2 btn-delete-competence" data-id="' . intval($row['id']) . '">🗑</button>';
        echo '</div>';
    }
} else {
    echo '<p>Aucune compétence trouvée.</p>';
}
?>

<?php
require_once '../config/database.php';

$poste_id = intval($_GET['poste_id'] ?? 0);
if ($poste_id <= 0) {
    echo '<p>ID poste invalide.</p>';
    exit;
}

$sql = "SELECT * FROM activites WHERE poste_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $poste_id);
$stmt->execute();
$result = $stmt->get_result();

echo '<div class="d-flex justify-content-between align-items-center mb-3">';
echo '<h6>🚀 Activités</h6>';
echo '<button class="btn btn-success btn-sm" id="btnAddActivite" data-poste-id="' . $poste_id . '">➕ Ajouter une activité</button>';
echo '</div>';

if ($result->num_rows > 0) {
    while ($activite = $result->fetch_assoc()) {
        echo '<div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">';
        echo '<div>' . htmlspecialchars($activite['description']) . '</div>';
        echo '<div>';
        echo '<button class="btn btn-sm btn-info btn-view-activite" data-id="' . $activite['id'] . '" title="Voir">👁</button> ';
        echo '<button class="btn btn-sm btn-warning btn-edit-activite" data-id="' . $activite['id'] . '" title="Modifier">✏</button> ';
        echo '<button class="btn btn-sm btn-danger btn-delete-activite" data-id="' . $activite['id'] . '" title="Supprimer">🗑</button>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo '<p>Aucune activité trouvée.</p>';
}
?>




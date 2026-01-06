<?php
require_once '../config/database.php';
$emploi_type_id = intval($_POST['emploi_type_id'] ?? 0);

$sql = "SELECT * FROM postes WHERE emploi_type_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $emploi_type_id);
$stmt->execute();
$result = $stmt->get_result();

echo '<h6 class="mb-3">Postes liés à cet emploi type</h6>';

// 🔵 BOUTON À DROITE
echo '<div class="text-end mb-3">';
echo '<button class="btn btn-success btn-sm" id="btnAddPoste" data-emploi-id="' . $emploi_type_id . '">➕ Ajouter un poste</button>';
echo '</div>';

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="card mb-2">';
        echo '<div class="card-body d-flex justify-content-between align-items-center">';
        echo '<span>' . htmlspecialchars($row['titre']) . '</span>';
        echo '<div>';
        echo '<button class="btn btn-sm btn-primary btn-view-fiche me-1" data-id="' . $row['id'] . '">👁</button>';
        echo '<button class="btn btn-sm btn-warning btn-edit-poste me-1" data-id="' . $row['id'] . '" data-emploi-id="' . $emploi_type_id . '">✏️</button>';
        echo '<button class="btn btn-sm btn-danger btn-delete-poste" data-id="' . $row['id'] . '" data-emploi-id="' . $emploi_type_id . '">🗑️</button>';
        echo '</div>';
        echo '</div></div>';
    }
} else {
    echo '<p>Aucun poste trouvé.</p>';
}
?>








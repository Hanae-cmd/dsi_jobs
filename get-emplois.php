<?php
require_once '../config/database.php';

$sous_famille_id = intval($_POST['sous_famille_id'] ?? 0);

if ($sous_famille_id <= 0) {
    echo '<p>ID sous-famille invalide.</p>';
    exit;
}

$sql = "SELECT * FROM emploi_type WHERE sous_famille_id = ? ORDER BY intitule";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $sous_famille_id);
$stmt->execute();
$result = $stmt->get_result();

echo '<div class="d-flex justify-content-between align-items-center mb-3">';
echo '<h5 class="mb-0">Emplois types de la sous-famille</h5>';
echo '<button class="btn btn-success btn-sm" id="btnAddEmploiType" data-sous-famille-id="' . $sous_famille_id . '">➕ Ajouter un emploi type</button>';
echo '</div>';

if ($result->num_rows > 0) {
    while ($emploi = $result->fetch_assoc()) {
        echo '<div class="card mb-2">';
        echo '<div class="card-body d-flex justify-content-between align-items-center">';
       echo '<strong>' . htmlspecialchars($emploi['code']) . ' - ' . htmlspecialchars($emploi['intitule']) . '</strong>';

        echo '<div>';
        echo '<button class="btn btn-sm btn-info btn-view-postes" data-id="' . $emploi['id'] . '">👁</button> ';
        echo '<button class="btn btn-sm btn-warning btn-edit-emploi" data-id="' . $emploi['id'] . '" data-intitule="' . htmlspecialchars($emploi['intitule'], ENT_QUOTES) . '" data-sous-famille-id="' . $sous_famille_id . '">✏</button> ';
        echo '<button class="btn btn-sm btn-danger btn-delete-emploi" data-id="' . $emploi['id'] . '" data-sous-famille-id="' . $sous_famille_id . '">🗑</button>';
        echo '</div>';
        echo '</div></div>';
    }
} else {
    echo '<p>Aucun emploi type trouvé pour cette sous-famille.</p>';
}
$stmt->close();
?>





<?php
require_once '../config/database.php';

$famille_id = intval($_POST['famille_id'] ?? 0);

if ($famille_id <= 0) {
    echo "<div class='alert alert-warning'>ID famille invalide.</div>";
    exit;
}

// Récupère le nom de la famille (optionnel, pour afficher le titre)
$stmtFam = $conn->prepare("SELECT nom FROM familles WHERE id = ?");
$stmtFam->bind_param("i", $famille_id);
$stmtFam->execute();
$resultFam = $stmtFam->get_result();
$famille = $resultFam->fetch_assoc();
$nomFamille = $famille ? htmlspecialchars($famille['nom']) : "Inconnue";
$stmtFam->close();

// Bouton Ajouter sous-famille
echo "<div class='d-flex justify-content-between align-items-center mb-3'>";
echo "<h4>Sous-familles de la famille : <strong>$nomFamille</strong></h4>";
echo "<button class='btn btn-primary btn-sm' id='btnAddSousFamille' data-famille-id='$famille_id'>➕ Ajouter une sous-famille</button>";
echo "</div>";

// Récupère les sous-familles
$stmt = $conn->prepare("SELECT * FROM sous_familles WHERE famille_id = ?");
$stmt->bind_param("i", $famille_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<div class='alert alert-info'>Aucune sous-famille trouvée pour cette famille.</div>";
} else {
    while ($sf = $result->fetch_assoc()) {
        $id = $sf['id'];
        $nom = htmlspecialchars($sf['nom']);
        echo '<div class="sousfamille-item mb-2 p-2 border rounded d-flex justify-content-between align-items-center">';
        echo "<span>$nom</span>";
        echo '<div>';
        echo "<button class='btn btn-primary btn-sm btn-edit-sousfamille me-1' data-id='$id' data-nom='".htmlspecialchars($sf['nom'], ENT_QUOTES)."' data-famille-id='$famille_id'>✏ Modifier</button>";
        echo "<button class='btn btn-danger btn-sm btn-delete-sousfamille me-1' data-id='$id' data-famille-id='$famille_id'>🗑 Supprimer</button>";
        echo "<button class='btn btn-info btn-sm btn-view-emplois' data-id='$id'>👁 Consulter emplois types</button>";
        echo '</div>';
        echo '</div>';
    }
}

$stmt->close();
?>




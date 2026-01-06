<?php
require_once '../config/database.php';

$poste_id = isset($_GET['poste_id']) ? intval($_GET['poste_id']) : 0;
if ($poste_id <= 0) {
    echo json_encode(['error' => 'ID de poste invalide']);
    exit;
}

// Mission du poste (dans postes)
$sqlMission = "SELECT mission FROM postes WHERE id = ?";
$stmtMission = $conn->prepare($sqlMission);
$stmtMission->bind_param('i', $poste_id);
$stmtMission->execute();
$resMission = $stmtMission->get_result();
$mission = ($row = $resMission->fetch_assoc()) ? $row['mission'] : 'Aucune mission';

// Activités
$sqlActivites = "SELECT id, description FROM activites WHERE poste_id = ?";
$stmtActivites = $conn->prepare($sqlActivites);
$stmtActivites->bind_param('i', $poste_id);
$stmtActivites->execute();
$resActivites = $stmtActivites->get_result();

$activites = [];
while ($row = $resActivites->fetch_assoc()) {
    $activites[] = ['id' => $row['id'], 'description' => $row['description']];
}

// Environnements (internes + externes)
$sqlEnv = "SELECT id, internes, externes FROM environnements WHERE poste_id = ?";
$stmtEnv = $conn->prepare($sqlEnv);
$stmtEnv->bind_param('i', $poste_id);
$stmtEnv->execute();
$resEnv = $stmtEnv->get_result();

$environnements = [];
if ($row = $resEnv->fetch_assoc()) {
    if (!empty($row['internes'])) {
        $environnements[] = ['id' => $row['id'], 'type' => 'Interne', 'description' => $row['internes']];
    }
    if (!empty($row['externes'])) {
        $environnements[] = ['id' => $row['id'], 'type' => 'Externe', 'description' => $row['externes']];
    }
}

// Compétences requises
$sqlComp = "
    SELECT 
        c.id,
        d.nom AS domaine,
        cr.nom AS competence,
        n.nom AS niveau
    FROM competences c
    LEFT JOIN domaines d ON c.domaine_id = d.id
    LEFT JOIN competences_requises cr ON c.competence_id = cr.id
    LEFT JOIN niveaux n ON c.niveau_id = n.id
    WHERE c.poste_id = ?
";

$stmtComp = $conn->prepare($sqlComp);
$stmtComp->bind_param('i', $poste_id);
$stmtComp->execute();
$resComp = $stmtComp->get_result();

$competences = [];
while ($row = $resComp->fetch_assoc()) {
    $competences[] = [
        'id' => $row['id'],
        'domaine' => $row['domaine'] ?? 'N/A',
        'competence' => $row['competence'] ?? 'N/A',
        'niveau' => $row['niveau'] ?? 'N/A',
    ];
}

header('Content-Type: application/json');
echo json_encode([
    'mission' => $mission,
    'activites' => $activites,
    'environnements' => $environnements,
    'competences' => $competences
]);
<?php
require_once('../config/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les valeurs envoyées
    $famille = trim($_POST['famille'] ?? '');
    $sousFamille = trim($_POST['sous_famille'] ?? '');
    $emploiType = trim($_POST['emploi_type'] ?? '');
    $mission = trim($_POST['mission'] ?? '');
    $activites = trim($_POST['activites'] ?? '');
    $environnement = trim($_POST['environnement'] ?? '');
    $competence = trim($_POST['competence'] ?? '');
    $niveau = trim($_POST['niveau'] ?? '');
    $domaine = trim($_POST['domaine'] ?? '');

    try {
        $conn->beginTransaction();

        // Vérifier ou insérer la famille
        $stmt = $conn->prepare("SELECT id FROM familles WHERE nom = ?");
        $stmt->execute([$famille]);
        $idFamille = $stmt->fetchColumn();
        if (!$idFamille) {
            $stmt = $conn->prepare("INSERT INTO familles (nom) VALUES (?)");
            $stmt->execute([$famille]);
            $idFamille = $conn->lastInsertId();
        }

        // Vérifier ou insérer la sous-famille
        $stmt = $conn->prepare("SELECT id FROM sous_familles WHERE nom = ? AND famille_id = ?");
        $stmt->execute([$sousFamille, $idFamille]);
        $idSousFamille = $stmt->fetchColumn();
        if (!$idSousFamille) {
            $stmt = $conn->prepare("INSERT INTO sous_familles (nom, famille_id) VALUES (?, ?)");
            $stmt->execute([$sousFamille, $idFamille]);
            $idSousFamille = $conn->lastInsertId();
        }

        // Vérifier ou insérer l'emploi type
        $stmt = $conn->prepare("SELECT id FROM emploi_type WHERE nom = ? AND sous_famille_id = ?");
        $stmt->execute([$emploiType, $idSousFamille]);
        $idEmploiType = $stmt->fetchColumn();
        if (!$idEmploiType) {
            $stmt = $conn->prepare("INSERT INTO emploi_type (nom, sous_famille_id) VALUES (?, ?)");
            $stmt->execute([$emploiType, $idSousFamille]);
            $idEmploiType = $conn->lastInsertId();
        }

        // Insérer le poste
        $stmt = $conn->prepare("INSERT INTO postes (emploi_type_id, mission, activites, environnement) VALUES (?, ?, ?, ?)");
        $stmt->execute([$idEmploiType, $mission, $activites, $environnement]);
        $idPoste = $conn->lastInsertId();

        // Vérifier ou insérer domaine
        $stmt = $conn->prepare("SELECT id FROM domaines WHERE nom = ?");
        $stmt->execute([$domaine]);
        $idDomaine = $stmt->fetchColumn();
        if (!$idDomaine) {
            $stmt = $conn->prepare("INSERT INTO domaines (nom) VALUES (?)");
            $stmt->execute([$domaine]);
            $idDomaine = $conn->lastInsertId();
        }

        // Vérifier ou insérer compétence
        $stmt = $conn->prepare("SELECT id FROM competences WHERE nom = ? AND domaine_id = ?");
        $stmt->execute([$competence, $idDomaine]);
        $idCompetence = $stmt->fetchColumn();
        if (!$idCompetence) {
            $stmt = $conn->prepare("INSERT INTO competences (nom, domaine_id) VALUES (?, ?)");
            $stmt->execute([$competence, $idDomaine]);
            $idCompetence = $conn->lastInsertId();
        }

        // Vérifier ou insérer niveau
        $stmt = $conn->prepare("SELECT id FROM niveaux WHERE libelle = ?");
        $stmt->execute([$niveau]);
        $idNiveau = $stmt->fetchColumn();
        if (!$idNiveau) {
            $stmt = $conn->prepare("INSERT INTO niveaux (libelle) VALUES (?)");
            $stmt->execute([$niveau]);
            $idNiveau = $conn->lastInsertId();
        }

        // Lier compétence au poste
        $stmt = $conn->prepare("INSERT INTO competences_requises (poste_id, competence_id, niveau_id) VALUES (?, ?, ?)");
        $stmt->execute([$idPoste, $idCompetence, $idNiveau]);

        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Poste ajouté avec succès.']);
    } catch (Exception $e) {
        $conn->rollBack();
        echo json_encode(['success' => false, 'message' => 'Erreur : ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Requête non valide']);
}
?>
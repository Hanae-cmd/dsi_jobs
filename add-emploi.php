<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once '../config/database.php'; // ← Connexion MySQLi (avec $conn)

$response = ['success' => false, 'message' => 'Erreur inconnue'];

try {
    if (!isset($_POST['code'], $_POST['intitule'], $_POST['sous_famille_id'])) {
        throw new Exception("Champs manquants");
    }

    $code = trim($_POST['code']);
    $intitule = trim($_POST['intitule']);
    $sous_famille_id = intval($_POST['sous_famille_id']);

    if (empty($code) || empty($intitule)) {
        throw new Exception("Le code et l'intitulé sont requis");
    }

    // ✅ Syntaxe correcte avec MySQLi
    $stmt = $conn->prepare("INSERT INTO emploi_type (code, intitule, sous_famille_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $code, $intitule, $sous_famille_id);
    $stmt->execute();

    $response['success'] = true;

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>





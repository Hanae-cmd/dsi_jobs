<?php
require_once '../config/database.php';
$poste_id = intval($_POST['poste_id'] ?? 0);
$type = $_POST['type'] ?? '';
$desc = trim($_POST['description'] ?? '');
if ($poste_id <= 0 || !$type || !$desc) exit('error');

if ($type === 'interne') {
  $stmt = $conn->prepare("INSERT INTO environnements (poste_id, internes) VALUES (?, ?)");
} else {
  $stmt = $conn->prepare("INSERT INTO environnements (poste_id, externes) VALUES (?, ?)");
}
$stmt->bind_param('is', $poste_id, $desc);
echo $stmt->execute() ? 'ok' : 'error';

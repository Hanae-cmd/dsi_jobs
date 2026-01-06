<?php
require_once '../config/database.php';
$id = intval($_POST['id'] ?? 0);
$desc = trim($_POST['description'] ?? '');
if ($id <= 0 || !$desc) exit('error');

$stmt = $conn->prepare("UPDATE environnements SET internes = ?, externes = ? WHERE id = ?");
$stmt->bind_param('ssi', $desc, $desc, $id);
echo $stmt->execute() ? 'ok' : 'error';

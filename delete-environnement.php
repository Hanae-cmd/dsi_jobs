<?php
require_once '../config/database.php';
$id = intval($_POST['id'] ?? 0);
if ($id <= 0) exit('error');
$stmt = $conn->prepare("DELETE FROM environnements WHERE id = ?");
$stmt->bind_param('i', $id);
echo $stmt->execute() ? 'ok' : 'error';

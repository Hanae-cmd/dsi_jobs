<?php
require_once '../config/database.php';
$poste_id = intval($_GET['poste_id'] ?? 0);
header('Content-Type: application/json');
if ($poste_id <= 0) exit(json_encode([]));

$stmt = $conn->prepare("SELECT id, type, externes, internes FROM environnements WHERE poste_id = ?");
$stmt->bind_param('i', $poste_id);
$stmt->execute();
$res = $stmt->get_result();
$list = [];
while ($env = $res->fetch_assoc()) {
    $type = $env['internes'] ? 'interne' : 'externe';
    $description = $env['internes'] ?: $env['externes'];
    $list[] = ['id'=>$env['id'],'type'=>$type,'description'=>$description];
}
echo json_encode($list);

<?php
require_once '../config/database.php';

$sql = "SELECT * FROM familles ORDER BY nom";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($famille = $result->fetch_assoc()) {
        echo '<div class="card mb-2">';
        echo '<div class="card-body d-flex justify-content-between align-items-center">';
        echo '<strong>' . htmlspecialchars($famille['nom']) . '</strong>';
        echo '<div>';
        echo '<button class="btn btn-sm btn-info btn-view-sousfamille" data-id="' . $famille['id'] . '">👁</button> ';
        echo '<button class="btn btn-sm btn-warning btn-edit-famille" data-id="' . $famille['id'] . '" data-nom="' . htmlspecialchars($famille['nom'], ENT_QUOTES) . '">✏</button> ';
        echo '<button class="btn btn-sm btn-danger btn-delete-famille" data-id="' . $famille['id'] . '">🗑</button>';
        echo '</div>';
        echo '</div></div>';
    }
} else {
    echo '<p>Aucune famille trouvée.</p>';
}
?>

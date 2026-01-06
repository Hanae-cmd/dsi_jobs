<?php
$conn = new mysqli("localhost", "root", "", "dsi_jobs");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}
?>

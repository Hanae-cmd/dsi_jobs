<?php
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    echo '<p>ID invalide.</p>';
    exit;
}

$sql = "SELECT * FROM environnements WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$environnement = $result->fetch_assoc();
if (!$environnement) {
    echo '<p>Environnement non trouvé.</p>';
    exit;
}
?>

<div class="modal fade" id="modalEditEnvironnement" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditEnvironnement">
      <input type="hidden" name="id" value="<?= intval($environnement['id']) ?>">
      <input type="hidden" name="poste_id" value="<?= intval($environnement['poste_id']) ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">✏ Modifier environnement</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="nomEnvironnementEdit" class="form-label">Nom de l'environnement</label>
            <input type="text" class="form-control" id="nomEnvironnementEdit" name="nom" value="<?= htmlspecialchars($environnement['nom']) ?>" required>
          </div>
          <div class="mb-3">
            <label for="typeEnvironnementEdit" class="form-label">Type</label>
            <select class="form-select" id="typeEnvironnementEdit" name="type" required>
              <option value="interne" <?= $environnement['type'] === 'interne' ? 'selected' : '' ?>>Interne</option>
              <option value="externe" <?= $environnement['type'] === 'externe' ? 'selected' : '' ?>>Externe</option>
            </select>
          </div>
          <div id="editEnvironnementError" class="text-danger"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </div>
    </form>
  </div>
</div>

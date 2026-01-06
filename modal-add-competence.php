<?php
require_once '../config/database.php';

$poste_id = intval($_GET['poste_id'] ?? 0);
?>

<div class="modal fade" id="modalAddCompetence" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAddCompetence">
      <input type="hidden" name="poste_id" value="<?= $poste_id ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">➕ Ajouter une compétence</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="competenceName" class="form-label">Nom de la compétence</label>
            <input type="text" class="form-control" id="competenceName" name="nom" required>
          </div>
          <div class="mb-3">
            <label for="niveauCompetence" class="form-label">Niveau</label>
            <select class="form-select" id="niveauCompetence" name="niveau_id" required>
              <?php
              $sql = "SELECT id, nom FROM niveaux ORDER BY id";
              $result = $conn->query($sql);
              while ($row = $result->fetch_assoc()) {
                echo '<option value="'.intval($row['id']).'">'.htmlspecialchars($row['nom']).'</option>';
              }
              ?>
            </select>
          </div>
          <div id="addCompetenceError" class="text-danger"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
      </div>
    </form>
  </div>
</div>

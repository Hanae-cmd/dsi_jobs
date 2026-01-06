<?php
require_once '../config/database.php';

$id = intval($_GET['id'] ?? 0);
$emploi_type_id = intval($_GET['emploi_type_id'] ?? 0);

if ($id <= 0) {
    echo '<p>Identifiant de poste invalide.</p>';
    exit;
}

// Requête pour récupérer les données du poste
$sql = "SELECT * FROM postes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo '<p>Poste introuvable.</p>';
    exit;
}

$poste = $result->fetch_assoc();
?>

<div class="modal fade" id="modalEditPoste" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditPoste">
      <input type="hidden" name="id" value="<?= $poste['id'] ?>">
      <input type="hidden" name="emploi_type_id" value="<?= $emploi_type_id ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">✏ Modifier un poste</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="titrePosteEdit" class="form-label">Titre du poste</label>
            <input type="text" class="form-control" id="titrePosteEdit" name="titre" required
                   value="<?= htmlspecialchars($poste['titre']) ?>">
          </div>
          <div class="mb-3">
            <label for="missionPosteEdit" class="form-label">Mission</label>
            <textarea class="form-control" id="missionPosteEdit" name="mission" rows="3"><?= htmlspecialchars($poste['mission']) ?></textarea>
          </div>
          <div class="mb-3">
            <label for="postesAfferentsEdit" class="form-label">Postes afférents</label>
            <input type="text" class="form-control" id="postesAfferentsEdit" name="postes_afferents"
                   value="<?= htmlspecialchars($poste['postes_afferents']) ?>">
          </div>
          <div class="mb-3">
            <label for="conditionsAccesEdit" class="form-label">Conditions d'accès</label>
            <textarea class="form-control" id="conditionsAccesEdit" name="conditions_acces" rows="3"><?= htmlspecialchars($poste['conditions_acces']) ?></textarea>
          </div>

          <div id="editPosteError" class="text-danger"></div>
          <div id="editPosteSuccess" class="text-success"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(function() {
  $('#formEditPoste').submit(function(e) {
    e.preventDefault();
    $('#editPosteError').text('');
    $('#editPosteSuccess').text('');
    const form = $(this);
    $.post('../ajax/edit-poste.php', form.serialize(), function(response) {
      if(response.success) {
        $('#editPosteSuccess').text('Poste modifié avec succès !');
        const modalEl = document.getElementById('modalEditPoste');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        // Recharge la liste des postes
        const emploi_type_id = form.find('input[name="emploi_type_id"]').val();
        $.post('../ajax/get-postes.php', { emploi_type_id }, function(data) {
          $('#posteContainer').html(data);
        });
      } else {
        $('#editPosteError').text(response.message || 'Erreur lors de la modification');
      }
    }, 'json').fail(() => {
      $('#editPosteError').text('Erreur serveur');
    });
  });
});
</script>

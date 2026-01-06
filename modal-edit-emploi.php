<?php
$id = intval($_GET['id'] ?? 0);
$intitule = $_GET['intitule'] ?? '';
$sous_famille_id = intval($_GET['sous_famille_id'] ?? 0);
?>

<div class="modal fade" id="modalEmploiEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditEmploi">
      <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
      <input type="hidden" name="sous_famille_id" value="<?= htmlspecialchars($sous_famille_id) ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">✏ Modifier un emploi type</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="intituleEmploiEdit" class="form-label">Intitulé de l'emploi</label>
            <input type="text" class="form-control" id="intituleEmploiEdit" name="intitule" value="<?= htmlspecialchars($intitule) ?>" required>
          </div>
          <div id="editEmploiError" class="text-danger"></div>
          <div id="editEmploiSuccess" class="text-success"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Modifier</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(function() {
  $('#formEditEmploi').submit(function(e) {
    e.preventDefault();
    $('#editEmploiError').text('');
    $('#editEmploiSuccess').text('');
    const form = $(this);
    $.post('../ajax/update-emploi.php', form.serialize(), function(response) {
      if(response.success) {
        $('#editEmploiSuccess').text('Emploi modifié avec succès !');

        // Fermer la modale via l’API Bootstrap 5
        const modalEl = document.getElementById('modalEmploiEdit');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        const sous_famille_id = form.find('input[name="sous_famille_id"]').val();
        $.post('../ajax/get-emplois.php', { sous_famille_id }, function(data) {
          $('#emploiContainer').html(data);
        });
      } else {
        $('#editEmploiError').text(response.message || 'Erreur modification');
      }
    }, 'json').fail(() => {
      $('#editEmploiError').text('Erreur serveur');
    });
  });
});
</script>


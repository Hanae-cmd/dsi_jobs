<?php
$poste_id = intval($_GET['poste_id'] ?? 0);
?>

<div class="modal fade" id="modalAddActivite" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formAddActivite">
      <input type="hidden" name="poste_id" value="<?= $poste_id ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">➕ Ajouter une activité</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="descriptionActivite" class="form-label">Description de l'activité</label>
            <textarea id="descriptionActivite" name="description" class="form-control" required></textarea>
          </div>
          <div id="addActiviteError" class="text-danger"></div>
          <div id="addActiviteSuccess" class="text-success"></div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Ajouter</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
$(function() {
  $('#formAddActivite').submit(function(e) {
    e.preventDefault();
    $('#addActiviteError').text('');
    $('#addActiviteSuccess').text('');
    const form = $(this);
    $.post('../ajax/add-activite.php', form.serialize(), function(response) {
      if(response.success) {
        $('#addActiviteSuccess').text('Activité ajoutée avec succès !');
        const modalEl = document.getElementById('modalAddActivite');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if(modal) modal.hide();

        // Recharge la liste des activités dans la fiche poste
        const poste_id = form.find('input[name="poste_id"]').val();
        $.get(`../ajax/get-activites.php?poste_id=${poste_id}`, function(data) {
          $('#activitesList').html(data);
        });
      } else {
        $('#addActiviteError').text(response.message || 'Erreur ajout activité');
      }
    }, 'json').fail(() => {
      $('#addActiviteError').text('Erreur serveur');
    });
  });
});
</script>


<?php
$id = intval($_GET['id'] ?? 0);
$nom = $_GET['nom'] ?? '';
$famille_id = intval($_GET['famille_id'] ?? 0);
?>

<div class="modal fade" id="modalSousFamilleEdit" tabindex="-1" aria-labelledby="modalSousFamilleEditLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditSousFamille">
      <input type="hidden" name="id" value="<?= $id ?>">
      <input type="hidden" name="famille_id" value="<?= $famille_id ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalSousFamilleEditLabel">✏ Modifier la sous-famille</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <label for="nomEdit" class="form-label">Nom de la sous-famille</label>
          <input type="text" name="nom" id="nomEdit" class="form-control" value="<?= htmlspecialchars($nom) ?>" required>
          <div id="editSousFamilleError" class="text-danger mt-2"></div>
          <div id="editSousFamilleSuccess" class="text-success mt-2"></div>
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
$(function () {
  $('#formEditSousFamille').submit(function (e) {
    e.preventDefault();
    $('#editSousFamilleError').text('');
    $('#editSousFamilleSuccess').text('');
    const form = $(this);
    const btnSubmit = form.find('button[type="submit"]');
    btnSubmit.prop('disabled', true);

    $.post('../ajax/update-sous-famille.php', form.serialize(), function (response) {
      if (response.success) {
        $('#editSousFamilleSuccess').text('Sous-famille modifiée avec succès !');
        $('#modalSousFamilleEdit').modal('hide');
        const famille_id = form.find('input[name="famille_id"]').val();
        $.post('../ajax/get-sous-familles.php', { famille_id }, function (data) {
          $('#sousFamilleContainer').html(data);
        });
      } else {
        $('#editSousFamilleError').text(response.message || 'Erreur lors de la modification.');
      }
    }, 'json').fail(function () {
      $('#editSousFamilleError').text('Erreur serveur.');
    }).always(function () {
      btnSubmit.prop('disabled', false);
    });
  });
});
</script>


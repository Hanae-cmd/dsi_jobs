<?php
$id = $_GET['id'] ?? 0;
$nom = $_GET['nom'] ?? '';
?>

<div class="modal fade" id="modalFamilleEdit" tabindex="-1" aria-labelledby="modalFamilleEditLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="formEditFamille">
      <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalFamilleEditLabel">✏ Modifier la famille</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="nomFamilleEdit" class="form-label">Nom de la famille</label>
            <input type="text" class="form-control" id="nomFamilleEdit" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
          </div>
          <div id="editFamilleError" class="text-danger"></div>
          <div id="editFamilleSuccess" class="text-success"></div>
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
  $('#formEditFamille').submit(function (e) {
    e.preventDefault();
    const id = $('input[name="id"]').val();
    const nom = $('#nomFamilleEdit').val().trim();
    $('#editFamilleError').text('');
    $('#editFamilleSuccess').text('');
    if (nom.length === 0) {
      $('#editFamilleError').text('Le nom est obligatoire.');
      return;
    }
    $.post('../ajax/update-famille.php', { id: id, nom: nom }, function (response) {
      if (response.success) {
        $('#editFamilleSuccess').text('Famille modifiée avec succès !');
        var modalEl = document.getElementById('modalFamilleEdit');
        var modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) {
          modal.hide();
        }
        // Recharge la liste des familles
        $.get('../ajax/get-familles.php', function (data) {
          $('#familleList').html(data);
        });
      } else {
        $('#editFamilleError').text(response.message || 'Erreur lors de la modification.');
      }
    }, 'json').fail(function () {
      $('#editFamilleError').text('Erreur serveur.');
    });
  });
});

</script>

$(document).ready(function () {
    loadFamilles();

    // 🌟 Fonction pour charger les familles
    function loadFamilles() {
        $.ajax({
            url: '../ajax/get-familles.php',
            method: 'GET',
            success: function (data) {
                $('#familleList').html(data);
            }
        });
    }


    // 👁 Consulter sous-familles
    $(document).on('click', '.btn-view-sousfamille', function () {
        const famille_id = $(this).data('id');
        $.ajax({
            url: '../ajax/get-sous-familles.php',
            method: 'POST',
            data: { famille_id },
            success: function (data) {
                $('#sousFamilleContainer').html(data);
                $('#emploiContainer').html('');
                $('#posteContainer').html('');
            }
        });
    });

    // 👁 Consulter emplois types
    $(document).on('click', '.btn-view-emplois', function () {
        const sous_famille_id = $(this).data('id');
        $.ajax({
            url: '../ajax/get-emplois.php',
            method: 'POST',
            data: { sous_famille_id },
            success: function (data) {
                $('#emploiContainer').html(data);
                $('#posteContainer').html('');
            }
        });
    });

    // 👁 Consulter postes
    $(document).on('click', '.btn-view-postes', function () {
        const emploi_type_id = $(this).data('id');
        $.ajax({
            url: '../ajax/get-postes.php',
            method: 'POST',
            data: { emploi_type_id },
            success: function (data) {
                $('#posteContainer').html(data);
            }
        });
    });

    // 🌗 Thème clair / sombre
    $('#themeToggle').click(function () {
        $('body').toggleClass('theme-dark');
        if ($('body').hasClass('theme-dark')) {
            $(this).html('☀');
        } else {
            $(this).html('🌙');
        }
    });

// Ouvre la modale d’ajout famille
$('#btnAddFamille').click(function () {
    $.get('../ajax/modal-add-famille.php', function (data) {
        $('#modalContainer').html(data);
        $('#modalFamilleAdd').modal('show');
    });
});

// Ouvre la modale d’édition famille
$(document).on('click', '.btn-edit-famille', function () {
    const id = $(this).data('id');
    const nom = $(this).data('nom');
    $.get(`../ajax/modal-edit-famille.php?id=${id}&nom=${encodeURIComponent(nom)}`, function (data) {
        $('#modalContainer').html(data);
        $('#modalFamilleEdit').modal('show');
    });
});

// Supprime une famille avec confirmation
$(document).on('click', '.btn-delete-famille', function () {
    if (!confirm('Confirmer la suppression de cette famille ?')) return;
    const id = $(this).data('id');
    $.post('../ajax/delete-famille.php', { id: id }, function (response) {
        if (response.success) {
            alert('Famille supprimée');
            $.get('../ajax/get-familles.php', function (data) {
                $('#familleList').html(data);
            });
        } else {
            alert(response.message || 'Erreur suppression');
        }
    }, 'json');
});





// Ouvrir la modale d'ajout de sous-famille
$(document).on('click', '#btnAddSousFamille', function () {
    const famille_id = $(this).data('famille-id');

    $.get(`../ajax/modal-add-sous-famille.php?famille_id=${famille_id}`, function (data) {
        $('#modalContainer').html(data);
        const modal = new bootstrap.Modal(document.getElementById('modalSousFamilleAdd'));
        modal.show();
    });
});

// Ouvrir modal édition sous-famille
$(document).on('click', '.btn-edit-sousfamille', function () {
    const id = $(this).data('id');
    const nom = $(this).data('nom');
    const famille_id = $(this).data('famille-id');
    $.get(`../ajax/modal-edit-sous-famille.php?id=${id}&nom=${encodeURIComponent(nom)}&famille_id=${famille_id}`, function (data) {
        $('#modalContainer').html(data);
        var modal = new bootstrap.Modal(document.getElementById('modalSousFamilleEdit'));
        modal.show();
    });
});

// Supprimer une sous-famille
$(document).on('click', '.btn-delete-sousfamille', function () {
    if (!confirm('Confirmer la suppression de cette sous-famille ?')) return;

    const id = $(this).data('id');
    const famille_id = $(this).data('famille-id');

    $.post('../ajax/delete-sous-famille.php', { id: id }, function (response) {
        if (response.success) {
            alert('Sous-famille supprimée');
            // Recharge la liste avec la bonne famille
            $.post('../ajax/get-sous-familles.php', { famille_id: famille_id }, function (data) {
                $('#sousFamilleContainer').html(data);
            });
        } else {
            alert(response.message || 'Erreur suppression');
        }
    }, 'json').fail(() => {
        alert('Erreur serveur lors de la suppression');
    });
});

// Consulter emplois types
$(document).on('click', '.btn-view-emplois', function () {
    const sous_famille_id = $(this).data('id');
    $.post('../ajax/get-emplois.php', { sous_famille_id }, function (data) {
        $('#emploiContainer').html(data);
        $('#posteContainer').html('');
    });
});


$(document).on('click', '#btnAddEmploiType', function () {
    const sous_famille_id = $(this).data('sous-famille-id');
    $('#modalContainer').empty();

    $.get(`../ajax/modal-add-emploi.php?sous_famille_id=${sous_famille_id}`, function (data) {
        $('#modalContainer').html(data);
        new bootstrap.Modal(document.getElementById('modalEmploiAdd')).show();
    });
});






// Ouvrir la modale pour modifier un emploi type
$(document).on('click', '.btn-edit-emploi', function () {
    const id = $(this).data('id');
    const intitule = $(this).data('intitule');
    const sous_famille_id = $(this).data('sous-famille-id');
    $.get(`../ajax/modal-edit-emploi.php?id=${id}&intitule=${encodeURIComponent(intitule)}&sous_famille_id=${sous_famille_id}`, function (data) {
        $('#modalContainer').html(data);
        new bootstrap.Modal(document.getElementById('modalEmploiEdit')).show();
    });
});

// Supprimer un emploi type
$(document).on('click', '.btn-delete-emploi', function () {
    if (!confirm('Confirmer la suppression de cet emploi type ?')) return;
    const id = $(this).data('id');
    const sous_famille_id = $(this).data('sous-famille-id');
    $.post('../ajax/delete-emploi.php', { id: id }, function (response) {
        if (response.success) {
            alert('Emploi type supprimé');
            $.post('../ajax/get-emplois.php', { sous_famille_id }, function (data) {
                $('#emploiContainer').html(data);
            });
        } else {
            alert(response.message || 'Erreur suppression');
        }
    }, 'json');
});

// Voir les postes liés à un emploi type
$(document).on('click', '.btn-view-postes', function () {
    const emploi_type_id = $(this).data('id'); 
    $.post('../ajax/get-postes.php', { emploi_type_id }, function (data) {
        $('#posteContainer').html(data);
    });
});




// Ouvrir la modale pour ajouter un poste
$(document).on('click', '#btnAddPoste', function() {
    const emploi_type_id = $(this).data('emploi-id');
    $.get(`../ajax/modal-add-poste.php?emploi_type_id=${emploi_type_id}`, function(data) {
        $('#modalContainer').html(data);
        new bootstrap.Modal(document.getElementById('modalAddPoste')).show();
    });
});

// Modifier un poste
$(document).on('click', '.btn-edit-poste', function() {
    const id = $(this).data('id');
    const emploi_type_id = $(this).data('emploi-id');
    $.get(`../ajax/modal-edit-poste.php?id=${id}&emploi_type_id=${emploi_type_id}`, function(data) {
        $('#modalContainer').html(data);
        new bootstrap.Modal(document.getElementById('modalEditPoste')).show();
    });
});

// Supprimer un poste
$(document).on('click', '.btn-delete-poste', function() {
    if(!confirm('Confirmer la suppression de ce poste ?')) return;
    const id = $(this).data('id');
    const emploi_type_id = $(this).data('emploi-id');
    $.post('../ajax/delete-poste.php', {id}, function(response) {
        if(response.success) {
            alert('Poste supprimé');
            // Recharge la liste des postes
            $.post('../ajax/get-postes.php', { emploi_type_id }, function(data) {
                $('#posteContainer').html(data);
            });
        } else {
            alert(response.message || 'Erreur suppression');
        }
    }, 'json');
});

$(document).on('click', '.btn-view-fiche', function () {
  let posteId = $(this).data('id');

  $.ajax({
    url: '../ajax/get-fiche-poste.php',
    method: 'GET',
    data: { poste_id: posteId },
    dataType: 'json',
    success: function (data) {
      if(data.error){
        alert(data.error);
        return;
      }

      let html = `<h4>Mission</h4><p>${data.mission}</p>`;

      html += `<h5>Activités <button class="btn btn-sm btn-success" id="btnAddActivite" data-poste-id="${posteId}">➕</button></h5><ul>`;
      data.activites.forEach(act => {
        html +=`<li>${act.description} 
          <button class="btn btn-sm btn-warning btn-edit-activite" data-id="${act.id}">✏</button> 
          <button class="btn btn-sm btn-danger btn-delete-activite" data-id="${act.id}">🗑</button>
        </li>`;
      });
      html += `</ul>`;

      html +=`<h5>Environnements <button class="btn btn-sm btn-success" id="btnAddEnvironnement" data-poste-id="${posteId}">➕</button></h5><ul>`;
      data.environnements.forEach(env => {
        html += `<li>${env.type} : ${env.description} 
          <button class="btn btn-sm btn-warning btn-edit-environnement" data-id="${env.id}">✏</button> 
          <button class="btn btn-sm btn-danger btn-delete-environnement" data-id="${env.id}">🗑</button>
        </li>`;
      });
      html +=` </ul>`;

      html += `<h5>Compétences requises <button class="btn btn-sm btn-success" id="btnAddCompetence" data-poste-id="${posteId}">➕</button></h5><ul>`;
      data.competences.forEach(comp => {
        html += `<li>${comp.domaine} - ${comp.competence} (${comp.niveau}) 
          <button class="btn btn-sm btn-warning btn-edit-competence" data-id="${comp.id}">✏</button> 
          <button class="btn btn-sm btn-danger btn-delete-competence" data-id="${comp.id}">🗑</button>
        </li>`;
      });
      html += `</ul>`;

      $('#fiche-poste-container').html(html);
    },
    error: function () {
      alert('Erreur lors de la récupération des données');
    }
  });
});





// ===================== ACTIVITÉS =====================

// Recharger les activités
function reloadActivites(poste_id) {
  if (!poste_id) return;
  $.get(`../ajax/get-activites.php?poste_id=${poste_id}`, function(data) {
    $('#activitesList').html(data);
    $('#activitesList').attr('data-poste-id', poste_id);
  });
}

// Ajouter une activité
$(document).on('click', '#btnAddActivite', function() {
  const poste_id = $(this).data('poste-id');
  $.get(`../ajax/modal-add-activite.php?poste_id=${poste_id}`, function(data) {
    $('#modalContainer').html(data);
    new bootstrap.Modal(document.getElementById('modalAddActivite')).show();
  });
});

$(document).on('submit', '#formAddActivite', function(e) {
  e.preventDefault();
  const form = $(this);
  const poste_id = form.find('input[name="poste_id"]').val();

  $.post('../ajax/add-activite.php', form.serialize(), function(response) {
    if (response.success) {
      alert('Activité ajoutée avec succès');
      bootstrap.Modal.getInstance(document.getElementById('modalAddActivite')).hide();
      reloadActivites(poste_id);
    } else {
      alert(response.message || 'Erreur lors de l\'ajout');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});

// Modifier une activité
$(document).on('click', '.btn-edit-activite', function() {
  const id = $(this).data('id');
  $.get(`../ajax/modal-edit-activite.php?id=${id}`, function(data) {
    $('#modalContainer').html(data);
    new bootstrap.Modal(document.getElementById('modalEditActivite')).show();
  });
});

$(document).on('submit', '#formEditActivite', function(e) {
  e.preventDefault();
  const form = $(this);
  const poste_id = form.find('input[name="poste_id"]').val();

  $.post('../ajax/edit-activite.php', form.serialize(), function(response) {
    if (response.success) {
      alert('Activité modifiée avec succès');
      bootstrap.Modal.getInstance(document.getElementById('modalEditActivite')).hide();
      reloadActivites(poste_id);
    } else {
      alert(response.message || 'Erreur lors de la modification');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});

// Supprimer une activité
$(document).on('click', '.btn-delete-activite', function() {
  if (!confirm('Confirmer la suppression de cette activité ?')) return;
  const id = $(this).data('id');
  const poste_id = $('#activitesList').attr('data-poste-id');

  $.post('../ajax/delete-activite.php', { id }, function(response) {
    if (response.success) {
      alert('Activité supprimée');
      reloadActivites(poste_id);
    } else {
      alert(response.message || 'Erreur suppression');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});


// ===================== ENVIRONNEMENTS =====================

function reloadEnvironnements(poste_id) {
  if (!poste_id) return;
  $.get(`../ajax/get-environnements.php?poste_id=${poste_id}`, function(data) {
    $('#environnementsList').html(data);
    $('#environnementsList').attr('data-poste-id', poste_id);
  });
}

$(document).on('click', '#btnAddEnvironnement', function() {
  const poste_id = $(this).data('poste-id');
  $.get(`../ajax/modal-add-environnement.php?poste_id=${poste_id}`, function(data) {
    $('#modalContainer').html(data);
    new bootstrap.Modal(document.getElementById('modalAddEnvironnement')).show();
  });
});

$(document).on('submit', '#formAddEnvironnement', function(e) {
  e.preventDefault();
  const form = $(this);
  const poste_id = form.find('input[name="poste_id"]').val();

  $.post('../ajax/add-environnement.php', form.serialize(), function(response) {
    if (response.success) {
      alert('Environnement ajouté');
      bootstrap.Modal.getInstance(document.getElementById('modalAddEnvironnement')).hide();
      reloadEnvironnements(poste_id);
    } else {
      alert(response.message || 'Erreur ajout environnement');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});

$(document).on('click', '.btn-edit-environnement', function() {
  const id = $(this).data('id');
  $.get(`../ajax/modal-edit-environnement.php?id=${id}`, function(data) {
    $('#modalContainer').html(data);
    new bootstrap.Modal(document.getElementById('modalEditEnvironnement')).show();
  });
});

$(document).on('submit', '#formEditEnvironnement', function(e) {
  e.preventDefault();
  const form = $(this);
  const poste_id = form.find('input[name="poste_id"]').val();

  $.post('../ajax/edit-environnement.php', form.serialize(), function(response) {
    if (response.success) {
      alert('Environnement modifié');
      bootstrap.Modal.getInstance(document.getElementById('modalEditEnvironnement')).hide();
      reloadEnvironnements(poste_id);
    } else {
      alert(response.message || 'Erreur modification');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});

$(document).on('click', '.btn-delete-environnement', function() {
  if (!confirm('Confirmer la suppression de cet environnement ?')) return;
  const id = $(this).data('id');
  const poste_id = $('#environnementsList').attr('data-poste-id');

  $.post('../ajax/delete-environnement.php', { id }, function(response) {
    if (response.success) {
      alert('Environnement supprimé');
      reloadEnvironnements(poste_id);
    } else {
      alert(response.message || 'Erreur suppression');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});


// ===================== COMPÉTENCES =====================

function reloadCompetences(poste_id) {
  if (!poste_id) return;
  $.get(`../ajax/get-competences.php?poste_id=${poste_id}`, function(data) {
    $('#competencesList').html(data);
    $('#competencesList').attr('data-poste-id', poste_id);
  });
}

$(document).on('click', '#btnAddCompetence', function() {
  const poste_id = $(this).data('poste-id');
  $.get(`../ajax/modal-add-competence.php?poste_id=${poste_id}`, function(data) {
    $('#modalContainer').html(data);
    new bootstrap.Modal(document.getElementById('modalAddCompetence')).show();
  });
});

$(document).on('submit', '#formAddCompetence', function(e) {
  e.preventDefault();
  const form = $(this);
  const poste_id = form.find('input[name="poste_id"]').val();

  $.post('../ajax/add-competence.php', form.serialize(), function(response) {
    if (response.success) {
      alert('Compétence ajoutée');
      bootstrap.Modal.getInstance(document.getElementById('modalAddCompetence')).hide();
      reloadCompetences(poste_id);
    } else {
      alert(response.message || 'Erreur ajout compétence');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});

$(document).on('click', '.btn-edit-competence', function() {
  const id = $(this).data('id');
  $.get(`../ajax/modal-edit-competence.php?id=${id}`, function(data) {
    $('#modalContainer').html(data);
    new bootstrap.Modal(document.getElementById('modalEditCompetence')).show();
  });
});

$(document).on('submit', '#formEditCompetence', function(e) {
  e.preventDefault();
  const form = $(this);
  const poste_id = form.find('input[name="poste_id"]').val();

  $.post('../ajax/edit-competence.php', form.serialize(), function(response) {
    if (response.success) {
      alert('Compétence modifiée');
      bootstrap.Modal.getInstance(document.getElementById('modalEditCompetence')).hide();
      reloadCompetences(poste_id);
    } else {
      alert(response.message || 'Erreur modification');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});

$(document).on('click', '.btn-delete-competence', function() {
  if (!confirm('Confirmer la suppression de cette compétence ?')) return;
  const id = $(this).data('id');
  const poste_id = $('#competencesList').attr('data-poste-id');

  $.post('../ajax/delete-competence.php', { id }, function(response) {
    if (response.success) {
      alert('Compétence supprimée');
      reloadCompetences(poste_id);
    } else {
      alert(response.message || 'Erreur suppression');
    }
  }, 'json').fail(() => alert('Erreur serveur'));
});








// === JavaScript COMPLET corrigé pour le formulaire d'ajout de poste ===
$(document).ready(function () {
  function chargerListe(url, targetList, extraData = {}) {
    $.get(url, extraData, function (data) {
      const list = $(targetList);
      list.empty();
      if (!data.length) {
        list.append('<li class="list-group-item">Aucun élément trouvé</li>');
      } else {
        data.forEach(item => {
          list.append(`<li class="list-group-item list-item-click" data-id="${item.id}" data-nom="${item.nom}">${item.nom}</li>`);
        });
      }
      list.removeClass('d-none');
    }, 'json');
  }

  // Flèches
  $('.toggle-famille-list').on('click', function () {
    const list = $('#listeFamilles');
    if (list.hasClass('d-none')) {
      chargerListe('../ajax/get-familles.php', '#listeFamilles');
    } else {
      list.addClass('d-none');
    }
  });

  $('.toggle-sousfamille-list').on('click', function () {
    const list = $('#listeSousFamilles');
    const familleId = $('#famille_id_cachee').val();
    if (!familleId) {
      alert('Veuillez d’abord sélectionner une famille.');
      return;
    }
    if (list.hasClass('d-none')) {
      chargerListe('../ajax/get-sous-familles.php', '#listeSousFamilles', { famille_id: familleId });
    } else {
      list.addClass('d-none');
    }
  });

  $('.toggle-emploi-list').on('click', function () {
    const list = $('#listeEmplois');
    const sousfamilleId = $('#sousfamille_id_cachee').val();
    if (!sousfamilleId) {
      alert('Veuillez d’abord sélectionner une sous-famille.');
      return;
    }
    if (list.hasClass('d-none')) {
      chargerListe('../ajax/get-emplois.php', '#listeEmplois', { sousfamille_id: sousfamilleId });
    } else {
      list.addClass('d-none');
    }
  });

  // Clic sur un élément de liste
  $(document).on('click', '.list-item-click', function () {
    const id = $(this).data('id');
    const nom = $(this).data('nom');
    const list = $(this).parent();

    if (list.is('#listeFamilles')) {
      $('#inputFamille').val(nom);
      $('#famille_id_cachee').val(id);
      $('#inputSousFamille').val('');
      $('#sousfamille_id_cachee').val('');
      $('#inputEmploiType').val('');
      $('#emploi_type_id_cachee').val('');
    } else if (list.is('#listeSousFamilles')) {
      $('#inputSousFamille').val(nom);
      $('#sousfamille_id_cachee').val(id);
      $('#inputEmploiType').val('');
      $('#emploi_type_id_cachee').val('');
    } else if (list.is('#listeEmplois')) {
      $('#inputEmploiType').val(nom);
      $('#emploi_type_id_cachee').val(id);
    }

    list.addClass('d-none');
  });

  // Ajout famille
  $('#formNouvelleFamille').on('submit', function (e) {
    e.preventDefault();
    const nom = $('#nouvelleFamille').val().trim();
    if (!nom) {
      alert('Veuillez saisir un nom pour la famille.');
      return;
    }
    $.post('../ajax/add-famille.php', { nom }, function (response) {
      if (response.success) {
        $('#inputFamille').val(response.nom);
        $('#famille_id_cachee').val(response.id);
        $('#nouvelleFamille').val('');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalAjouterFamille'));
        modal.hide();
        chargerListe('../ajax/get-familles.php', '#listeFamilles');
      } else {
        alert(response.message || 'Erreur lors de l\'ajout de la famille.');
      }
    }, 'json').fail(() => alert('Erreur serveur lors de l\'ajout de la famille.'));
  });

  // Ajout sous-famille
  $('#formNouvelleSousFamille').on('submit', function (e) {
    e.preventDefault();
    const nom = $('#nouvelleSousFamille').val().trim();
    const familleId = $('#famille_id_cachee').val();
    if (!familleId) {
      alert('Veuillez sélectionner une famille avant d’ajouter une sous-famille.');
      return;
    }
    if (!nom) {
      alert('Veuillez saisir un nom pour la sous-famille.');
      return;
    }
    $.post('../ajax/add-sous-famille.php', { nom, famille_id: familleId }, function (response) {
      if (response.success) {
        $('#inputSousFamille').val(response.nom);
        $('#sousfamille_id_cachee').val(response.id);
        $('#nouvelleSousFamille').val('');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalAjouterSousFamille'));
        modal.hide();
        chargerListe('../ajax/get-sous-familles.php', '#listeSousFamilles', { famille_id: familleId });
      } else {
        alert(response.message || 'Erreur lors de l\'ajout de la sous-famille.');
      }
    }, 'json').fail(() => alert('Erreur serveur lors de l\'ajout de la sous-famille.'));
  });

  // Ajout emploi type
  $('#formNouvelEmploiType').on('submit', function (e) {
    e.preventDefault();
    const nom = $('#nouvelEmploiType').val().trim();
    const sousfamilleId = $('#sousfamille_id_cachee').val();
    if (!sousfamilleId) {
      alert('Veuillez sélectionner une sous-famille avant d’ajouter un emploi type.');
      return;
    }
    if (!nom) {
      alert('Veuillez saisir un nom pour l\'emploi type.');
      return;
    }
    $.post('../ajax/add-emploi.php', { nom, sousfamille_id: sousfamilleId }, function (response) {
      if (response.success) {
        $('#inputEmploiType').val(response.nom);
        $('#emploi_type_id_cachee').val(response.id);
        $('#nouvelEmploiType').val('');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalAjouterEmploiType'));
        modal.hide();
        chargerListe('../ajax/get-emplois.php', '#listeEmplois', { sousfamille_id: sousfamilleId });
      } else {
        alert(response.message || 'Erreur lors de l\'ajout de l\'emploi type.');
      }
    }, 'json').fail(() => alert('Erreur serveur lors de l\'ajout de l\'emploi type.'));
  });

  // Enregistrement du poste complet
  $('#formAjouterPoste').on('submit', function (e) {
    e.preventDefault();

    const data = {
      famille_id: $('#famille_id_cachee').val(),
      sousfamille_id: $('#sousfamille_id_cachee').val(),
      emploi_type_id: $('#emploi_type_id_cachee').val(),
      mission: $('#inputMission').val(),
      activites: $('#inputActivites').val(),
      environnement: $('#inputEnvironnement').val(),
      competence: $('#inputCompetence').val(),
      niveau_id: $('#selectNiveau').val()
    };

    if (!data.famille_id || !data.sousfamille_id || !data.emploi_type_id) {
      alert('Veuillez sélectionner une famille, une sous-famille et un emploi type valides.');
      return;
    }

    $.post('../ajax/add-poste.php', data, function (response) {
      if (response.success) {
        alert('Poste enregistré avec succès');
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalAjouterPoste'));
        modal.hide();
        location.reload();
      } else {
        alert(response.message || 'Erreur lors de l\'enregistrement du poste');
      }
    }, 'json').fail(() => {
      alert('Erreur serveur');
    });
  });
});








});

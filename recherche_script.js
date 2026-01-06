$(document).ready(function () {
  let selectedFamilleId = null; // Stocke la famille sélectionnée

  // Recherche familles
  $('#rechercheFamille').on('input', function () {
    let query = $(this).val();
    if (query.length > 0) {
      $.ajax({
        url: '../ajax/get_familles_options.php',
        method: 'GET',
        dataType: 'json',
        data: { query: query },
        success: function (data) {
          let html = '';
          if (data.length > 0) {
            data.forEach(famille => {
              html += `<a href="#" class="list-group-item famille-item" data-id="${famille.id}">${famille.nom}</a>`;
            });
          } else {
            html = '<div class="list-group-item disabled">Aucune famille trouvée</div>';
          }
          $('#dropdownFamille').html(html).show();
        }
      });
    } else {
      $('#dropdownFamille').hide();
      selectedFamilleId = null;
      $('#dropdownSousFamille').empty().hide();
      $('#rechercheSousFamille').val('');
    }
  });

  // Bouton pour tout afficher
  $('#btnToggleFamille').on('click', function () {
    $.ajax({
      url: '../ajax/get_familles_options.php',
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        let html = '';
        if (data.length > 0) {
          data.forEach(famille => {
            html += `<a href="#" class="list-group-item famille-item" data-id="${famille.id}">${famille.nom}</a>`;
          });
        } else {
          html = '<div class="list-group-item disabled">Aucune famille trouvée</div>';
        }
        $('#dropdownFamille').html(html).show();
      },
      error: function () {
        $('#dropdownFamille').html('<div class="alert alert-danger">Erreur lors du chargement des familles</div>').show();
      }
    });
  });

  // Sélection famille
  $(document).on('click', '.famille-item', function (e) {
    e.preventDefault();
    let nomFamille = $(this).text();
    selectedFamilleId = $(this).data('id');
	
	
	
    $('#rechercheFamille').val(nomFamille);
    $('#dropdownFamille').hide();

    $('#rechercheSousFamille').val('');
    $('#dropdownSousFamille').empty().hide();

    loadSousFamilles('', selectedFamilleId); // Charger sous-familles
  });

  // --- SOUS-FAMILLES ---

  // Charger sous-familles selon la famille
  function loadSousFamilles(query = '', familleId = selectedFamilleId) {
    if (!familleId) {
      $('#dropdownSousFamille').empty().hide();
      return;
    }

    $.ajax({
      url: '../ajax/getSousFamillesOptions.php',
      method: 'GET',
      dataType: 'json',
      data: { famille_id: familleId, query: query },
      success: function (data) {
        let html = '';
        if (data.length > 0) {
          data.forEach(item => {
            html += `<a href="#" class="list-group-item list-group-item-action sous-famille-item" data-id="${item.id}">${item.nom}</a>`;
          });
          $('#dropdownSousFamille').html(html).show();
        } else {
          $('#dropdownSousFamille').html('<div class="list-group-item disabled">Aucune sous-famille trouvée</div>').show();
        }
      },
      error: function () {
        $('#dropdownSousFamille').html('<div class="alert alert-danger">Erreur lors du chargement des sous-familles</div>').show();
      }
    });
  }

  // Recherche sous-famille
  $('#rechercheSousFamille').on('input', function () {
    const query = $(this).val().trim();
    loadSousFamilles(query);
  });

  // Bouton pour voir toutes les sous-familles
  $('#btnToggleSousFamille').on('click', function () {
    loadSousFamilles('');
  });

  // Sélection sous-famille
  $(document).on('click', '.sous-famille-item', function (e) {
    e.preventDefault();
    const nomSousFamille = $(this).text();
    const idSousFamille = $(this).data('id');
	selectedSousFamilleId = idSousFamille; // <-- AJOUTE ÇA
    $('#rechercheSousFamille').val(nomSousFamille);
    $('#rechercheSousFamille').data('id', idSousFamille);
    $('#dropdownSousFamille').hide();
  });

  // Cacher dropdown si clic à l'extérieur
  $(document).on('click', function (e) {
    if (!$(e.target).closest('#rechercheSousFamille, #dropdownSousFamille, #btnToggleSousFamille').length) {
      $('#dropdownSousFamille').hide();
    }
    if (!$(e.target).closest('#rechercheFamille, #dropdownFamille, #btnToggleFamille').length) {
      $('#dropdownFamille').hide();
    }
  });
  
  



let selectedSousFamilleId = null;

// Fonction pour charger les emplois types selon la sous-famille et un mot-clé
function loadEmploiTypes(recherche = '', sousFamilleId = null) {
  $.ajax({
    url: '../ajax/getEmploiTypeOptions.php',
    type: 'GET',
    data: {
      search: recherche,
      sous_famille_id: sousFamilleId
    },
    dataType: 'json', // on attend un JSON
    success: function (data) {
      let html = '';
      if (!Array.isArray(data) || data.length === 0) {
        html = '<div class="list-group-item disabled">Aucun emploi type trouvé</div>';
      } else {
        data.forEach(item => {
          html += `<a href="#" class="list-group-item list-group-item-action emploi-type-item" data-id="${item.id}">${item.nom}</a>`;
        });
      }
      $('#dropdownEmploiType').html(html).show();
    },
    error: function (xhr, status, error) {
      console.error('Erreur AJAX :', error);
      alert('Erreur lors du chargement des emplois types');
    }
  });
}

// Affichage manuel des options (si data est JSON au lieu de HTML)
function renderDropdownEmploiType(data) {
  let html = '';
  if (!Array.isArray(data) || data.length === 0) {
    html = '<div class="list-group-item disabled">Aucun emploi type trouvé</div>';
  } else {
    data.forEach(item => {
      html += `<a href="#" class="list-group-item list-group-item-action emploi-type-item" data-id="${item.id}">${item.nom}</a>`;
    });
  }
  $('#dropdownEmploiType').html(html).show();
}

// Recherche dynamique
$('#rechercheEmploiType').on('input', function () {
  const query = $(this).val().trim();
  loadEmploiTypes(query, selectedSousFamilleId);
});

// Bouton flèche pour afficher tous les emplois types
$('#btnToggleEmploiType').on('click', function () {
  loadEmploiTypes('', selectedSousFamilleId);
});

// Sélection d’un emploi type
$(document).on('click', '.emploi-type-item', function (e) {
  e.preventDefault();
  const nom = $(this).text();
  const id = $(this).data('id');
  $('#rechercheEmploiType').val(nom).data('id', id);
  $('#dropdownEmploiType').hide();
});

// Clic hors de la liste = cacher la dropdown
$(document).on('click', function (e) {
  if (!$(e.target).closest('#rechercheEmploiType, #dropdownEmploiType, #btnToggleEmploiType').length) {
    $('#dropdownEmploiType').hide();
  }
});
  
  
  
let selectedEmploiTypeId = null;

// Quand on sélectionne un emploi type
$(document).on('click', '.emploi-type-item', function (e) {
  e.preventDefault();
  const id = $(this).data('id');
  const nom = $(this).text();
  $('#rechercheEmploiType').val(nom).data('id', id);  // Màj data-id ici
  $('#dropdownEmploiType').hide();
});

// Quand on clique sur la flèche pour afficher les postes
$('#btnTogglePoste').on('click', function () {
  const emploiTypeId = $('#rechercheEmploiType').data('id');  // Récupère l'id ici
  if (!emploiTypeId) {
    $('#dropdownPoste').html('<div class="list-group-item">Veuillez d’abord sélectionner un emploi type</div>').show();
    return;
  }
  
  $.ajax({
    url: '../ajax/GetPostOption.php',
    method: 'GET',
    data: { emploi_type_id: emploiTypeId },
    dataType: 'json',
    success: function (data) {
      if (!Array.isArray(data) || data.length === 0) {
        $('#dropdownPoste').html('<div class="list-group-item">Aucun poste trouvé</div>').show();
        return;
      }
      let html = '';
      data.forEach(poste => {
        html += `<button type="button" class="list-group-item list-group-item-action" data-id="${poste.id}">${poste.nom}</button>`;
      });
      $('#dropdownPoste').html(html).show();
    },
    error: function (xhr, status, error) {
      console.error('Erreur AJAX :', error);
      alert('Erreur lors du chargement des postes');
    }
  });
});

// Sélection d’un poste dans la liste
$('#dropdownPoste').on('click', '.list-group-item', function () {
  const selectedText = $(this).text();
  $('#recherchePoste').val(selectedText);
  $('#dropdownPoste').hide();
});
  
 
 
 
 let selectedPosteId = null;

// Quand l’utilisateur clique sur un poste dans la dropdown
$('#dropdownPoste').on('click', '.list-group-item', function () {
    const posteNom = $(this).text();
    selectedPosteId = $(this).data('id');

    // Mettre à jour l’input texte
    $('#recherchePoste').val(posteNom);

    // Activer le bouton "Voir les fiches"
    $('#btnVoirFiches').prop('disabled', false);

    // Cacher la dropdown
    $('#dropdownPoste').hide();
});

// Quand on clique sur le bouton "Voir les fiches"
$('#btnVoirFiches').on('click', function () {
    if (!selectedPosteId) {
        alert("Veuillez sélectionner un poste avant.");
        return;
    }

    $.ajax({
        url: "../ajax/getFichesByPoste.php",
        method: "GET",
        data: { poste_id: selectedPosteId },
        dataType: "json",
        success: function (data) {
            if (data.error) {
                alert(data.error);
                return;
            }

            let html = `<h4>Mission</h4><p>${data.mission || "Aucune mission"}</p>`;

            // Activités
            html +=` <h4>Activités</h4>`;
            if (data.activites.length > 0) {
                html += `<ul>`;
                data.activites.forEach(act => {
                    html += `<li>${act}</li>`;
                });
                html +=` </ul>`;
            } else {
                html += `<p>Aucune activité trouvée.</p>`;
            }

            // Environnements
            html += `<h4>Environnements</h4>`;
            if (data.environnements.length > 0) {
                html += `<ul>`;
                data.environnements.forEach(env => {
                    html += `<li><strong>${env.type}</strong>: ${env.description}</li>`;
                });
                html +=` </ul>`;
            } else {
                html += `<p>Aucun environnement trouvé.</p>`;
            }

            // Compétences
            html += `<h4>Compétences</h4>`;
            if (data.competences.length > 0) {
                html += `<ul>`;
                data.competences.forEach(comp => {
                    html += `<li>${comp.competence} (Domaine: ${comp.domaine}, Niveau: ${comp.niveau})</li>`;
                });
                html += `</ul>`;
            } else {
                html += `<p>Aucune compétence trouvée.</p>`;
            }

            // Injecter dans modal et afficher
            $("#ficheDetailsModal .modal-body").html(html);
            $("#ficheDetailsModal").modal("show");
        },
        error: function () {
            alert("Erreur lors du chargement des fiches.");
        }
    });
});
 
  
 
  
  
  
  
  
  
  
  
  
  
});
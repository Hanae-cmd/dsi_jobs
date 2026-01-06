<?php
session_start();
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Recherche des Postes</title>
 <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <!-- Bootstrap Bundle JS (avec Popper inclus) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <style>
    /* Pour que la dropdown soit bien positionnée */
    #dropdownFamille {
      z-index: 1000;
      max-height: 200px;
      overflow-y: auto;
      position: absolute;
      width: 100%;
      display: none;
    }
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">
      <img src="../assets/img/logo.png" alt="Logo" width="40" /> DSI Jobs
    </a>
    <div class="d-flex align-items-center">
	
            <!-- Bouton Ajouter un poste (petite taille) -->
            <button type="button" class="btn btn-success btn-sm me-2" data-bs-toggle="modal" data-bs-target="#modalAjouterPoste">
                ➕ Ajouter un poste
            </button>
      <a href="dashboard.php" class="btn btn-light me-2">🏠 Accueil</a>
      <a href="logout.php" class="btn btn-danger">🔓 Déconnexion</a>
    </div>
  </div>
</nav>

<div class="container my-4 position-relative">
  <h4>🔍 Recherche de fiches de poste</h4>

  <form id="searchForm">
    <div class="mb-3 position-relative">
      <label for="rechercheFamille" class="form-label">Famille</label>
      <div class="input-group">
        <input
          type="text"
          id="rechercheFamille"
          class="form-control"
          placeholder="Rechercher une famille..."
          autocomplete="off"
        />
        <button class="btn btn-outline-secondary" type="button" id="btnToggleFamille">&#9662;</button>
      </div>
      <div id="dropdownFamille" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></div>
    </div>
  </form>

    

	
  <form id="formSousFamille">
  <div class="mb-3 position-relative">
    <label for="rechercheSousFamille" class="form-label">Sous-famille</label>
    <div class="input-group">
      <input
        type="text"
        id="rechercheSousFamille"
        class="form-control"
        placeholder="Rechercher une sous-famille..."
        autocomplete="off"
      />
      <button class="btn btn-outline-secondary" type="button" id="btnToggleSousFamille">&#9662;</button>
    </div>
    <div id="dropdownSousFamille" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></div>
  </div>
</form>




   <form id="formEmploiType">
  <div class="mb-3 position-relative">
    <label for="rechercheEmploiType" class="form-label">Emploi type</label>
    <div class="input-group">
      <input
        type="text"
        id="rechercheEmploiType"
        class="form-control"
        placeholder="Rechercher un emploi type..."
        autocomplete="off"
      />
      <button class="btn btn-outline-secondary" type="button" id="btnToggleEmploiType">&#9662;</button>
    </div>
    <div id="dropdownEmploiType" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></div>
  </div>
</form>


<form id="formPoste">
  <div class="mb-3 position-relative">
    <label for="recherchePoste" class="form-label">Poste</label>
    <div class="input-group">
      <input
        type="text"
        id="recherchePoste"
        class="form-control"
        placeholder="Rechercher un poste..."
        autocomplete="off"
      />
      <button class="btn btn-outline-secondary" type="button" id="btnTogglePoste">&#9662;</button>
    </div>
    <div id="dropdownPoste" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></div>
  </div>
  
  <button type="button" class="btn btn-primary" id="btnVoirFiches" disabled>Voir les fiches</button>

  <div id="listeFiches" class="mt-3"></div>
  
  
</form>
</div>



<div class="modal fade" id="ficheDetailsModal" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Fiches du poste</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <!-- Contenu AJAX ici -->
      </div>
    </div>
  </div>
</div>


<script>
$(document).ready(function() {
  const $familleInput = $('#rechercheFamille');
  const $dropdownFamille = $('#dropdownFamille');

  // Chargement familles via dropdown
  function loadFamillesDropdown() {
    $.getJSON('../ajax/get_familles_options.php', function(data) {
      $dropdownFamille.empty();
      if (data.length === 0) {
        $dropdownFamille.append('<div class="list-group-item">Aucune famille</div>');
      } else {
        data.forEach(famille => {
          $dropdownFamille.append(`
            <button type="button" class="list-group-item list-group-item-action" data-id="${famille.id}" data-nom="${famille.nom}">${famille.nom}</button>
          `);
        });
      }
    });
  }

  // Toggle dropdown au clic
  $('#btnToggleFamille').click(function() {
    if ($dropdownFamille.is(':visible')) {
      $dropdownFamille.hide();
    } else {
      loadFamillesDropdown();
      $dropdownFamille.show();
    }
  });

  // Recherche au fur et à mesure de la saisie
  $familleInput.on('input', function() {
    const query = $(this).val().trim();
    if (query.length === 0) {
      $dropdownFamille.hide();
      return;
    }
    $.getJSON('../ajax/get_familles_options.php', { query: query }, function(data) {
      $dropdownFamille.empty();
      if (data.length === 0) {
        $dropdownFamille.append('<div class="list-group-item">Aucune famille trouvée</div>');
      } else {
        data.forEach(famille => {
          $dropdownFamille.append(`
            <button type="button" class="list-group-item list-group-item-action" data-id="${famille.id}" data-nom="${famille.nom}">${famille.nom}</button>
          `);
        });
      }
      $dropdownFamille.show();
    });
  });

  // Sélection dans la dropdown
  $dropdownFamille.on('click', 'button', function() {
    const nomFamille = $(this).data('nom');
    $familleInput.val(nomFamille);
    $dropdownFamille.hide();
  });

  // Clic en dehors => cache dropdown
  $(document).on('click', function(e) {
    if (!$(e.target).closest('#dropdownFamille, #btnToggleFamille, #rechercheFamille').length) {
      $dropdownFamille.hide();
    }
  });
});


$(document).on("change", "#posteSelect", function () {
    const posteId = $(this).val();

    if (posteId) {
        $("#btnVoirFiches").prop("disabled", false);
        $("#btnVoirFiches").data("poste-id", posteId); // stocker l'id du poste dans le bouton
    } else {
        $("#btnVoirFiches").prop("disabled", true);
    }
});
</script>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../ajax/recherche_script.js"></script>








</body>
</html>
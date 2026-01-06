<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - DSI Jobs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="theme-light">
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">
            DSI Jobs
        </a>

        <div class="d-flex align-items-center">
            <a href="recherche.php" class="btn btn-light btn-sm me-2">🔍 Recherche</a>

            <!-- Bouton Ajouter un poste (petite taille) -->
            <button type="button" class="btn btn-success btn-sm me-2" data-bs-toggle="modal" data-bs-target="#modalAjouterPoste">
                ➕ Ajouter un poste
            </button>

            <button id="themeToggle" class="btn btn-light btn-sm me-2">🌙</button>
            <a href="logout.php" class="btn btn-danger btn-sm">🔓 Déconnexion</a>
        </div>
    </div>
</nav>


    <div class="container mt-4" id="main-content">
        <h3 class="text-center mb-4">🏠 Tableau de bord - Arborescence des métiers</h3>
        
        <!-- Section familles -->
        <div class="card shadow-sm mb-4">
            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                <h5 class="mb-0">📂 Familles</h5>
                <button class="btn btn-success btn-sm" id="btnAddFamille">➕ Ajouter une famille</button>
            </div>
            <div class="card-body" id="familleList">
                <!-- Familles chargées dynamiquement via AJAX -->
            </div>
        </div>

        <!-- Section sous-familles, emplois types, postes affichées dynamiquement -->
        <div id="sousFamilleContainer"></div>
        <div id="emploiContainer"></div>
        <div id="posteContainer"></div>
		<div id="fiche-poste-container" ></div>


    </div>

    <!-- Conteneur pour charger dynamiquement les modales -->
    <div id="modalContainer"></div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS Bundle (inclut Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Ton script principal -->
    <script src="../assets/js/script.js"></script>
	
	
	
	
<!-- HTML MODIFIÉ POUR AJOUT POSTE AVEC CHAMPS CACHÉS -->
<div class="modal fade" id="modalAjouterPoste" tabindex="-1" aria-labelledby="modalAjouterPosteLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Ajouter un nouveau poste</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body">
        <form id="formAjouterPoste">

          <!-- CHAMP CACHÉ ID FAMILLE -->
          <input type="hidden" id="famille_id_cachee" name="famille_id">

          <!-- FAMILLE -->
          <div class="mb-3 position-relative">
            <label for="inputFamille" class="form-label">Famille</label>
            <div class="d-flex align-items-center">
              <input type="text" id="inputFamille" name="famille" class="form-control" placeholder="Famille" autocomplete="off" />
              <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#modalAjouterFamille">+</button>
              <button type="button" class="btn btn-outline-secondary ms-1 toggle-famille-list">▼</button>
            </div>
            <ul id="listeFamilles" class="list-group position-absolute w-100 mt-1 shadow-sm d-none" style="z-index: 999"></ul>
          </div>

          <!-- SOUS-FAMILLE -->
          <div class="mb-3 position-relative">
            <label for="inputSousFamille" class="form-label">Sous-famille</label>
            <div class="d-flex align-items-center">
              <input type="text" id="inputSousFamille" name="sous_famille" class="form-control" placeholder="Sous-famille" autocomplete="off" />
              <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#modalAjouterSousFamille">+</button>
              <button type="button" class="btn btn-outline-secondary ms-1 toggle-sousfamille-list">▼</button>
            </div>
            <ul id="listeSousFamilles" class="list-group position-absolute w-100 mt-1 shadow-sm d-none" style="z-index: 999"></ul>
          </div>

          <!-- EMPLOI TYPE -->
          <div class="mb-3 position-relative">
            <label for="inputEmploiType" class="form-label">Emploi type</label>
            <div class="d-flex align-items-center">
              <input type="text" id="inputEmploiType" name="emploi_type" class="form-control" placeholder="Emploi type" autocomplete="off" />
              <button type="button" class="btn btn-outline-primary ms-2" data-bs-toggle="modal" data-bs-target="#modalAjouterEmploiType">+</button>
              <button type="button" class="btn btn-outline-secondary ms-1 toggle-emploi-list">▼</button>
            </div>
            <ul id="listeEmplois" class="list-group position-absolute w-100 mt-1 shadow-sm d-none" style="z-index: 999"></ul>
          </div>

          <!-- MISSION -->
          <div class="mb-3">
            <label for="inputMission" class="form-label">Mission principale</label>
            <textarea id="inputMission" name="mission" class="form-control" placeholder="Mission principale" rows="3"></textarea>
          </div>

          <!-- ACTIVITÉS -->
          <div class="mb-3">
            <label for="inputActivites" class="form-label">Activités</label>
            <textarea id="inputActivites" name="activites" class="form-control" placeholder="Activités" rows="3"></textarea>
          </div>

          <!-- ENVIRONNEMENT -->
          <div class="mb-3">
            <label for="inputEnvironnement" class="form-label">Environnement de travail</label>
            <textarea id="inputEnvironnement" name="environnement" class="form-control" placeholder="Environnement de travail" rows="3"></textarea>
          </div>

          <!-- COMPÉTENCES REQUISES -->
          <div class="mb-3 d-flex align-items-center">
            <input type="text" id="inputCompetence" name="competence" class="form-control" placeholder="Compétence requise" />
            <select class="form-select ms-2" id="selectNiveau" name="niveau_id">
              <option value="">Niveau</option>
              <option value="1">Débutant</option>
              <option value="2">Intermédiaire</option>
              <option value="3">Avancé</option>
            </select>
          </div>

          <!-- BOUTON ENREGISTRER -->
          <div class="text-end">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Ajouter Famille -->
<div class="modal fade" id="modalAjouterFamille" tabindex="-1" aria-labelledby="labelModalFamille" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formNouvelleFamille">
        <div class="modal-header">
          <h5 class="modal-title" id="labelModalFamille">Ajouter une nouvelle famille</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <input type="text" id="nouvelleFamille" class="form-control" placeholder="Nom de la famille" required />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary" id="btnEnregistrerFamille">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Ajouter Sous-Famille -->
<div class="modal fade" id="modalAjouterSousFamille" tabindex="-1" aria-labelledby="labelModalSousFamille" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formNouvelleSousFamille">
        <div class="modal-header">
          <h5 class="modal-title" id="labelModalSousFamille">Ajouter une nouvelle sous-famille</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <input type="text" id="nouvelleSousFamille" class="form-control" placeholder="Nom de la sous-famille" required />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Ajouter Emploi Type -->
<div class="modal fade" id="modalAjouterEmploiType" tabindex="-1" aria-labelledby="labelModalEmploiType" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formNouvelEmploiType">
        <div class="modal-header">
          <h5 class="modal-title" id="labelModalEmploiType">Ajouter un emploi type</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
        </div>
        <div class="modal-body">
          <input type="text" id="nouvelEmploiType" class="form-control" placeholder="Nom de l'emploi type" required />
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>
	
	
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css" />
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
	
	
	<script>
$(document).on('click', '.btnAddEmploiType', function () {
  console.log('✅ Clic détecté sur le bouton Ajouter emploi type');

  const sous_famille_id = $(this).data('sous-famille-id');

  $('#modalContainer').empty();

  $.get(../ajax/modal-add-emploi.php?sous_famille_id=${sous_famille_id}, function (data) {
    $('#modalContainer').html(data);
    
    const modal = new bootstrap.Modal(document.getElementById('modalEmploiAdd'));
    modal.show();
  }).fail(function(xhr) {
    console.error("Erreur AJAX :", xhr.responseText);
    alert("Erreur lors du chargement de la modale.");
  });
});
</script>
	
	
</body>
</html>


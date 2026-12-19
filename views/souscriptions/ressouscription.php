<?php require_once __DIR__ . '/../../public/inc/header.php'; ?>
<div class="app-layout">
  <?php require_once __DIR__ . '/../../public/inc/sidbar.php'; ?>
  <main class="main-content">
    <?php require_once __DIR__ . '/../../public/inc/nav.php'; ?>
    <div class="content-wrapper" style="padding: 24px; width: 100%; max-width: 100%; box-sizing: border-box;">

      <!-- EN-TÊTE DE PAGE -->
      <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 14px;">
          <div style="width: 52px; height: 52px; border-radius: 14px; background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #FFFFFF; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3);">
            <i data-lucide="refresh-cw" style="width: 26px; height: 26px; color: #FFFFFF;"></i>
          </div>
          <div>
            <div style="display: flex; align-items: center; gap: 8px;">
              <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
                Ressouscription Client
              </h1>
              <span style="background: #E0F2FE; color: #0369A1; font-size: 11px; font-weight: 800; padding: 3px 10px; border-radius: 20px; text-transform: uppercase; letter-spacing: 0.5px;">
                Client Existant
              </span>
            </div>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0; font-weight: 500;">
              Souscription à une nouvelle session d'activité pour un client déjà enregistré dans le système
            </p>
          </div>
        </div>

        <a href="<?= RACINE ?>souscription/list" class="btn" style="background: #FFFFFF; border: 1px solid #E2E8F0; color: #334155; display: inline-flex; align-items: center; gap: 8px; font-weight: 700; border-radius: 10px; padding: 10px 18px; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s ease;">
          <i data-lucide="arrow-left" style="width: 16px; height: 16px; color: #64748B;"></i> Liste des souscriptions
        </a>
      </div>

      <!-- MESSAGES FLASH / NOTIFICATIONS -->
      <div id="form-messages" style="display: none; margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; font-weight: 700; font-size: 14px;"></div>

      <form id="form-ressouscription" action="<?= RACINE ?>souscription/processRessouscription" method="POST" style="width: 100%;">
        <input type="hidden" name="csrf_token" value="<?= Validator::generateCsrfToken() ?>">
        <input type="hidden" name="client_code" id="client_code" value="<?= htmlspecialchars($preselectedClient['code_client'] ?? '') ?>">
        <input type="hidden" name="zone_code" id="zone_code" value="<?= Context::zone() ?>">
        <input type="hidden" name="packs" id="hidden-packs" value="[]">

        <!-- SECTION 1 : RECHERCHE & SÉLECTION DU CLIENT -->
        <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); margin-bottom: 24px;">
          <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
            <i data-lucide="user-search" style="width: 18px; height: 18px; color: #059669;"></i> Étape 1 : Recherche & Sélection du Client
          </h3>

          <div style="margin-bottom: 20px;">
            <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
              Rechercher un Client Existant <span style="color: #EF4444;">*</span>
            </label>
            <select id="select-client-search" class="form-control select2-client-ajax" style="width: 100%;">
              <option value="">-- Rechercher ou sélectionner un client dans la liste --</option>
              <?php if (!empty($preselectedClient)): ?>
                <option value="<?= htmlspecialchars($preselectedClient['code_client']) ?>" selected data-json='<?= json_encode($preselectedClient, JSON_HEX_APOS) ?>'>
                  <?= htmlspecialchars(($preselectedClient['nom_client'] ?? '') . ' - ' . ($preselectedClient['telephone_client'] ?? '') . ' [' . ($preselectedClient['code_client'] ?? '') . ']') ?>
                </option>
              <?php endif; ?>
              <?php if (!empty($clients) && is_array($clients)): ?>
                <?php foreach ($clients as $cl): ?>
                  <?php if (!empty($preselectedClient) && $preselectedClient['code_client'] === $cl['code_client']) continue; ?>
                  <option value="<?= htmlspecialchars($cl['code_client']) ?>" data-json='<?= json_encode($cl, JSON_HEX_APOS) ?>'>
                    <?= htmlspecialchars(($cl['nom_client'] ?? '') . ' - ' . ($cl['telephone_client'] ?? '') . ' [' . ($cl['code_client'] ?? '') . ']') ?>
                  </option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
            <small style="color: #64748B; font-size: 12px; margin-top: 4px; display: block;">
              Saisissez au moins 2 caractères (Nom, N° Téléphone, Code Client CLI-..., ou N° CNI)
            </small>
          </div>

          <!-- CARTE DES INFORMATIONS CLIENTS (LECTURE SEULE) -->
          <div id="client-info-card" style="display: <?= !empty($preselectedClient) ? 'block' : 'none' ?>; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
              <span style="font-size: 12px; font-weight: 800; color: #059669; background: #ECFDF5; padding: 4px 12px; border-radius: 20px; border: 1px solid #A7F3D0; text-transform: uppercase;">
                <i data-lucide="check-circle" style="width: 12px; height: 12px; display: inline; vertical-align: -1px;"></i> Client Sélectionné
              </span>
              <span id="display-client-code" style="font-family: monospace; font-size: 13px; font-weight: 800; color: #1E3A5F; background: #E2E8F0; padding: 3px 8px; border-radius: 6px;">
                <?= htmlspecialchars($preselectedClient['code_client'] ?? '-') ?>
              </span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
              <div>
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 2px;">Nom Complet</span>
                <span id="display-client-nom" style="font-size: 14px; font-weight: 800; color: #0F172A;">
                  <?= htmlspecialchars($preselectedClient['nom_client'] ?? '-') ?>
                </span>
              </div>

              <div>
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 2px;">Téléphone Principal</span>
                <span id="display-client-tel" style="font-size: 14px; font-weight: 800; color: #0F172A;">
                  <?= htmlspecialchars($preselectedClient['telephone_client'] ?? '-') ?>
                </span>
              </div>

              <div>
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 2px;">Numéro CNI</span>
                <span id="display-client-cni" style="font-size: 14px; font-weight: 800; color: #0F172A;">
                  <?= htmlspecialchars(!empty($preselectedClient['numero_cni']) ? $preselectedClient['numero_cni'] : 'Non renseigné') ?>
                </span>
              </div>

              <div>
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 2px;">Résidence / Quartier</span>
                <span id="display-client-lieu" style="font-size: 14px; font-weight: 800; color: #0F172A;">
                  <?= htmlspecialchars($preselectedClient['lieu_residence_client'] ?? '-') ?>
                </span>
              </div>

              <div>
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 2px;">Genre</span>
                <span id="display-client-sexe" style="font-size: 14px; font-weight: 800; color: #0F172A;">
                  <?php 
                    $sexe = $preselectedClient['sexe_client'] ?? '';
                    echo $sexe === 'M' ? 'Masculin' : ($sexe === 'F' ? 'Féminin' : '-');
                  ?>
                </span>
              </div>

              <div>
                <span style="font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; display: block; margin-bottom: 2px;">Profession</span>
                <span id="display-client-profession" style="font-size: 14px; font-weight: 800; color: #0F172A;">
                  <?= htmlspecialchars(!empty($preselectedClient['profession_client']) ? $preselectedClient['profession_client'] : 'Non renseignée') ?>
                </span>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 2 : CONFIGURATION DE LA SOUSCRIPTION & CHOIX DES PACKS -->
        <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 24px; border: 1px solid #E2E8F0; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); margin-bottom: 24px;">
          <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
            <i data-lucide="package" style="width: 18px; height: 18px; color: #059669;"></i> Étape 2 : Session & Choix des Packs
          </h3>

          <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px; align-items: flex-end;">
            <div class="form-group" style="width: 100%; box-sizing: border-box;">
              <label for="select-session" style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                <i data-lucide="calendar" style="width: 15px; height: 15px; color: #1E3A5F;"></i> Session d'activité <span style="color: #EF4444;">*</span>
              </label>
              <select name="session_code" id="select-session" class="form-control select2" style="width: 100%; box-sizing: border-box;" required>
                <option value="">-- Sélectionner une session --</option>
                <?php if (!empty($sessions)): ?>
                  <?php foreach ($sessions as $s): ?>
                    <option value="<?= htmlspecialchars($s['code_session']) ?>" data-zone="<?= htmlspecialchars($s['zone_code'] ?? Context::zone()) ?>">
                      <?= htmlspecialchars($s['code_session'] . ' - ' . ($s['nom_session'] ?? $s['libelle_session'] ?? $s['code_session'])) ?> (<?= (int)($s['nombre_jour_session'] ?? 0) ?> jours)
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div class="form-group" style="width: 100%; box-sizing: border-box;">
              <label for="select-categorie" style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                <i data-lucide="folder" style="width: 15px; height: 15px; color: #1E3A5F;"></i> Catégorie de Pack
              </label>
              <select id="select-categorie" class="form-control select2" style="width: 100%; box-sizing: border-box;">
                <option value="">Toutes les catégories</option>
                <?php if (!empty($categories)): ?>
                  <?php foreach ($categories as $c): ?>
                    <option value="<?= htmlspecialchars($c['code_categorie_pack']) ?>">
                      <?= htmlspecialchars($c['libelle_categorie_pack']) ?>
                    </option>
                  <?php endforeach; ?>
                <?php endif; ?>
              </select>
            </div>

            <div class="form-group" style="width: 100%; box-sizing: border-box;">
              <label for="filter-search-pack" style="display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                <span style="display: flex; align-items: center; gap: 6px;">
                  <i data-lucide="search" style="width: 15px; height: 15px; color: #059669;"></i> Libellé du pack
                </span>
                <span id="pack-search-count" style="font-size: 11px; font-weight: 700; color: #059669; display: none;"></span>
              </label>
              <div style="position: relative; width: 100%;">
                <input type="text" id="filter-search-pack" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 38px 12px 14px; font-size: 13px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A; transition: all 0.2s ease;" placeholder="Rechercher par nom de pack...">
                <button type="button" id="btn-clear-pack-search" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: transparent; border: none; color: #94A3B8; cursor: pointer; padding: 4px; display: none;" title="Effacer la recherche">
                  <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                </button>
              </div>
            </div>
          </div>

          <!-- GRILLE DES PACKS DISPONIBLES -->
          <div style="margin-bottom: 24px;">
            <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 12px;">
              Packs disponibles pour cette session <span style="color: #EF4444;">*</span>
            </label>
            <div id="packs-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px;">
              <p style="color: #94A3B8; text-align: center; padding: 30px 0; grid-column: 1 / -1; font-style: italic; background: #F8FAFC; border-radius: 12px; border: 1px dashed #CBD5E1;">
                Sélectionnez une session, une catégorie ou saisissez un libellé de pack pour afficher les offres disponibles.
              </p>
            </div>
          </div>

          <!-- TABLEAU DE RÉCAPITULATIF ET CALCULS EN TEMPS RÉEL -->
          <div style="background: #F8FAFC; border-radius: 12px; border: 1px solid #E2E8F0; padding: 20px;">
            <h4 style="font-size: 13px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 14px 0; display: flex; align-items: center; gap: 6px;">
              <i data-lucide="calculator" style="width: 16px; height: 16px; color: #059669;"></i> Récapitulatif des Packs & Calculs Automatiques
            </h4>

            <div style="overflow-x: auto; margin-bottom: 16px;">
              <table style="width: 100%; border-collapse: collapse; font-size: 13px;">
                <thead>
                  <tr style="border-bottom: 2px solid #CBD5E1; text-align: left; color: #475569; font-weight: 700;">
                    <th style="padding: 10px;">Pack</th>
                    <th style="padding: 10px;">Catégorie</th>
                    <th style="padding: 10px; text-align: right;">Prix Jour</th>
                    <th style="padding: 10px; text-align: center;">Articles</th>
                    <th style="padding: 10px; text-align: center;">Durée</th>
                    <th style="padding: 10px; text-align: right;">Total Prévu</th>
                    <th style="padding: 10px; text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody id="table-packs-body">
                  <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #94A3B8;">
                      Aucun pack sélectionné pour l'instant.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- CARTE DES TOTAUX (JOURNALIER ET GLOBAL) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; background: #FFFFFF; padding: 18px; border-radius: 10px; border: 1px solid #CBD5E1;">
              <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 10px; background: #ECFDF5; color: #059669; display: flex; align-items: center; justify-content: center;">
                  <i data-lucide="calendar" style="width: 22px; height: 22px;"></i>
                </div>
                <div>
                  <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; display: block;">Cotisation Journalière Totale</span>
                  <span id="total-daily-amount" style="font-size: 18px; font-weight: 800; color: #2563EB;">0 FCFA</span>
                </div>
              </div>

              <div style="display: flex; align-items: center; gap: 12px;">
                <div style="width: 44px; height: 44px; border-radius: 10px; background: #F0FDF4; color: #166534; display: flex; align-items: center; justify-content: center;">
                  <i data-lucide="coins" style="width: 22px; height: 22px;"></i>
                </div>
                <div>
                  <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; display: block;">Montant Total à Payer</span>
                  <span id="total-grand-amount" style="font-size: 20px; font-weight: 900; color: #059669;">0 FCFA</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- BOUTON D'ENREGISTREMENT -->
        <div style="display: flex; justify-content: flex-end; gap: 14px; margin-top: 24px;">
          <a href="<?= RACINE ?>souscription/list" class="btn" style="background: #FFFFFF; border: 1px solid #CBD5E1; color: #475569; font-weight: 700; padding: 12px 24px; border-radius: 10px; text-decoration: none;">
            Annuler
          </a>
          <button type="submit" id="btn-submit-ressouscription" class="btn" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #FFFFFF; font-weight: 800; padding: 12px 28px; border-radius: 10px; border: none; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3); display: inline-flex; align-items: center; gap: 10px; cursor: pointer; transition: all 0.2s ease;">
            <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> Valider & Enregistrer la Ressouscription
          </button>
        </div>
      </form>
    </div>
  </main>
</div>

<!-- MODALE D'AGRANDISSEMENT DU VISUEL DU PACK -->
<div class="modal-overlay" id="modalRessouscriptionPackImage" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(5px); padding: 16px; box-sizing: border-box;">
  <div class="modal" style="max-width: 680px; width: 100%; max-height: calc(100vh - 32px); display: flex; flex-direction: column; background: #FFFFFF; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35); overflow: hidden; border: 1px solid #E2E8F0; margin: auto;">
    <div class="modal-header" style="flex-shrink: 0; background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; padding: 18px 22px; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
      <h3 class="modal-title" style="font-weight: 800; font-size: 15px; margin: 0; color: #FFFFFF; display: flex; align-items: center; gap: 10px; min-width: 0;">
        <i data-lucide="image" style="width: 19px; height: 19px; color: #10B981; flex-shrink: 0;"></i>
        <span id="modalRessouscriptionPackImageTitle" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Visuel du Pack</span>
      </h3>
      <button type="button" class="close-ressouscription-pack-image-modal" style="background: rgba(255,255,255,0.14); border: none; color: #FFFFFF; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; flex-shrink: 0;" title="Fermer">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <div class="modal-body" style="padding: 20px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; min-height: 220px; overflow: auto;">
      <img id="modalRessouscriptionPackImageFull" src="" alt="Visuel Pack" style="max-width: 100%; max-height: 70vh; border-radius: 12px; object-fit: contain; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12); display: block;">
      <div id="modalRessouscriptionPackImageError" style="display: none; text-align: center; padding: 28px 16px; color: #B91C1C;">
        <p style="margin: 0; font-weight: 700; font-size: 14px;">Impossible d'afficher l'image depuis ce lien.</p>
      </div>
    </div>

    <div class="modal-footer" style="padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a id="modalRessouscriptionPackImageExternal" href="#" target="_blank" rel="noopener noreferrer" style="font-size: 13px; font-weight: 700; color: #1E3A5F; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="external-link" style="width: 15px; height: 15px;"></i> Ouvrir le lien original
      </a>
      <button type="button" class="btn close-ressouscription-pack-image-modal" style="background: #F1F5F9; color: #334155; font-weight: 700; border-radius: 8px; padding: 8px 18px; border: 1px solid #CBD5E1; cursor: pointer; font-size: 13px;">
        Fermer
      </button>
    </div>
  </div>
</div>

<!-- STYLES ADDITIONNELS -->
<style>
@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}
</style>

<!-- SCRIPTS ET LOGIQUE JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<script>
var selectedPacks = [];
var loadedPacksData = [];
var allKnownPacks = {};

function showMessage(type, text) {
  var $msg = $('#form-messages');
  var bg = type === 'danger' ? '#FEE2E2' : (type === 'warning' ? '#FEF3C7' : '#DCFCE7');
  var fg = type === 'danger' ? '#991B1B' : (type === 'warning' ? '#92400E' : '#166534');
  var border = type === 'danger' ? '#FCA5A5' : (type === 'warning' ? '#FDE68A' : '#86EFAC');
  $msg.css({ background: bg, color: fg, border: '1px solid ' + border }).html(text).show();
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateClientCard(data) {
  if (data && data.code_client) {
    $('#client_code').val(data.code_client);
    $('#display-client-code').text(data.code_client);
    $('#display-client-nom').text(data.nom_client || '-');
    $('#display-client-tel').text(data.telephone_client || '-');
    $('#display-client-cni').text(data.numero_cni || 'Non renseigné');
    $('#display-client-lieu').text(data.lieu_residence_client || '-');
    var sexeTxt = data.sexe_client === 'M' ? 'Masculin' : (data.sexe_client === 'F' ? 'Féminin' : '-');
    $('#display-client-sexe').text(sexeTxt);
    $('#display-client-profession').text(data.profession_client || 'Non renseignée');
    $('#client-info-card').slideDown(200);
  } else {
    $('#client_code').val('');
    $('#client-info-card').slideUp(200);
  }
}

function getCategoryBadgeStyle(catCode) {
  var palettes = [
    { bg: '#EFF6FF', text: '#1E40AF', border: '#BFDBFE' }, // Bleu
    { bg: '#ECFDF5', text: '#065F46', border: '#A7F3D0' }, // Émeraude
    { bg: '#FEF3C7', text: '#92400E', border: '#FDE68A' }, // Ambre
    { bg: '#F3E8FF', text: '#6B21A8', border: '#DDD6FE' }, // Violet
    { bg: '#FFF1F2', text: '#9F1239', border: '#FECDD3' }, // Rose
    { bg: '#E0F2FE', text: '#0369A1', border: '#BAE6FD' }  // Ciel
  ];
  if (!catCode) return palettes[0];
  var hash = 0;
  for (var i = 0; i < catCode.length; i++) {
    hash = catCode.charCodeAt(i) + ((hash << 5) - hash);
  }
  return palettes[Math.abs(hash) % palettes.length];
}

function buildRessouscriptionPackCardHtml(pack, sessionCode) {
  var isSelected = selectedPacks.indexOf(pack.code_pack) !== -1;
  var badgeStyle = getCategoryBadgeStyle(pack.categorie_pack_code);

  var rawPackImg = pack.image_pack ? String(pack.image_pack).trim() : '';
  var packImgSrc = rawPackImg
    ? ((/^https?:\/\//i.test(rawPackImg) || rawPackImg.charAt(0) === '/') ? rawPackImg : '<?= RACINE ?>public/assets/images/packs/' + rawPackImg)
    : '';
  var hasBgImg = packImgSrc !== '';
  var safeCssUrl = hasBgImg
    ? packImgSrc.replace(/['"()\\\r\n]/g, function(c) { return '%' + c.charCodeAt(0).toString(16); })
    : '';
  var safeAttrUrl = hasBgImg ? $('<div>').text(packImgSrc).html() : '';
  var safePackTitle = $('<div>').text((pack.libelle_pack || 'Pack') + (pack.libelle_categorie_pack ? ' — ' + pack.libelle_categorie_pack : '')).html();

  var cardStyle = '';
  if (hasBgImg) {
    var overlay = isSelected
      ? 'linear-gradient(180deg, rgba(6, 78, 59, 0.76) 0%, rgba(15, 23, 42, 0.44) 45%, rgba(15, 23, 42, 0.88) 100%)'
      : 'linear-gradient(180deg, rgba(15, 23, 42, 0.70) 0%, rgba(15, 23, 42, 0.38) 45%, rgba(15, 23, 42, 0.86) 100%)';
    var bgBorder = isSelected ? '2.5px solid #10B981' : '2px solid rgba(30, 58, 95, 0.25)';
    var bgShadow = isSelected
      ? '0 0 0 3px rgba(16, 185, 129, 0.28), 0 10px 24px rgba(15, 23, 42, 0.24)'
      : '0 6px 16px rgba(15, 23, 42, 0.14)';
    cardStyle = 'background-image: ' + overlay + ', url(\'' + safeCssUrl + '\'); background-size: cover; background-position: center; background-repeat: no-repeat; border: ' + bgBorder + '; box-shadow: ' + bgShadow + ';';
  } else {
    var borderCol = isSelected ? '#059669' : '#E2E8F0';
    var cardBg = isSelected ? '#F0FDF4' : '#FFFFFF';
    var shadow = isSelected ? '0 6px 18px rgba(5, 150, 105, 0.16)' : '0 2px 6px rgba(0,0,0,0.03)';
    cardStyle = 'background: ' + cardBg + '; border: 2px solid ' + borderCol + '; box-shadow: ' + shadow + ';';
  }

  var titleColor = hasBgImg ? '#FFFFFF' : '#0F172A';
  var titleShadow = hasBgImg ? 'text-shadow: 0 1px 3px rgba(0,0,0,0.45);' : '';
  var catPillStyle = hasBgImg
    ? 'background: rgba(255, 255, 255, 0.18); backdrop-filter: blur(6px); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.32);'
    : ('background: ' + badgeStyle.bg + '; color: ' + badgeStyle.text + '; border: 1px solid ' + badgeStyle.border + ';');
  var sessPillStyle = hasBgImg
    ? 'background: rgba(15, 23, 42, 0.55); backdrop-filter: blur(6px); color: #E2E8F0; border: 1px solid rgba(255, 255, 255, 0.22);'
    : 'background: #F1F5F9; color: #475569; border: 1px solid #CBD5E1;';
  var sessionBadge = (!sessionCode && pack.libelle_session)
    ? '<span style="display: inline-block; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 12px; margin-top: 4px; ' + sessPillStyle + '"><i data-lucide="calendar" style="width: 11px; height: 11px; display: inline; vertical-align: middle;"></i> ' + pack.libelle_session + '</span>'
    : '';

  var prixCotis = parseFloat(pack.prix_cotisation_pack || 0);
  var duree = parseInt(pack.nombre_jour_session || 0);
  var totalPack = prixCotis * duree;

  var statsBoxStyle = hasBgImg
    ? 'background: rgba(15, 23, 42, 0.44); backdrop-filter: blur(8px); color: #F1F5F9; border: 1px solid rgba(255, 255, 255, 0.18);'
    : ('color: #475569; background: ' + (isSelected ? '#FFFFFF' : '#F8FAFC') + '; border: 1px solid #E2E8F0;');
  var montantColor = hasBgImg ? '#34D399' : '#059669';
  var checkBadgeBg = hasBgImg ? '#10B981; border: 2px solid #FFFFFF' : '#059669';

  var topRightActions = '';
  if (hasBgImg || isSelected) {
    topRightActions = '<div style="position: absolute; top: 12px; right: 12px; display: flex; align-items: center; gap: 6px; z-index: 3;">' +
      (hasBgImg
        ? '<button type="button" class="btn-zoom-ressouscription-pack-img" data-url="' + safeAttrUrl + '" data-title="' + safePackTitle + '" title="Voir l\'image agrandie" style="width: 30px; height: 30px; border-radius: 8px; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.38); color: #FFFFFF; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.3);"><i data-lucide="eye" style="width: 15px; height: 15px;"></i></button>'
        : '') +
      (isSelected
        ? '<div style="width: 26px; height: 26px; border-radius: 50%; background: ' + checkBadgeBg + '; color: #FFF; display: flex; align-items: center; justify-content: center; font-size: 12px; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.35);"><i data-lucide="check" style="width: 14px; height: 14px;"></i></div>'
        : '') +
    '</div>';
  }
  var headerRightPad = (hasBgImg && isSelected) ? ' padding-right: 68px;' : ((hasBgImg || isSelected) ? ' padding-right: 36px;' : '');

  return '<div class="pack-card" data-code="' + pack.code_pack + '" data-session="' + (pack.session_code || '') + '" data-zone="' + (pack.zone_code || '') + '" style="' + cardStyle + ' border-radius: 14px; padding: 18px; min-height: 176px; display: flex; flex-direction: column; justify-content: space-between; cursor: pointer; transition: border-color 0.15s ease, box-shadow 0.15s ease; position: relative; overflow: hidden; box-sizing: border-box;">' +
    topRightActions +
    '<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;' + headerRightPad + '">' +
      '<div style="flex: 1; min-width: 0;">' +
        '<strong style="font-size: 15.5px; font-weight: 800; color: ' + titleColor + '; ' + titleShadow + ' display: block; margin-bottom: 6px; line-height: 1.3;">' + (pack.libelle_pack || 'Pack') + '</strong>' +
        '<span style="display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; ' + catPillStyle + '">' + (pack.libelle_categorie_pack || 'Catalogue') + '</span>' +
        (sessionBadge ? '<div style="margin-top: 4px;">' + sessionBadge + '</div>' : '') +
      '</div>' +
      (!hasBgImg ? '<div style="width: 48px; height: 48px; margin-left: 10px; background: #F1F5F9; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: #64748B; font-size: 11px; font-weight: 700; flex-shrink: 0; border: 1px solid #E2E8F0;"><i data-lucide="package" style="width: 22px; height: 22px; color: #94A3B8;"></i></div>' : '') +
    '</div>' +
    '<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px; font-size: 12px; padding: 10px 12px; border-radius: 10px; ' + statsBoxStyle + '">' +
      '<div><strong>Montant :</strong> <span style="color: ' + montantColor + '; font-weight: 800;">' + prixCotis.toLocaleString('fr-FR') + ' FCFA</span></div>' +
      '<div><strong>Durée :</strong> ' + duree + ' jours</div>' +
      '<div><strong>Articles :</strong> ' + (pack.nombre_articles || 0) + ' article(s)</div>' +
      '<div><strong>Souscriptions :</strong> ' + (pack.nombre_souscriptions || 0) + ' fois</div>' +
    '</div>' +
  '</div>';
}

function loadAvailablePacks(preserveScroll) {
  var sessionCode = $('#select-session').val();
  var categorieCode = $('#select-categorie').val();
  var searchQuery = $('#filter-search-pack').val() ? $('#filter-search-pack').val().trim() : '';
  var container = $('#packs-container');

  if (searchQuery.length > 0) {
    $('#btn-clear-pack-search').show();
  } else {
    $('#btn-clear-pack-search').hide();
  }

  // Si aucun filtre n'est sélectionné
  if (!sessionCode && !categorieCode && !searchQuery) {
    loadedPacksData = [];
    container.css('min-height', '').html('<p style="color: #94A3B8; text-align: center; padding: 40px 0; font-style: italic; grid-column: 1 / -1; background: #F8FAFC; border-radius: 12px; border: 1px dashed #CBD5E1;">Sélectionnez une session, une catégorie ou saisissez un libellé de pack pour afficher les offres disponibles.</p>');
    $('#pack-search-count').hide();
    renderSelectedPacksTable();
    return;
  }

  var savedScrollY = window.scrollY || window.pageYOffset || 0;
  var prevHeight = container.outerHeight();
  if (preserveScroll && prevHeight > 0) {
    container.css('min-height', prevHeight + 'px');
  } else {
    container.html('<div style="grid-column: 1 / -1; text-align: center; padding: 36px 0; color: #059669;"><i data-lucide="loader" style="width: 28px; height: 28px; animation: spin 1s linear infinite; display: inline-block;"></i><p style="margin-top: 8px; font-size: 13px; font-weight: 600; color: #64748B;">Recherche des packs...</p></div>');
    if (window.lucide) lucide.createIcons();
  }

  $.ajax({
    url: '<?= RACINE ?>souscription/wizardData',
    type: 'GET',
    data: { 
      session_code: sessionCode, 
      categorie_code: categorieCode,
      search: searchQuery
    },
    dataType: 'json',
    success: function(res) {
      if (res.status === 1 && res.data && res.data.length > 0) {
        var count = res.data.length;
        $('#pack-search-count').text(count + ' pack' + (count > 1 ? 's' : '') + ' trouvé' + (count > 1 ? 's' : '')).show();

        // Tri naturel des packs par ordre croissant de libellé pack
        res.data.sort(function(a, b) {
          var nameA = (a.libelle_pack || '').trim();
          var nameB = (b.libelle_pack || '').trim();
          return nameA.localeCompare(nameB, 'fr', { numeric: true, sensitivity: 'base' });
        });

        // Mémoriser tous les packs connus dans le dictionnaire persistant
        res.data.forEach(function(p) {
          allKnownPacks[p.code_pack] = p;
        });

        loadedPacksData = res.data;
        var html = '';
        res.data.forEach(function(pack) {
          html += buildRessouscriptionPackCardHtml(pack, sessionCode);
        });
        container.html(html).css('min-height', '');
        if (window.lucide) lucide.createIcons();
        if (preserveScroll) {
          window.scrollTo(0, savedScrollY);
        }
      } else {
        loadedPacksData = [];
        $('#pack-search-count').text('0 pack trouvé').show();
        var emptyMsg = 'Aucun pack disponible pour ces critères';
        if (searchQuery) emptyMsg += ' ("<strong>' + $('<div>').text(searchQuery).html() + '</strong>")';
        emptyMsg += '.';
        container.html('<div style="grid-column: 1 / -1; text-align: center; padding: 40px 0;"><i data-lucide="package-x" style="width: 38px; height: 38px; color: #94A3B8; margin-bottom: 8px;"></i><p style="color: #94A3B8; font-style: italic; margin: 0; font-size: 13px;">' + emptyMsg + '</p></div>').css('min-height', '');
        if (window.lucide) lucide.createIcons();
      }
      renderSelectedPacksTable();
    },
    error: function() {
      loadedPacksData = [];
      $('#pack-search-count').hide();
      container.html('<p style="color: #EF4444; text-align: center; padding: 30px 0; grid-column: 1 / -1;">Erreur lors du chargement des packs.</p>').css('min-height', '');
    }
  });
}

function renderSelectedPacksTable() {
  var tbody = $('#table-packs-body');
  tbody.empty();

  var totalDaily = 0;
  var totalGrand = 0;

  if (selectedPacks.length === 0) {
    tbody.html('<tr><td colspan="7" style="padding: 20px; text-align: center; color: #94A3B8;">Aucun pack sélectionné pour l\'instant.</td></tr>');
    $('#total-daily-amount').text('0 FCFA');
    $('#total-grand-amount').text('0 FCFA');
    return;
  }

  selectedPacks.forEach(function(code) {
    var pack = allKnownPacks[code] || loadedPacksData.find(function(p) { return p.code_pack === code; });
    if (pack) {
      var prixCotis = parseFloat(pack.prix_cotisation_pack || 0);
      var duree = parseInt(pack.nombre_jour_session || 0);
      var totalPack = prixCotis * duree;

      totalDaily += prixCotis;
      totalGrand += totalPack;

      var badgeStyle = getCategoryBadgeStyle(pack.categorie_pack_code);

      var row = '<tr data-code="' + pack.code_pack + '" style="border-bottom: 1px solid #E2E8F0;">' +
        '<td style="padding: 10px; font-weight: 700; color: #0F172A;">' + (pack.libelle_pack || 'Pack') + '</td>' +
        '<td style="padding: 10px;"><span style="font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 12px; background: ' + badgeStyle.bg + '; color: ' + badgeStyle.text + '; border: 1px solid ' + badgeStyle.border + ';">' + (pack.libelle_categorie_pack || '-') + '</span></td>' +
        '<td style="padding: 10px; text-align: right; font-weight: 700; color: #2563EB;">' + prixCotis.toLocaleString('fr-FR') + ' FCFA</td>' +
        '<td style="padding: 10px; text-align: center;">' + (pack.nombre_articles || 0) + '</td>' +
        '<td style="padding: 10px; text-align: center;">' + duree + ' j</td>' +
        '<td style="padding: 10px; text-align: right; font-weight: 800; color: #059669;">' + totalPack.toLocaleString('fr-FR') + ' FCFA</td>' +
        '<td style="padding: 10px; text-align: center;">' +
          '<button type="button" class="btn-remove-pack" data-code="' + pack.code_pack + '" style="border-radius: 8px; font-weight: 700; background: #FEE2E2; border: 1px solid #FCA5A5; color: #991B1B; padding: 6px 10px; cursor: pointer; font-size: 12px; display: inline-flex; align-items: center; gap: 4px;" title="Retirer ce pack">' +
            '<i data-lucide="trash-2" style="width: 14px; height: 14px;"></i> Retirer' +
          '</button>' +
        '</td>' +
      '</tr>';
      tbody.append(row);
    }
  });

  $('#total-daily-amount').text(totalDaily.toLocaleString('fr-FR') + ' FCFA');
  $('#total-grand-amount').text(totalGrand.toLocaleString('fr-FR') + ' FCFA');
  if (window.lucide) lucide.createIcons();
}

$(document).ready(function() {
  if (window.lucide) lucide.createIcons();

  if ($.fn.select2) {
    $('#select-session, #select-categorie').select2({ width: '100%' });
  }

  // Initialisation de Select2 AJAX pour la recherche de client
  $('#select-client-search').select2({
    placeholder: '-- Rechercher ou sélectionner un client dans la liste --',
    allowClear: true,
    minimumInputLength: 0,
    language: {
      inputTooShort: function() { return 'Recherche du client...'; },
      searching: function() { return 'Recherche du client en cours...'; },
      noResults: function() { return 'Aucun client trouvé'; }
    },
    ajax: {
      url: '<?= RACINE ?>souscription/apiClientsSearch',
      dataType: 'json',
      delay: 250,
      data: function(params) {
        return { q: params.term || '' };
      },
      processResults: function(data) {
        var items = data.results || data || [];
        return {
          results: $.map(items, function(item) {
            return {
              id: item.id || item.code_client,
              text: item.text || ((item.nom_client || '') + ' - ' + (item.telephone_client || '') + ' [' + (item.code_client || '') + ']'),
              clientData: item.clientData || item.client || item
            };
          })
        };
      },
      cache: true
    }
  }).on('select2:select', function(e) {
    var data = e.params.data ? e.params.data.clientData : null;
    if (!data) {
      var opt = $(this).find('option:selected');
      if (opt.data('json')) {
        data = opt.data('json');
      }
    }
    updateClientCard(data);
  }).on('select2:clear', function() {
    updateClientCard(null);
  }).on('change', function() {
    var selectedVal = $(this).val();
    if (selectedVal) {
      var opt = $(this).find('option:selected');
      var json = opt.data('json');
      if (json) {
        updateClientCard(json);
      }
    } else {
      updateClientCard(null);
    }
  });

  // Si un client pré-sélectionné existe au chargement
  <?php if (!empty($preselectedClient)): ?>
    updateClientCard(<?= json_encode($preselectedClient) ?>);
  <?php endif; ?>

  // Événements sur la sélection de Session et Catégorie
  $('#select-session').on('change', function() {
    selectedPacks = [];
    var selectedZone = $(this).find('option:selected').data('zone') || '<?= Context::zone() ?>';
    $('#zone_code').val(selectedZone);
    loadAvailablePacks();
  });

  $('#select-categorie').on('change', function() {
    loadAvailablePacks();
  });

  // Recherche par libellé du pack avec debounce
  var searchPackTimeout = null;
  $('#filter-search-pack').on('input', function() {
    clearTimeout(searchPackTimeout);
    searchPackTimeout = setTimeout(function() {
      loadAvailablePacks();
    }, 280);
  });

  $('#btn-clear-pack-search').on('click', function() {
    $('#filter-search-pack').val('');
    loadAvailablePacks();
  });

  $(document).on('click', '.btn-zoom-ressouscription-pack-img', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var url = $(this).attr('data-url');
    var title = $(this).attr('data-title') || 'Visuel du Pack';
    if (!url) return;

    $('#modalRessouscriptionPackImageTitle').text(title);
    $('#modalRessouscriptionPackImageExternal').attr('href', url);
    $('#modalRessouscriptionPackImageError').hide();
    $('#modalRessouscriptionPackImageFull').show().attr('src', url);
    $('#modalRessouscriptionPackImage').css('display', 'flex').hide().fadeIn(150);
    if (window.lucide) lucide.createIcons();
  });

  $('#modalRessouscriptionPackImageFull').on('load', function() {
    $('#modalRessouscriptionPackImageError').hide();
    $(this).show();
  }).on('error', function() {
    if ($(this).attr('src')) {
      $(this).hide();
      $('#modalRessouscriptionPackImageError').show();
    }
  });

  function closeRessouscriptionPackImageModal() {
    $('#modalRessouscriptionPackImage').fadeOut(150, function() {
      $('#modalRessouscriptionPackImageFull').attr('src', '');
    });
  }

  $(document).on('click', '.close-ressouscription-pack-image-modal', closeRessouscriptionPackImageModal);
  $('#modalRessouscriptionPackImage').on('click', function(e) {
    if (e.target === this) closeRessouscriptionPackImageModal();
  });
  $(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $('#modalRessouscriptionPackImage').is(':visible')) {
      closeRessouscriptionPackImageModal();
    }
  });

  // Sélection/Désélection d'un pack via carte
  $(document).on('click', '.pack-card', function(e) {
    if ($(e.target).closest('.btn-zoom-ressouscription-pack-img').length) {
      return;
    }
    e.preventDefault();
    var $card = $(this);
    var code = $card.data('code');
    var packSession = $card.data('session');
    var currentSession = $('#select-session').val();
    var autoSelectedSession = false;

    // Auto-sélection de la session si aucune n'était préalablement choisie
    if (!currentSession && packSession) {
      $('#select-session').val(packSession);
      if ($.fn.select2) {
        $('#select-session').trigger('change.select2');
      }
      var selectedZone = $('#select-session').find('option:selected').data('zone') || '<?= Context::zone() ?>';
      $('#zone_code').val(selectedZone);
      currentSession = packSession;
      autoSelectedSession = true;
    } else if (currentSession && packSession && currentSession !== packSession) {
      showMessage('warning', 'Ce pack appartient à une autre session d\'activité. Veuillez changer de session pour y souscrire.');
      return;
    }

    var idx = selectedPacks.indexOf(code);
    if (idx === -1) {
      selectedPacks.push(code);
    } else {
      selectedPacks.splice(idx, 1);
    }

    if (autoSelectedSession) {
      loadAvailablePacks(true);
      return;
    }

    var packObj = allKnownPacks[code] || loadedPacksData.find(function(p) { return p.code_pack === code; });
    if (packObj) {
      $card.replaceWith(buildRessouscriptionPackCardHtml(packObj, currentSession));
      renderSelectedPacksTable();
      if (window.lucide) lucide.createIcons();
    } else {
      loadAvailablePacks(true);
    }
  });

  // Suppression d'un pack depuis la table récapitulative
  $(document).on('click', '.btn-remove-pack', function(e) {
    e.stopPropagation();
    var code = $(this).data('code');
    var idx = selectedPacks.indexOf(code);
    if (idx !== -1) {
      selectedPacks.splice(idx, 1);
    }
    var packObj = allKnownPacks[code] || loadedPacksData.find(function(p) { return p.code_pack === code; });
    var $existingCard = $('#packs-container .pack-card[data-code="' + code + '"]');
    if (packObj && $existingCard.length) {
      $existingCard.replaceWith(buildRessouscriptionPackCardHtml(packObj, $('#select-session').val()));
      renderSelectedPacksTable();
      if (window.lucide) lucide.createIcons();
    } else {
      loadAvailablePacks(true);
    }
  });

  // Soumission AJAX du formulaire de Ressouscription
  $('#form-ressouscription').on('submit', function(e) {
    e.preventDefault();

    var clientCode = $('#client_code').val();
    if (!clientCode) {
      showMessage('danger', 'Veuillez rechercher et sélectionner un client existant.');
      return;
    }

    var sessionCode = $('#select-session').val();
    if (!sessionCode) {
      showMessage('danger', 'Veuillez sélectionner une session d\'activité.');
      return;
    }

    if (selectedPacks.length === 0) {
      showMessage('danger', 'Veuillez sélectionner au moins un pack.');
      return;
    }

    $('#hidden-packs').val(JSON.stringify(selectedPacks));

    var btnSubmit = $('#btn-submit-ressouscription');
    btnSubmit.prop('disabled', true).html('<i data-lucide="loader" class="spin"></i> Enregistrement en cours...');

    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        btnSubmit.prop('disabled', false).html('<i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> Valider & Enregistrer la Ressouscription');
        if (window.lucide) lucide.createIcons();

        if (res.status === 1 || res.success) {
          if (window.toastr) {
            toastr.success(res.message || 'Ressouscription enregistrée avec succès !');
          } else {
            showMessage('success', res.message || 'Ressouscription enregistrée avec succès !');
          }

          var targetUrl = '<?= RACINE ?>cautisation-payment/situation/' + (res.code_souscription || '');
          setTimeout(function() {
            window.location.href = targetUrl;
          }, 1200);
        } else {
          showMessage('danger', res.message || 'Erreur lors de l\'enregistrement de la ressouscription.');
          if (window.toastr) toastr.error(res.message || 'Erreur lors de l\'enregistrement.');
        }
      },
      error: function() {
        btnSubmit.prop('disabled', false).html('<i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> Valider & Enregistrer la Ressouscription');
        if (window.lucide) lucide.createIcons();
        showMessage('danger', 'Erreur réseau ou serveur indisponible lors de la ressouscription.');
        if (window.toastr) toastr.error('Erreur réseau');
      }
    });
  });
});
</script>
<?php require_once __DIR__ . '/../../public/inc/footer-link.php'; ?>

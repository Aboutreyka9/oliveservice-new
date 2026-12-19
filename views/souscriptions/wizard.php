<?php 
require_once __DIR__ . '/../../public/inc/header.php'; 
$commerciaux = $commerciaux ?? [];
?>
<div class="app-layout">
  <?php require_once __DIR__ . '/../../public/inc/sidbar.php'; ?>
  <main class="main-content">
    <?php require_once __DIR__ . '/../../public/inc/nav.php'; ?>
    <div class="content-wrapper" style="padding: 24px; width: 100%; max-width: 100%; box-sizing: border-box;">

      <!-- EN-TÊTE DE PAGE -->
      <div class="page-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 24px;">
        <div style="display: flex; align-items: center; gap: 14px;">
          <div style="width: 48px; height: 48px; border-radius: 14px; background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(30, 58, 95, 0.25);">
            <i data-lucide="file-text" style="width: 24px; height: 24px; color: #FFFFFF;"></i>
          </div>
          <div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
              Nouvelle Souscription Client
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0; font-weight: 500;">
              Saisie des informations du client, choix des packs et validation du sous-dossier
            </p>
          </div>
        </div>

        <a href="<?= RACINE ?>souscription/list" class="btn" style="background: #FFFFFF; border: 1px solid #E2E8F0; color: #334155; display: inline-flex; align-items: center; gap: 8px; font-weight: 700; border-radius: 10px; padding: 10px 18px; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s ease;">
          <i data-lucide="arrow-left" style="width: 16px; height: 16px; color: #64748B;"></i> Retour aux souscriptions
        </a>
      </div>

      <!-- INDICATEURS DE PROGRESSION (ONGLETS SANS ÉTAPE NUMÉROTÉE) -->
      <div style="display: flex; gap: 12px; margin-bottom: 24px; align-items: center; flex-wrap: wrap;">
        <div id="step-indicator-1" class="step-indicator active" style="flex: 1; min-width: 200px; padding: 14px 18px; text-align: center; background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; border-radius: 12px; font-weight: 800; font-size: 13px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i data-lucide="user" style="width: 16px; height: 16px;"></i> Informations Client
        </div>
        <div style="color: #CBD5E1; font-size: 18px; display: none;" class="step-arrow">→</div>
        <div id="step-indicator-2" class="step-indicator" style="flex: 1; min-width: 200px; padding: 14px 18px; text-align: center; background: #FFFFFF; color: #64748B; border: 1px solid #E2E8F0; border-radius: 12px; font-weight: 800; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i data-lucide="shopping-bag" style="width: 16px; height: 16px;"></i> Sélection des Packs
        </div>
        <div style="color: #CBD5E1; font-size: 18px; display: none;" class="step-arrow">→</div>
        <div id="step-indicator-3" class="step-indicator" style="flex: 1; min-width: 200px; padding: 14px 18px; text-align: center; background: #FFFFFF; color: #64748B; border: 1px solid #E2E8F0; border-radius: 12px; font-weight: 800; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i> Récapitulatif & Validation
        </div>
      </div>

      <!-- CARTE FORMULAIRE PRINCIPALE -->
      <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 32px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.01); width: 100%; box-sizing: border-box;">
        <div id="form-messages" style="display: none; margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; font-weight: 700; font-size: 14px;"></div>
        
        <form id="form-souscription-wizard" action="<?= RACINE ?>souscription/wizardSubmit" method="POST" style="width: 100%;">
          <input type="hidden" name="csrf_token" value="<?= Validator::generateCsrfToken() ?>">

          <!-- BLOC 1 : INFORMATIONS CLIENT -->
          <div id="step-1" class="form-step">
            <div style="margin-bottom: 24px;">
              <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
                <i data-lucide="user" style="width: 18px; height: 18px; color: #1E3A5F;"></i> Informations personnelles du client
              </h3>
              
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px;">
                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Nom complet <span style="color: #EF4444;">*</span>
                  </label>
                  <input type="text" name="nom_client" id="nom_client" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" required placeholder="Ex: KOUASSI Jean">
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Téléphone <span style="color: #EF4444;">*</span>
                  </label>
                  <input type="text" name="telephone_client" id="telephone_client" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" required placeholder="Ex: 0708091011">
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Genre <span style="color: #EF4444;">*</span>
                  </label>
                  <select name="sexe_client" id="sexe_client" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" required>
                    <option value="">-- Sélectionner --</option>
                    <option value="M">Masculin</option>
                    <option value="F">Féminin</option>
                  </select>
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Lieu de résidence <span style="color: #EF4444;">*</span>
                  </label>
                  <input type="text" name="lieu_residence_client" id="lieu_residence_client" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" required placeholder="Ex: Cocody">
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Email <small style="color: #64748B;">(optionnel)</small>
                  </label>
                  <input type="email" name="email_client" id="email_client" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" placeholder="Ex: client@email.com">
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Profession <small style="color: #64748B;">(optionnel)</small>
                  </label>
                  <input type="text" name="profession_client" id="profession_client" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" placeholder="Ex: Commerçant">
                </div>

                <?php if (!Context::isCommercial() && !empty($commerciaux)): ?>
                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Commercial Référent <small style="color: #64748B;">(Optionnel - vous par défaut)</small>
                  </label>
                  <select name="commercial_code" id="select-commercial" class="form-control select2" style="width: 100%; box-sizing: border-box;">
                    <option value="">-- Attribuer au commercial --</option>
                    <?php foreach ($commerciaux as $com): ?>
                      <option value="<?= htmlspecialchars($com['code_user']) ?>">
                        <?= htmlspecialchars(trim($com['nom_user'] . ' ' . ($com['prenom_user'] ?? ''))) ?> (<?= htmlspecialchars($com['telephone_user'] ?? '') ?>)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <?php endif; ?>
              </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #E2E8F0;">
              <button type="button" id="btn-step-1-next" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 28px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); cursor: pointer;">
                Continuer <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
              </button>
            </div>
          </div>

          <!-- BLOC 2 : SÉLECTION DES PACKS -->
          <div id="step-2" class="form-step" style="display: none;">
            <div style="margin-bottom: 24px;">
              <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
                <i data-lucide="shopping-bag" style="width: 18px; height: 18px; color: #1E3A5F;"></i> Sélection des packs
              </h3>

              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 24px; align-items: flex-end;">
                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label for="filter-session" style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    <i data-lucide="calendar" style="width: 15px; height: 15px; color: #1E3A5F;"></i> Session d'activité <span style="color: #EF4444;">*</span>
                  </label>
                  <select id="filter-session" class="form-control select2" style="width: 100%; box-sizing: border-box;" required>
                    <option value="">-- Choisir une session --</option>
                    <?php if (!empty($sessions) && is_array($sessions)): ?>
                      <?php foreach ($sessions as $s): ?>
                        <option value="<?= $s['code_session'] ?>" data-zone="<?= htmlspecialchars($s['zone_code'] ?? '') ?>"><?= htmlspecialchars($s['libelle_session']) ?></option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label for="filter-categorie" style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    <i data-lucide="folder" style="width: 15px; height: 15px; color: #1E3A5F;"></i> Catégorie
                  </label>
                  <select id="filter-categorie" class="form-control select2" style="width: 100%; box-sizing: border-box;">
                    <option value="">Toutes les catégories</option>
                    <?php if (!empty($categories) && is_array($categories)): ?>
                      <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['code_categorie_pack'] ?>"><?= htmlspecialchars($cat['libelle_categorie_pack']) ?></option>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </select>
                </div>

                <div class="form-group" style="width: 100%; box-sizing: border-box;">
                  <label for="filter-search-pack" style="display: flex; justify-content: space-between; align-items: center; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    <span style="display: flex; align-items: center; gap: 6px;">
                      <i data-lucide="search" style="width: 15px; height: 15px; color: #1E3A5F;"></i> Libellé du pack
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

              <div id="packs-container" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px;">
                <p style="color: #94A3B8; text-align: center; padding: 40px 0; font-style: italic;">Sélectionnez une session, une catégorie ou saisissez un libellé de pack pour afficher les offres disponibles.</p>
              </div>
            </div>

            <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #E2E8F0;">
              <button type="button" id="btn-step-2-prev" class="btn" style="background: #F1F5F9; color: #475569; font-weight: 700; border-radius: 10px; padding: 12px 24px; text-decoration: none; border: 1px solid #CBD5E1; display: inline-flex; align-items: center; gap: 8px;">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i> Précédent
              </button>
              <button type="button" id="btn-step-2-next" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 28px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); cursor: pointer;">
                Continuer <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
              </button>
            </div>
          </div>

          <!-- BLOC 3 : RÉCAPITULATIF & VALIDATION -->
          <div id="step-3" class="form-step" style="display: none;">
            <div style="margin-bottom: 24px;">
              <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
                <i data-lucide="check-circle" style="width: 18px; height: 18px; color: #059669;"></i> Récapitulatif et validation
              </h3>

              <!-- CARD CLIENT PREMIUM -->
              <div style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); border-radius: 14px; padding: 22px; color: #FFFFFF; margin-bottom: 24px; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.15);">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 14px; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid rgba(255, 255, 255, 0.15); flex-wrap: wrap;">
                  <div style="display: flex; align-items: center; gap: 14px;">
                    <div style="width: 46px; height: 46px; border-radius: 50%; background: rgba(255, 255, 255, 0.15); display: flex; align-items: center; justify-content: center; backdrop-filter: blur(4px);">
                      <i data-lucide="user" style="width: 24px; height: 24px; color: #38BDF8;"></i>
                    </div>
                    <div>
                      <span style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px; color: #93C5FD; font-weight: 700; display: block;">Client souscripteur</span>
                      <h4 id="recap-nom" style="font-size: 18px; font-weight: 800; margin: 2px 0 0 0; color: #FFFFFF;">-</h4>
                    </div>
                  </div>
                  <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 700; background: rgba(56, 189, 248, 0.15); color: #38BDF8; padding: 5px 14px; border-radius: 20px; border: 1px solid rgba(56, 189, 248, 0.3);">
                    <i data-lucide="shield-check" style="width: 14px; height: 14px;"></i> Profil Client Validé
                  </span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
                  <div style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="phone" style="width: 18px; height: 18px; color: #38BDF8; flex-shrink: 0;"></i>
                    <div>
                      <span style="display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #94A3B8; font-weight: 700;">Téléphone</span>
                      <span id="recap-telephone" style="font-size: 13px; font-weight: 700; color: #F8FAFC;">-</span>
                    </div>
                  </div>

                  <div style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="user-check" style="width: 18px; height: 18px; color: #38BDF8; flex-shrink: 0;"></i>
                    <div>
                      <span style="display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #94A3B8; font-weight: 700;">Genre</span>
                      <span id="recap-sexe" style="font-size: 13px; font-weight: 700; color: #F8FAFC;">-</span>
                    </div>
                  </div>

                  <div style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="map-pin" style="width: 18px; height: 18px; color: #38BDF8; flex-shrink: 0;"></i>
                    <div>
                      <span style="display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #94A3B8; font-weight: 700;">Résidence</span>
                      <span id="recap-lieu" style="font-size: 13px; font-weight: 700; color: #F8FAFC;">-</span>
                    </div>
                  </div>

                  <div style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="mail" style="width: 18px; height: 18px; color: #38BDF8; flex-shrink: 0;"></i>
                    <div>
                      <span style="display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #94A3B8; font-weight: 700;">Email</span>
                      <span id="recap-email" style="font-size: 13px; font-weight: 700; color: #F8FAFC;">-</span>
                    </div>
                  </div>

                  <div style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; padding: 10px 14px; display: flex; align-items: center; gap: 10px;">
                    <i data-lucide="briefcase" style="width: 18px; height: 18px; color: #38BDF8; flex-shrink: 0;"></i>
                    <div>
                      <span style="display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #94A3B8; font-weight: 700;">Profession</span>
                      <span id="recap-profession" style="font-size: 13px; font-weight: 700; color: #F8FAFC;">-</span>
                    </div>
                  </div>

                  <div id="recap-commercial-box" style="display: none; background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.12); border-radius: 10px; padding: 10px 14px; align-items: center; gap: 10px;">
                    <i data-lucide="user-check" style="width: 18px; height: 18px; color: #38BDF8; flex-shrink: 0;"></i>
                    <div>
                      <span style="display: block; font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #94A3B8; font-weight: 700;">Commercial</span>
                      <span id="recap-commercial" style="font-size: 13px; font-weight: 700; color: #F8FAFC;">-</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- TABLEAU RÉCAPITULATIF DES PACKS -->
              <div style="background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 24px; overflow-x: auto;">
                <h4 style="font-size: 14px; font-weight: 800; color: #0F172A; margin: 0 0 16px 0; display: flex; align-items: center; gap: 8px;">
                  <i data-lucide="package" style="width: 16px; height: 16px; color: #1E3A5F;"></i> Packs sélectionnés
                </h4>
                <table id="table-recap-packs" class="table display nowrap" style="width:100%; border-collapse: collapse; font-size: 13px;">
                  <thead>
                    <tr style="background: #F8FAFC; text-align: left; color: #64748B; border-bottom: 2px solid #E2E8F0;">
                      <th style="padding: 10px 12px; text-transform: uppercase; font-size: 11px; font-weight: 800;">Pack</th>
                      <th style="padding: 10px 12px; text-transform: uppercase; font-size: 11px; font-weight: 800;">Catégorie</th>
                      <th style="padding: 10px 12px; text-align: right; text-transform: uppercase; font-size: 11px; font-weight: 800;">Montant/Jour</th>
                      <th style="padding: 10px 12px; text-align: center; text-transform: uppercase; font-size: 11px; font-weight: 800;">Articles</th>
                      <th style="padding: 10px 12px; text-align: center; text-transform: uppercase; font-size: 11px; font-weight: 800;">Durée (jours)</th>
                      <th style="padding: 10px 12px; text-align: right; text-transform: uppercase; font-size: 11px; font-weight: 800;">Cotisation Pack (Total)</th>
                      <th style="padding: 10px 12px; text-align: center; text-transform: uppercase; font-size: 11px; font-weight: 800;">Action</th>
                    </tr>
                  </thead>
                  <tbody id="recap-packs-body"></tbody>
                  <tfoot>
                    <tr style="background: #F1F5F9; font-weight: 800; color: #1E3A5F;">
                      <td colspan="2" style="padding: 12px; text-align: right;">Total Cotisation / Jour :</td>
                      <td id="recap-cotis-jour-total" style="padding: 12px; text-align: right; color: #2563EB; font-size: 15px;">0 FCFA</td>
                      <td colspan="2" style="padding: 12px; text-align: right;">Total Prévu Souscription :</td>
                      <td id="recap-montant-total" style="padding: 12px; text-align: right; color: #059669; font-size: 16px;">0 FCFA</td>
                      <td></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>

            <input type="hidden" name="nom_client" id="hidden-nom_client">
            <input type="hidden" name="telephone_client" id="hidden-telephone_client">
            <input type="hidden" name="email_client" id="hidden-email_client">
            <input type="hidden" name="sexe_client" id="hidden-sexe_client">
            <input type="hidden" name="lieu_residence_client" id="hidden-lieu_residence_client">
            <input type="hidden" name="profession_client" id="hidden-profession_client">
            <input type="hidden" name="commercial_code" id="hidden-commercial_code">
            <input type="hidden" name="zone_code" id="hidden-zone_code" value="">
            <input type="hidden" name="session_code" id="hidden-session_code" value="">
            <input type="hidden" name="packs" id="hidden-packs" value="">

            <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #E2E8F0;">
              <button type="button" id="btn-step-3-prev" class="btn" style="background: #F1F5F9; color: #475569; font-weight: 700; border-radius: 10px; padding: 12px 24px; text-decoration: none; border: 1px solid #CBD5E1; display: inline-flex; align-items: center; gap: 8px;">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i> Précédent
              </button>
              <button type="submit" id="btn-submit-wizard" class="btn" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 28px; font-size: 15px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3); cursor: pointer;">
                <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> Valider la Souscription
              </button>
            </div>
          </div>

        </form>
      </div>

    </div>
  </main>
</div>

<!-- MODALE D'AGRANDISSEMENT DU VISUEL DU PACK -->
<div class="modal-overlay" id="modalWizardPackImage" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.75); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(5px); padding: 16px; box-sizing: border-box;">
  <div class="modal" style="max-width: 680px; width: 100%; max-height: calc(100vh - 32px); display: flex; flex-direction: column; background: #FFFFFF; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35); overflow: hidden; border: 1px solid #E2E8F0; margin: auto;">
    <div class="modal-header" style="flex-shrink: 0; background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; padding: 18px 22px; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
      <h3 class="modal-title" style="font-weight: 800; font-size: 15px; margin: 0; color: #FFFFFF; display: flex; align-items: center; gap: 10px; min-width: 0;">
        <i data-lucide="image" style="width: 19px; height: 19px; color: #10B981; flex-shrink: 0;"></i>
        <span id="modalWizardPackImageTitle" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Visuel du Pack</span>
      </h3>
      <button type="button" class="close-wizard-pack-image-modal" style="background: rgba(255,255,255,0.14); border: none; color: #FFFFFF; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; flex-shrink: 0;" title="Fermer">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <div class="modal-body" style="padding: 20px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; min-height: 220px; overflow: auto;">
      <img id="modalWizardPackImageFull" src="" alt="Visuel Pack" style="max-width: 100%; max-height: 70vh; border-radius: 12px; object-fit: contain; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12); display: block;">
      <div id="modalWizardPackImageError" style="display: none; text-align: center; padding: 28px 16px; color: #B91C1C;">
        <p style="margin: 0; font-weight: 700; font-size: 14px;">Impossible d'afficher l'image depuis ce lien.</p>
      </div>
    </div>

    <div class="modal-footer" style="padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a id="modalWizardPackImageExternal" href="#" target="_blank" rel="noopener noreferrer" style="font-size: 13px; font-weight: 700; color: #1E3A5F; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="external-link" style="width: 15px; height: 15px;"></i> Ouvrir le lien original
      </a>
      <button type="button" class="btn close-wizard-pack-image-modal" style="background: #F1F5F9; color: #334155; font-weight: 700; border-radius: 8px; padding: 8px 18px; border: 1px solid #CBD5E1; cursor: pointer; font-size: 13px;">
        Fermer
      </button>
    </div>
  </div>
</div>

<script>
var selectedPacks = [];
var loadedWizardPacks = [];

function showMessage(type, message) {
  var $msg = $('#form-messages');
  $msg.removeClass('alert-success alert-danger alert-warning alert-info')
      .css({ 
        'display': 'block', 
        'background': type === 'success' ? '#ECFDF5' : type === 'danger' ? '#FEE2E2' : type === 'warning' ? '#FEF3C7' : '#EFF6FF', 
        'color': type === 'success' ? '#047857' : type === 'danger' ? '#B91C1C' : type === 'warning' ? '#92400E' : '#1E3A5F', 
        'border': '1px solid ' + (type === 'success' ? '#A7F3D0' : type === 'danger' ? '#FCA5A5' : type === 'warning' ? '#FDE68A' : '#BFDBFE') 
      })
      .html('<strong>' + (type === 'success' ? 'Succès' : type === 'danger' ? 'Erreur' : type === 'warning' ? 'Attention' : 'Information') + ' :</strong> ' + message);
}

function hideMessage() {
  $('#form-messages').hide();
}

function showStep(step) {
  $('.form-step').hide();
  $('#step-' + step).show();

  $('.step-indicator').each(function() {
    var idx = parseInt($(this).attr('id').split('-')[2]);
    if (idx === step) {
      $(this).css({
        'background': 'linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%)',
        'color': '#FFFFFF',
        'border-color': '#1E3A5F',
        'box-shadow': '0 4px 12px rgba(15, 23, 42, 0.2)'
      });
    } else {
      $(this).css({
        'background': '#FFFFFF',
        'color': '#64748B',
        'border-color': '#E2E8F0',
        'box-shadow': 'none'
      });
    }
  });

  hideMessage();
  if (window.lucide) lucide.createIcons();
  if ($.fn.select2) {
    $('.select2').select2({ width: '100%' });
  }
  if (step === 3) {
    renderRecap();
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

function buildPackCardHtml(pack, sessionCode) {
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
    var borderColor = isSelected ? '#1E3A5F' : '#E2E8F0';
    var bgColor = isSelected ? '#F0F9FF' : '#FFFFFF';
    var shadow = isSelected ? '0 6px 18px rgba(30, 58, 95, 0.16)' : '0 2px 6px rgba(0,0,0,0.04)';
    cardStyle = 'background: ' + bgColor + '; border: 2px solid ' + borderColor + '; box-shadow: ' + shadow + ';';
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

  var statsBoxStyle = hasBgImg
    ? 'background: rgba(15, 23, 42, 0.44); backdrop-filter: blur(8px); color: #F1F5F9; border: 1px solid rgba(255, 255, 255, 0.18);'
    : ('color: #475569; background: ' + (isSelected ? '#FFFFFF' : '#F8FAFC') + '; border: 1px solid #E2E8F0;');
  var montantColor = hasBgImg ? '#34D399' : '#059669';
  var checkBadgeBg = hasBgImg ? '#10B981; border: 2px solid #FFFFFF' : '#1E3A5F';

  var topRightActions = '';
  if (hasBgImg || isSelected) {
    topRightActions = '<div style="position: absolute; top: 12px; right: 12px; display: flex; align-items: center; gap: 6px; z-index: 3;">' +
      (hasBgImg
        ? '<button type="button" class="btn-zoom-wizard-pack-img" data-url="' + safeAttrUrl + '" data-title="' + safePackTitle + '" title="Voir l\'image agrandie" style="width: 30px; height: 30px; border-radius: 8px; background: rgba(15, 23, 42, 0.58); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.38); color: #FFFFFF; display: flex; align-items: center; justify-content: center; cursor: pointer; padding: 0; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.3);"><i data-lucide="eye" style="width: 15px; height: 15px;"></i></button>'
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
      '<div><strong>Montant :</strong> <span style="color: ' + montantColor + '; font-weight: 800;">' + Number(pack.prix_cotisation_pack || 0).toLocaleString('fr-FR') + ' FCFA</span></div>' +
      '<div><strong>Durée :</strong> ' + (pack.nombre_jour_session || 0) + ' jours</div>' +
      '<div><strong>Articles :</strong> ' + (pack.nombre_articles || 0) + ' article(s)</div>' +
      '<div><strong>Souscriptions :</strong> ' + (pack.nombre_souscriptions || 0) + ' fois</div>' +
    '</div>' +
  '</div>';
}

function loadPacks(preserveScroll) {
  var sessionCode = $('#filter-session').val();
  var categorieCode = $('#filter-categorie').val();
  var searchQuery = $('#filter-search-pack').val().trim();
  var container = $('#packs-container');

  if (searchQuery.length > 0) {
    $('#btn-clear-pack-search').show();
  } else {
    $('#btn-clear-pack-search').hide();
  }

  // Si aucun filtre n'est activé, afficher le message d'attente
  if (!sessionCode && !categorieCode && !searchQuery) {
    loadedWizardPacks = [];
    container.css('min-height', '').html('<p style="color: #94A3B8; text-align: center; padding: 40px 0; font-style: italic; grid-column: 1 / -1;">Sélectionnez une session, une catégorie ou saisissez un libellé de pack pour afficher les offres disponibles.</p>');
    $('#pack-search-count').hide();
    return;
  }

  var savedScrollY = window.scrollY || window.pageYOffset || 0;
  var prevHeight = container.outerHeight();
  if (preserveScroll && prevHeight > 0) {
    container.css('min-height', prevHeight + 'px');
  } else {
    container.html('<div style="grid-column: 1 / -1; text-align: center; padding: 40px 0; color: #1E3A5F;"><i data-lucide="loader" style="width: 28px; height: 28px; animation: spin 1s linear infinite; display: inline-block;"></i><p style="margin-top: 8px; font-size: 13px; font-weight: 600; color: #64748B;">Recherche des packs...</p></div>');
    if (window.lucide) lucide.createIcons();
  }

  $.ajax({
    url: '<?= RACINE ?>souscription/wizardData',
    data: { 
      session_code: sessionCode, 
      categorie_code: categorieCode,
      search: searchQuery
    },
    dataType: 'json',
    success: function(res) {
      if (res.status === 1 && res.data && res.data.length) {
        var count = res.data.length;
        $('#pack-search-count').text(count + ' pack' + (count > 1 ? 's' : '') + ' trouvé' + (count > 1 ? 's' : '')).show();

        // Tri naturel des packs par ordre croissant de libellé pack
        res.data.sort(function(a, b) {
          var nameA = (a.libelle_pack || '').trim();
          var nameB = (b.libelle_pack || '').trim();
          return nameA.localeCompare(nameB, 'fr', { numeric: true, sensitivity: 'base' });
        });

        loadedWizardPacks = res.data;
        var html = '';
        res.data.forEach(function(pack) {
          html += buildPackCardHtml(pack, sessionCode);
        });
        container.html(html).css('min-height', '');
        if (window.lucide) lucide.createIcons();
        if (preserveScroll) {
          window.scrollTo(0, savedScrollY);
        }
      } else {
        loadedWizardPacks = [];
        $('#pack-search-count').text('0 pack trouvé').show();
        var emptyMsg = 'Aucun pack disponible pour ces critères';
        if (searchQuery) emptyMsg += ' ("<strong>' + $('<div>').text(searchQuery).html() + '</strong>")';
        emptyMsg += '.';
        container.html('<div style="grid-column: 1 / -1; text-align: center; padding: 40px 0;"><i data-lucide="package-x" style="width: 38px; height: 38px; color: #94A3B8; margin-bottom: 8px;"></i><p style="color: #94A3B8; font-style: italic; margin: 0; font-size: 13px;">' + emptyMsg + '</p></div>').css('min-height', '');
        if (window.lucide) lucide.createIcons();
      }
    },
    error: function() {
      loadedWizardPacks = [];
      $('#pack-search-count').hide();
      container.html('<p style="color: #DC2626; text-align: center; padding: 40px 0; grid-column: 1 / -1;">Erreur lors du chargement des packs.</p>').css('min-height', '');
    }
  });
}

function renderRecap() {
  $('#recap-nom').text($('#nom_client').val().trim() || '-');
  $('#recap-telephone').text($('#telephone_client').val().trim() || '-');
  var sexeVal = $('#sexe_client').val();
  var sexeTxt = sexeVal === 'M' ? 'Masculin' : (sexeVal === 'F' ? 'Féminin' : '-');
  $('#recap-sexe').text(sexeTxt);
  $('#recap-lieu').text($('#lieu_residence_client').val().trim() || '-');
  $('#recap-email').text($('#email_client').val().trim() || '-');
  $('#recap-profession').text($('#profession_client').val().trim() || '-');

  if ($('#select-commercial').length && $('#select-commercial').val()) {
    var commTxt = $('#select-commercial option:selected').text().trim();
    $('#recap-commercial').text(commTxt);
    $('#recap-commercial-box').css('display', 'flex');
  } else {
    $('#recap-commercial-box').hide();
  }

  var tbody = $('#recap-packs-body');
  tbody.empty();
  var totalCotisJour = 0;
  var totalPrévuGlobal = 0;
  var sessionCode = $('#filter-session').val();

  if (!sessionCode || selectedPacks.length === 0) {
    tbody.html('<tr><td colspan="7" style="padding: 20px; text-align: center; color: #94A3B8;">Aucun pack sélectionné.</td></tr>');
    $('#recap-cotis-jour-total').text('0 FCFA');
    $('#recap-montant-total').text('0 FCFA');
    return;
  }

  $.ajax({
    url: '<?= RACINE ?>souscription/wizardData',
    data: { session_code: sessionCode, categorie_code: '' },
    dataType: 'json',
    success: function(res) {
      if (res.status === 1 && res.data && res.data.length) {
        selectedPacks.forEach(function(code) {
          var pack = res.data.find(function(p) { return p.code_pack === code; });
          if (pack) {
            var cotisJour = parseFloat(pack.prix_cotisation_pack || 0);
            var dureeJours = parseInt(pack.nombre_jour_session || 0);
            var totalCotisationPack = cotisJour * dureeJours;

            totalCotisJour += cotisJour;
            totalPrévuGlobal += totalCotisationPack;

            var row = '<tr data-code="' + pack.code_pack + '" style="border-bottom: 1px solid #E2E8F0;">' +
              '<td style="padding: 10px 12px; font-weight: 700; color: #0F172A;">' + (pack.libelle_pack || 'Pack') + '</td>' +
              '<td style="padding: 10px 12px;"><span style="display: inline-block; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 20px; background: #1E3A5F; color: #FFF;">' + (pack.libelle_categorie_pack || '') + '</span></td>' +
              '<td style="padding: 10px 12px; text-align: right; font-weight: 700; color: #2563EB;">' + cotisJour.toLocaleString('fr-FR') + ' FCFA</td>' +
              '<td style="padding: 10px 12px; text-align: center;">' + (pack.nombre_articles || 0) + '</td>' +
              '<td style="padding: 10px 12px; text-align: center;">' + dureeJours + ' j</td>' +
              '<td style="padding: 10px 12px; text-align: right; font-weight: 800; color: #059669;">' + totalCotisationPack.toLocaleString('fr-FR') + ' FCFA</td>' +
              '<td style="padding: 10px 12px; text-align: center;">' +
                '<button type="button" class="btn btn-sm remove-pack-row" style="border-radius: 8px; font-weight: 600; background: #DC2626; border: none; color: #FFF; padding: 5px 10px; cursor: pointer;">' +
                  '<i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>' +
                '</button>' +
              '</td>' +
            '</tr>';
            tbody.append(row);
          }
        });
        $('#recap-cotis-jour-total').text(totalCotisJour.toLocaleString('fr-FR') + ' FCFA');
        $('#recap-montant-total').text(totalPrévuGlobal.toLocaleString('fr-FR') + ' FCFA');
        if (window.lucide) lucide.createIcons();
      }
    }
  });
}

$(document).ready(function() {
  if (window.lucide) lucide.createIcons();
  if ($.fn.select2) {
    $('.select2').select2({ width: '100%' });
  }

  $('#btn-step-1-next').on('click', function() {
    var nom = $('#nom_client').val().trim();
    var tel = $('#telephone_client').val().trim();
    var sexe = $('#sexe_client').val();
    var lieu = $('#lieu_residence_client').val().trim();
    if (!nom || !tel || !sexe || !lieu) {
      showMessage('danger', 'Veuillez remplir tous les champs obligatoires (Nom, Téléphone, Genre, Lieu de résidence).');
      return;
    }
    showStep(2);
    loadPacks();
  });

  $('#btn-step-2-prev').on('click', function() {
    showStep(1);
  });

  $('#btn-step-3-prev').on('click', function() {
    showStep(2);
  });

  $(document).on('click', '.btn-zoom-wizard-pack-img', function(e) {
    e.preventDefault();
    e.stopPropagation();
    var url = $(this).attr('data-url');
    var title = $(this).attr('data-title') || 'Visuel du Pack';
    if (!url) return;

    $('#modalWizardPackImageTitle').text(title);
    $('#modalWizardPackImageExternal').attr('href', url);
    $('#modalWizardPackImageError').hide();
    $('#modalWizardPackImageFull').show().attr('src', url);
    $('#modalWizardPackImage').css('display', 'flex').hide().fadeIn(150);
    if (window.lucide) lucide.createIcons();
  });

  $('#modalWizardPackImageFull').on('load', function() {
    $('#modalWizardPackImageError').hide();
    $(this).show();
  }).on('error', function() {
    if ($(this).attr('src')) {
      $(this).hide();
      $('#modalWizardPackImageError').show();
    }
  });

  function closeWizardPackImageModal() {
    $('#modalWizardPackImage').fadeOut(150, function() {
      $('#modalWizardPackImageFull').attr('src', '');
    });
  }

  $(document).on('click', '.close-wizard-pack-image-modal', closeWizardPackImageModal);
  $('#modalWizardPackImage').on('click', function(e) {
    if (e.target === this) closeWizardPackImageModal();
  });
  $(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $('#modalWizardPackImage').is(':visible')) {
      closeWizardPackImageModal();
    }
  });

  $(document).on('click', '.pack-card', function(e) {
    if ($(e.target).closest('.btn-zoom-wizard-pack-img').length) {
      return;
    }
    e.preventDefault();
    var $card = $(this);
    var code = $card.data('code');
    var packSession = $card.data('session');
    var currentSession = $('#filter-session').val();
    var autoSelectedSession = false;

    // Auto-sélection de la session si aucune n'était préalablement choisie
    if (!currentSession && packSession) {
      $('#filter-session').val(packSession).trigger('change.select2');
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
      loadPacks(true);
      return;
    }

    var packObj = loadedWizardPacks.find(function(p) { return p.code_pack === code; });
    if (packObj) {
      var $updatedCard = $(buildPackCardHtml(packObj, currentSession));
      $card.replaceWith($updatedCard);
      if (window.lucide) lucide.createIcons();
    } else {
      loadPacks(true);
    }
  });

  $('#filter-session').on('change', function() {
    selectedPacks = [];
    loadPacks();
  });

  $('#filter-categorie').on('change', function() {
    loadPacks();
  });

  var searchPackTimeout = null;
  $('#filter-search-pack').on('input', function() {
    clearTimeout(searchPackTimeout);
    searchPackTimeout = setTimeout(function() {
      loadPacks();
    }, 280);
  });

  $('#btn-clear-pack-search').on('click', function() {
    $('#filter-search-pack').val('');
    loadPacks();
  });

  $(document).on('click', '.remove-pack-row', function() {
    var code = $(this).closest('tr').data('code');
    var idx = selectedPacks.indexOf(code);
    if (idx !== -1) {
      selectedPacks.splice(idx, 1);
    }
    renderRecap();
    var packObj = loadedWizardPacks.find(function(p) { return p.code_pack === code; });
    var $existingCard = $('#packs-container .pack-card[data-code="' + code + '"]');
    if (packObj && $existingCard.length) {
      $existingCard.replaceWith(buildPackCardHtml(packObj, $('#filter-session').val()));
      if (window.lucide) lucide.createIcons();
    } else {
      loadPacks(true);
    }
  });

  $('#btn-step-2-next').on('click', function() {
    if (!$('#filter-session').val()) {
      showMessage('danger', 'Veuillez sélectionner une session d\'activité.');
      return;
    }
    if (selectedPacks.length === 0) {
      showMessage('danger', 'Veuillez sélectionner au moins un pack.');
      return;
    }
    showStep(3);
  });

  $('#form-souscription-wizard').on('submit', function(e) {
    e.preventDefault();
    if (!$('#filter-session').val()) {
      showMessage('danger', 'Veuillez sélectionner une session d\'activité.');
      return;
    }
    if (selectedPacks.length === 0) {
      showMessage('danger', 'Aucun pack sélectionné.');
      return;
    }

    var $btnSubmit = $('#btn-submit-wizard');
    $btnSubmit.prop('disabled', true)
              .css({ 'opacity': '0.65', 'cursor': 'not-allowed', 'pointer-events': 'none' })
              .html('<i data-lucide="loader" style="width: 18px; height: 18px; animation: spin 1s linear infinite;"></i> Traitement en cours...');
    if (window.lucide) lucide.createIcons();

    $('#hidden-nom_client').val($('#nom_client').val().trim());
    $('#hidden-telephone_client').val($('#telephone_client').val().trim());
    $('#hidden-email_client').val($('#email_client').val().trim());
    $('#hidden-sexe_client').val($('#sexe_client').val());
    $('#hidden-lieu_residence_client').val($('#lieu_residence_client').val().trim());
    $('#hidden-profession_client').val($('#profession_client').val().trim());
    if ($('#select-commercial').length) {
      $('#hidden-commercial_code').val($('#select-commercial').val() || '');
    }
    var selectedSessionZone = $('#filter-session option:selected').data('zone') || '<?= Context::zone() ?>';
    $('#hidden-zone_code').val(selectedSessionZone);
    $('#hidden-session_code').val($('#filter-session').val() || '');
    $('#hidden-packs').val(JSON.stringify(selectedPacks));

    var formData = $(this).serialize();
    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: formData,
      dataType: 'json',
      success: function(res) {
        if (res.status === 1 || res.success) {
          if (window.toastr) toastr.success(res.message || 'Souscription créée avec succès');
          setTimeout(function() { window.location.href = '<?= RACINE ?>souscription/list'; }, 1500);
        } else {
          showMessage('danger', res.message || 'Erreur lors de l\'enregistrement');
          if (window.toastr) toastr.error(res.message || 'Erreur lors de l\'enregistrement');
          resetSubmitBtn();
        }
      },
      error: function() {
        showMessage('danger', 'Erreur réseau ou serveur indisponible');
        if (window.toastr) toastr.error('Erreur réseau');
        resetSubmitBtn();
      }
    });

    function resetSubmitBtn() {
      $btnSubmit.prop('disabled', false)
                .css({ 'opacity': '1', 'cursor': 'pointer', 'pointer-events': 'auto' })
                .html('<i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> Valider la Souscription');
      if (window.lucide) lucide.createIcons();
    }
  });
});
</script>
<?php require_once __DIR__ . '/../../public/inc/footer-link.php'; ?>

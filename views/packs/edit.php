<?php require_once __DIR__ . '/../../public/inc/header.php'; ?>
<?php 
$isEdit = !empty($item['id_pack']);
$title = $isEdit ? 'Éditer le Pack Produit' : 'Nouveau Pack Produit';
$categories = $categories ?? [];
$sessions = $sessions ?? [];
$zones = $zones ?? [];
$articles = $articles ?? [];
$packArticles = $packArticles ?? [];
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
            <i data-lucide="boxes" style="width: 24px; height: 24px; color: #FFFFFF;"></i>
          </div>
          <div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
              <?= $title ?>
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0; font-weight: 500;">
              Configuration de la désignation, du tarif journalier, de la session et des articles inclus
            </p>
          </div>
        </div>

        <a href="<?= RACINE ?>pack/list" class="btn" style="background: #FFFFFF; border: 1px solid #E2E8F0; color: #334155; display: inline-flex; align-items: center; gap: 8px; font-weight: 700; border-radius: 10px; padding: 10px 18px; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s ease;">
          <i data-lucide="arrow-left" style="width: 16px; height: 16px; color: #64748B;"></i> Retour aux packs
        </a>
      </div>

      <!-- INDICATEUR DE PROGRESSION (SANS LIBELLÉ ÉTAPE NUMÉROTÉE) -->
      <div style="display: flex; gap: 12px; margin-bottom: 24px; align-items: center; flex-wrap: wrap;">
        <div id="step-indicator-1" class="step-indicator active" style="flex: 1; min-width: 200px; padding: 14px 18px; text-align: center; background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; border-radius: 12px; font-weight: 800; font-size: 13px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i data-lucide="tag" style="width: 16px; height: 16px;"></i> Désignation & Montant
        </div>
        <div id="step-indicator-2" class="step-indicator" style="flex: 1; min-width: 200px; padding: 14px 18px; text-align: center; background: #FFFFFF; color: #64748B; border: 1px solid #E2E8F0; border-radius: 12px; font-weight: 800; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i data-lucide="settings" style="width: 16px; height: 16px;"></i> Composants & Session
        </div>
        <div id="step-indicator-3" class="step-indicator" style="flex: 1; min-width: 200px; padding: 14px 18px; text-align: center; background: #FFFFFF; color: #64748B; border: 1px solid #E2E8F0; border-radius: 12px; font-weight: 800; font-size: 13px; transition: all 0.3s ease; display: flex; align-items: center; justify-content: center; gap: 8px;">
          <i data-lucide="shopping-bag" style="width: 16px; height: 16px;"></i> Articles du Pack <span id="article-count" style="font-weight: 700; font-size: 12px;">(0)</span>
        </div>
      </div>

      <!-- CARTE FORMULAIRE PRINCIPALE -->
      <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 32px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.01); width: 100%; box-sizing: border-box;">
        <div id="form-messages" style="display: none; margin-bottom: 20px; padding: 14px 18px; border-radius: 10px; font-weight: 700; font-size: 14px;"></div>
        
        <form id="form-pack" action="<?= RACINE ?>pack/<?= $isEdit ? 'edit' : 'add' ?>" method="POST" enctype="multipart/form-data" style="width: 100%;">
          <input type="hidden" name="csrf_token" value="<?= Validator::generateCsrfToken() ?>">
          <?php if ($isEdit): ?>
            <input type="hidden" name="id_pack" value="<?= $item['id_pack'] ?>">
          <?php endif; ?>

          <!-- BLOC 1 : DÉSIGNATION & MONTANT -->
          <div id="step-1" class="form-step">
            <div style="margin-bottom: 24px;">
              <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
                <i data-lucide="tag" style="width: 18px; height: 18px; color: #1E3A5F;"></i> Désignation & Montant
              </h3>
              
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <div class="form-group" style="grid-column: span 2;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Désignation / Nom du Pack <span style="color: #EF4444;">*</span>
                  </label>
                  <input type="text" name="libelle_pack" id="libelle_pack" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" value="<?= htmlspecialchars($item['libelle_pack'] ?? '') ?>" required placeholder="Ex: Pack Noël Famille Prestige">
                </div>

                <div class="form-group">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Cotisation / Jour (FCFA) <span style="color: #EF4444;">*</span>
                  </label>
                  <input type="number" name="prix_cotisation_pack" id="prix_cotisation_pack" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 800; color: #059669; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC;" value="<?= htmlspecialchars($item['prix_cotisation_pack'] ?? '0') ?>" required placeholder="Ex: 1000" min="0">
                </div>

                <?php
                  $rawPackImage = trim((string)($item['image_pack'] ?? ''));
                  $isExternalPackImg = ($rawPackImage !== '' && preg_match('#^(https?://|/)#i', $rawPackImage));
                  $existingPackImageUrl = '';
                  if ($rawPackImage !== '') {
                      $existingPackImageUrl = $isExternalPackImg
                          ? $rawPackImage
                          : (RACINE . 'public/assets/images/packs/' . $rawPackImage);
                  }
                  $initialImageMode = ($rawPackImage !== '' && !$isExternalPackImg) ? 'file' : 'url';
                ?>
                <div class="form-group">
                  <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                    <label style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 13px; color: #334155; margin: 0;">
                      <i data-lucide="image" style="width: 15px; height: 15px; color: #1E3A5F;"></i>
                      Visuel du Pack <span style="color: #64748B; font-weight: 500; font-size: 12px;">(Optionnel)</span>
                    </label>
                    <div style="display: inline-flex; background: #F1F5F9; padding: 3px; border-radius: 8px; border: 1px solid #E2E8F0; gap: 4px;">
                      <button type="button" class="btn-pack-img-mode" data-mode="url" style="padding: 5px 10px; border-radius: 6px; border: none; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; <?= $initialImageMode === 'url' ? 'background: #1E3A5F; color: #FFFFFF;' : 'background: transparent; color: #64748B;' ?>">
                        <i data-lucide="link-2" style="width: 13px; height: 13px;"></i> Lien URL
                      </button>
                      <button type="button" class="btn-pack-img-mode" data-mode="file" style="padding: 5px 10px; border-radius: 6px; border: none; font-size: 11.5px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; <?= $initialImageMode === 'file' ? 'background: #1E3A5F; color: #FFFFFF;' : 'background: transparent; color: #64748B;' ?>">
                        <i data-lucide="upload" style="width: 13px; height: 13px;"></i> Fichier (WebP)
                      </button>
                    </div>
                  </div>

                  <input type="hidden" name="image_mode" id="image_mode" value="<?= $initialImageMode ?>">
                  <input type="hidden" name="remove_image_pack" id="remove_image_pack" value="0">

                  <div id="pack-img-mode-url" style="<?= $initialImageMode === 'url' ? '' : 'display: none;' ?>">
                    <input
                      type="url"
                      name="image_pack"
                      id="image_pack"
                      class="form-control"
                      maxlength="255"
                      style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 500; color: #0F172A; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC;"
                      value="<?= $isExternalPackImg ? htmlspecialchars($rawPackImage) : '' ?>"
                      placeholder="https://exemple.com/images/visuel-pack.jpg"
                    >
                  </div>

                  <div id="pack-img-mode-file" style="<?= $initialImageMode === 'file' ? '' : 'display: none;' ?>">
                    <input
                      type="file"
                      name="image_pack_file"
                      id="image_pack_file"
                      class="form-control"
                      accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                      style="width: 100%; box-sizing: border-box; padding: 10px 14px; font-size: 13.5px; font-weight: 500; color: #0F172A; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC;"
                    >
                    <div style="font-size: 11.5px; color: #64748B; margin-top: 5px; font-weight: 500;">
                      Formats acceptés : <strong>JPG, JPEG, PNG, WEBP, GIF</strong> &bull; Taille max brute : <strong>2 Mo</strong> &bull; Converti et optimisé automatiquement en <strong>WebP</strong>.
                    </div>
                  </div>
                  
                  <div id="preview-pack-wrapper" style="margin-top: 12px; <?= $existingPackImageUrl !== '' ? '' : 'display: none;' ?>">
                    <div style="position: relative; display: inline-block; padding: 6px; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px; min-width: 140px;">
                      <img id="preview-pack-image" src="<?= htmlspecialchars($existingPackImageUrl) ?>" alt="Aperçu visuel pack" style="max-height: 120px; max-width: 280px; border-radius: 8px; object-fit: cover; display: block;">
                      <div id="preview-pack-error" style="display: none; padding: 16px 14px; color: #B91C1C; background: #FEF2F2; border-radius: 8px; font-size: 12px; font-weight: 700;">
                        Impossible de charger l'image à partir de ce lien
                      </div>
                      <span id="preview-pack-badge" style="position: absolute; top: 12px; left: 12px; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 6px; background: #1E3A5F; color: #FFFFFF;">
                        <?= $existingPackImageUrl !== '' ? 'Visuel actuel' : 'Aperçu' ?>
                      </span>
                      <button type="button" id="btn-remove-pack-image" style="position: absolute; top: 10px; right: 10px; background: #EF4444; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.2); font-weight: bold;" title="Retirer l'image">
                        &times;
                      </button>
                    </div>
                    <div id="preview-pack-info" style="font-size: 11.5px; color: #059669; margin-top: 6px; font-weight: 700;">
                      <?= (!$isExternalPackImg && $rawPackImage !== '') ? htmlspecialchars($rawPackImage) : '' ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #E2E8F0;">
              <button type="button" id="btn-step-1-next" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 28px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); cursor: pointer;">
                Continuer <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
              </button>
            </div>
          </div>

          <!-- BLOC 2 : COMPOSANTS DU PACK -->
          <div id="step-2" class="form-step" style="display: none;">
            <div style="margin-bottom: 24px;">
              <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
                <i data-lucide="settings" style="width: 18px; height: 18px; color: #1E3A5F;"></i> Composants du Pack
              </h3>
              
              <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                <div class="form-group">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Session d'activité <span style="color: #EF4444;">*</span>
                  </label>
                  <select name="session_code" id="session_code" class="form-control select2" style="width: 100%; box-sizing: border-box;" required>
                    <option value="">-- Sélectionner une session --</option>
                    <?php foreach ($sessions as $s): ?>
                      <option value="<?= $s['code_session'] ?>" data-jours="<?= (int)($s['nombre_jour_session'] ?? 0) ?>" <?= ($item['session_code'] ?? '') === $s['code_session'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['libelle_session']) ?> (<?= (int)($s['nombre_jour_session'] ?? 0) ?> jours)
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Catégorie de Pack <span style="color: #EF4444;">*</span>
                  </label>
                  <select name="categorie_pack_code" id="categorie_pack_code" class="form-control select2" style="width: 100%; box-sizing: border-box;" required>
                    <option value="">-- Sélectionner une catégorie --</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= $cat['code_categorie_pack'] ?>" <?= ($item['categorie_pack_code'] ?? '') === $cat['code_categorie_pack'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['libelle_categorie_pack']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                    Zone <span style="color: #EF4444;">*</span>
                  </label>
                  <?php $defaultZonePack = !empty($item['zone_code']) ? $item['zone_code'] : Context::zone(); ?>
                  <select name="zone_code" id="zone_code" class="form-control select2" style="width: 100%; box-sizing: border-box;" required>
                    <option value="">-- Sélectionner une zone --</option>
                    <?php foreach ($zones as $z): ?>
                      <option value="<?= $z['code_zone'] ?>" <?= ($defaultZonePack === $z['code_zone']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($z['libelle_zone']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>

                <div class="form-group">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">Nombre de Jours</label>
                  <input type="number" name="nombre_jour_pack" id="nombre_jour_pack" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 800; color: #1E3A5F; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC;" value="<?= htmlspecialchars($item['nombre_jour_pack'] ?? '') ?>" readonly>
                </div>

                <div class="form-group">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">Montant Total Pack (FCFA)</label>
                  <input type="text" id="montant_pack_display" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 800; color: #059669; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC;" value="0" readonly>
                  <input type="hidden" name="montant_pack" id="montant_pack" value="0">
                </div>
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

          <!-- BLOC 3 : SÉLECTION DES ARTICLES -->
          <div id="step-3" class="form-step" style="display: none;">
            <div style="margin-bottom: 24px;">
              <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
                <i data-lucide="shopping-bag" style="width: 18px; height: 18px; color: #1E3A5F;"></i> Articles du Pack
              </h3>

              <div style="display: flex; gap: 12px; align-items: flex-end; margin-bottom: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px;">
                  <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">Sélectionner un ou plusieurs articles du catalogue</label>
                  <select id="article-select" class="form-control select2" multiple="multiple" style="width: 100%; box-sizing: border-box;" data-placeholder="-- Choisir un ou plusieurs articles --">
                    <?php foreach ($articles as $art): ?>
                      <option value="<?= $art['code_article'] ?>" data-libelle="<?= htmlspecialchars($art['libelle_article'], ENT_QUOTES) ?>">
                        <?= htmlspecialchars($art['libelle_article']) ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <button type="button" id="btn-add-article" class="btn" style="height: 44px; padding: 0 20px; border-radius: 10px; font-weight: 700; display: inline-flex; align-items: center; gap: 6px; background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; border: none; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25); cursor: pointer;">
                  <i data-lucide="plus" style="width: 18px; height: 18px;"></i> Ajouter au Pack
                </button>
              </div>

              <div style="width: 100%; overflow-x: auto;">
                <table id="table-articles-pack" class="table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                  <thead>
                    <tr style="background: #F8FAFC; text-align: left; color: #64748B; border-bottom: 2px solid #E2E8F0;">
                      <th style="padding: 12px 14px; text-transform: uppercase; font-size: 11px; font-weight: 800;">Libellé Article</th>
                      <th style="padding: 12px 14px; text-align: center; width: 140px; text-transform: uppercase; font-size: 11px; font-weight: 800;">Quantité</th>
                      <th style="padding: 12px 14px; text-align: center; width: 90px; text-transform: uppercase; font-size: 11px; font-weight: 800;">Action</th>
                    </tr>
                  </thead>
                  <tbody id="articles-pack-body">
                    <?php foreach ($packArticles as $pa): ?>
                      <tr data-article-code="<?= htmlspecialchars($pa['article_code']) ?>" style="border-bottom: 1px solid #F1F5F9;">
                        <td style="padding: 12px 14px; font-weight: 700; color: #0F172A;"><?= htmlspecialchars($pa['libelle_article'] ?? $pa['article_code']) ?></td>
                        <td style="padding: 12px 14px; text-align: center;">
                          <input type="number" name="articles[<?= $pa['article_code'] ?>][quantite_article]" value="<?= (int)($pa['quantite_article'] ?? 1) ?>" min="1" style="width: 90px; padding: 8px 12px; border-radius: 8px; border: 1px solid #CBD5E1; text-align: center; font-weight: 800; color: #1E3A5F;">
                          <input type="hidden" name="articles[<?= $pa['article_code'] ?>][article_code]" value="<?= htmlspecialchars($pa['article_code']) ?>">
                        </td>
                        <td style="padding: 12px 14px; text-align: center;">
                          <button type="button" class="btn btn-sm remove-article-row" style="border-radius: 8px; font-weight: 600; background: #DC2626; border: none; color: #FFF; padding: 6px 10px; cursor: pointer;">
                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>
                          </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
                <?php if (empty($packArticles)): ?>
                  <p id="empty-articles-msg" style="color: #94A3B8; text-align: center; padding: 30px 0; font-style: italic;">Aucun article sélectionné pour ce pack pour le moment.</p>
                <?php endif; ?>
              </div>
            </div>

            <div style="display: flex; justify-content: space-between; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #E2E8F0;">
              <button type="button" id="btn-step-3-prev" class="btn" style="background: #F1F5F9; color: #475569; font-weight: 700; border-radius: 10px; padding: 12px 24px; text-decoration: none; border: 1px solid #CBD5E1; display: inline-flex; align-items: center; gap: 8px;">
                <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i> Précédent
              </button>
              <button type="submit" id="btn-submit-pack" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 28px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); cursor: pointer;">
                <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> <?= $isEdit ? 'Enregistrer les modifications' : 'Créer le Pack' ?>
              </button>
            </div>
          </div>

        </form>
      </div>

    </div>
  </main>
</div>

<script>
$(document).ready(function() {
  if (window.lucide) lucide.createIcons();
  if ($.fn.select2) {
    $('.select2').select2({ width: '100%' });
  }

  var previewPackTimer = null;
  var $packImgInput = $('#image_pack');
  var $packFileInput = $('#image_pack_file');
  var $packImgModeInput = $('#image_mode');
  var $packRemoveInput = $('#remove_image_pack');
  var $packPreviewWrap = $('#preview-pack-wrapper');
  var $packPreviewImg = $('#preview-pack-image');
  var $packPreviewErr = $('#preview-pack-error');
  var $packPreviewBadge = $('#preview-pack-badge');
  var $packPreviewInfo = $('#preview-pack-info');
  var MAX_RAW_IMAGE_BYTES = 2 * 1024 * 1024; // 2 Mo
  var ALLOWED_IMAGE_EXTS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

  $('.btn-pack-img-mode').on('click', function() {
    var mode = $(this).data('mode');
    $packImgModeInput.val(mode);
    $('.btn-pack-img-mode').css({ 'background': 'transparent', 'color': '#64748B' });
    $(this).css({ 'background': '#1E3A5F', 'color': '#FFFFFF' });

    if (mode === 'file') {
      $('#pack-img-mode-url').hide();
      $('#pack-img-mode-file').show();
    } else {
      $('#pack-img-mode-file').hide();
      $('#pack-img-mode-url').show();
    }
  });

  $packPreviewImg.on('load', function() {
    $packPreviewErr.hide();
    $packPreviewImg.show();
    $packPreviewBadge.show();
  }).on('error', function() {
    if ($packImgModeInput.val() === 'url' && $.trim($packImgInput.val()) !== '') {
      $packPreviewImg.hide();
      $packPreviewBadge.hide();
      $packPreviewErr.show();
    }
  });

  function updatePackImagePreview(isInitial) {
    var url = $.trim($packImgInput.val());
    if (!url) {
      $packPreviewWrap.hide();
      $packPreviewImg.attr('src', '');
      $packPreviewErr.hide();
      $packPreviewInfo.text('');
      return;
    }
    if (!/^https?:\/\/.+/i.test(url) && url.charAt(0) !== '/') {
      $packPreviewWrap.show();
      $packPreviewImg.hide();
      $packPreviewBadge.hide();
      $packPreviewInfo.text('');
      $packPreviewErr.text('Le lien doit commencer par http:// ou https://').show();
      return;
    }
    $packRemoveInput.val('0');
    $packFileInput.val('');
    $packPreviewErr.text("Impossible de charger l'image à partir de ce lien").hide();
    if (!isInitial) {
      $packPreviewBadge.text('Aperçu').css({ 'background': '#1E3A5F', 'color': '#FFFFFF' });
    }
    $packPreviewInfo.text('');
    $packPreviewWrap.show();
    if ($packPreviewImg.attr('src') !== url) {
      $packPreviewImg.attr('src', url);
    }
  }

  $packImgInput.on('input change', function() {
    clearTimeout(previewPackTimer);
    previewPackTimer = setTimeout(function() {
      updatePackImagePreview(false);
    }, 250);
  });

  $packFileInput.on('change', function(e) {
    var file = e.target.files && e.target.files[0] ? e.target.files[0] : null;
    if (!file) {
      return;
    }

    var ext = (file.name.split('.').pop() || '').toLowerCase();
    if (ALLOWED_IMAGE_EXTS.indexOf(ext) === -1) {
      showMessage('danger', "Extension non autorisée (." + ext + "). Formats acceptés : JPG, JPEG, PNG, WEBP, GIF.");
      $(this).val('');
      return;
    }
    if (file.size <= 0 || file.size > MAX_RAW_IMAGE_BYTES) {
      showMessage('danger', "L'image brute dépasse 2 Mo (" + (file.size / (1024 * 1024)).toFixed(2) + " Mo). Veuillez choisir un fichier plus léger.");
      $(this).val('');
      return;
    }

    $packRemoveInput.val('0');
    var reader = new FileReader();
    reader.onload = function(evt) {
      $packPreviewErr.hide();
      $packPreviewImg.attr('src', evt.target.result).show();
      $packPreviewBadge.text('Prêt pour WebP').css({ 'background': '#059669', 'color': '#FFFFFF' }).show();
      $packPreviewInfo.text(file.name + ' (' + (file.size / 1024).toFixed(1) + ' Ko brute → optimisée en WebP)');
      $packPreviewWrap.show();
    };
    reader.readAsDataURL(file);
  });

  $('#btn-remove-pack-image').on('click', function() {
    $packRemoveInput.val('1');
    $packImgInput.val('');
    $packFileInput.val('');
    $packPreviewInfo.text('');
    $packPreviewErr.hide();
    $packPreviewImg.attr('src', '');
    $packPreviewWrap.hide();
  });

  function showMessage(type, message) {
    var toastType = (type === 'danger') ? 'error' : type;
    if (window.toastr && typeof window.toastr[toastType] === 'function') {
      window.toastr[toastType](message);
    } else if (typeof showToast === 'function') {
      showToast(message, toastType);
    }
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
    if (step === 3) {
      updateArticleCount();
    }
  }

  function updateArticleCount() {
    var count = $('#articles-pack-body tr').length;
    $('#article-count').text('(' + count + ')');
    if (count > 0) {
      $('#empty-articles-msg').hide();
    } else {
      $('#empty-articles-msg').show();
    }
  }

  var baseCotisPack = 0;

  function calculerMontantTotalEtape2() {
    baseCotisPack = parseFloat($('#prix_cotisation_pack').val() || '0');
    var jours = parseInt($('#nombre_jour_pack').val() || '0', 10);
    if (!jours && $('#session_code').val()) {
      jours = parseInt($('#session_code').find('option:selected').data('jours') || '0', 10);
      if (jours > 0) {
        $('#nombre_jour_pack').val(jours);
      }
    }
    var total = Math.round(jours * baseCotisPack);
    $('#montant_pack').val(total);
    $('#montant_pack_display').val(Number(total).toLocaleString('fr-FR') + ' FCFA');
  }

  $('#prix_cotisation_pack').on('input change', function() {
    calculerMontantTotalEtape2();
  });

  $('#session_code').on('change', function() {
    var jours = parseInt($(this).find('option:selected').data('jours') || '0', 10);
    $('#nombre_jour_pack').val(jours);
    calculerMontantTotalEtape2();
  });

  calculerMontantTotalEtape2();

  $('#btn-step-1-next').on('click', function() {
    var libelle = $('#libelle_pack').val().trim();
    var cotis = parseFloat($('#prix_cotisation_pack').val() || '0');
    if (!libelle) {
      showMessage('danger', 'Veuillez saisir la désignation du pack');
      $('#libelle_pack').focus();
      return;
    }
    if (cotis <= 0) {
      showMessage('danger', 'Veuillez saisir une cotisation journalière valide');
      $('#prix_cotisation_pack').focus();
      return;
    }
    baseCotisPack = cotis;
    calculerMontantTotalEtape2();
    showStep(2);
  });

  $('#btn-step-2-prev').on('click', function() {
    showStep(1);
  });

  $('#btn-step-2-next').on('click', function() {
    var session = $('#session_code').val();
    var categorie = $('#categorie_pack_code').val();
    var zone = $('#zone_code').val();
    if (!session) {
      showMessage('danger', 'Veuillez sélectionner une session');
      $('#session_code').focus();
      return;
    }
    if (!categorie) {
      showMessage('danger', 'Veuillez sélectionner une catégorie');
      $('#categorie_pack_code').focus();
      return;
    }
    if (!zone) {
      showMessage('danger', 'Veuillez sélectionner une zone');
      $('#zone_code').focus();
      return;
    }
    showStep(3);
  });

  $('#btn-step-3-prev').on('click', function() {
    showStep(2);
  });

  $('#btn-add-article').on('click', function(e) {
    if (e) e.preventDefault();
    hideMessage();
    var selectedCodes = $('#article-select').val();

    if (!selectedCodes || (Array.isArray(selectedCodes) && selectedCodes.length === 0)) {
      showMessage('danger', 'Veuillez sélectionner au moins un article à ajouter');
      return;
    }

    var codesArray = Array.isArray(selectedCodes) ? selectedCodes : [selectedCodes];
    var addedCount = 0;
    var alreadyExistsCount = 0;

    codesArray.forEach(function(codeArticle) {
      if (!codeArticle) return;
      if ($('#articles-pack-body tr[data-article-code="' + codeArticle + '"]').length > 0) {
        alreadyExistsCount++;
        return;
      }
      var $opt = $('#article-select').find('option[value="' + codeArticle + '"]');
      var libelleArticle = $opt.data('libelle') || $opt.text().trim() || codeArticle;

      var rowHtml = '<tr data-article-code="' + codeArticle + '" style="border-bottom: 1px solid #F1F5F9;">' +
        '<td style="padding: 12px 14px; font-weight: 700; color: #0F172A;">' + libelleArticle + '</td>' +
        '<td style="padding: 12px 14px; text-align: center;">' +
          '<input type="number" name="articles[' + codeArticle + '][quantite_article]" value="1" min="1" style="width: 90px; padding: 8px 12px; border-radius: 8px; border: 1px solid #CBD5E1; text-align: center; font-weight: 800; color: #1E3A5F;">' +
          '<input type="hidden" name="articles[' + codeArticle + '][article_code]" value="' + codeArticle + '">' +
        '</td>' +
        '<td style="padding: 12px 14px; text-align: center;">' +
          '<button type="button" class="btn btn-sm remove-article-row" style="border-radius: 8px; font-weight: 600; background: #DC2626; border: none; color: #FFF; padding: 6px 10px; cursor: pointer;">' +
            '<i data-lucide="trash-2" style="width: 14px; height: 14px;"></i>' +
          '</button>' +
        '</td>' +
      '</tr>';

      $('#articles-pack-body').append(rowHtml);
      addedCount++;
    });

    if ($.fn.select2 && $('#article-select').hasClass('select2-hidden-accessible')) {
      $('#article-select').val(null).trigger('change');
    } else {
      $('#article-select').val([]);
    }

    if (alreadyExistsCount > 0 && addedCount === 0) {
      showMessage('warning', 'Les articles sélectionnés sont déjà présents dans le pack');
    } else if (alreadyExistsCount > 0 && addedCount > 0) {
      showMessage('info', addedCount + ' article(s) ajouté(s). Certains articles étaient déjà présents dans la liste.');
    }

    if (window.lucide) lucide.createIcons();
    updateArticleCount();
  });

  $(document).on('click', '.remove-article-row', function(e) {
    if (e) e.preventDefault();
    $(this).closest('tr').remove();
    updateArticleCount();
  });

  $('#form-pack').on('submit', function(e) {
    e.preventDefault();
    var $btnSubmit = $('#btn-submit-pack');
    var origHtml = $btnSubmit.html();
    $btnSubmit.prop('disabled', true).css({ 'opacity': '0.65', 'pointer-events': 'none' })
              .html('<i data-lucide="loader" style="width:18px;height:18px;animation:spin 1s linear infinite;"></i> Enregistrement en cours...');
    if (window.lucide) lucide.createIcons();

    var formData = new FormData(this);
    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: 'json',
      success: function(res) {
        if (res.status === 1 || res.success) {
          showMessage('success', res.message || 'Opération réussie');
          setTimeout(function() { window.location.href = '<?= RACINE ?>pack/list'; }, 1500);
        } else {
          showMessage('danger', res.message || 'Erreur lors de l\'enregistrement');
          resetBtn();
        }
      },
      error: function() {
        showMessage('danger', 'Erreur réseau ou serveur indisponible');
        resetBtn();
      }
    });

    function resetBtn() {
      $btnSubmit.prop('disabled', false).css({ 'opacity': '1', 'pointer-events': 'auto' }).html(origHtml);
      if (window.lucide) lucide.createIcons();
    }
  });

  <?php if ($isEdit): ?>
  showStep(1);
  updateArticleCount();
  <?php endif; ?>
});
</script>
<?php require_once __DIR__ . '/../../public/inc/footer-link.php'; ?>

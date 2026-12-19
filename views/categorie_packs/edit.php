<?php require_once __DIR__ . '/../../public/inc/header.php'; ?>
<?php 
$isEdit = !empty($item['id_categorie_pack']);
$title = $isEdit ? 'Éditer la Catégorie de Pack' : 'Nouvelle Catégorie de Pack';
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
            <i data-lucide="tags" style="width: 24px; height: 24px; color: #FFFFFF;"></i>
          </div>
          <div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
              <?= $title ?>
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0; font-weight: 500;">
              Saisie et modification des informations de la catégorie de packs
            </p>
          </div>
        </div>

        <a href="<?= RACINE ?>categorie_pack/list" class="btn" style="background: #FFFFFF; border: 1px solid #E2E8F0; color: #334155; display: inline-flex; align-items: center; gap: 8px; font-weight: 700; border-radius: 10px; padding: 10px 18px; text-decoration: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: all 0.2s ease;">
          <i data-lucide="arrow-left" style="width: 16px; height: 16px; color: #64748B;"></i> Retour aux catégories
        </a>
      </div>

      <!-- CARTE FORMULAIRE PRINCIPALE -->
      <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 32px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.01); width: 100%; box-sizing: border-box;">
        <form id="form-cat-pack" action="<?= RACINE ?>categorie_pack/<?= $isEdit ? 'edit' : 'add' ?>" method="POST" style="width: 100%;">
          <input type="hidden" name="csrf_token" value="<?= Validator::generateCsrfToken() ?>">
          <?php if ($isEdit): ?>
            <input type="hidden" name="id_categorie_pack" value="<?= $item['id_categorie_pack'] ?>">
          <?php endif; ?>

          <div style="margin-bottom: 28px;">
            <h3 style="font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 18px 0; display: flex; align-items: center; gap: 8px; border-bottom: 2px solid #F1F5F9; padding-bottom: 10px;">
              <i data-lucide="info" style="width: 18px; height: 18px; color: #1E3A5F;"></i> Informations de la catégorie
            </h3>

            <div style="display: grid; grid-template-columns: repeat(1, 1fr); gap: 20px;">
              <div class="form-group" style="width: 100%; box-sizing: border-box;">
                <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                  Nom / Libellé de la Catégorie <span style="color: #EF4444;">*</span>
                </label>
                <input type="text" name="libelle_categorie_pack" class="form-control" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A;" value="<?= htmlspecialchars($item['libelle_categorie_pack'] ?? '') ?>" required placeholder="ex: Pack Alimentaire">
              </div>

              <?php $existingCatImageUrl = trim((string)($item['image_categorie_pack'] ?? '')); ?>
              <div class="form-group" style="width: 100%; box-sizing: border-box;">
                <label for="image-cat-pack-url" style="display: flex; align-items: center; gap: 6px; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                  <i data-lucide="link-2" style="width: 15px; height: 15px; color: #1E3A5F;"></i>
                  Lien de l'Image de la Catégorie <span style="color: #64748B; font-weight: 500; font-size: 12px;">(URL directe - Optionnel)</span>
                </label>
                <input
                  type="url"
                  name="image_categorie_pack"
                  id="image-cat-pack-url"
                  class="form-control"
                  maxlength="500"
                  style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 500; color: #0F172A; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC;"
                  value="<?= htmlspecialchars($existingCatImageUrl) ?>"
                  placeholder="https://exemple.com/images/categorie-pack.jpg"
                >

                <div id="preview-cat-pack-wrapper" style="margin-top: 12px; <?= $existingCatImageUrl !== '' ? '' : 'display: none;' ?>">
                  <div style="position: relative; display: inline-block; padding: 6px; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 10px; min-width: 140px;">
                    <img
                      id="preview-cat-pack-image"
                      src="<?= htmlspecialchars($existingCatImageUrl) ?>"
                      alt="Aperçu visuel catégorie"
                      style="max-height: 120px; max-width: 280px; border-radius: 8px; object-fit: cover; display: block;"
                    >
                    <div id="preview-cat-pack-error" style="display: none; padding: 16px 14px; color: #B91C1C; background: #FEF2F2; border-radius: 8px; font-size: 12px; font-weight: 700;">
                      Impossible de charger l'image à partir de ce lien
                    </div>
                    <span id="preview-cat-pack-badge" style="position: absolute; top: 12px; left: 12px; font-size: 10px; font-weight: 800; padding: 3px 8px; border-radius: 6px; background: #1E3A5F; color: #FFFFFF;">
                      <?= $existingCatImageUrl !== '' ? 'Visuel actuel' : 'Aperçu' ?>
                    </span>
                    <button
                      type="button"
                      id="btn-clear-cat-pack-image"
                      style="position: absolute; top: 10px; right: 10px; background: #EF4444; color: white; border: none; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 4px rgba(0,0,0,0.2); font-weight: bold;"
                      title="Retirer le lien de l'image"
                    >&times;</button>
                  </div>
                </div>
              </div>

              <div class="form-group" style="width: 100%; box-sizing: border-box;">
                <label style="display: block; font-weight: 700; font-size: 13px; color: #334155; margin-bottom: 8px;">
                  Description
                </label>
                <textarea name="description_categorie_pack" class="form-control" rows="4" style="width: 100%; box-sizing: border-box; padding: 12px 16px; font-size: 14px; font-weight: 600; border-radius: 10px; border: 1px solid #CBD5E1; outline: none; background: #F8FAFC; color: #0F172A; resize: vertical;" placeholder="Précisez la famille de produits ou les particularités de cette catégorie..."><?= htmlspecialchars($item['description_categorie_pack'] ?? '') ?></textarea>
              </div>
            </div>
          </div>

          <div style="display: flex; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #E2E8F0; width: 100%; flex-wrap: wrap;">
            <button type="submit" id="btn-submit-cat-pack" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 28px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); cursor: pointer;">
              <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> <?= $isEdit ? 'Enregistrer les modifications' : 'Créer la catégorie' ?>
            </button>
            <a href="<?= RACINE ?>categorie_pack/list" class="btn" style="background: #F1F5F9; color: #475569; font-weight: 700; border-radius: 10px; padding: 12px 24px; text-decoration: none; border: 1px solid #CBD5E1; display: inline-flex; align-items: center; gap: 6px;">
              Annuler
            </a>
          </div>
        </form>
      </div>

    </div>
  </main>
</div>
<script>
$(document).ready(function() {
  if (window.lucide) lucide.createIcons();

  $('.form-control').on('focus', function() {
    $(this).css({
      'background': '#FFFFFF',
      'border-color': '#1E3A5F',
      'box-shadow': '0 0 0 3px rgba(30, 58, 95, 0.12)'
    });
  }).on('blur', function() {
    $(this).css({
      'background': '#F8FAFC',
      'border-color': '#CBD5E1',
      'box-shadow': 'none'
    });
  });

  var previewTimer = null;
  var $imgInput = $('#image-cat-pack-url');
  var $previewWrap = $('#preview-cat-pack-wrapper');
  var $previewImg = $('#preview-cat-pack-image');
  var $previewErr = $('#preview-cat-pack-error');
  var $previewBadge = $('#preview-cat-pack-badge');

  $previewImg.on('load', function() {
    $previewErr.hide();
    $previewImg.show();
    $previewBadge.show();
  }).on('error', function() {
    if ($.trim($imgInput.val()) !== '') {
      $previewImg.hide();
      $previewBadge.hide();
      $previewErr.show();
    }
  });

  function updateCatImagePreview(isInitial) {
    var url = $.trim($imgInput.val());
    if (!url) {
      $previewWrap.hide();
      $previewImg.attr('src', '');
      $previewErr.hide();
      return;
    }
    if (!/^https?:\/\/.+/i.test(url) && url.charAt(0) !== '/') {
      $previewWrap.show();
      $previewImg.hide();
      $previewBadge.hide();
      $previewErr.text('Le lien doit commencer par http:// ou https://').show();
      return;
    }
    $previewErr.text("Impossible de charger l'image à partir de ce lien").hide();
    if (!isInitial) {
      $previewBadge.text('Aperçu');
    }
    $previewWrap.show();
    if ($previewImg.attr('src') !== url) {
      $previewImg.attr('src', url);
    }
  }

  $imgInput.on('input change', function() {
    clearTimeout(previewTimer);
    previewTimer = setTimeout(function() {
      updateCatImagePreview(false);
    }, 250);
  });

  $('#btn-clear-cat-pack-image').on('click', function() {
    $imgInput.val('').trigger('change');
  });

  $('#form-cat-pack').on('submit', function(e) {
    e.preventDefault();
    var $btnSubmit = $('#btn-submit-cat-pack');
    var origHtml = $btnSubmit.html();
    $btnSubmit.prop('disabled', true).css({ 'opacity': '0.65', 'pointer-events': 'none' })
              .html('<i data-lucide="loader" style="width:18px;height:18px;animation:spin 1s linear infinite;"></i> Enregistrement en cours...');
    if (window.lucide) lucide.createIcons();

    $.ajax({
      url: $(this).attr('action'),
      type: 'POST',
      data: $(this).serialize(),
      dataType: 'json',
      success: function(res) {
        if (res.status === 1 || res.success) {
          if (window.toastr) toastr.success(res.message || 'Opération réussie');
          setTimeout(function() { window.location.href = '<?= RACINE ?>categorie_pack/list'; }, 1000);
        } else {
          if (window.toastr) toastr.error(res.message || 'Erreur lors de l\'enregistrement');
          resetBtn();
        }
      },
      error: function() {
        if (window.toastr) toastr.error('Erreur réseau lors de l\'enregistrement');
        resetBtn();
      }
    });

    function resetBtn() {
      $btnSubmit.prop('disabled', false).css({ 'opacity': '1', 'pointer-events': 'auto' }).html(origHtml);
      if (window.lucide) lucide.createIcons();
    }
  });
});
</script>
<?php require_once __DIR__ . '/../../public/inc/footer-link.php'; ?>

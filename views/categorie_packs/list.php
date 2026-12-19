<?php require_once __DIR__ . '/../../public/inc/header.php'; ?>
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
              Catégories de Packs
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0; font-weight: 500;">
              Gestion et catégorisation des familles de packs 
            </p>
          </div>
        </div>

        <?php if (Context::can('GESTIONNAIRE_MANAGE_CATEGORIE_PACKS')): ?>
        <a href="<?= RACINE ?>categorie_pack/formulaire" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 22px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); text-decoration: none; cursor: pointer;">
          <i data-lucide="plus-circle" style="width: 18px; height: 18px;"></i> Nouvelle Catégorie
        </a>
        <?php endif; ?>
      </div>

      <!-- CARTE TABLEAU PRINCIPALE (NAVY PREMIUM) -->
      <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 28px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.01); width: 100%; box-sizing: border-box; overflow: hidden;">
        <div style="width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
          <table id="table-categorie-packs" class="table display nowrap" style="width:100%; max-width:100%; border-collapse: collapse; font-size: 13px;">
            <thead>
              <tr style="background: #F8FAFC; text-align: left; color: #64748B; border-bottom: 2px solid #E2E8F0;">
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">ID</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; text-align: center;">Visuel</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Nom de la Catégorie</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Description</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; text-align: center;">Statut</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>

    </div>
  </main>
</div>

<!-- MODALE D'AFFICHAGE DU VISUEL DE LA CATÉGORIE -->
<div class="modal-overlay" id="modalPreviewCatImage" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.72); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(5px); padding: 16px; box-sizing: border-box;">
  <div class="modal" style="max-width: 680px; width: 100%; max-height: calc(100vh - 32px); display: flex; flex-direction: column; background: #FFFFFF; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35); overflow: hidden; border: 1px solid #E2E8F0; margin: auto;">
    <div class="modal-header" style="flex-shrink: 0; background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; padding: 18px 22px; display: flex; justify-content: space-between; align-items: center; gap: 12px;">
      <h3 class="modal-title" style="font-weight: 800; font-size: 15px; margin: 0; color: #FFFFFF; display: flex; align-items: center; gap: 10px; min-width: 0;">
        <i data-lucide="image" style="width: 19px; height: 19px; color: #10B981; flex-shrink: 0;"></i>
        <span id="modalCatImageTitle" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Visuel de la Catégorie</span>
      </h3>
      <button type="button" class="close-cat-image-modal" style="background: rgba(255,255,255,0.14); border: none; color: #FFFFFF; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; flex-shrink: 0;" title="Fermer">
        <i data-lucide="x" style="width: 18px; height: 18px;"></i>
      </button>
    </div>

    <div class="modal-body" style="padding: 20px; background: #F8FAFC; display: flex; align-items: center; justify-content: center; min-height: 220px; overflow: auto;">
      <img id="modalCatImageFull" src="" alt="Visuel Catégorie" style="max-width: 100%; max-height: 68vh; border-radius: 12px; object-fit: contain; box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12); display: block;">
      <div id="modalCatImageError" style="display: none; text-align: center; padding: 28px 16px; color: #B91C1C;">
        <p style="margin: 0; font-weight: 700; font-size: 14px;">Impossible d'afficher l'image depuis ce lien.</p>
      </div>
    </div>

    <div class="modal-footer" style="padding: 14px 22px; background: #FFFFFF; border-top: 1px solid #E2E8F0; display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;">
      <a id="modalCatImageExternal" href="#" target="_blank" rel="noopener noreferrer" style="font-size: 13px; font-weight: 700; color: #1E3A5F; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
        <i data-lucide="external-link" style="width: 15px; height: 15px;"></i> Ouvrir le lien original
      </a>
      <button type="button" class="btn close-cat-image-modal" style="background: #F1F5F9; color: #334155; font-weight: 700; border-radius: 8px; padding: 8px 18px; border: 1px solid #CBD5E1; cursor: pointer; font-size: 13px;">
        Fermer
      </button>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  var table = $('#table-categorie-packs').DataTable({
    ajax: '<?= RACINE ?>categorie_pack/apiList',
    processing: true,
    autoWidth: false,
    columns: [
      { data: 'id_categorie_pack', defaultContent: '-', width: '50px' },
      { data: 'image_categorie_pack', width: '64px', orderable: false, className: 'text-center', render: function(d, type, row) {
        var placeholder = '<div style="width:40px; height:40px; margin:0 auto; border-radius:8px; background:#F8FAFC; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center; color:#94A3B8;" title="Aucune image"><i data-lucide="image" style="width:16px; height:16px;"></i></div>';
        if (!d) return placeholder;
        var safeUrl = $('<div>').text(d).html();
        var safeTitle = $('<div>').text(row.libelle_categorie_pack || 'Catégorie de Pack').html();
        return '<button type="button" class="btn-preview-cat-image" data-url="' + safeUrl + '" data-title="' + safeTitle + '" title="Cliquer pour agrandir l\'image" style="width:42px; height:42px; padding:0; margin:0 auto; border-radius:8px; overflow:hidden; border:1.5px solid #CBD5E1; background:#F8FAFC; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s ease; box-shadow:0 1px 3px rgba(15,23,42,0.08);">' +
               '<img src="' + safeUrl + '" alt="' + safeTitle + '" style="width:100%; height:100%; object-fit:cover; display:block;" onerror="this.style.display=\'none\'; this.parentNode.style.cursor=\'default\'; this.parentNode.classList.remove(\'btn-preview-cat-image\'); this.parentNode.style.color=\'#94A3B8\'; this.parentNode.innerHTML=\'<span style=&quot;font-size:10px;font-weight:700;&quot;>N/A</span>\';">' +
               '</button>';
      }},
      { data: 'libelle_categorie_pack', render: function(d) {
        return '<span style="font-weight:800; color:#0F172A; font-size:14px;">' + (d || '-') + '</span>';
      }},
      { data: 'description_categorie_pack', render: function(d) {
        if (!d) return '<span style="color:#94A3B8; font-style:italic;">Aucune description</span>';
        return '<span style="color:#475569; font-weight:500;">' + d + '</span>';
      }},
      { data: 'statut_categorie_pack', width: '90px', className: 'text-center', render: function(d, type, row) {
        var isActif = (d === 'actif');
        var checkedAttr = isActif ? 'checked' : '';
        var canManage = (window.AppConfig && typeof window.AppConfig.can === 'function') ? window.AppConfig.can('GESTIONNAIRE_MANAGE_CATEGORIE_PACKS') : false;
        var disabledAttr = canManage ? '' : 'disabled';
        var cursorStyle = canManage ? 'cursor:pointer;' : 'cursor:not-allowed; opacity:0.6;';
        return '<div style="display:flex; justify-content:center; align-items:center;">' +
               '<label style="position:relative; display:inline-block; width:42px; height:22px; margin:0; ' + cursorStyle + '" title="' + (isActif ? 'Actif' : 'Inactif') + '">' +
               '<input type="checkbox" class="toggle-statut-cat-pack" data-id="' + row.id_categorie_pack + '" ' + checkedAttr + ' ' + disabledAttr + ' style="opacity:0; width:0; height:0;">' +
               '<span style="position:absolute; ' + cursorStyle + ' top:0; left:0; right:0; bottom:0; background-color:' + (isActif ? '#059669' : '#CBD5E1') + '; transition:.3s; border-radius:20px; box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);">' +
               '<span style="position:absolute; content:\'\'; height:16px; width:16px; left:' + (isActif ? '23px' : '3px') + '; bottom:3px; background-color:white; transition:.3s; border-radius:50%; box-shadow: 0 1px 3px rgba(0,0,0,0.2);"></span>' +
               '</span>' +
               '</label>' +
               '</div>';
      }},
      { data: null, width: '170px', orderable: false, render: function(d) {
        var editId = d.editId || d.id_categorie_pack;
        var canManage = (window.AppConfig && typeof window.AppConfig.can === 'function') ? window.AppConfig.can('GESTIONNAIRE_MANAGE_CATEGORIE_PACKS') : false;
        var html = '<div style="display:flex; justify-content:flex-end; gap:6px;">';
        if (canManage) {
          html += '<a href="' + window.RACINE + 'categorie_pack/edition/' + editId + '" class="btn" style="background:#F1F5F9; color:#1E3A5F; font-weight:700; border-radius:8px; padding:6px 12px; text-decoration:none; border:1px solid #CBD5E1; display:inline-flex; align-items:center; gap:4px; font-size:12px;" title="Modifier"><i data-lucide="edit" style="width:14px;height:14px;"></i> Éditer</a>';
        }
        html += '<a href="' + window.RACINE + 'categorie_pack/details/' + editId + '" class="btn" style="background:#1E3A5F; color:#FFFFFF; font-weight:700; border-radius:8px; padding:6px 12px; text-decoration:none; display:inline-flex; align-items:center; gap:4px; font-size:12px;" title="Voir détails"><i data-lucide="eye" style="width:14px;height:14px;"></i> Détails</a>' +
                '</div>';
        return html;
      }, className: 'text-end' }
    ],
    language: { url: '<?= RACINE ?>json/datatables-i18n-fr-FR.json' },
    drawCallback: function() { if (window.lucide) lucide.createIcons(); }
  });

  var $modalImg = $('#modalPreviewCatImage');
  var $fullImg = $('#modalCatImageFull');
  var $errImg = $('#modalCatImageError');

  $fullImg.on('load', function() {
    $errImg.hide();
    $fullImg.show();
  }).on('error', function() {
    if ($fullImg.attr('src')) {
      $fullImg.hide();
      $errImg.show();
    }
  });

  function closeCatImageModal() {
    $modalImg.fadeOut(150, function() {
      $fullImg.attr('src', '');
    });
  }

  $(document).on('click', '.btn-preview-cat-image', function() {
    var url = $(this).attr('data-url');
    var title = $(this).attr('data-title') || 'Visuel de la Catégorie';
    if (!url) return;

    $('#modalCatImageTitle').text(title);
    $('#modalCatImageExternal').attr('href', url);
    $errImg.hide();
    $fullImg.show().attr('src', url);
    $modalImg.css('display', 'flex').hide().fadeIn(150);
    if (window.lucide) lucide.createIcons();
  });

  $(document).on('click', '.close-cat-image-modal', closeCatImageModal);
  $modalImg.on('click', function(e) {
    if (e.target === this) closeCatImageModal();
  });
  $(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $modalImg.is(':visible')) {
      closeCatImageModal();
    }
  });

  $(document).on('change', '.toggle-statut-cat-pack', function() {
    var id = $(this).data('id');
    var isChecked = $(this).is(':checked');
    var $input = $(this);

    $.ajax({
      url: '<?= RACINE ?>categorie_pack/changer',
      type: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      data: {
        id: id,
        csrf_token: '<?= Validator::generateCsrfToken() ?>'
      },
      dataType: 'json',
      success: function(res) {
        if (res.status === 1 || res.success) {
          if (window.toastr) toastr.success(res.message || 'Statut mis à jour avec succès');
          table.ajax.reload(null, false);
        } else {
          if (window.toastr) toastr.error(res.message || 'Erreur lors du changement de statut');
          $input.prop('checked', !isChecked);
        }
      },
      error: function() {
        if (window.toastr) toastr.error('Erreur réseau');
        $input.prop('checked', !isChecked);
      }
    });
  });
});
</script>
<?php require_once __DIR__ . '/../../public/inc/footer-link.php'; ?>

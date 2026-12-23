<?php require_once __DIR__ . '/../../public/inc/header.php'; ?>
<?php
$activeTab = $activeTab ?? 'attente';
$countPending = (int)($countPending ?? 0);
$countWithdrawn = (int)($countWithdrawn ?? 0);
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
            <i data-lucide="truck" style="width: 24px; height: 24px; color: #FFFFFF;"></i>
          </div>
          <div>
            <h1 style="font-size: 22px; font-weight: 800; color: #0F172A; margin: 0; line-height: 1.2;">
              Distributions & Remises de Packs
            </h1>
            <p style="color: #64748B; font-size: 13px; margin: 4px 0 0 0; font-weight: 500;">
              Suivi logistique et remises effectives des packs aux clients ayant soldé leurs souscriptions
            </p>
          </div>
        </div>

        <?php if (Context::can('GESTIONNAIRE_MANAGE_DISTRIBUTIONS')): ?>
        <a href="<?= RACINE ?>distribution/formulaire" class="btn" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: white; font-weight: 800; border-radius: 10px; padding: 12px 22px; font-size: 14px; border: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.2); text-decoration: none; cursor: pointer;">
          <i data-lucide="plus-circle" style="width: 18px; height: 18px;"></i> Valider une Distribution
        </a>
        <?php endif; ?>
      </div>

      <!-- SWITCHER ENTRE LES DEUX LISTES -->
      <div style="display: inline-flex; flex-wrap: wrap; gap: 8px; background: #FFFFFF; padding: 6px; border-radius: 14px; border: 1px solid #E2E8F0; box-shadow: 0 4px 10px rgba(15, 23, 42, 0.04); margin-bottom: 20px;">
        <button type="button" class="btn-dist-tab" data-tab="attente" style="padding: 10px 18px; border-radius: 10px; border: none; font-size: 13.5px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; <?= $activeTab === 'attente' ? 'background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; box-shadow: 0 4px 10px rgba(30, 58, 95, 0.22);' : 'background: transparent; color: #475569;' ?>">
          <i data-lucide="clock" style="width: 16px; height: 16px;"></i>
          <span>En attente de retrait</span>
          <span id="badge-count-attente" style="padding: 2px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 800; <?= $activeTab === 'attente' ? 'background: rgba(255,255,255,0.2); color: #FFFFFF;' : 'background: #FEF3C7; color: #B45309;' ?>">
            <?= $countPending ?>
          </span>
        </button>

        <button type="button" class="btn-dist-tab" data-tab="retire" style="padding: 10px 18px; border-radius: 10px; border: none; font-size: 13.5px; font-weight: 800; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: all 0.2s ease; <?= $activeTab === 'retire' ? 'background: linear-gradient(135deg, #059669 0%, #047857 100%); color: #FFFFFF; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.22);' : 'background: transparent; color: #475569;' ?>">
          <i data-lucide="check-circle" style="width: 16px; height: 16px;"></i>
          <span>Déjà retirées</span>
          <span id="badge-count-retire" style="padding: 2px 9px; border-radius: 20px; font-size: 11.5px; font-weight: 800; <?= $activeTab === 'retire' ? 'background: rgba(255,255,255,0.22); color: #FFFFFF;' : 'background: #ECFDF5; color: #059669;' ?>">
            <?= $countWithdrawn ?>
          </span>
        </button>
      </div>

      <!-- CARTE TABLEAU PRINCIPALE (NAVY PREMIUM) -->
      <div class="card-premium" style="background: #FFFFFF; border-radius: 16px; padding: 28px; border: 1px solid #E2E8F0; box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.05), 0 8px 10px -6px rgba(15, 23, 42, 0.01); width: 100%; box-sizing: border-box; overflow: hidden;">

        <!-- LISTE 1 : SOUSCRIPTIONS SOLDÉES EN ATTENTE DE RETRAIT -->
        <div id="pane-dist-attente" style="<?= $activeTab === 'attente' ? '' : 'display: none;' ?> width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
          <table id="table-distributions-attente" class="table display nowrap" style="width:100%; max-width:100%; border-collapse: collapse; font-size: 13px;">
            <thead>
              <tr style="background: #F8FAFC; text-align: left; color: #64748B; border-bottom: 2px solid #E2E8F0;">
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Code Souscription</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Client</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Session</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Pack(s)</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Zone</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; text-align: right;">Montant Soldé</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; text-align: center;">Statut</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; text-align: right;">Actions</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <!-- LISTE 2 : SOUSCRIPTIONS DÉJÀ RETIRÉES / DISTRIBUÉES -->
        <div id="pane-dist-retire" style="<?= $activeTab === 'retire' ? '' : 'display: none;' ?> width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch;">
          <table id="table-distributions" class="table display nowrap" style="width:100%; max-width:100%; border-collapse: collapse; font-size: 13px;">
            <thead>
              <tr style="background: #F8FAFC; text-align: left; color: #64748B; border-bottom: 2px solid #E2E8F0;">
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Code Dist.</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Client</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Pack</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Zone</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Agent / Livreur</th>
                <th style="padding: 14px 16px; font-weight: 800; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px;">Date</th>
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

<!-- MODALE DE CONFIRMATION DE VERROUILLAGE DÉFINITIF -->
<div class="modal-overlay" id="modalLockDistribution" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.72); z-index: 99999; align-items: center; justify-content: center; backdrop-filter: blur(5px); padding: 16px; box-sizing: border-box;">
  <div class="modal" style="max-width: 480px; width: 100%; background: #FFFFFF; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35); overflow: hidden; border: 1px solid #E2E8F0; margin: auto;">
    <div class="modal-header" style="background: linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%); color: #FFFFFF; padding: 18px 22px; display: flex; justify-content: space-between; align-items: center;">
      <h3 class="modal-title" style="font-weight: 800; font-size: 15px; margin: 0; color: #FFFFFF; display: flex; align-items: center; gap: 10px;">
        <i data-lucide="lock" style="width: 18px; height: 18px; color: #FBBF24;"></i> Verrouiller la distribution
      </h3>
      <button type="button" class="close-lock-dist-modal" style="background: rgba(255,255,255,0.14); border: none; color: #FFFFFF; cursor: pointer; display: flex; align-items: center; justify-content: center; width: 30px; height: 30px; border-radius: 8px;" title="Fermer">
        <i data-lucide="x" style="width: 16px; height: 16px;"></i>
      </button>
    </div>

    <div class="modal-body" style="padding: 22px;">
      <p style="margin: 0 0 12px 0; font-size: 14px; color: #0F172A; font-weight: 700;">
        Confirmez-vous le verrouillage définitif de la distribution <code id="lock-dist-code" style="background:#F1F5F9; color:#1E3A5F; padding:2px 8px; border-radius:6px; border:1px solid #CBD5E1;">-</code> ?
      </p>
      <div style="background: #FEF3C7; border: 1px solid #FDE68A; color: #92400E; padding: 12px 14px; border-radius: 10px; font-size: 13px; line-height: 1.5; font-weight: 600;">
        Une fois verrouillée, cette distribution ne pourra plus être modifiée ni annulée (action irréversible).
      </div>
      <input type="hidden" id="lock-dist-id" value="">
    </div>

    <div class="modal-footer" style="padding: 14px 22px; background: #F8FAFC; border-top: 1px solid #E2E8F0; display: flex; justify-content: flex-end; gap: 10px;">
      <button type="button" class="btn close-lock-dist-modal" style="background: #FFFFFF; color: #475569; font-weight: 700; border-radius: 8px; padding: 9px 16px; border: 1px solid #CBD5E1; cursor: pointer; font-size: 13px;">
        Annuler
      </button>
      <button type="button" id="btn-confirm-lock-dist" class="btn" style="background: linear-gradient(135deg, #D97706 0%, #B45309 100%); color: #FFFFFF; font-weight: 800; border-radius: 8px; padding: 9px 18px; border: none; cursor: pointer; font-size: 13px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(180, 83, 9, 0.25);">
        <i data-lucide="lock" style="width: 15px; height: 15px;"></i> Confirmer le verrouillage
      </button>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  var canManage = (window.AppConfig && typeof window.AppConfig.can === 'function') ? window.AppConfig.can('GESTIONNAIRE_MANAGE_DISTRIBUTIONS') : false;

  var tableAttente = $('#table-distributions-attente').DataTable({
    ajax: '<?= RACINE ?>distribution/apiList?tab=attente',
    processing: true,
    autoWidth: false,
    columns: [
      { data: 'code_souscription', width: '135px', render: function(d) {
        if (!d) return '-';
        return '<code style="font-weight:700; color:#1E3A5F; background:#F1F5F9; padding:4px 8px; border-radius:6px; font-size:12px; border:1px solid #CBD5E1;">' + d + '</code>';
      }},
      { data: 'nom_client_complet', render: function(d, type, row) {
        var tel = row.telephone_client ? '<div style="font-size:11.5px; color:#64748B; font-weight:600;">' + row.telephone_client + '</div>' : '';
        return '<span style="font-weight:800; color:#0F172A; font-size:14px;">' + (d || '-') + '</span>' + tel;
      }},
      { data: 'libelle_session', render: function(d) {
        return '<span style="font-weight:600; color:#334155;">' + (d || '-') + '</span>';
      }},
      { data: 'libelle_pack', render: function(d) {
        return '<span style="font-weight:600; color:#334155;">' + (d || '-') + '</span>';
      }},
      { data: 'libelle_zone', render: function(d) {
        return '<span style="font-weight:600; color:#475569;">' + (d || '-') + '</span>';
      }},
      { data: 'montant_solde', className: 'text-end', render: function(d) {
        return '<strong style="color:#059669; font-weight:800;">' + Number(d || 0).toLocaleString('fr-FR') + ' FCFA</strong>';
      }},
      { data: 'statut_distribution', className: 'text-center', width: '140px', render: function() {
        return '<span style="display:inline-flex; align-items:center; gap:4px; padding:4px 12px; border-radius:20px; font-weight:800; font-size:12px; background:#FEF3C7; color:#B45309; border:1px solid #FDE68A;">' +
               '<i data-lucide="clock" style="width:13px; height:13px;"></i> En attente</span>';
      }},
      { data: null, width: '100px', orderable: false, className: 'text-end', render: function(d) {
        var html = '<div style="display:flex; justify-content:flex-end; align-items:center; gap:6px;">';
        if (canManage && d.code_souscription) {
          html += '<a href="' + window.RACINE + 'distribution/formulaire?souscription=' + encodeURIComponent(d.code_souscription) + '" class="btn" style="background:linear-gradient(135deg, #059669 0%, #047857 100%); color:#FFFFFF; border-radius:8px; width:34px; height:34px; padding:0; text-decoration:none; display:inline-flex; align-items:center; justify-content:center;" title="Distribuer les packs" aria-label="Distribuer les packs"><i data-lucide="package-check" style="width:16px;height:16px;"></i></a>';
        }
        if (d.editSouscriptionId) {
          html += '<a href="' + window.RACINE + 'souscription/details/' + d.editSouscriptionId + '" class="btn" style="background:#F1F5F9; color:#1E3A5F; border-radius:8px; width:34px; height:34px; padding:0; text-decoration:none; border:1px solid #CBD5E1; display:inline-flex; align-items:center; justify-content:center;" title="Voir le contrat" aria-label="Voir le contrat"><i data-lucide="eye" style="width:16px;height:16px;"></i></a>';
        }
        html += '</div>';
        return html;
      }}
    ],
    language: { url: '<?= RACINE ?>json/datatables-i18n-fr-FR.json' },
    drawCallback: function() { if (window.lucide) lucide.createIcons(); }
  });

  tableAttente.on('xhr', function(e, settings, json) {
    if (json && Array.isArray(json.data)) {
      $('#badge-count-attente').text(json.data.length);
    }
  });

  var tableRetire = $('#table-distributions').DataTable({
    ajax: '<?= RACINE ?>distribution/apiList?tab=retire',
    processing: true,
    autoWidth: false,
    columns: [
      { data: 'code_distribution', width: '130px', render: function(d) {
        if (!d) return '-';
        return '<code style="font-weight:700; color:#1E3A5F; background:#F1F5F9; padding:4px 8px; border-radius:6px; font-size:12px; border: 1px solid #CBD5E1;">' + d + '</code>';
      }},
      { data: 'nom_client_complet', render: function(d) {
        return '<span style="font-weight:800; color:#0F172A; font-size:14px;">' + (d || '-') + '</span>';
      }},
      { data: 'libelle_pack', render: function(d) {
        return '<span style="font-weight:600; color:#334155;">' + (d || '-') + '</span>';
      }},
      { data: 'libelle_zone', render: function(d) {
        return '<span style="font-weight:600; color:#475569;">' + (d || '-') + '</span>';
      }},
      { data: 'nom_livreur_complet', render: function(d) {
        return '<span style="font-weight:500; color:#64748B;">' + (d || '-') + '</span>';
      }},
      { data: 'date_distribution_effectuee', render: function(d) {
        if (!d) return '-';
        return '<span style="font-size:12px; color:#475569; font-weight:600;">' + d + '</span>';
      }},
      { data: 'statut_distribution', className: 'text-center', width: '140px', render: function(d, type, row) {
        var style = 'background:#FEF3C7; color:#B45309; border:1px solid #FDE68A;';
        var icon = 'clock';
        var libelle = 'En attente';
        if (d === 'valide') { 
          style = 'background:#ECFDF5; color:#059669; border:1px solid #A7F3D0;'; 
          icon = 'check-circle';
          libelle = 'Retirée'; 
        } else if (d === 'ennule') { 
          style = 'background:#FEE2E2; color:#B91C1C; border:1px solid #FECACA;'; 
          icon = 'x-circle';
          libelle = 'Annulée'; 
        }
        var html = '<div style="display:flex; flex-direction:column; align-items:center; gap:4px;">' +
                   '<span style="display:inline-flex; align-items:center; gap:4px; padding:4px 12px; border-radius:20px; font-weight:800; font-size:12px; ' + style + '">' +
                   '<i data-lucide="' + icon + '" style="width:13px; height:13px;"></i> ' + libelle + '</span>';
        if (parseInt(row.verrouille_distribution || 0, 10) === 1) {
          var lockTitle = row.locked_at_fmt ? ('Verrouillée le ' + row.locked_at_fmt) : 'Verrouillée';
          html += '<span title="' + lockTitle + '" style="display:inline-flex; align-items:center; gap:3px; padding:2px 8px; border-radius:12px; font-weight:800; font-size:10.5px; background:#0F172A; color:#F8FAFC;"><i data-lucide="lock" style="width:10px; height:10px; color:#FBBF24;"></i> Verrouillée</span>';
        }
        html += '</div>';
        return html;
      }},
      { data: null, width: '130px', orderable: false, render: function(d) {
        var editId = d.editId || d.id_distribution;
        var isLocked = parseInt(d.verrouille_distribution || 0, 10) === 1;
        var html = '<div style="display:flex; justify-content:flex-end; align-items:center; gap:6px;">';
        if (isLocked) {
          html += '<span style="background:#F1F5F9; color:#64748B; border-radius:8px; width:34px; height:34px; padding:0; border:1px solid #E2E8F0; display:inline-flex; align-items:center; justify-content:center; cursor:not-allowed;" title="Distribution verrouillée (modification bloquée)" aria-label="Distribution verrouillée"><i data-lucide="lock" style="width:15px;height:15px;"></i></span>';
        } else if (canManage) {
          html += '<a href="' + window.RACINE + 'distribution/edition/' + editId + '" class="btn" style="background:#F1F5F9; color:#1E3A5F; border-radius:8px; width:34px; height:34px; padding:0; text-decoration:none; border:1px solid #CBD5E1; display:inline-flex; align-items:center; justify-content:center;" title="Modifier" aria-label="Modifier"><i data-lucide="edit" style="width:15px;height:15px;"></i></a>';
          html += '<button type="button" class="btn btn-lock-distribution" data-id="' + d.id_distribution + '" data-code="' + $('<div>').text(d.code_distribution || '').html() + '" style="background:#FEF3C7; color:#92400E; border-radius:8px; width:34px; height:34px; padding:0; border:1px solid #FDE68A; display:inline-flex; align-items:center; justify-content:center; cursor:pointer;" title="Verrouiller définitivement" aria-label="Verrouiller définitivement"><i data-lucide="lock" style="width:15px;height:15px;"></i></button>';
        }
        html += '<a href="' + window.RACINE + 'distribution/details/' + editId + '" class="btn" style="background:#1E3A5F; color:#FFFFFF; border-radius:8px; width:34px; height:34px; padding:0; text-decoration:none; display:inline-flex; align-items:center; justify-content:center;" title="Voir le PV" aria-label="Voir le PV"><i data-lucide="eye" style="width:15px;height:15px;"></i></a>' +
                '</div>';
        return html;
      }, className: 'text-end' }
    ],
    language: { url: '<?= RACINE ?>json/datatables-i18n-fr-FR.json' },
    drawCallback: function() { if (window.lucide) lucide.createIcons(); }
  });

  tableRetire.on('xhr', function(e, settings, json) {
    if (json && Array.isArray(json.data)) {
      $('#badge-count-retire').text(json.data.length);
    }
  });

  function switchDistTab(tab) {
    $('.btn-dist-tab').each(function() {
      var t = $(this).data('tab');
      var isActive = (t === tab);
      var $badge = $(this).find('span[id^="badge-count-"]');
      if (isActive) {
        if (t === 'attente') {
          $(this).css({ 'background': 'linear-gradient(135deg, #1E3A5F 0%, #0F172A 100%)', 'color': '#FFFFFF', 'box-shadow': '0 4px 10px rgba(30, 58, 95, 0.22)' });
          $badge.css({ 'background': 'rgba(255,255,255,0.2)', 'color': '#FFFFFF' });
        } else {
          $(this).css({ 'background': 'linear-gradient(135deg, #059669 0%, #047857 100%)', 'color': '#FFFFFF', 'box-shadow': '0 4px 10px rgba(5, 150, 105, 0.22)' });
          $badge.css({ 'background': 'rgba(255,255,255,0.22)', 'color': '#FFFFFF' });
        }
      } else {
        $(this).css({ 'background': 'transparent', 'color': '#475569', 'box-shadow': 'none' });
        if (t === 'attente') {
          $badge.css({ 'background': '#FEF3C7', 'color': '#B45309' });
        } else {
          $badge.css({ 'background': '#ECFDF5', 'color': '#059669' });
        }
      }
    });

    if (tab === 'attente') {
      $('#pane-dist-retire').hide();
      $('#pane-dist-attente').show();
      tableAttente.columns.adjust().draw(false);
    } else {
      $('#pane-dist-attente').hide();
      $('#pane-dist-retire').show();
      tableRetire.columns.adjust().draw(false);
    }

    if (window.history && window.history.replaceState) {
      var url = new URL(window.location.href);
      url.searchParams.set('tab', tab);
      window.history.replaceState({}, '', url.toString());
    }
    if (window.lucide) lucide.createIcons();
  }

  $('.btn-dist-tab').on('click', function() {
    switchDistTab($(this).data('tab'));
  });

  var $modalLock = $('#modalLockDistribution');

  function closeLockDistModal() {
    $modalLock.fadeOut(150);
  }

  $(document).on('click', '.btn-lock-distribution', function() {
    var id = $(this).data('id');
    var code = $(this).data('code') || ('#' + id);
    $('#lock-dist-id').val(id);
    $('#lock-dist-code').text(code);
    $modalLock.css('display', 'flex').hide().fadeIn(150);
    if (window.lucide) lucide.createIcons();
  });

  $(document).on('click', '.close-lock-dist-modal', closeLockDistModal);
  $modalLock.on('click', function(e) {
    if (e.target === this) closeLockDistModal();
  });
  $(document).on('keydown', function(e) {
    if (e.key === 'Escape' && $modalLock.is(':visible')) {
      closeLockDistModal();
    }
  });

  $('#btn-confirm-lock-dist').on('click', function() {
    var id = $('#lock-dist-id').val();
    if (!id) return;
    var $btn = $(this);
    var origHtml = $btn.html();
    $btn.prop('disabled', true).html('<i data-lucide="loader" style="width:15px;height:15px;animation:spin 1s linear infinite;"></i> Verrouillage...');
    if (window.lucide) lucide.createIcons();

    $.ajax({
      url: '<?= RACINE ?>distribution/verrouiller',
      type: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      data: {
        id: id,
        csrf_token: '<?= Validator::generateCsrfToken() ?>'
      },
      dataType: 'json',
      success: function(res) {
        $btn.prop('disabled', false).html(origHtml);
        if (window.lucide) lucide.createIcons();
        if (res.status === 1 || res.success) {
          closeLockDistModal();
          if (window.toastr) toastr.success(res.message || 'Distribution verrouillée');
          tableRetire.ajax.reload(null, false);
        } else {
          if (window.toastr) toastr.error(res.message || 'Erreur lors du verrouillage');
        }
      },
      error: function(xhr) {
        $btn.prop('disabled', false).html(origHtml);
        if (window.lucide) lucide.createIcons();
        var msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Erreur réseau lors du verrouillage';
        if (window.toastr) toastr.error(msg);
      }
    });
  });
});
</script>
<?php require_once __DIR__ . '/../../public/inc/footer-link.php'; ?>

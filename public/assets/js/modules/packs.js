/**
 * Module Packs - Administration Olive Service
 * Offres produits, regroupement par Année/Zone et activation Ajax
 */

$(function() {
  const racine = window.AppConfig ? window.AppConfig.racine : (window.RACINE || '/');
  const csrfToken = $('#csrf_token').val() || '';

  function updateKpiCards(stats) {
    if (!stats) return;
    
    if ($('#kpi-total-packs').length) {
      const totalPacks = Number(stats.total_packs || 0).toLocaleString('fr-FR');
      $('#kpi-total-packs').html(`${totalPacks} <small style="font-size: 13px; font-weight: 600; color: #64748B;">Packs</small>`);
    }
    
    if ($('#kpi-nb-actif').length) {
      $('#kpi-nb-actif').text(stats.nb_actif || 0);
    }
    
    if ($('#kpi-nb-actif-val').length) {
      $('#kpi-nb-actif-val').text(Number(stats.nb_actif || 0).toLocaleString('fr-FR'));
    }

    
    if ($('#kpi-total-articles').length) {
      const totalArticles = Number(stats.total_articles || 0).toLocaleString('fr-FR');
      $('#kpi-total-articles').html(`${totalArticles} <small style="font-size: 13px; font-weight: 600; color: #64748B;">réfs</small>`);
    }
  }

  function notifyToast(message, type) {
    if (typeof showToast === 'function') {
      showToast(message, type);
    } else if (window.toastr && typeof window.toastr[type || 'info'] === 'function') {
      window.toastr[type || 'info'](message);
    } else {
      alert(message);
    }
  }

  const $tablePacks = $('#table-packs');
  if ($tablePacks.length) {
    const table = $tablePacks.DataTable({
      ajax: racine + 'pack/apiList',
      processing: true,
      autoWidth: false,
      order: [],
      columns: [
        { data: 'id_pack', defaultContent: '-', width: '50px' },
        { 
          data: 'code_pack', 
          width: '120px', 
          render: (d) => d ? `<code class="pack-code-badge">${d}</code>` : '-' 
        },
        {
          data: 'image_pack',
          width: '64px',
          orderable: false,
          className: 'text-center',
          render: function(d, type, row) {
            const placeholder = '<div style="width:40px; height:40px; margin:0 auto; border-radius:8px; background:#F8FAFC; border:1px solid #E2E8F0; display:flex; align-items:center; justify-content:center; color:#94A3B8;" title="Aucune image"><i data-lucide="image" style="width:16px; height:16px;"></i></div>';
            if (!d) return placeholder;
            const raw = String(d).trim();
            if (!raw) return placeholder;
            const resolvedUrl = (/^https?:\/\//i.test(raw) || raw.charAt(0) === '/')
              ? raw
              : (racine + 'public/assets/images/packs/' + raw);
            const safeUrl = $('<div>').text(resolvedUrl).html();
            const safeTitle = $('<div>').text((row.libelle_pack || 'Pack') + (row.code_pack ? ' (' + row.code_pack + ')' : '')).html();
            return `<button type="button" class="btn-preview-pack-image" data-url="${safeUrl}" data-title="${safeTitle}" title="Cliquer pour agrandir l'image" style="width:42px; height:42px; padding:0; margin:0 auto; border-radius:8px; overflow:hidden; border:1.5px solid #CBD5E1; background:#F8FAFC; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all 0.2s ease; box-shadow:0 1px 3px rgba(15,23,42,0.08);">
              <img src="${safeUrl}" alt="${safeTitle}" style="width:100%; height:100%; object-fit:cover; display:block;" onerror="this.style.display='none'; this.parentNode.style.cursor='default'; this.parentNode.classList.remove('btn-preview-pack-image'); this.parentNode.style.color='#94A3B8'; this.parentNode.innerHTML='<span style=&quot;font-size:10px;font-weight:700;&quot;>N/A</span>';">
            </button>`;
          }
        },
        { 
          data: 'libelle_pack', 
          render: (d) => `<strong style="color:#0F172A;">${d || '-'}</strong>` 
        },
        { data: 'libelle_categorie', defaultContent: '-' },
        { data: 'libelle_session', defaultContent: '-' },
        { data: 'libelle_zone', defaultContent: '-' },
        { 
          data: 'nombre_jour_session', 
          width: '100px', 
          className: 'text-center', 
          render: (d) => `<span style="font-weight:700; color:#334155;">${Number(d || 0)}</span>` 
        },
        { 
          data: 'prix_cotisation_pack', 
          width: '140px', 
          className: 'text-end', 
          render: (d) => `<span style="font-weight:700; color:#15803D;">${Number(d || 0).toLocaleString('fr-FR')} FCFA</span>` 
        },
        { 
          data: 'montant_total', 
          width: '140px', 
          className: 'text-end', 
          render: (d) => `<strong style="color:#1E3A5F;">${Number(d || 0).toLocaleString('fr-FR')} FCFA</strong>` 
        },
        { 
          data: 'statut_pack', 
          width: '80px', 
          className: 'text-center', 
          render: function(d, type, row) {
            const isActif = (d === 'actif');
            const canManage = window.AppConfig && window.AppConfig.can ? window.AppConfig.can('GESTIONNAIRE_MANAGE_PACKS') : false;
            if (!canManage) {
              return `<span style="font-size:11px; font-weight:700; padding:4px 8px; border-radius:6px; background:${isActif ? '#ECFDF5; color:#047857;' : '#F1F5F9; color:#64748B;'}">${isActif ? 'Actif' : 'Inactif'}</span>`;
            }
            const checkedAttr = isActif ? 'checked' : '';
            return `
              <div style="display:flex; justify-content:center; align-items:center;">
                <label style="position:relative; display:inline-block; width:38px; height:20px; margin:0; cursor:pointer;" title="${isActif ? 'Actif - Cliquez pour désactiver' : 'Inactif - Cliquez pour activer'}">
                  <input type="checkbox" class="toggle-statut-pack" data-id="${row.id_pack}" ${checkedAttr} style="opacity:0; width:0; height:0;">
                  <span style="position:absolute; cursor:pointer; top:0; left:0; right:0; bottom:0; background-color:${isActif ? '#15803D' : '#CBD5E1'}; transition:.3s; border-radius:20px;">
                    <span style="position:absolute; content:''; height:14px; width:14px; left:${isActif ? '20px' : '3px'}; bottom:3px; background-color:white; transition:.3s; border-radius:50%;"></span>
                  </span>
                </label>
              </div>`;
          }
        },
        { 
          data: null, 
          width: '180px', 
          orderable: false, 
          className: 'text-end',
          render: function(d) {
            const editId = d.editId || d.id_pack;
            const canManage = window.AppConfig && window.AppConfig.can ? window.AppConfig.can('GESTIONNAIRE_MANAGE_PACKS') : false;
            const editBtn = canManage ? `
              <a href="${racine}pack/edition/${editId}" class="btn btn-sm btn-secondary me-1">
                <i data-lucide="edit" style="width:14px;height:14px;"></i> Éditer
              </a>` : '';
            return `
              ${editBtn}
              <a href="${racine}pack/details/${editId}" class="btn btn-sm btn-info">
                <i data-lucide="eye" style="width:14px;height:14px;"></i> Détails
              </a>
            `;
          } 
        }
      ],
      language: { url: racine + 'json/datatables-i18n-fr-FR.json' },
      drawCallback: function() {
        const api = this.api();
        const rows = api.rows({ page: 'current' }).nodes();
        let lastGroup = null;

        api.rows({ page: 'current' }).data().each(function(rowData, i) {
          const anneeName = rowData.libelle_annee || rowData.annee_code || '-';
          const zoneName = rowData.libelle_zone || rowData.zone_code || '-';
          const groupKey = `Année : ${anneeName} | Zone : ${zoneName}`;

          if (lastGroup !== groupKey) {
            $(rows).eq(i).before(`
              <tr class="group-header" style="background:#F1F5F9; font-weight:700; color:#1E3A5F;">
                <td colspan="12" style="padding:10px 14px; border-top:2px solid #CBD5E1; border-bottom:1px solid #CBD5E1;">
                  <div style="display:flex; align-items:center; gap:8px;">
                    <i data-lucide="layers" style="width:16px; height:16px; color:#1E3A5F;"></i>
                    <span>${groupKey}</span>
                  </div>
                </td>
              </tr>
            `);
            lastGroup = groupKey;
          }
        });

        if (window.lucide) lucide.createIcons();
      }
    });

    // Update KPI cards on DataTables XHR response
    table.on('xhr', function(e, settings, json, xhr) {
      if (json && json.stats) {
        updateKpiCards(json.stats);
      }
    });

    // Handle reload button
    $('#btn-reload-packs').on('click', function() {
      const $btn = $(this);
      const $icon = $btn.find('i[data-lucide="rotate-cw"]');
      $icon.css('transition', 'transform 0.5s ease').css('transform', 'rotate(360deg)');
      setTimeout(() => $icon.css('transform', 'none'), 500);

      table.ajax.reload(function() {
        notifyToast('Liste des packs actualisée', 'success');
      }, false);
    });

    // Toggle statut pack via Ajax
    $(document).on('change', '.toggle-statut-pack', function() {
      const id = $(this).data('id');
      const isChecked = $(this).is(':checked');
      const $input = $(this);

      $.ajax({
        url: racine + 'pack/changer',
        type: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        data: { id: id, csrf_token: csrfToken },
        dataType: 'json',
        success: function(res) {
          if (res.status === 1 || res.success) {
            notifyToast(res.message || 'Statut mis à jour avec succès', 'success');
            table.ajax.reload(null, false);
          } else {
            notifyToast(res.message || 'Erreur lors du changement de statut', 'error');
            $input.prop('checked', !isChecked);
          }
        },
        error: function() {
          notifyToast('Erreur réseau lors de la mise à jour du statut', 'error');
          $input.prop('checked', !isChecked);
        }
      });
    });

    // Modale d'aperçu du visuel du pack au clic
    const $modalPackImg = $('#modalPreviewPackImage');
    const $fullPackImg = $('#modalPackImageFull');
    const $errPackImg = $('#modalPackImageError');

    $fullPackImg.on('load', function() {
      $errPackImg.hide();
      $fullPackImg.show();
    }).on('error', function() {
      if ($fullPackImg.attr('src')) {
        $fullPackImg.hide();
        $errPackImg.show();
      }
    });

    function closePackImageModal() {
      $modalPackImg.fadeOut(150, function() {
        $fullPackImg.attr('src', '');
      });
    }

    $(document).on('click', '.btn-preview-pack-image', function() {
      const url = $(this).attr('data-url');
      const title = $(this).attr('data-title') || 'Visuel du Pack';
      if (!url) return;

      $('#modalPackImageTitle').text(title);
      $('#modalPackImageExternal').attr('href', url);
      $errPackImg.hide();
      $fullPackImg.show().attr('src', url);
      $modalPackImg.css('display', 'flex').hide().fadeIn(150);
      if (window.lucide) lucide.createIcons();
    });

    $(document).on('click', '.close-pack-image-modal', closePackImageModal);
    $modalPackImg.on('click', function(e) {
      if (e.target === this) closePackImageModal();
    });
    $(document).on('keydown', function(e) {
      if (e.key === 'Escape' && $modalPackImg.is(':visible')) {
        closePackImageModal();
      }
    });
  }
});

// =========================================================================
// 06. GESTIÓN DE MODELOS TIPO 53 (CARITA FELIZ)
// =========================================================================

function generarCodigoRandom6() {
  const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
  let result = '';
  for (let i = 0; i < 6; i++) {
    result += chars.charAt(Math.floor(Math.random() * chars.length));
  }
  return result;
}

function abrirModalTipo53() {
  const elModal = document.getElementById('modalTipo53');
  if (!modalTipo53Instance && elModal) {
    modalTipo53Instance = new bootstrap.Modal(elModal);
  }
  cargarListaTipo53();
  if (modalTipo53Instance) {
    modalTipo53Instance.show();
  }
}

function cargarListaTipo53() {
  contenedorListaTipo53.innerHTML = `
    <div class="text-center py-4 text-muted">
      <span class="spinner-border spinner-border-sm me-2" role="status"></span>Cargando registros...
    </div>
  `;

  axios.post(window.apphost + '/Sg3h/listaTipo53')
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        renderCardsTipo53(res.data.data || []);
      } else {
        contenedorListaTipo53.innerHTML = '<div class="alert alert-danger">Error al obtener modelos.</div>';
      }
    })
    .catch(err => {
      console.error(err);
      contenedorListaTipo53.innerHTML = '<div class="alert alert-danger">Error de conexión al servidor.</div>';
    });
}

function renderCardsTipo53(modelos) {
  if (modelos.length === 0) {
    contenedorListaTipo53.innerHTML = '<div class="text-muted p-4 text-center">No hay registros para el Tipo 53. Presiona "+ Nuevo (Auto Random)" para crear uno.</div>';
    return;
  }

  contenedorListaTipo53.innerHTML = '';
  modelos.forEach(m => {
    const plainText = htmlToPlainText(m.prompt);
    const card = document.createElement('div');
    card.className = 'card-tipo53';
    card.innerHTML = `
      <div class="card-info">
        <div class="card-title">
          <i class="bi bi-file-earmark-text"></i> ${m.desc01 || 'Sin código'}
          <small class="text-muted fw-normal">#${m.modelo_pmt_id}</small>
        </div>
        <div class="card-preview">${plainText.substring(0, 100) || 'Sin contenido'}</div>
      </div>
      <button type="button" class="btn-delete-tipo53" title="Eliminar registro">
        <i class="bi bi-trash-fill"></i>
      </button>
    `;

    card.addEventListener('click', (e) => {
      if (e.target.closest('.btn-delete-tipo53')) return;
      abrirModeloTipo53EnTab(m, plainText);
    });

    const btnDelete = card.querySelector('.btn-delete-tipo53');
    btnDelete.addEventListener('click', (e) => {
      e.stopPropagation();
      eliminarModeloTipo53(m.modelo_pmt_id, m.desc01);
    });

    contenedorListaTipo53.appendChild(card);
  });
}

function abrirModeloTipo53EnTab(modelo, plainContent) {
  const tabExistente = state.tabs.find(t => t.modelo_pmt_id == modelo.modelo_pmt_id);

  if (tabExistente) {
    selectTab(tabExistente.id);
  } else {
    addTab(modelo.desc01, plainContent, modelo.modelo_pmt_id, 53);
  }
  if (modalTipo53Instance) {
    modalTipo53Instance.hide();
  }
}

function eliminarModeloTipo53(modelo_pmt_id, desc01) {
  if (!confirm(`¿Estás seguro de eliminar el registro "${desc01}" (#${modelo_pmt_id})?`)) {
    return;
  }

  axios.post(window.apphost + '/Sg3h/eliminarModelo', { modelo_pmt_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        showToast('🗑️', `Registro "${desc01}" eliminado con éxito.`);
        cargarListaTipo53();
      } else {
        showToast('❌', 'Error al eliminar: ' + (res.data.msg || ''));
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error de conexión al intentar eliminar.');
    });
}

// =========================================================================
// INICIALIZACIÓN GLOBAL Y LISTENERS (DENTRO DE DOMContentLoaded)
// =========================================================================
document.addEventListener('DOMContentLoaded', () => {
  applyFontSize();

  // Inicialización de instancias de modales
  const elModalPmt = document.getElementById('modalPmt');
  if (elModalPmt) modalPmtInstance = new bootstrap.Modal(elModalPmt);

  const elModalNuevoTab = document.getElementById('modalNuevoTabInfo');
  if (elModalNuevoTab) modalNuevoTabInfoInstance = new bootstrap.Modal(elModalNuevoTab);

  const elModalTipo53 = document.getElementById('modalTipo53');
  if (elModalTipo53) modalTipo53Instance = new bootstrap.Modal(elModalTipo53);

  // Vincular botón Carita Feliz
  const btnHappy = document.getElementById('btnFloatingHappy');
  if (btnHappy) {
    btnHappy.addEventListener('click', abrirModalTipo53);
  }

  // Vincular botón Nuevo con eliminación de listeners duplicados
  const btnNuevo53 = document.getElementById('btnNuevoTipo53');
  if (btnNuevo53) {
    const btnNuevoLimpio = btnNuevo53.cloneNode(true);
    btnNuevo53.parentNode.replaceChild(btnNuevoLimpio, btnNuevo53);

    btnNuevoLimpio.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();

      const codigoRandom = generarCodigoRandom6();
      addTab(codigoRandom, '', null, 53);

      if (modalTipo53Instance) {
        modalTipo53Instance.hide();
      }
      showToast('✨', `Pestaña creada: "${codigoRandom}". Escribe el texto y presiona Guardar.`);
    });
  }

  cargarModelosIniciales();

  // Autoguardado cada 3 minutos
  setInterval(() => {
    guardarTodosLosTabs();
  }, 180000);
});
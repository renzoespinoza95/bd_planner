// =========================================================================
// 05. CATÁLOGO DE CLIPS CON PESTAÑAS SUPERIORES (FLOW, STORYBOARD, IMAGEN AI, CHISTE)
// =========================================================================

let tipoSeleccionadoActual = null;
let soloMostrarUsados = false;

function actualizarDatosCatalogo(callback = null) {
  axios.post(window.apphost + '/Sg3h/listaModelo')
    .then(response => {
      if (response.data && response.data.status === 'ok') {
        apiData = response.data.data || [];
        cargarComboTipos();

        const elModal = document.getElementById('modalPmt');
        if (elModal && elModal.classList.contains('show')) {
          renderTiposModal();
        }

        if (typeof callback === 'function') callback();
      }
    })
    .catch(err => {
      console.error('Error al actualizar catálogo:', err);
    });
}

function cargarModelosIniciales() {
  actualizarDatosCatalogo(() => {
    state.tabs = [];
    state.activeTabId = null;
    editor.value = '';
    renderTabs();
    updateLineNumbers();
  });
}

function cargarComboTipos() {
  const select = document.getElementById('selNuevoTabTipo');
  if (!select) return;
  select.innerHTML = '<option value="">-- Seleccione un tipo --</option>';
  apiData.forEach(t => {
    const opt = document.createElement('option');
    opt.value = t.tipo_pmt_id;
    opt.textContent = `${t.descripcion} (ID: ${t.tipo_pmt_id})`;
    select.appendChild(opt);
  });
}

function abrirModalPmt() {
  const elModal = document.getElementById('modalPmt');
  if (!modalPmtInstance && elModal) {
    modalPmtInstance = new bootstrap.Modal(elModal);
  }

  const inputBuscar = document.getElementById('txtBuscarModeloPmt');
  if (inputBuscar) inputBuscar.value = '';

  actualizarDatosCatalogo(() => {
    renderTiposModal();
    if (modalPmtInstance) modalPmtInstance.show();
  });
}

function renderTiposModal() {
  const container = document.getElementById('navTabsTiposContainer');
  const listaContainer = document.getElementById('listaModelosContainer');
  const lblTitle = document.getElementById('lblModelosTitle');
  if (!container) return;

  container.innerHTML = '';
  if (listaContainer) listaContainer.innerHTML = '<div class="text-muted p-3 text-center">Selecciona un tipo para ver sus clips.</div>';
  if (lblTitle) lblTitle.innerHTML = `<i class="bi bi-file-earmark-code me-1"></i> Clips Disponibles`;

  if (apiData.length === 0) {
    container.innerHTML = '<li class="nav-item"><span class="nav-link text-muted disabled">No se encontraron tipos.</span></li>';
    tipoSeleccionadoActual = null;
    return;
  }

  let tipoActivo = apiData.find(t => tipoSeleccionadoActual && t.tipo_pmt_id === tipoSeleccionadoActual.tipo_pmt_id) || apiData[0];
  tipoSeleccionadoActual = tipoActivo;

  apiData.forEach((tipo) => {
    const li = document.createElement('li');
    li.className = 'nav-item';

    const esActivo = (tipo.tipo_pmt_id === tipoActivo.tipo_pmt_id);

    const btn = document.createElement('button');
    btn.className = `nav-link ${esActivo ? 'active' : ''}`;
    btn.type = 'button';
    btn.innerHTML = `
      <span>${tipo.descripcion}</span>
      <span class="badge badge-pmt rounded-pill ms-1">${(tipo.modelos || []).length}</span>
    `;

    btn.addEventListener('click', () => {
      container.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
      btn.classList.add('active');
      tipoSeleccionadoActual = tipo;

      const inputBuscar = document.getElementById('txtBuscarModeloPmt');
      if (inputBuscar) inputBuscar.value = '';

      renderModelosModal();
    });

    li.appendChild(btn);
    container.appendChild(li);
  });

  renderModelosModal();
}

function renderModelosModal() {
  if (!tipoSeleccionadoActual) return;

  const tipo = tipoSeleccionadoActual;
  const listaContainer = document.getElementById('listaModelosContainer');
  const lblTitle = document.getElementById('lblModelosTitle');
  const inputBuscar = document.getElementById('txtBuscarModeloPmt');

  if (!listaContainer) return;
  listaContainer.innerHTML = '';

  if (lblTitle) {
    lblTitle.innerHTML = `<i class="bi bi-file-earmark-code me-1"></i> Clips de: <b>${tipo.descripcion}</b>`;
  }

  let modelos = tipo.modelos || [];

  if (soloMostrarUsados) {
    modelos = modelos.filter(m => parseInt(m.is_usado, 10) === 1);
  }

  const query = (inputBuscar ? inputBuscar.value : '').trim().toLowerCase();
  if (query !== '') {
    modelos = modelos.filter(m => ((m.desc01 || '').toLowerCase().indexOf(query) !== -1));
  }

  if (modelos.length === 0) {
    listaContainer.innerHTML = '<div class="text-muted p-4 text-center">No se encontraron clips con los filtros actuales.</div>';
    return;
  }

  modelos.forEach(m => {
    const plainText = htmlToPlainText(m.prompt);
    const esUsado = (parseInt(m.is_usado, 10) === 1);

    const card = document.createElement('div');
    card.className = 'card-tipo53';
    card.innerHTML = `
      <div class="card-info">
        <div class="card-title">
          <i class="bi bi-file-earmark-text"></i> ${m.desc01 || 'Sin título'}
          <small class="text-muted fw-normal">#${m.modelo_pmt_id}</small>
        </div>
        <div class="card-preview">${plainText || 'Sin contenido'}</div>
      </div>
      <div class="card-actions-group">
        <button type="button" class="btn-star-pmt ${esUsado ? 'active' : ''}" title="${esUsado ? 'Desmarcar de usados' : 'Marcar como usado'}">
          <i class="bi ${esUsado ? 'bi-star-fill text-warning' : 'bi-star'}"></i>
        </button>
        <button type="button" class="btn-copy-pmt" title="Crear copia con código aleatorio">
          <i class="bi bi-copy"></i>
        </button>
        <button type="button" class="btn-delete-tipo53" title="Eliminar clip">
          <i class="bi bi-trash-fill"></i>
        </button>
      </div>
    `;

    card.addEventListener('click', (e) => {
      if (e.target.closest('.card-actions-group')) return;
      abrirModeloEnTab(m, plainText);
    });

    const btnStar = card.querySelector('.btn-star-pmt');
    btnStar.addEventListener('click', (e) => {
      e.stopPropagation();
      toggleUsadoModelo(m);
    });

    const btnCopy = card.querySelector('.btn-copy-pmt');
    btnCopy.addEventListener('click', (e) => {
      e.stopPropagation();
      copiarModeloEnNuevoTab(m, plainText);
    });

    const btnDelete = card.querySelector('.btn-delete-tipo53');
    btnDelete.addEventListener('click', (e) => {
      e.stopPropagation();
      eliminarModeloCatalogo(m.modelo_pmt_id, m.desc01);
    });

    listaContainer.appendChild(card);
  });
}

function toggleUsadoModelo(modelo) {
  axios.post(window.apphost + '/Sg3h/toggleUsado', { clip_id: modelo.modelo_pmt_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        modelo.is_usado = parseInt(res.data.is_usado, 10);
        const msg = (modelo.is_usado === 1) ? 'Marcado como usado ⭐' : 'Desmarcado de usados';
        showToast('⭐', `Clip "${modelo.desc01}": ${msg}`);
        renderModelosModal();
      } else {
        showToast('❌', 'Error al cambiar estado: ' + (res.data.msg || ''));
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error al conectar con el servidor.');
    });
}

function abrirModeloEnTab(modelo, plainContent) {
  const tabExistente = state.tabs.find(t => t.clip_id == modelo.modelo_pmt_id);

  if (tabExistente) {
    selectTab(tabExistente.id);
  } else {
    const content = plainContent !== undefined ? plainContent : htmlToPlainText(modelo.prompt);
    addTab(modelo.desc01 || `clip_${modelo.modelo_pmt_id}.txt`, content, modelo.modelo_pmt_id, modelo.tipo_pmt_id);
  }

  if (modalPmtInstance) modalPmtInstance.hide();
}

function copiarModeloEnNuevoTab(modelo, plainContent) {
  const codigoRandom = typeof generarCodigoRandom6 === 'function' ? generarCodigoRandom6() : Math.random().toString(36).substring(2, 8);
  addTab(codigoRandom, plainContent, null, modelo.tipo_pmt_id);
  if (modalPmtInstance) modalPmtInstance.hide();
  showToast('📋', `Copia creada en pestaña "${codigoRandom}". Presiona Guardar para registrarla.`);
}

function eliminarModeloCatalogo(clip_id, desc01) {
  if (!confirm(`¿Estás seguro de eliminar el clip "${desc01}" (#${clip_id})?`)) {
    return;
  }

  axios.post(window.apphost + '/Sg3h/eliminarModelo', { clip_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        showToast('🗑️', `Clip "${desc01}" eliminado con éxito.`);
        actualizarDatosCatalogo();
      } else {
        showToast('❌', 'Error al eliminar: ' + (res.data.msg || ''));
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error de conexión al intentar eliminar.');
    });
}

document.addEventListener('DOMContentLoaded', () => {
  const inputBuscar = document.getElementById('txtBuscarModeloPmt');
  const btnFiltro = document.getElementById('btnFiltroUsados');
  const btnCarpeta = document.getElementById('btnFloatingFolder');

  if (inputBuscar) {
    inputBuscar.addEventListener('input', renderModelosModal);
    inputBuscar.addEventListener('keyup', renderModelosModal);
    inputBuscar.addEventListener('search', renderModelosModal);
  }

  if (btnFiltro) {
    btnFiltro.addEventListener('click', () => {
      soloMostrarUsados = !soloMostrarUsados;
      btnFiltro.classList.toggle('active', soloMostrarUsados);
      btnFiltro.innerHTML = soloMostrarUsados
        ? '<i class="bi bi-star-fill text-warning"></i>'
        : '<i class="bi bi-star"></i>';
      renderModelosModal();
    });
  }

  if (btnCarpeta) {
    btnCarpeta.addEventListener('click', abrirModalPmt);
  }
});
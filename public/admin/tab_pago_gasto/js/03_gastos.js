// =========================================================================
// 03. GESTIÓN DE GASTOS (CRUD, ACTIVAR/DESACTIVAR, FILTROS)
// =========================================================================

function cargarGastos(callback = null) {
  axios.post(window.apphost + '/Gasto/listar')
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        estado.gastos = res.data.data || [];
        renderizarGastos();
        actualizarSelectoresGasto();
        if (typeof callback === 'function') callback();
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error al cargar los gastos');
    });
}

function renderizarGastos() {
  const contenedor = document.getElementById('listaGastosContainer');
  const badge = document.getElementById('badgeTotalGastos');
  if (!contenedor) return;

  let filtrados = estado.gastos;

  if (estado.soloActivos) {
    filtrados = filtrados.filter(g => parseInt(g.is_activo, 10) === 1);
  }

  if (estado.filtroTextoGasto.trim() !== '') {
    const q = estado.filtroTextoGasto.toLowerCase();
    filtrados = filtrados.filter(g => g.motivo.toLowerCase().includes(q));
  }

  if (badge) badge.textContent = filtrados.length;
  contenedor.innerHTML = '';

  if (filtrados.length === 0) {
    contenedor.innerHTML = `<div class="text-center p-4 text-muted">No se encontraron gastos.</div>`;
    return;
  }

  filtrados.forEach(g => {
    const esActivo = parseInt(g.is_activo, 10) === 1;
    const card = document.createElement('div');
    card.className = `card-item ${esActivo ? 'activo' : 'desactivado'}`;
    card.innerHTML = `
      <div>
        <div class="card-title-text">${g.motivo}</div>
        <div class="card-monto-text">${formatearMoneda(g.monto)}</div>
      </div>
      <div class="d-flex align-items-center gap-1">
        <button class="btn btn-sm btn-outline-${esActivo ? 'warning' : 'success'} btn-toggle" title="${esActivo ? 'Desactivar gasto' : 'Activar gasto'}">
          <i class="bi bi-power"></i>
        </button>
        <button class="btn btn-sm btn-outline-info btn-edit" title="Editar gasto">
          <i class="bi bi-pencil"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger btn-del" title="Eliminar gasto">
          <i class="bi bi-trash"></i>
        </button>
      </div>
    `;

    card.querySelector('.btn-toggle').addEventListener('click', () => toggleGasto(g.gasto_id));
    card.querySelector('.btn-edit').addEventListener('click', () => abrirModalEditarGasto(g));
    card.querySelector('.btn-del').addEventListener('click', () => eliminarGasto(g.gasto_id, g.motivo));

    contenedor.appendChild(card);
  });
}

function abrirModalEditarGasto(gasto = null) {
  const elModal = document.getElementById('modalGasto');
  if (!modalGastoInstance && elModal) {
    modalGastoInstance = new bootstrap.Modal(elModal);
  }

  document.getElementById('formGastoId').value = gasto ? gasto.gasto_id : 0;
  document.getElementById('formGastoMotivo').value = gasto ? gasto.motivo : '';
  document.getElementById('formGastoMonto').value = gasto ? gasto.monto : '';
  document.getElementById('modalGastoTitle').innerHTML = gasto 
    ? '<i class="bi bi-pencil-square me-2"></i>Editar Gasto' 
    : '<i class="bi bi-plus-circle me-2"></i>Nuevo Gasto';

  if (modalGastoInstance) {
    modalGastoInstance.show();
  }
}

function guardarGasto() {
  const gasto_id = parseInt(document.getElementById('formGastoId').value, 10);
  const motivo = document.getElementById('formGastoMotivo').value.trim();
  const monto = parseFloat(document.getElementById('formGastoMonto').value || 0);

  if (!motivo) {
    showToast('⚠️', 'Por favor ingresa un motivo');
    return;
  }

  axios.post(window.apphost + '/Gasto/guardar', { gasto_id, motivo, monto })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        if (modalGastoInstance) modalGastoInstance.hide();
        showToast('💾', res.data.msg);
        cargarGastos();
      } else {
        showToast('❌', res.data.msg || 'Error al guardar');
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error al procesar solicitud');
    });
}

function toggleGasto(gasto_id) {
  axios.post(window.apphost + '/Gasto/toggleActivo', { gasto_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        showToast('🔄', res.data.is_activo === 1 ? 'Gasto activado' : 'Gasto desactivado');
        cargarGastos();
      }
    })
    .catch(err => console.error(err));
}

function eliminarGasto(gasto_id, motivo) {
  if (!confirm(`¿Eliminar definitivamente el gasto "${motivo}"?`)) return;

  axios.post(window.apphost + '/Gasto/eliminar', { gasto_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        showToast('🗑️', 'Gasto eliminado');
        cargarGastos();
      } else {
        showToast('❌', res.data.msg);
      }
    })
    .catch(err => {
      showToast('❌', err.response?.data?.msg || 'Error al eliminar');
    });
}

function actualizarSelectoresGasto() {
  const selFiltro = document.getElementById('filtroGastoSelect');

  if (selFiltro) {
    selFiltro.innerHTML = '<option value="0">-- Todos los gastos --</option>';
    estado.gastos.forEach(g => {
      selFiltro.innerHTML += `<option value="${g.gasto_id}">${g.motivo}</option>`;
    });
  }

  // Notificar al componente Vue del Modal de Pagos
  if (window.vmModalPago && typeof window.vmModalPago.actualizarOpciones === 'function') {
    window.vmModalPago.actualizarOpciones(estado.gastos);
  }
}

document.addEventListener('DOMContentLoaded', () => {
  const elModalGasto = document.getElementById('modalGasto');
  if (elModalGasto) {
    modalGastoInstance = new bootstrap.Modal(elModalGasto);
  }

  const btnNuevoGasto = document.getElementById('btnNuevoGasto');
  if (btnNuevoGasto) {
    btnNuevoGasto.addEventListener('click', () => abrirModalEditarGasto());
  }

  const btnGuardarGasto = document.getElementById('btnGuardarGasto');
  if (btnGuardarGasto) {
    btnGuardarGasto.addEventListener('click', guardarGasto);
  }

  const txtBuscar = document.getElementById('txtBuscarGasto');
  if (txtBuscar) {
    txtBuscar.addEventListener('input', (e) => {
      estado.filtroTextoGasto = e.target.value;
      renderizarGastos();
    });
  }

  const btnFiltroActivos = document.getElementById('btnFiltroSoloActivos');
  if (btnFiltroActivos) {
    btnFiltroActivos.addEventListener('click', () => {
      estado.soloActivos = !estado.soloActivos;
      btnFiltroActivos.classList.toggle('active', estado.soloActivos);
      renderizarGastos();
    });
  }
});
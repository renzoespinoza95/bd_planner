// =========================================================================
// 04. GESTIÓN DE PAGOS (FORMATO DD/MM/YYYY, DÍAS RESTANTES Y VUESELECT)
// =========================================================================

function inicializarVueModalPago() {
  Vue.component('v-select', VueSelect.VueSelect);

  window.vmModalPago = new Vue({
    el: '#appModalPago',
    data: {
      pago_gasto_id: 0,
      gastoSeleccionado: null,
      fecha_inicio: '',
      fecha_fin: '',
      tituloModal: 'Registrar Pago de Gasto',
      opcionesGastos: []
    },
    methods: {
      actualizarOpciones(gastos) {
        this.opcionesGastos = (gastos || [])
          .filter(g => parseInt(g.is_activo, 10) === 1)
          .map(g => ({
            gasto_id: parseInt(g.gasto_id, 10),
            label: `${g.motivo} (${formatearMoneda(g.monto)})`
          }));
      },
      abrir(pago = null) {
        this.actualizarOpciones(estado.gastos);

        if (pago) {
          this.pago_gasto_id = parseInt(pago.pago_gasto_id, 10);
          this.gastoSeleccionado = parseInt(pago.gasto_id, 10);
          this.fecha_inicio = pago.fecha_inicio || '';
          this.fecha_fin = pago.fecha_fin || '';
          this.tituloModal = 'Editar Pago de Gasto';
        } else {
          this.pago_gasto_id = 0;
          this.gastoSeleccionado = null;
          this.fecha_inicio = '';
          this.fecha_fin = '';
          this.tituloModal = 'Registrar Pago de Gasto';
        }

        if (modalPagoInstance) {
          modalPagoInstance.show();
        }
      },
      guardar() {
        const pago_gasto_id = this.pago_gasto_id;
        const gasto_id = parseInt(this.gastoSeleccionado || 0, 10);
        const fecha_inicio = this.fecha_inicio;
        const fecha_fin = this.fecha_fin;

        if (!gasto_id) {
          showToast('⚠️', 'Por favor selecciona un gasto asociado');
          return;
        }

        if (!fecha_inicio || !fecha_fin) {
          showToast('⚠️', 'Completa las fechas de inicio y término');
          return;
        }

        if (fecha_inicio > fecha_fin) {
          showToast('⚠️', 'La fecha de inicio no puede ser posterior a la de término');
          return;
        }

        axios.post(window.apphost + '/PagoGasto/guardar', {
          pago_gasto_id,
          gasto_id,
          fecha_inicio,
          fecha_fin
        })
        .then(res => {
          if (res.data && res.data.status === 'ok') {
            if (modalPagoInstance) modalPagoInstance.hide();
            showToast('💰', res.data.msg);
            cargarPagos();
          } else {
            showToast('❌', res.data.msg || 'Error al guardar pago');
          }
        })
        .catch(err => {
          console.error(err);
          showToast('❌', 'Error al conectar con el servidor');
        });
      }
    }
  });
}

function cargarPagos() {
  const inputFI = document.getElementById('filtroFechaInicio');
  const inputFF = document.getElementById('filtroFechaFin');
  const selGasto = document.getElementById('filtroGastoSelect');

  const fecha_inicio = inputFI ? inputFI.value : '';
  const fecha_fin = inputFF ? inputFF.value : '';
  const gasto_id = selGasto ? parseInt(selGasto.value || 0, 10) : 0;

  axios.post(window.apphost + '/PagoGasto/listar', { fecha_inicio, fecha_fin, gasto_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        estado.pagos = res.data.data || [];
        renderizarPagos();
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error al cargar cronograma de pagos');
    });
}

function renderizarPagos() {
  const contenedor = document.getElementById('listaPagosContainer');
  const badge = document.getElementById('badgeTotalPagos');
  if (!contenedor) return;

  if (badge) badge.textContent = estado.pagos.length;
  contenedor.innerHTML = '';

  if (estado.pagos.length === 0) {
    contenedor.innerHTML = `<div class="text-muted p-4 text-center">No se encontraron pagos en este rango de fechas.</div>`;
    return;
  }

  estado.pagos.forEach(p => {
    const card = document.createElement('div');
    card.className = 'card-item';

    const fechaInicioDMY = formatearFechaDMY(p.fecha_inicio);
    const fechaFinDMY = formatearFechaDMY(p.fecha_fin);
    const diasFinInfo = calcularDiasRestantes(p.fecha_fin);
    const diasMesInfo = calcularDiasParaCumplirMes(p.fecha_inicio);

    card.innerHTML = `
      <div>
        <div class="card-title-text">${p.motivo}</div>
        <div class="mt-1 d-flex align-items-center gap-2 flex-wrap">
          <span class="date-range-badge" title="Rango: Inicio ➜ Fin">
            <i class="bi bi-calendar-check me-1"></i> ${fechaInicioDMY} &nbsp;➜&nbsp; ${fechaFinDMY}
          </span>
          <span class="dias-badge ${diasMesInfo.clase}" title="Días para cumplir el mes según la fecha de inicio">
            <i class="bi bi-calendar-event"></i> ${diasMesInfo.texto}
          </span>
          <span class="dias-badge ${diasFinInfo.clase}" title="Días para la fecha de término">
            <i class="bi bi-clock-history"></i> ${diasFinInfo.texto}
          </span>
          <span class="card-monto-text">${formatearMoneda(p.monto)}</span>
        </div>
      </div>
      <div class="d-flex align-items-center gap-1">
        <button class="btn btn-sm btn-outline-info btn-edit" title="Editar pago">
          <i class="bi bi-pencil"></i>
        </button>
        <button class="btn btn-sm btn-outline-danger btn-del" title="Eliminar pago">
          <i class="bi bi-trash"></i>
        </button>
      </div>
    `;

    const btnEdit = card.querySelector('.btn-edit');
    if (btnEdit) {
      btnEdit.addEventListener('click', () => abrirModalEditarPago(p));
    }

    const btnDel = card.querySelector('.btn-del');
    if (btnDel) {
      btnDel.addEventListener('click', () => eliminarPago(p.pago_gasto_id));
    }

    contenedor.appendChild(card);
  });
}

function abrirModalEditarPago(pago = null) {
  if (window.vmModalPago) {
    window.vmModalPago.abrir(pago);
  }
}

function eliminarPago(pago_gasto_id) {
  if (!confirm(`¿Eliminar este registro de pago?`)) return;

  axios.post(window.apphost + '/PagoGasto/eliminar', { pago_gasto_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        showToast('🗑️', 'Pago eliminado correctamente');
        cargarPagos();
      }
    })
    .catch(err => console.error(err));
}

document.addEventListener('DOMContentLoaded', () => {
  const elModalPago = document.getElementById('modalPago');
  if (elModalPago) {
    modalPagoInstance = new bootstrap.Modal(elModalPago);
  }

  inicializarVueModalPago();

  const btnNuevoPago = document.getElementById('btnNuevoPago');
  if (btnNuevoPago) {
    btnNuevoPago.addEventListener('click', () => abrirModalEditarPago());
  }

  const btnHeaderNuevoPago = document.getElementById('btnHeaderNuevoPago');
  if (btnHeaderNuevoPago) {
    btnHeaderNuevoPago.addEventListener('click', () => abrirModalEditarPago());
  }

  const inputFI = document.getElementById('filtroFechaInicio');
  if (inputFI) {
    inputFI.addEventListener('change', cargarPagos);
  }

  const inputFF = document.getElementById('filtroFechaFin');
  if (inputFF) {
    inputFF.addEventListener('change', cargarPagos);
  }

  const selGasto = document.getElementById('filtroGastoSelect');
  if (selGasto) {
    selGasto.addEventListener('change', cargarPagos);
  }

  const btnLimpiar = document.getElementById('btnLimpiarFiltrosPagos');
  if (btnLimpiar) {
    btnLimpiar.addEventListener('click', () => {
      if (inputFI) inputFI.value = '';
      if (inputFF) inputFF.value = '';
      if (selGasto) selGasto.value = '0';
      cargarPagos();
    });
  }

  const btnRecargar = document.getElementById('btnRecargarTodo');
  if (btnRecargar) {
    btnRecargar.addEventListener('click', () => {
      cargarGastos(() => cargarPagos());
    });
  }

  cargarGastos(() => cargarPagos());
});
// =========================================================================
// 01. ESTADO GLOBAL E INSTANCIAS DE MODALES Y TOAST
// =========================================================================

let estado = {
  gastos: [],
  pagos: [],
  soloActivos: false,
  filtroGastoId: 0,
  filtroTextoGasto: ''
};

let modalGastoInstance = null;
let modalPagoInstance = null;
let toastInstance = null;
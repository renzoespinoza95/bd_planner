// =========================================================================
// 02. HELPERS VISUALES, FECHAS Y TOASTS
// =========================================================================

function showToast(emoji, message) {
  const toastEl = document.getElementById('appToast');
  const toastBody = document.getElementById('toastMessage');
  if (toastBody) {
    toastBody.innerHTML = `<span class="me-2 fs-5">${emoji}</span> ${message}`;
  }

  if (!toastInstance && toastEl) {
    toastInstance = new bootstrap.Toast(toastEl, { delay: 3000 });
  }
  if (toastInstance) {
    toastInstance.show();
  }
}

function formatearMoneda(monto) {
  return parseFloat(monto || 0).toLocaleString('es-PE', {
    style: 'currency',
    currency: 'PEN'
  });
}

// Convierte fecha "YYYY-MM-DD" a formato "DD/MM/YYYY"
function formatearFechaDMY(fechaStr) {
  if (!fechaStr) return '';
  const partes = String(fechaStr).split('-');
  if (partes.length !== 3) return fechaStr;
  const [anio, mes, dia] = partes;
  return `${dia}/${mes}/${anio}`;
}

// Calcula cuántos días faltan para la fecha de término (fecha_fin)
function calcularDiasRestantes(fechaFinStr) {
  if (!fechaFinStr) return { dias: 0, texto: '', clase: '' };

  const partes = String(fechaFinStr).split('-');
  if (partes.length !== 3) return { dias: 0, texto: '', clase: '' };

  const fin = new Date(parseInt(partes[0], 10), parseInt(partes[1], 10) - 1, parseInt(partes[2], 10));
  const hoy = new Date();
  hoy.setHours(0, 0, 0, 0);

  const msPorDia = 1000 * 60 * 60 * 24;
  const difDias = Math.round((fin.getTime() - hoy.getTime()) / msPorDia);

  if (difDias > 1) {
    return { dias: difDias, texto: `Faltan ${difDias} días para fin`, clase: 'badge-futuro' };
  } else if (difDias === 1) {
    return { dias: difDias, texto: 'Falta 1 día para fin', clase: 'badge-futuro' };
  } else if (difDias === 0) {
    return { dias: 0, texto: 'Fin vence hoy', clase: 'badge-hoy' };
  } else {
    const vencidos = Math.abs(difDias);
    return { dias: difDias, texto: `Fin venció hace ${vencidos} d`, clase: 'badge-vencido' };
  }
}

// Calcula cuántos días faltan para que cumpla el mes según la misma fecha de inicio
function calcularDiasParaCumplirMes(fechaInicioStr) {
  if (!fechaInicioStr) return { dias: 0, texto: '', clase: '' };

  const partes = String(fechaInicioStr).split('-');
  if (partes.length !== 3) return { dias: 0, texto: '', clase: '' };

  const diaInicio = parseInt(partes[2], 10);
  const mesInicio = parseInt(partes[1], 10) - 1;
  const anioInicio = parseInt(partes[0], 10);

  const hoy = new Date();
  hoy.setHours(0, 0, 0, 0);

  // Proyectar al mismo día del mes actual
  let proximoCumpleMes = new Date(hoy.getFullYear(), hoy.getMonth(), diaInicio);

  // Si en el mes actual ese día no existe (ej. 31 en mes de 30 días), ajustar al último día
  const diasEnMesActual = new Date(hoy.getFullYear(), hoy.getMonth() + 1, 0).getDate();
  if (diaInicio > diasEnMesActual) {
    proximoCumpleMes = new Date(hoy.getFullYear(), hoy.getMonth(), diasEnMesActual);
  }

  // Si ya pasó en este mes, proyectar al mes siguiente
  if (proximoCumpleMes.getTime() < hoy.getTime()) {
    const diasEnMesSig = new Date(hoy.getFullYear(), hoy.getMonth() + 2, 0).getDate();
    const diaAjustado = Math.min(diaInicio, diasEnMesSig);
    proximoCumpleMes = new Date(hoy.getFullYear(), hoy.getMonth() + 1, diaAjustado);
  }

  const msPorDia = 1000 * 60 * 60 * 24;
  const difDias = Math.round((proximoCumpleMes.getTime() - hoy.getTime()) / msPorDia);

  if (difDias === 0) {
    return { dias: 0, texto: 'Cumple mes hoy 🎉', clase: 'badge-hoy' };
  } else if (difDias === 1) {
    return { dias: 1, texto: 'Falta 1 día para cumplir mes', clase: 'badge-mes' };
  } else {
    return { dias: difDias, texto: `Faltan ${difDias} días para cumplir mes`, clase: 'badge-mes' };
  }
}
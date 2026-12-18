// =========================================================================
// 04. GUARDADO DE PESTAÑAS (INDIVIDUAL, MASIVO Y METADATOS)
// =========================================================================

function editarTabActual() {
  const currentTab = state.tabs.find(t => t.id === state.activeTabId);
  if (!currentTab) {
    showToast('⚠️', 'No hay ninguna pestaña activa para editar.');
    return;
  }
  abrirModalEditarTab(currentTab);
}

function abrirModalEditarTab(tab) {
  modoEdicionIndividual = true;
  tabPendienteActual = tab;

  if (tab.id === state.activeTabId) {
    tab.content = editor.value;
  }

  lblTabActualPrompt.textContent = `Editando metadatos de la pestaña "${tab.title}":`;
  txtNuevoTabDesc01.value = tab.title || '';
  selNuevoTabTipo.value = tab.tipo_clip || '';

  modalNuevoTabInfoInstance.show();
  setTimeout(() => txtNuevoTabDesc01.focus(), 400);
}

function guardarTodosLosTabs() {
  const currentTab = state.tabs.find(t => t.id === state.activeTabId);
  if (currentTab) {
    currentTab.content = editor.value;
  }

  modoEdicionIndividual = false;

  tabsPendientesPorNombrar = state.tabs.filter(t => {
    const esNombrePorDefecto = /^nuevo00\d+\.txt$/i.test(t.title.trim()) || t.title.trim() === '';
    const tieneContenido = (t.content || '').trim().length > 0;
    return esNombrePorDefecto && tieneContenido;
  });

  if (tabsPendientesPorNombrar.length > 0) {
    procesarSiguienteTabPendiente();
  } else {
    ejecutarGuardadoBackend();
  }
}

function procesarSiguienteTabPendiente() {
  if (tabsPendientesPorNombrar.length === 0) {
    modalNuevoTabInfoInstance.hide();
    ejecutarGuardadoBackend();
    return;
  }

  tabPendienteActual = tabsPendientesPorNombrar.shift();
  lblTabActualPrompt.textContent = `Tab: "${tabPendienteActual.title}". Asigna un nombre y tipo antes de guardar:`;
  txtNuevoTabDesc01.value = '';
  selNuevoTabTipo.value = tabPendienteActual.tipo_clip || '';

  modalNuevoTabInfoInstance.show();
  setTimeout(() => txtNuevoTabDesc01.focus(), 400);
}

btnConfirmarGuardarTab.addEventListener('click', () => {
  const desc01 = txtNuevoTabDesc01.value.trim();
  const tipoId = selNuevoTabTipo.value;

  if (!desc01) {
    showToast('⚠️', 'Por favor ingresa un nombre para el clip.');
    txtNuevoTabDesc01.focus();
    return;
  }

  if (!tipoId) {
    showToast('⚠️', 'Por favor selecciona un Tipo de Clip.');
    selNuevoTabTipo.focus();
    return;
  }

  if (tabPendienteActual) {
    tabPendienteActual.title = desc01;
    tabPendienteActual.tipo_clip = parseInt(tipoId, 10);
    if (tabPendienteActual.id === state.activeTabId) {
      tabPendienteActual.content = editor.value;
    }
    renderTabs();
  }

  if (modoEdicionIndividual) {
    modalNuevoTabInfoInstance.hide();
    guardarTabIndividualBackend(tabPendienteActual);
  } else {
    procesarSiguienteTabPendiente();
  }
});

btnOmitirGuardarTab.addEventListener('click', () => {
  modalNuevoTabInfoInstance.hide();
  if (!modoEdicionIndividual) {
    procesarSiguienteTabPendiente();
  }
});

function guardarTabIndividualBackend(tab) {
  const payload = [{
    clip_id: tab.clip_id ? parseInt(tab.clip_id, 10) : 0,
    desc01: tab.title,
    tipo_pmt_id: tab.tipo_clip ? parseInt(tab.tipo_clip, 10) : null,
    prompt: tab.content
  }];

  btnFloatingSave.disabled = true;
  const iconoOriginal = btnFloatingSave.innerHTML;
  btnFloatingSave.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

  axios.post(window.apphost + '/WHOO/guardarTabs', payload)
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        if (Array.isArray(res.data.procesados) && res.data.procesados[0]) {
          if (res.data.procesados[0].accion === 'creado') {
            tab.clip_id = res.data.procesados[0].clip_id;
          }
        }
        renderTabs();
        showToast('💾', `¡Clip "${tab.title}" guardado correctamente!`);
      } else {
        showToast('❌', 'Error al guardar: ' + (res.data.msg || 'Respuesta inválida'));
      }
    })
    .catch(err => {
      console.error('Error en /WHOO/guardarTabs:', err);
      showToast('❌', 'Ocurrió un error al guardar en el servidor.');
    })
    .finally(() => {
      btnFloatingSave.disabled = false;
      btnFloatingSave.innerHTML = iconoOriginal;
    });
}

function ejecutarGuardadoBackend() {
  const tabsParaGuardar = state.tabs.filter(t => (t.content && t.content.trim()) || t.clip_id);

  if (tabsParaGuardar.length === 0) {
    showToast('ℹ️', 'No hay contenido en las pestañas para guardar.');
    return;
  }

  const payload = tabsParaGuardar.map(t => ({
    clip_id: t.clip_id ? parseInt(t.clip_id, 10) : 0,
    desc01: t.title,
    tipo_pmt_id: t.tipo_clip ? parseInt(t.tipo_clip, 10) : null,
    prompt: t.content
  }));

  btnFloatingSave.disabled = true;
  const iconoOriginal = btnFloatingSave.innerHTML;
  btnFloatingSave.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';

  axios.post(window.apphost + '/WHOO/guardarTabs', payload)
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        if (Array.isArray(res.data.procesados)) {
          res.data.procesados.forEach((proc, idx) => {
            if (proc.accion === 'creado' && tabsParaGuardar[idx]) {
              tabsParaGuardar[idx].clip_id = proc.clip_id;
            }
          });
        }
        showToast('💾', '¡Pestañas guardadas correctamente!');
      } else {
        showToast('❌', 'Error al guardar: ' + (res.data.msg || 'Respuesta inválida'));
      }
    })
    .catch(err => {
      console.error('Error en /WHOO/guardarTabs:', err);
      showToast('❌', 'Ocurrió un error al guardar en el servidor.');
    })
    .finally(() => {
      btnFloatingSave.disabled = false;
      btnFloatingSave.innerHTML = iconoOriginal;
      renderTabs();
    });
}

btnFloatingEdit.addEventListener('click', editarTabActual);
btnFloatingSave.addEventListener('click', guardarTodosLosTabs);

window.addEventListener('keydown', (e) => {
  if (e.key === 'F4') {
    e.preventDefault();
    guardarTodosLosTabs();
  }
});
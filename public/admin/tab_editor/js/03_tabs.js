// =========================================================================
// 03. GESTIÓN Y CICLO DE VIDA DE PESTAÑAS (DRAG & DROP, SELECT, ADD, CLOSE, CLOSE ALL, CLONE)
// =========================================================================

function getTabIconHtml(tipo_clip) {
  const id = parseInt(tipo_clip, 10);
  if (id === 50) {
    return `<span class="tab-icon" title="Flow">🎬</span>`;
  } else if (id === 51 || id === 52) {
    return `<span class="tab-icon" title="Imagen/Storyboard">🖼️</span>`;
  } else if (id === 53) {
    return `<span class="tab-icon" title="Chiste">😊</span>`;
  }
  return `<i class="bi bi-file-earmark-code tab-icon" style="color:#00ff66;"></i>`;
}

function renderTabs() {
  tabsContainer.innerHTML = '';
  state.tabs.forEach(tab => {
    const tabEl = document.createElement('div');
    tabEl.className = `tab-item ${tab.id === state.activeTabId ? 'active' : ''}`;
    tabEl.setAttribute('draggable', 'true');
    tabEl.dataset.id = tab.id;

    const iconHtml = getTabIconHtml(tab.tipo_clip);

    tabEl.innerHTML = `
      ${iconHtml}
      <span class="tab-title-text">${tab.title}</span>
      <i class="bi bi-x btn-close-tab" data-id="${tab.id}" title="Cerrar pestaña"></i>
    `;

    tabEl.addEventListener('click', (e) => {
      if (e.target.classList.contains('btn-close-tab')) {
        e.stopPropagation();
        closeTab(tab.id);
        return;
      }
      selectTab(tab.id);
    });

    tabEl.addEventListener('dragstart', (e) => {
      draggedTabId = tab.id;
      tabEl.classList.add('dragging');
      e.dataTransfer.effectAllowed = 'move';
    });

    tabEl.addEventListener('dragend', () => {
      tabEl.classList.remove('dragging');
      document.querySelectorAll('.tab-item').forEach(el => el.classList.remove('drag-over'));
    });

    tabEl.addEventListener('dragover', (e) => {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      if (tab.id !== draggedTabId) {
        tabEl.classList.add('drag-over');
      }
    });

    tabEl.addEventListener('dragleave', () => {
      tabEl.classList.remove('drag-over');
    });

    tabEl.addEventListener('drop', (e) => {
      e.preventDefault();
      tabEl.classList.remove('drag-over');
      if (!draggedTabId || draggedTabId === tab.id) return;

      const fromIndex = state.tabs.findIndex(t => t.id === draggedTabId);
      const toIndex = state.tabs.findIndex(t => t.id === tab.id);

      if (fromIndex !== -1 && toIndex !== -1) {
        const [movedTab] = state.tabs.splice(fromIndex, 1);
        state.tabs.splice(toIndex, 0, movedTab);
        renderTabs();
      }
    });

    tabsContainer.appendChild(tabEl);
  });
}

function selectTab(id) {
  const currentTab = state.tabs.find(t => t.id === state.activeTabId);
  if (currentTab) {
    currentTab.content = editor.value;
  }

  state.activeTabId = id;
  const targetTab = state.tabs.find(t => t.id === id);
  if (targetTab) {
    editor.value = targetTab.content || '';
  } else {
    editor.value = '';
  }

  renderTabs();
  updateLineNumbers();

  editor.scrollTop = 0;
  lineNumbers.scrollTop = 0;
  editor.focus();

  if (typeof cargarImagenesDelTabActivo === 'function') {
    cargarImagenesDelTabActivo();
  }
}

function addTab(title = null, content = '', clip_id = null, tipo_clip = null) {
  const currentTab = state.tabs.find(t => t.id === state.activeTabId);
  if (currentTab) {
    currentTab.content = editor.value;
  }

  const newId = String(state.nextId++);
  const newTab = {
    id: newId,
    clip_id: clip_id,
    tipo_clip: tipo_clip,
    title: title || `nuevo00${newId}.txt`,
    content: content
  };

  state.tabs.push(newTab);
  selectTab(newId);

  if (tabsContainer) {
    setTimeout(() => {
      tabsContainer.scrollLeft = tabsContainer.scrollWidth;
    }, 50);
  }
}

function clonarTabActual() {
  const currentTab = state.tabs.find(t => t.id === state.activeTabId);
  if (!currentTab) {
    showToast('⚠️', 'No hay ninguna pestaña activa para clonar.');
    return;
  }

  currentTab.content = editor.value;

  const codigoRandom = typeof generarCodigoRandom6 === 'function' 
    ? generarCodigoRandom6() 
    : Math.random().toString(36).substring(2, 8);

  addTab(codigoRandom, currentTab.content || '', null, currentTab.tipo_clip || null);
  showToast('📋', `Pestaña clonada como "${codigoRandom}". Presiona Guardar para registrarla.`);
}

function closeTab(id) {
  const index = state.tabs.findIndex(t => t.id === id);
  if (index === -1) return;

  state.tabs = state.tabs.filter(t => t.id !== id);

  if (state.tabs.length === 0) {
    state.activeTabId = null;
    editor.value = '';
    renderTabs();
    updateLineNumbers();
    return;
  }

  if (state.activeTabId === id) {
    const newActiveIndex = index > 0 ? index - 1 : 0;
    selectTab(state.tabs[newActiveIndex].id);
  } else {
    renderTabs();
  }
}

function closeAllTabs() {
  if (state.tabs.length === 0) return;

  if (confirm('¿Deseas cerrar todas las pestañas abiertas? Los cambios no guardados se perderán.')) {
    state.tabs = [];
    state.activeTabId = null;
    editor.value = '';
    renderTabs();
    updateLineNumbers();
    if (typeof cargarImagenesDelTabActivo === 'function') {
      cargarImagenesDelTabActivo();
    }
    showToast('🧹', 'Todas las pestañas han sido cerradas.');
  }
}

if (btnAddTab) {
  btnAddTab.addEventListener('click', () => addTab());
}

if (btnFloatingCopyTab) {
  btnFloatingCopyTab.addEventListener('click', clonarTabActual);
}

const btnCloseAll = document.getElementById('btnCloseAllTabs');
if (btnCloseAll) {
  btnCloseAll.addEventListener('click', closeAllTabs);
}
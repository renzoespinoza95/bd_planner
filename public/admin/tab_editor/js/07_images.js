// =========================================================================
// 07. GESTIÓN DE IMÁGENES (CARRUSEL HORIZONTAL, DROP, CLIC-PASTE Y CLIPBOARD)
// =========================================================================

let listaImagenesActuales = [];
let draggedImgId = null;

function getImgsThumbList() {
  return document.getElementById('imgsThumbList');
}

function cargarImagenesDelTabActivo() {
  const container = getImgsThumbList();
  if (!container) return;

  container.innerHTML = '';
  listaImagenesActuales = [];

  const tabActual = state.tabs.find(t => t.id === state.activeTabId);
  const clip_id = tabActual ? parseInt(tabActual.clip_id, 10) : 0;

  if (!clip_id || clip_id <= 0) {
    container.innerHTML = `
      <div class="text-center p-3 text-muted" style="font-size: 11px; margin: auto;">
        Guarda la pestaña primero para adjuntar imágenes.
      </div>
    `;
    return;
  }

  axios.post(window.apphost + '/ModImg/listar', { clip_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        listaImagenesActuales = res.data.data || [];
        renderizarMiniaturas();
      }
    })
    .catch(err => {
      console.error('Error al listar imágenes:', err);
    });
}

function renderizarMiniaturas() {
  const container = getImgsThumbList();
  if (!container) return;

  container.innerHTML = '';

  if (listaImagenesActuales.length === 0) {
    container.innerHTML = `
      <div class="text-center p-3 text-muted" style="font-size: 11px; margin: auto;">
        Sin imágenes adjuntas. Haz clic arriba para pegar o arrastra una aquí.
      </div>
    `;
    return;
  }

  listaImagenesActuales.forEach(imgData => {
    const item = document.createElement('div');
    item.className = 'thumb-item';
    item.setAttribute('draggable', 'true');
    item.dataset.id = imgData.mod_img_id;
    item.dataset.ruta = imgData.ruta;

    const urlVisual = window.location.origin + '/44/' + imgData.nombre_archivo;

    item.innerHTML = `
      <button type="button" class="btn-thumb-copy" title="Copiar imagen al portapapeles">
        <i class="bi bi-copy"></i>
      </button>
      <img src="${urlVisual}" alt="${imgData.nombre_archivo}" loading="lazy">
      <button type="button" class="btn-thumb-delete" title="Eliminar imagen">
        <i class="bi bi-trash-fill"></i>
      </button>
    `;

    item.addEventListener('click', (e) => {
      if (e.target.closest('.btn-thumb-delete') || e.target.closest('.btn-thumb-copy')) return;
      if (!e.ctrlKey && !e.shiftKey) {
        document.querySelectorAll('.thumb-item').forEach(el => {
          if (el !== item) el.classList.remove('selected');
        });
      }
      item.classList.toggle('selected');
    });

    const btnCopy = item.querySelector('.btn-thumb-copy');
    btnCopy.addEventListener('click', (e) => {
      e.stopPropagation();
      copiarImagenAlPortapapeles(urlVisual, imgData.nombre_archivo);
    });

    const btnDel = item.querySelector('.btn-thumb-delete');
    btnDel.addEventListener('click', (e) => {
      e.stopPropagation();
      eliminarImagen(imgData.mod_img_id, imgData.nombre_archivo);
    });

    item.addEventListener('dragstart', (e) => {
      draggedImgId = imgData.mod_img_id;
      item.classList.add('dragging');

      const seleccionados = Array.from(document.querySelectorAll('.thumb-item.selected'));
      let rutasExportar = [];

      if (seleccionados.length > 0 && item.classList.contains('selected')) {
        rutasExportar = seleccionados.map(el => el.dataset.ruta);
      } else {
        rutasExportar = [imgData.ruta];
      }

      const textoRutas = rutasExportar.join('\n');
      e.dataTransfer.setData('text/plain', textoRutas);
      e.dataTransfer.setData('text/uri-list', urlVisual);
      e.dataTransfer.effectAllowed = 'copyMove';
    });

    item.addEventListener('dragend', () => {
      item.classList.remove('dragging');
      document.querySelectorAll('.thumb-item').forEach(el => el.classList.remove('drag-over'));
    });

    item.addEventListener('dragover', (e) => {
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      if (imgData.mod_img_id !== draggedImgId) {
        item.classList.add('drag-over');
      }
    });

    item.addEventListener('dragleave', () => {
      item.classList.remove('drag-over');
    });

    item.addEventListener('drop', (e) => {
      e.preventDefault();
      item.classList.remove('drag-over');
      if (!draggedImgId || draggedImgId === imgData.mod_img_id) return;

      const fromIndex = listaImagenesActuales.findIndex(x => x.mod_img_id == draggedImgId);
      const toIndex = listaImagenesActuales.findIndex(x => x.mod_img_id == imgData.mod_img_id);

      if (fromIndex !== -1 && toIndex !== -1) {
        const [moved] = listaImagenesActuales.splice(fromIndex, 1);
        listaImagenesActuales.splice(toIndex, 0, moved);

        renderizarMiniaturas();
        guardarOrdenEnBackend();
      }
    });

    container.appendChild(item);
  });
}

async function copiarImagenAlPortapapeles(urlVisual, nombreArchivo) {
  try {
    showToast('⏳', 'Copiando imagen al portapapeles...');
    
    const response = await fetch(urlVisual);
    const blob = await response.blob();

    const imgBitmap = await createImageBitmap(blob);
    const canvas = document.createElement('canvas');
    canvas.width = imgBitmap.width;
    canvas.height = imgBitmap.height;
    const ctx = canvas.getContext('2d');
    ctx.drawImage(imgBitmap, 0, 0);

    canvas.toBlob(async (pngBlob) => {
      if (!pngBlob) {
        showToast('❌', 'No se pudo generar la imagen para copiar.');
        return;
      }

      await navigator.clipboard.write([
        new ClipboardItem({
          'image/png': pngBlob
        })
      ]);

      showToast('📋', `¡Imagen "${nombreArchivo}" copiada al portapapeles!`);
    }, 'image/png');

  } catch (err) {
    console.error('Error al copiar imagen al portapapeles:', err);
    showToast('❌', 'Error al copiar la imagen al portapapeles.');
  }
}

function guardarOrdenEnBackend() {
  const ordenes = listaImagenesActuales.map((item, idx) => ({
    mod_img_id: item.mod_img_id,
    orden: idx + 1
  }));

  axios.post(window.apphost + '/ModImg/ordenar', { ordenes })
    .catch(err => console.error('Error al ordenar imágenes:', err));
}

function eliminarImagen(mod_img_id, nombre_archivo) {
  if (!confirm(`¿Eliminar la imagen ${nombre_archivo}?`)) return;

  axios.post(window.apphost + '/ModImg/eliminar', { mod_img_id })
    .then(res => {
      if (res.data && res.data.status === 'ok') {
        showToast('🗑️', 'Imagen eliminada.');
        listaImagenesActuales = listaImagenesActuales.filter(x => x.mod_img_id != mod_img_id);
        renderizarMiniaturas();
      } else {
        showToast('❌', 'No se pudo eliminar la imagen.');
      }
    })
    .catch(err => {
      console.error(err);
      showToast('❌', 'Error al eliminar imagen.');
    });
}

async function pegarImagenDesdeClipboardClick() {
  if (!navigator.clipboard || !navigator.clipboard.read) {
    showToast('⚠️', 'Usa CTRL + V para pegar la imagen.');
    return;
  }

  try {
    const clipboardItems = await navigator.clipboard.read();
    let procesada = false;

    for (const item of clipboardItems) {
      for (const type of item.types) {
        if (type.startsWith('image/')) {
          const blob = await item.getType(type);
          const reader = new FileReader();
          reader.onload = function (e) {
            subirImagenBase64(e.target.result);
          };
          reader.readAsDataURL(blob);
          procesada = true;
          break;
        }
      }
      if (procesada) break;
    }

    if (!procesada) {
      showToast('⚠️', 'No hay ninguna imagen en el portapapeles. Copia una primero.');
    }
  } catch (err) {
    console.warn('Error leyendo portapapeles por clic:', err);
    showToast('⚠️', 'Permiso denegado por el navegador. Usa CTRL + V directamente.');
  }
}

function procesarListaDeArchivos(files) {
  if (!files || files.length === 0) return;

  const imagenes = Array.from(files).filter(f => f.type.startsWith('image/'));
  if (imagenes.length === 0) {
    showToast('⚠️', 'El archivo arrastrado no es una imagen válida.');
    return;
  }

  imagenes.forEach(archivo => {
    const reader = new FileReader();
    reader.onload = function (event) {
      subirImagenBase64(event.target.result);
    };
    reader.readAsDataURL(archivo);
  });
}

function subirImagenBase64(base64Data) {
  const tabActual = state.tabs.find(t => t.id === state.activeTabId);
  const clip_id = tabActual ? parseInt(tabActual.clip_id, 10) : 0;

  if (!clip_id || clip_id <= 0) {
    showToast('⚠️', 'Guarda el clip antes de adjuntar imágenes.');
    return;
  }

  showToast('⏳', 'Subiendo y guardando imagen (700px JPG)...');

  axios.post(window.apphost + '/ModImg/subir', {
    clip_id: clip_id,
    imagen_base64: base64Data
  })
  .then(res => {
    if (res.data && res.data.status === 'ok') {
      showToast('📸', 'Imagen guardada correctamente.');
      listaImagenesActuales.push(res.data.data);
      renderizarMiniaturas();

      const container = getImgsThumbList();
      if (container) {
        setTimeout(() => {
          container.scrollLeft = container.scrollWidth;
        }, 100);
      }
    } else {
      showToast('❌', res.data.msg || 'Error al guardar la imagen.');
    }
  })
  .catch(err => {
    console.error(err);
    showToast('❌', 'Error al subir la imagen.');
  });
}

document.addEventListener('DOMContentLoaded', () => {
  const btnTrigger = document.getElementById('btnPasteImgTrigger');
  const btnPrev = document.getElementById('btnCarouselPrev');
  const btnNext = document.getElementById('btnCarouselNext');

  if (btnPrev) {
    btnPrev.addEventListener('click', () => {
      const container = getImgsThumbList();
      if (container) container.scrollLeft -= 200;
    });
  }

  if (btnNext) {
    btnNext.addEventListener('click', () => {
      const container = getImgsThumbList();
      if (container) container.scrollLeft += 200;
    });
  }

  if (btnTrigger) {
    btnTrigger.addEventListener('click', (e) => {
      e.preventDefault();
      pegarImagenDesdeClipboardClick();
    });

    btnTrigger.addEventListener('dragover', (e) => {
      e.preventDefault();
      e.stopPropagation();
      btnTrigger.classList.add('dragover');
    });

    btnTrigger.addEventListener('dragleave', (e) => {
      e.preventDefault();
      e.stopPropagation();
      btnTrigger.classList.remove('dragover');
    });

    btnTrigger.addEventListener('drop', (e) => {
      e.preventDefault();
      e.stopPropagation();
      btnTrigger.classList.remove('dragover');

      if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
        procesarListaDeArchivos(e.dataTransfer.files);
      }
    });
  }

  window.addEventListener('paste', (e) => {
    const clipboardData = e.clipboardData || window.clipboardData;
    if (!clipboardData) return;

    if (clipboardData.files && clipboardData.files.length > 0) {
      e.preventDefault();
      procesarListaDeArchivos(clipboardData.files);
      return;
    }

    if (clipboardData.items) {
      for (let i = 0; i < clipboardData.items.length; i++) {
        if (clipboardData.items[i].type.startsWith('image/')) {
          const file = clipboardData.items[i].getAsFile();
          if (file) {
            e.preventDefault();
            procesarListaDeArchivos([file]);
            break;
          }
        }
      }
    }
  });
});
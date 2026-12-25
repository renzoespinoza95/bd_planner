// =========================================================================
// 07. GESTIÓN DE IMÁGENES EN VUE 2 STANDALONE + AXIOS + FLASK (/tk_guardar_img)
// =========================================================================

let sidebarImgsVue = null;

document.addEventListener('DOMContentLoaded', () => {
  const elSidebar = document.getElementById('appSidebarImgs');
  if (!elSidebar) return;

  sidebarImgsVue = new Vue({
    el: '#appSidebarImgs',
    data: {
      clipId: 0,
      imagenes: [],
      selectedIds: [],
      cargandoLista: false,
      subiendo: false,
      estadoSubida: 'Subiendo...',
      isDraggingOver: false,
      draggedImgId: null,
      dragOverImgId: null,
      visorIndex: null
    },
    computed: {
      imagenVisorActual() {
        if (this.visorIndex === null || this.visorIndex < 0 || this.visorIndex >= this.imagenes.length) {
          return null;
        }
        return this.imagenes[this.visorIndex];
      }
    },
    mounted() {
      if (this.$refs.lightboxOverlay && this.$refs.lightboxOverlay.parentNode !== document.body) {
        document.body.appendChild(this.$refs.lightboxOverlay);
      }
      window.addEventListener('paste', this.onWindowPaste);
      window.addEventListener('keydown', this.onVisorKeydown);
    },
    beforeDestroy() {
      if (this.$refs.lightboxOverlay && this.$refs.lightboxOverlay.parentNode === document.body) {
        document.body.removeChild(this.$refs.lightboxOverlay);
      }
      window.removeEventListener('paste', this.onWindowPaste);
      window.removeEventListener('keydown', this.onVisorKeydown);
    },
    methods: {
      getUrlVisual(imgData) {
        const ruta = (imgData && imgData.ruta) ? String(imgData.ruta) : '';
        if (/^https?:\/\//i.test(ruta)) {
          return ruta;
        }
        return window.location.origin + '/44/' + imgData.nombre_archivo;
      },

      cargarDelTabActivo() {
        this.imagenes = [];
        this.selectedIds = [];
        this.visorIndex = null;

        const tabActual = state.tabs.find(t => t.id === state.activeTabId);
        const id = tabActual ? parseInt(tabActual.clip_id, 10) : 0;
        this.clipId = (id && id > 0) ? id : 0;

        if (!this.clipId) return;

        this.cargandoLista = true;
        axios.post(window.apphost + '/ModImg/listar', { clip_id: this.clipId })
          .then(res => {
            if (res.data && res.data.status === 'ok') {
              this.imagenes = res.data.data || [];
            }
          })
          .catch(err => {
            console.error('Error al listar imágenes:', err);
          })
          .finally(() => {
            this.cargandoLista = false;
          });
      },

      scrollCarrusel(deltaY) {
        const lista = this.$refs.thumbList;
        if (lista) {
          lista.scrollTop += deltaY;
        }
      },

      onThumbClick(e, index, imgData) {
        if (e.ctrlKey || e.shiftKey) {
          this.toggleSeleccion(e, imgData);
          return;
        }
        this.abrirVisor(index);
      },

      abrirVisor(index) {
        if (index >= 0 && index < this.imagenes.length) {
          this.visorIndex = index;
        }
      },

      cerrarVisor() {
        this.visorIndex = null;
      },

      visorAnterior() {
        if (this.imagenes.length <= 1 || this.visorIndex === null) return;
        this.visorIndex = (this.visorIndex - 1 + this.imagenes.length) % this.imagenes.length;
      },

      visorSiguiente() {
        if (this.imagenes.length <= 1 || this.visorIndex === null) return;
        this.visorIndex = (this.visorIndex + 1) % this.imagenes.length;
      },

      onVisorKeydown(e) {
        if (this.visorIndex === null) return;

        if (e.key === 'Escape') {
          e.preventDefault();
          this.cerrarVisor();
        } else if (e.key === 'ArrowLeft') {
          e.preventDefault();
          this.visorAnterior();
        } else if (e.key === 'ArrowRight') {
          e.preventDefault();
          this.visorSiguiente();
        }
      },

      onDragOver(e) {
        if (this.draggedImgId) return;
        this.isDraggingOver = true;
      },

      onDragLeave(e) {
        if (!e.currentTarget.contains(e.relatedTarget)) {
          this.isDraggingOver = false;
        }
      },

      async onDrop(e) {
        this.isDraggingOver = false;
        if (this.draggedImgId) return;

        const dt = e.dataTransfer;
        if (!dt) return;

        if (dt.files && dt.files.length > 0) {
          await this.procesarArchivos(dt.files);
          return;
        }

        const uriList = dt.getData('text/uri-list') || dt.getData('text/plain') || '';
        if (/^https?:\/\//i.test(uriList.trim())) {
          await this.descargarYSubirDesdeUrl(uriList.trim());
        }
      },

      async onWindowPaste(e) {
        const clipboardData = e.clipboardData || window.clipboardData;
        if (!clipboardData) return;

        if (clipboardData.files && clipboardData.files.length > 0) {
          const hayImagen = Array.from(clipboardData.files).some(f => f.type.startsWith('image/'));
          if (hayImagen) {
            e.preventDefault();
            await this.procesarArchivos(clipboardData.files);
            return;
          }
        }

        if (clipboardData.items) {
          for (let i = 0; i < clipboardData.items.length; i++) {
            const item = clipboardData.items[i];
            if (item.type && item.type.startsWith('image/')) {
              const file = item.getAsFile();
              if (file) {
                e.preventDefault();
                await this.procesarArchivos([file]);
                break;
              }
            }
          }
        }
      },

      async pegarDesdeClipboard() {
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
                const ext = type.split('/')[1] || 'png';
                const file = new File([blob], `clipboard_${Date.now()}.${ext}`, { type });
                await this.procesarArchivos([file]);
                procesada = true;
                break;
              }
            }
            if (procesada) break;
          }

          if (!procesada) {
            showToast('⚠️', 'No hay ninguna imagen en el portapapeles.');
          }
        } catch (err) {
          console.warn('Error leyendo portapapeles por clic:', err);
          showToast('⚠️', 'Permiso denegado por el navegador. Usa CTRL + V.');
        }
      },

      async descargarYSubirDesdeUrl(imageUrl) {
        try {
          const resp = await fetch(imageUrl);
          const blob = await resp.blob();
          if (!blob.type.startsWith('image/')) {
            showToast('⚠️', 'El elemento arrastrado no es una imagen válida.');
            return;
          }
          const ext = blob.type.split('/')[1] || 'jpg';
          const file = new File([blob], `web_${Date.now()}.${ext}`, { type: blob.type });
          await this.procesarArchivos([file]);
        } catch (err) {
          console.error('No se pudo leer la imagen externa:', err);
          showToast('⚠️', 'Descarga la imagen o cópiala (CTRL+C) y pégala aquí.');
        }
      },

      async procesarArchivos(files) {
        if (!this.clipId || this.clipId <= 0) {
          showToast('⚠️', 'Guarda la pestaña primero para adjuntar imágenes.');
          return;
        }

        const imagenesValidas = Array.from(files).filter(f => f.type && f.type.startsWith('image/'));
        if (imagenesValidas.length === 0) {
          showToast('⚠️', 'El archivo arrastrado no es una imagen válida.');
          return;
        }

        for (const archivo of imagenesValidas) {
          await this.subirArchivoAFlaskYRegistrar(archivo);
        }
      },

      async subirArchivoAFlaskYRegistrar(archivo) {
        this.subiendo = true;
        this.estadoSubida = 'Enviando a Flask...';
        showToast('⏳', 'Subiendo imagen al servidor Flask...');

        try {
          const formData = new FormData();
          formData.append('file', archivo);
          formData.append('subfolder', 'bd_granja/clips');

          const flaskBase = (window.FLASK_URL || 'https://barsi--flaskbarsi--ztw6b8jvgkzn.code.run').replace(/\/+$/, '');

          // 1. Encolar tarea en /tk_guardar_img
          const resEnqueue = await axios.post(`${flaskBase}/tk_guardar_img`, formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
          });

          if (!resEnqueue.data || !resEnqueue.data.ok || !resEnqueue.data.job_id) {
            throw new Error((resEnqueue.data && resEnqueue.data.error) || 'Flask no devolvió job_id');
          }

          const jobId = resEnqueue.data.job_id;
          this.estadoSubida = 'Procesando en Bunny...';

          // 2. Polling en /jobs/result hasta finalizar
          const resultadoJob = await this.esperarResultadoJob(flaskBase, jobId);

          if (!resultadoJob || !resultadoJob.ok || !resultadoJob.url) {
            throw new Error((resultadoJob && resultadoJob.error) || 'Error al procesar imagen en worker');
          }

          // 3. Guardar referencia en MySQL (mod_img) para asociarla al clip_id
          this.estadoSubida = 'Guardando registro...';
          const resBd = await axios.post(window.apphost + '/ModImg/subir', {
            clip_id: this.clipId,
            nombre_archivo: resultadoJob.file,
            url: resultadoJob.url
          });

          if (resBd.data && resBd.data.status === 'ok') {
            this.imagenes.push(resBd.data.data);
            showToast('📸', 'Imagen subida y guardada correctamente.');

            this.$nextTick(() => {
              const lista = this.$refs.thumbList;
              if (lista) {
                lista.scrollTop = lista.scrollHeight;
              }
            });
          } else {
            throw new Error((resBd.data && resBd.data.msg) || 'No se pudo registrar en BD');
          }
        } catch (err) {
          console.error('Error subiendo imagen:', err);
          showToast('❌', err.message || 'Error al subir la imagen.');
        } finally {
          this.subiendo = false;
          this.estadoSubida = 'Subiendo...';
        }
      },

      esperarResultadoJob(flaskBase, jobId, maxIntentos = 40, intervaloMs = 1000) {
        return new Promise((resolve, reject) => {
          let intentos = 0;

          const consultar = async () => {
            intentos++;
            try {
              const res = await axios.get(`${flaskBase}/jobs/result`, {
                params: { job_id: jobId }
              });

              const data = res.data || {};
              if (data.status === 'finished') {
                resolve(data.result);
                return;
              }

              if (data.status === 'failed' || data.status === 'not_found') {
                reject(new Error(data.exc_info || 'La tarea falló en el servidor Flask'));
                return;
              }

              if (intentos >= maxIntentos) {
                reject(new Error('Tiempo de espera agotado procesando la imagen'));
                return;
              }

              setTimeout(consultar, intervaloMs);
            } catch (error) {
              if (intentos >= maxIntentos) {
                reject(error);
              } else {
                setTimeout(consultar, intervaloMs);
              }
            }
          };

          consultar();
        });
      },

      toggleSeleccion(e, imgData) {
        const id = imgData.mod_img_id;
        const idx = this.selectedIds.indexOf(id);
        if (idx === -1) {
          this.selectedIds.push(id);
        } else {
          this.selectedIds.splice(idx, 1);
        }
      },

      onThumbDragStart(e, imgData) {
        this.draggedImgId = imgData.mod_img_id;
        let rutasExportar = [];

        if (this.selectedIds.length > 0 && this.selectedIds.includes(imgData.mod_img_id)) {
          rutasExportar = this.imagenes
            .filter(x => this.selectedIds.includes(x.mod_img_id))
            .map(x => this.getUrlVisual(x));
        } else {
          rutasExportar = [this.getUrlVisual(imgData)];
        }

        e.dataTransfer.setData('text/plain', rutasExportar.join('\n'));
        e.dataTransfer.setData('text/uri-list', this.getUrlVisual(imgData));
        e.dataTransfer.effectAllowed = 'copyMove';
      },

      onThumbDragEnd() {
        this.draggedImgId = null;
        this.dragOverImgId = null;
      },

      onThumbDragOver(imgData) {
        if (this.draggedImgId && imgData.mod_img_id !== this.draggedImgId) {
          this.dragOverImgId = imgData.mod_img_id;
        }
      },

      onThumbDragLeave(imgData) {
        if (this.dragOverImgId === imgData.mod_img_id) {
          this.dragOverImgId = null;
        }
      },

      onThumbDrop(targetImg) {
        this.dragOverImgId = null;
        if (!this.draggedImgId || this.draggedImgId === targetImg.mod_img_id) return;

        const fromIndex = this.imagenes.findIndex(x => x.mod_img_id == this.draggedImgId);
        const toIndex = this.imagenes.findIndex(x => x.mod_img_id == targetImg.mod_img_id);

        if (fromIndex !== -1 && toIndex !== -1) {
          const [moved] = this.imagenes.splice(fromIndex, 1);
          this.imagenes.splice(toIndex, 0, moved);
          this.guardarOrdenEnBackend();
        }
      },

      guardarOrdenEnBackend() {
        const ordenes = this.imagenes.map((item, idx) => ({
          mod_img_id: item.mod_img_id,
          orden: idx + 1
        }));

        axios.post(window.apphost + '/ModImg/ordenar', { ordenes })
          .catch(err => console.error('Error al ordenar imágenes:', err));
      },

      async copiarImagenAlPortapapeles(imgData) {
        const urlVisual = this.getUrlVisual(imgData);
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
              new ClipboardItem({ 'image/png': pngBlob })
            ]);
            showToast('📋', `¡Imagen "${imgData.nombre_archivo}" copiada al portapapeles!`);
          }, 'image/png');
        } catch (err) {
          console.error('Error al copiar imagen al portapapeles:', err);
          if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(urlVisual);
            showToast('🔗', 'URL de la imagen copiada al portapapeles.');
          } else {
            showToast('❌', 'Error al copiar la imagen.');
          }
        }
      },

      eliminarImagen(imgData) {
        if (!confirm(`¿Eliminar la imagen ${imgData.nombre_archivo}?`)) return;

        axios.post(window.apphost + '/ModImg/eliminar', { mod_img_id: imgData.mod_img_id })
          .then(res => {
            if (res.data && res.data.status === 'ok') {
              showToast('🗑️', 'Imagen eliminada.');
              this.imagenes = this.imagenes.filter(x => x.mod_img_id != imgData.mod_img_id);
              this.selectedIds = this.selectedIds.filter(id => id != imgData.mod_img_id);

              if (this.visorIndex !== null) {
                if (this.imagenes.length === 0) {
                  this.visorIndex = null;
                } else if (this.visorIndex >= this.imagenes.length) {
                  this.visorIndex = this.imagenes.length - 1;
                }
              }
            } else {
              showToast('❌', 'No se pudo eliminar la imagen.');
            }
          })
          .catch(err => {
            console.error(err);
            showToast('❌', 'Error al eliminar imagen.');
          });
      }
    }
  });

  if (state && state.activeTabId) {
    sidebarImgsVue.cargarDelTabActivo();
  }
});

// Función global usada por 03_tabs.js al cambiar o cerrar pestañas
function cargarImagenesDelTabActivo() {
  if (sidebarImgsVue) {
    sidebarImgsVue.cargarDelTabActivo();
  }
}

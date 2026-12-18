<style>
  .note-editable { background-color:#B8C2B9;  }
  .input-xxlarge { width: 600px; }
  .note-editor.note-frame { border: 1px solid #ddd; border-radius: 4px; }
  .thumb {
    width: 150px; object-fit: cover; border:1px solid #ddd; border-radius:4px;
  }
  .foto-thumb { max-width:100px; max-height:60px; display:block; border:1px solid #ddd; border-radius:4px; }  
  .sn-holder { margin-top: 8px; }
  .modal .well { max-height: 360px; overflow:auto; }
  .vselect-fix .vs__dropdown-toggle { height: 28px; min-height: 28px; }
  .vselect-fix .vs__selected { line-height: 20px; }
  #taFotoCrear { min-height: 70px; resize: vertical; }
  .clickable { cursor: pointer; }

  #tablaModeloPmt_filter {
    position: relative;
  }

  #tablaModeloPmt_filter input {
    padding-right: 25px;
  }

  .dt-clear-btn:hover {
    color: #000;
  }

  .pill-fav {
    display:inline-block;
    background:#fff6cc;
    color:#333;
    padding:4px 10px;
    border-radius:20px;
    cursor:pointer;
    transition:all .2s ease;
  }

  .pill-fav:hover {
    background:#ffe680;
  }

.badge-actualizado {
  margin-left: 10px;
  font-size: 12px;
  padding: 5px 10px;
  border-radius: 12px;
  color: #000;
  font-weight: bold;
  display: inline-block;
  transition: all 0.2s ease;
}

/* 🎨 COLORES */
.badge-naranja {
  background: #ff5f00; /* naranja fosfo */
}

.badge-amarillo {
  background: #ffe600;
}

.badge-verde {
  background: #39ff14; /* verde fosfo */
}

/* 💥 ANIMACIÓN VIBRAR */
@keyframes vibrar {
  0% { transform: translate(0); }
  20% { transform: translate(-2px, 2px); }
  40% { transform: translate(2px, -2px); }
  60% { transform: translate(-2px, 1px); }
  80% { transform: translate(2px, 1px); }
  100% { transform: translate(0); }
}

.vibrar {
  animation: vibrar 0.15s infinite;
}
</style>

<div class="row-fluid" id="appModeloPmt">
  <div class="span12">
    <h2>Modelos PMT</h2>

    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Modelo
      </button>

      <button class="btn btn-info" @click="abrirModalTipos">
        <i class="icon-list icon-white"></i> Tipos
      </button>

      <button class="btn btn-warning" @click="abrirModalFavoritos">
        <i class="fa fa-heart"></i> Favoritos
      </button>


    </div>

    <table id="tablaModeloPmt" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Img</th>
          <th>TIPO</th>
          <th>Desc 01</th>     
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="m in modelos" :key="m.modelo_pmt_id">
          <td>{{ m.modelo_pmt_id }}</td>
          <td>
            <img
              v-if="m.img_url"
              :src="m.img_url"
              class="thumb clickable"
              :alt="`Img #${m.modelo_pmt_id}`"
              title="Ver detalle"
              @click.prevent="abrirModalDetalle(m)"
            >
            <span v-else class="muted">—</span>
          </td>
          <td>
            <a v-if="m.desc01"
               href="#"
               class="desc-link"
               :title="`Ver detalle #${m.modelo_pmt_id}`"
               @click.prevent="abrirModalDetalle(m)">
              {{ m.desc01 }}
            </a>
          </td>
          <td>{{ m.tipo_desc || '-' }}</td>
          <td>
            <div class="btn-group">
              <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                Opciones <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                <li><a href="#" @click.prevent="abrirModalDetalle(m)">Detalle</a></li>
                <li><a href="#" @click.prevent="abrirModalEditar(m)">Editar</a></li>
                <li><a href="#" @click.prevent="eliminarModelo(m)">Eliminar</a></li>
              </ul>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal Detalle -->
    <!-- Modal Detalle -->
    <div id="modalDetalleModelo" class="modal hide fade modal-full" tabindex="-1">
      <div class="modal-header">
        <h3>
          Detalle del Modelo
          <span v-if="detalle.desc01">
            — {{ detalle.desc01 }}
          </span>
        </h3>
      </div>

      <div class="modal-body">
        <div class="well" v-html="detalle.prompt" ref="promptDetalle"></div>
      </div>

      <div class="modal-footer" style="text-align: left;">
        <button class="btn btn-info" @click="copiarPromptDetalle">
          <i class="fa fa-copy"></i> Copiar
        </button>
        <button class="btn btn-primary" @click="editarDesdeDetalle">
          <i class="fa fa-pencil"></i> Editar
        </button>
        <button class="btn btn-danger" @click="eliminarDesdeDetalle">
          <i class="fa fa-trash"></i> Eliminar
        </button>
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>


    <!-- Modal Crear -->
      <div id="modalCrearModelo" class="modal hide fade fullscreen" tabindex="-1">

        <div class="modal-header">
          <h3>Nuevo Modelo</h3>
        </div>

        <div class="modal-body">

          <!-- FILA 1: Tipo PMT + Desc 01 -->
          <div class="row-fluid">

            <!-- Tipo PMT -->
            <div class="span4 vselect-fix">
              <div class="control-group">
                <label class="control-label">Tipo PMT</label>
                <div class="controls">
                  <v-select
                    :options="tipoOptions"
                    label="descripcion"
                    :reduce="o => o.tipo_pmt_id"
                    v-model="nuevo.tipo_pmt_id"
                    placeholder="Seleccione un tipo">
                  </v-select>
                </div>
              </div>
            </div>

            <!-- Desc 01 -->
            <div class="span8">
              <div class="control-group">
                <label class="control-label">Desc 01</label>
                <div class="controls">
                  <input
                    v-model.trim="nuevo.desc01"
                    class="input-xxlarge"
                    style="width:100%;"
                    placeholder="Descripción principal">
                </div>
              </div>
            </div>

          </div>

          <!-- FILA 2: Foto (izq) + Prompt (der) -->
          <div class="row-fluid">

            <!-- FOTO -->
            <div class="span3">
              <div class="control-group">
                <label class="control-label">Foto (pegar o subir)</label>
                <div class="controls">
                  <div id="snFotoCrear" class="sn-editor"></div>
                </div>
              </div>
            </div>

            <!-- PROMPT -->
            <div class="span9">
              <div class="control-group">
                <label class="control-label">Prompt</label>
                <div class="controls">
                  <div id="snCrear" class="sn-editor"></div>
                </div>
              </div>
            </div>

          </div>

        </div>

        <div class="modal-footer" style="text-align: left;">
          <button class="btn btn-primary" @click="crearModelo">
            Crear
          </button>
          <button class="btn" data-dismiss="modal" @click="destroySn('crear')">
            Cancelar
          </button>
        </div>

      </div>


    <!-- Modal Editar -->
    <div id="modalEditarModelo" class="modal hide fade modal-full" tabindex="-1">
      <h3>
        Editar Modelo
        <span v-if="ultimaActualizacion"
              :class="['badge-actualizado', colorBadge, animarBadge ? 'vibrar' : '']">
          {{ ultimaActualizacion }}
        </span>
      </h3>
      <div class="modal-body">

        <div class="row-fluid">

              <!-- ID -->
              <div class="span2">
                <div class="control-group">
                  <label class="control-label">ID</label>
                  <div class="controls">
                    <input :value="form.modelo_pmt_id" class="input-small" disabled>
                  </div>
                </div>
              </div>

              <!-- Tipo -->
              <div class="span3 vselect-fix">
                <div class="control-group">
                  <label class="control-label">Tipo</label>
                  <div class="controls">
                    <v-select
                      :options="tipoOptions"
                      label="descripcion"
                      v-model="form.tipo_pmt"
                      placeholder="Tipo">
                    </v-select>
                  </div>
                </div>
              </div>

              <!-- Desc 01 -->
              <div class="span7">
                <div class="control-group">
                  <label class="control-label">Desc 01</label>
                  <div class="controls">
                    <input
                      v-model.trim="form.desc01"
                      class="input-xxlarge"
                      style="width:100%;">
                  </div>
                </div>
              </div>

        </div>


        <div class="control-group">
          <label class="control-label">Prompt (Summernote)</label>
          <div class="controls">
            <div id="snEditar" class="sn-editor"></div>
          </div>
        </div>

      </div>
 
 <div class="modal-footer" style="text-align: left;">
  <button class="btn btn-primary" @click="guardarEdicion">Guardar</button>
  <button class="btn btn-success" @click="actualizarSinCerrar">
      <i class="fa fa-refresh"></i> Actualizar
  </button>
  <!-- NUEVO BOTÓN HTML -->
  <button class="btn btn-inverse" @click="abrirModalHtmlEditar">
      <i class="fa fa-code"></i> HTML
  </button>        
  <button class="btn" data-dismiss="modal" @click="destroySn('editar')">Cancelar</button>
</div>   

    </div>

    <!-- Modal Foto -->
    <div id="modalFotoModelo" class="modal hide fade fullscreen" tabindex="-1">
      <div class="modal-header"><h3>Foto</h3></div>
      <div class="modal-body">        
        <div id="snFoto" class="sn-editor"></div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarFoto">Guardar</button>
        <button class="btn" data-dismiss="modal" @click="destroySn('foto')">Cancelar</button>
      </div>
    </div>

    <div id="modalTiposPmt" class="modal hide fade fullscreen">
      <div class="modal-header">
        <h3>Tipos PMT</h3>
      </div>

      <div class="modal-body">
        <table id="tablaTiposPmt" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th style="width:80px;">ID</th>
              <th style="width:60px;">FAV</th>
              <th>Descripción</th>
              <th style="width:140px;">Acciones</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success" @click="abrirCrearTipo">
          <i class="icon-plus icon-white"></i> Agregar
        </button>
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>

    </div>

    <div id="modalEditarTipoPmt" class="modal hide fade">
      <div class="modal-header">
        <h3>Editar Tipo PMT</h3>
      </div>

      <div class="modal-body">
        <div class="control-group">
          <label>ID</label>
          <input class="input-small" :value="tipoForm.tipo_pmt_id" disabled>
        </div>

        <div class="control-group">
          <label>Descripción</label>
          <input class="input-xlarge" v-model.trim="tipoForm.descripcion">
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarTipo">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <div id="modalCrearTipoPmt" class="modal hide fade">
        <div class="modal-header">
          <h3>Nuevo Tipo PMT</h3>
        </div>

        <div class="modal-body">
          <div class="control-group">
            <label>Descripción</label>
            <input class="input-xlarge" v-model.trim="tipoNuevo.descripcion">
          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-primary" @click="guardarTipoNuevo">Guardar</button>
          <button class="btn" data-dismiss="modal">Cancelar</button>
        </div>
      </div>


      <div id="modalFavoritosPmt" class="modal hide fade fullscreen">
          <div class="modal-header">
            <h3><i class="fa fa-heart" style="color:red;"></i> Tipos Favoritos</h3>
          </div>

          <div class="modal-body">
            <table id="tablaFavoritosPmt" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th style="width:80px;">ID</th>
                  <th>Descripción</th>
                  <th style="width:140px;">Acción</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>

          <div class="modal-footer">
            <button class="btn" data-dismiss="modal">Cerrar</button>
          </div>
        </div>

        <!-- Modal HTML Renderizado -->
<!-- Modal HTML Renderizado -->
<div id="modalHtmlEditarModelo" class="modal hide fade modal-full" tabindex="-1">
  <div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
    <h3 style="margin: 0;">Vista Renderizada del Prompt (Navegador)</h3>
    <!-- Botón rojo de eliminar alineado a la derecha -->
    <button class="btn btn-danger btn-small" @click="eliminarDesdeModalHtml">
      <i class="fa fa-trash"></i> Eliminar
    </button>
  </div>

  <div class="modal-body">
    <!-- Contenedor con v-html -->
    <div class="well" style="background-color: #fff; color: #333; max-height: 400px; overflow: auto; border: 1px solid #ccc; padding: 15px;" v-html="htmlPromptTexto" ref="htmlPromptContent"></div>
  </div>

  <div class="modal-footer" style="text-align: left;">
    <button class="btn btn-info" @click="copiarHtmlPrompt">
      <i class="fa fa-copy"></i> Copiar Contenido
    </button>
    <button class="btn" data-dismiss="modal">Cerrar</button>
  </div>
</div>




  </div>
</div>

<script>
/* global apphost, $, axios, apprise, VueSelect */
Vue.component('v-select', VueSelect.VueSelect);

const appModeloPmt = new Vue({
  el: '#appModeloPmt',
  data: {
    apphost: apphost,
    tipos: [],
    dtFavoritos: null,
    favoritos: [],
    tipoNuevo: { descripcion: '' },
    dtTipos: null,
    htmlPromptTexto: '',
    tipoForm: { tipo_pmt_id: 0, descripcion: '' },
    modelos: [],
    ultimaActualizacion: null,
    tipoOptions: [],
    colorBadge: '',
    animarBadge: false,
    dt: null,
    fotoForm: { modelo_pmt_id: 0, foto: '' },
    snFotoInit: false,
    detalle: {},
    nuevo: {
      desc01: '',
      tipo_pmt_id: null,
      prompt: '',
      foto_html:'',            // ← HTML que genera el SN de foto
      foto_base64:'',           // ← src data:image... del primer <img>
      img_file: null, img_preview: null,
      foto_textarea:'',        // texto/nota del textarea
      foto_info:''             // info peso/tipo
    },

    form: {
      modelo_pmt_id: 0, desc01:'', desc02:'',
      tipo_pmt_id: null,
      prompt: '',
      img: null, img_file: null, img_url: null,
      borrar_img: false
    },

    snCrearInit: false,
    snEditarInit: false,
    snFotoCrearInit: false
  },
  methods: {
    /* ==================== Listado ====================== */
    listar() {
      $.blockUI({
        message: '<h4>Cargando modelos…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.get(`${this.apphost}/modelo_pmt/listar`)
        .then(r => {
          this.modelos = r.data || [];
          this.$nextTick(() => {
            if (!this.dt) {
              this.dt = $('#tablaModeloPmt').DataTable({
                scrollX: true,
                scrollY: '500px',
                dom: 'frtip',
                order:[[0,'desc']],
                
              });

              const self = this;
              $('#tablaModeloPmt tbody')
                .on('click','a.detalle-modelo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.modelos.find(x=>x.modelo_pmt_id==id);
                  if (it) self.abrirModalDetalle(it);
                })
                .on('click','a.editar-modelo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.modelos.find(x=>x.modelo_pmt_id==id);
                  if (it) self.abrirModalEditar(it);
                })
                .on('click','a.foto-modelo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.modelos.find(x=>x.modelo_pmt_id==id);
                  if (it) self.abrirModalFoto(it);
                })
                .on('click', 'img.js-open-detalle', (e) => {
                  e.preventDefault();
                  const id = $(e.currentTarget).data('id');
                  const it = this.modelos.find(x => x.modelo_pmt_id == id);
                  if (it) this.abrirModalDetalle(it);
                })
                .on('click','a.detalle-modelo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.modelos.find(x=>x.modelo_pmt_id==id);
                  if (it) self.abrirModalDetalle(it);
                })
                .on('click','a.eliminar-modelo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.modelos.find(x=>x.modelo_pmt_id==id);
                  if (it) self.eliminarModelo(it);
                });

                //+++

                /* ================================
                   BOTÓN LIMPIAR SEARCH (FA 4.7)
                ================================= */

                const $filter = $('#tablaModeloPmt_filter');
                const $input  = $filter.find('input[type="search"]');

                if ($filter.find('.dt-clear-btn').length === 0) {

                  $filter.css('position','relative');

                  const $btn = $('<i class="fa fa-times dt-clear-btn"></i>');

                  $btn.css({
                    position: 'absolute',
                    right: '10px',
                    top: '35%',
                    transform: 'translateY(-50%)',
                    cursor: 'pointer',
                    color: '#C42306',
                    fontSize: '16px',
                    display: 'none'
                  });

                  $filter.append($btn);

                  // Click limpiar
                  $btn.on('click', () => {
                    $input.val('');
                    this.dt.search('').draw();
                    $btn.hide();
                    $input.focus();
                  });

                  // Mostrar / ocultar según contenido
                  $input.on('keyup change input', function(){
                    if ($(this).val().length > 0) {
                      $btn.show();
                    } else {
                      $btn.hide();
                    }
                  });
                }
              }


            //+++
     

            this.dt.clear();
            this.modelos.forEach(m => {
              const actions = `
                <div class="btn-group">
                  <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                    Opciones <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a href="#" class="detalle-modelo"  data-id="${m.modelo_pmt_id}">Detalle</a></li>
                    <li><a href="#" class="editar-modelo"   data-id="${m.modelo_pmt_id}">Editar</a></li>
                    <li><a href="#" class="eliminar-modelo" data-id="${m.modelo_pmt_id}">Eliminar</a></li>
                    <li><a href="#" class="foto-modelo"     data-id="${m.modelo_pmt_id}">Foto</a></li>
                  </ul>
                </div>`;

              const thumb = m.img_url
                ? `<img src="${this.escUrl(m.img_url)}"
                         class="foto-thumb js-open-detalle"
                         data-id="${m.modelo_pmt_id}"
                         style="cursor:pointer"
                         title="Ver detalle">`
                : `<span class="muted">—</span>`;

              const descLink = m.desc01
                ? `<a href="#"
                      class="detalle-modelo desc-link"
                      data-id="${m.modelo_pmt_id}"
                      title="Ver detalle #${m.modelo_pmt_id}">
                     ${this.esc(m.desc01)}
                   </a>`
                : `<span class="muted">—</span>`;                

  
              this.dt.row.add([
                m.modelo_pmt_id,                  // ID
                thumb,                            // Img
                this.esc(m.tipo_desc || '-'),     // ✅ TIPO
                descLink,                         // Desc 01 (link)
                actions                           // Acciones
              ]);

            });
            this.dt.draw(false);
          });
        })
        .finally(()=>$.unblockUI());
    },

    cargarTipos () {
      axios.get(`${this.apphost}/tipo_pmt/listar`)
        .then(r => {
          this.tipoOptions = r.data || [];
        });
    },
    
    // 🔄 Segundo proceso: Convierte entidades y texto plano en HTML real de navegador
    decodificarHtml(html) {
      if (!html) return '';
      const txt = document.createElement('textarea');
      txt.innerHTML = html;
      return txt.value;
    },

    abrirModalHtmlEditar() {
      let contenidoCrudo = '';
      if ($('#snEditar').data('summernote')) {
        contenidoCrudo = $('#snEditar').summernote('code');
      } else {
        contenidoCrudo = this.form.prompt || '';
      }
      
      // Ejecuta el proceso de conversión/decodificación para que el navegador lo lea bien
      this.htmlPromptTexto = this.decodificarHtml(contenidoCrudo);
      
      $('#modalHtmlEditarModelo').modal('show');
    },

    copiarHtmlPrompt() {
      const el = this.$refs.htmlPromptContent;
      if (!el) return apprise('No se pudo acceder al contenido');

      const textoParaCopiar = el.innerText || el.textContent || '';

      if (!textoParaCopiar.trim()) {
        return apprise('No hay contenido para copiar');
      }

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(textoParaCopiar)
          .then(() => apprise('📋 Contenido copiado al portapapeles'))
          .catch(() => this._copiarFallbackHtml(textoParaCopiar));
      } else {
        this._copiarFallbackHtml(textoParaCopiar);
      }
    },

    _copiarFallbackHtml(text) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.top = '-9999px';
      document.body.appendChild(ta);
      ta.focus();
      ta.select();
      try {
        document.execCommand('copy');
        apprise('📋 Contenido copiado al portapapeles');
      } catch (e) {
        apprise('No se pudo copiar el contenido');
      }
      document.body.removeChild(ta);
    },
    
    initSummernoteFotoCrear (initial='') {
          const vm = this;
          const $el = $('#snFotoCrear');
          if ($el.data('summernote')) $el.summernote('destroy');

          // flag anti-doble inserción (paste + imageUpload)
          this._snJustPasted = false;

          $el.html(initial || '');
          $el.summernote({
            height: 220,
            dialogsInBody: true,
            placeholder: 'Pega una imagen (Ctrl+V) o usa el botón',
            toolbar: [
              ['style', ['bold','italic','underline','clear']],
              ['para',  ['ul','ol','paragraph']],
              ['insert',['picture','link','hr']],
              ['view',  ['fullscreen','codeview']]
            ],
            callbacks: {
              onPaste(e) {
                const cd = (e.originalEvent && e.originalEvent.clipboardData) || e.clipboardData;
                if (!cd) return;
                e.preventDefault();
                e.stopPropagation();

                const item = Array.from(cd.items || []).find(x => x.kind==='file' && /^image\//.test(x.type));
                if (item) {
                  const file = item.getAsFile();
                  const r = new FileReader();
                  r.onload = ev => insertSingle(ev.target.result, file.type, file.size);
                  r.readAsDataURL(file);
                  vm._snJustPasted = true;
                  setTimeout(()=> vm._snJustPasted = false, 200);
                  return;
                }

                const txt = cd.getData('text') || '';
                if (/^data:image\/[^;]+;base64,/i.test(txt)) {
                  insertSingle(txt, 'image/*', (txt.length*3)/4);
                  vm._snJustPasted = true;
                  setTimeout(()=> vm._snJustPasted = false, 200);
                }
              },

              onImageUpload(files) {
                if (vm._snJustPasted) return;
                Array.from(files).forEach(f => {
                  const r = new FileReader();
                  r.onload = ev => insertSingle(ev.target.result, f.type || 'image/*', f.size || 0);
                  r.readAsDataURL(f);
                });
              },

              onChange(contents) {
                vm.nuevo.foto_html = contents || '';
                const m = (contents||'').match(/<img[^>]+src=["']([^"']+)["']/i);
                const src = m ? m[1] : '';
                if (/^data:image\//i.test(src)) {
                  vm.nuevo.foto_base64 = src;
                  vm.nuevo.foto_info = 'Imagen embebida (base64)';
                } else if (src && src.indexOf('blob:') === 0) {
                  vm.nuevo.foto_info = 'Imagen blob (será saneada)';
                } else {
                  vm.nuevo.foto_base64 = '';
                  vm.nuevo.foto_info = '';
                }
              }
            }
          });
          $el.summernote('code','');

          // ÚNICA función insertSingle (dentro del método)
          function insertSingle(dataUrl, mime, sizeBytes) {
            $el.summernote('reset');
            $el.summernote('insertImage', dataUrl);

            const $editable = $el.next('.note-editor').find('.note-editable');
            const $imgs = $editable.find('img');
            if ($imgs.length > 1) $imgs.slice(1).remove();
            $editable.find('img').each(function() {
              const s = this.getAttribute('src') || '';
              if (s.indexOf('blob:') === 0) $(this).remove();
            });

            vm.nuevo.foto_base64 = dataUrl;
            vm.nuevo.foto_info = sizeBytes
              ? `${mime} · ${Math.round(sizeBytes/1024)} KB`
              : 'Imagen embebida (data URL)';
          }

          this.snFotoCrearInit = true;
        },    

      limpiarFotoSN() {
        this.nuevo.foto_html = '';
        this.nuevo.foto_base64 = '';
        this.nuevo.foto_info = '';
        if (this.snFotoCrearInit) $('#snFotoCrear').summernote('reset');
      },

      resetFotoCrear() {
        const $el = $('#snFotoCrear');
        try {
          if ($el.data('summernote')) $el.summernote('destroy');
        } catch(e) {}
        $el.html(''); // MUY IMPORTANTE: borra el HTML que dejó la instancia anterior
        this.nuevo.foto_html = '';
        this.nuevo.foto_base64 = '';
        this.nuevo.foto_info = '';
        this.snFotoCrearInit = false;
      },
      unbindFotoPegaCrear() {
        const ta = document.getElementById('taFotoCrear');
        if (!ta) return;
        if (this._fotoPasteHandler) ta.removeEventListener('paste', this._fotoPasteHandler);
        if (this._fotoDropHandler)  ta.removeEventListener('drop',  this._fotoDropHandler);
        if (this._fotoDragOver)     ta.removeEventListener('dragover', this._fotoDragOver);
        this._fotoPasteHandler = this._fotoDropHandler = this._fotoDragOver = null;
      },

      actualizarSinCerrar() {

        if (!this.form.desc01 || !this.form.desc01.trim()) {
          return apprise('Desc 01 es obligatorio');
        }

        const tipoId = this.form.tipo_pmt
          ? Number(this.form.tipo_pmt.tipo_pmt_id)
          : 0;

        if (!tipoId) {
          return apprise('Seleccione un Tipo PMT');
        }

        const fd = new FormData();
        fd.append('modelo_pmt_id', String(this.form.modelo_pmt_id));
        fd.append('desc01', this.form.desc01);
        fd.append('tipo_pmt_id', tipoId);
        fd.append('prompt', this.form.prompt || '');

        if (this.form.img_file instanceof File) {
          fd.append('img', this.form.img_file);
        }

        $.blockUI({ message: '<h4>Actualizando…</h4>' });

        axios.post(`${this.apphost}/modelo_pmt/editar`, fd, {
          headers: { 'Content-Type': 'multipart/form-data' }
        })
        .then(() => {

          const now = new Date();
          const hh = String(now.getHours()).padStart(2,'0');
          const mm = String(now.getMinutes()).padStart(2,'0');
          const ss = String(now.getSeconds()).padStart(2,'0');

          this.ultimaActualizacion = `Actualizado a las ${hh}:${mm}:${ss}`;

          // 🎲 colores random
          const colores = ['badge-naranja', 'badge-amarillo', 'badge-verde'];
          this.colorBadge = colores[Math.floor(Math.random() * colores.length)];

          // 💥 activar vibración
          this.animarBadge = true;

          // 🛑 detener después de 3 segundos
          setTimeout(() => {
            this.animarBadge = false;
          }, 3000);

        })
        .finally(() => {
          $.unblockUI();
          this.listar();
        });
      },      

      onFotoCrearPaste(e) {
        const cd = e.clipboardData || window.clipboardData;
        if (!cd) return;

        // 1) Si viene archivo-Imagen en el portapapeles
        const items = cd.items || [];
        for (let i=0; i<items.length; i++) {
          const it = items[i];
          if (it.kind === 'file' && it.type.startsWith('image/')) {
            e.preventDefault(); // evitamos que pegue texto raro en el textarea
            const file = it.getAsFile();
            this.leerImagenComoBase64(file);
            this.nuevo.foto_textarea = 'Imagen pegada desde portapapeles ✔';
            return;
          }
        }

        // 2) Si pegaron una data URL en texto (data:image/..;base64,..)
        const text = cd.getData('text') || '';
        if (/^data:image\/[^;]+;base64,/.test(text)) {
          this.nuevo.foto_base64 = text;
          this.nuevo.foto_info = 'Origen: data URL';
        }
      },

      onFotoCrearDrop(e) {
        e.preventDefault();
        const files = e.dataTransfer && e.dataTransfer.files;
        if (!files || !files.length) return;
        const f = files[0];
        if (!/^image\//.test(f.type)) return;
        this.leerImagenComoBase64(f);
        this.nuevo.foto_textarea = 'Imagen arrastrada ✔';
      },

      onFotoPaste(e) {
            const cd = e.clipboardData || (e.originalEvent && e.originalEvent.clipboardData);
            if (!cd) return;

            // 1) algunos navegadores exponen directamente files[]
            if (cd.files && cd.files.length) {
              const f = cd.files[0];
              if (/^image\//.test(f.type)) {
                e.preventDefault();
                return this._leerImagenComoBase64(f, 'Imagen pegada ✔');
              }
            }

            // 2) items[] (lo más común)
            const items = cd.items || [];
            for (let i = 0; i < items.length; i++) {
              const it = items[i];
              if (it.kind === 'file' && /^image\//.test(it.type)) {
                e.preventDefault();
                const file = it.getAsFile();
                return this._leerImagenComoBase64(file, 'Imagen pegada ✔');
              }
            }

            // 3) si pegan una data URL como texto
            const txt = cd.getData('text') || '';
            if (/^data:image\/[^;]+;base64,/.test(txt)) {
              this.nuevo.foto_base64 = txt;
              this.nuevo.foto_info = 'Origen: data URL';
              this.nuevo.foto_textarea = 'Imagen (data URL) ✔';
            }
          },

          onFotoDrop(e) {
            const files = (e.dataTransfer && e.dataTransfer.files) || [];
            if (!files.length) return;
            const f = files[0];
            if (!/^image\//.test(f.type)) return;
            this._leerImagenComoBase64(f, 'Imagen arrastrada ✔');
          },

          _leerImagenComoBase64(file, msg='') {
            if (!file) return;
            const maxMB = 10;
            if (file.size > maxMB * 1024 * 1024) {
              return apprise(`La imagen supera ${maxMB}MB`);
            }
            const reader = new FileReader();
            reader.onload = (ev) => {
              this.nuevo.foto_base64 = ev.target.result;   // data:image/...
              const kb = Math.round(file.size / 1024);
              this.nuevo.foto_info = `${file.type || 'image'} · ${kb} KB`;
              this.nuevo.foto_textarea = msg || 'Imagen lista ✔';
            };
            reader.readAsDataURL(file);
          },

          limpiarFotoPegada() {
            this.nuevo.foto_textarea = '';
            this.nuevo.foto_base64 = '';
            this.nuevo.foto_info = '';
          },



      leerImagenComoBase64(file) {
        if (!file) return;
        const maxMB = 10;
        if (file.size > maxMB * 1024 * 1024) {
          apprise(`La imagen supera ${maxMB}MB`);
          return;
        }
        const reader = new FileReader();
        reader.onload = (ev) => {
          this.nuevo.foto_base64 = ev.target.result; // data:image/...
          const kb = Math.round(file.size / 1024);
          this.nuevo.foto_info = `${file.type} · ${kb} KB`;
        };
        reader.readAsDataURL(file);
      },

      limpiarFotoPegada() {
        this.nuevo.foto_textarea = '';
        this.nuevo.foto_base64 = '';
        this.nuevo.foto_info = '';
      },

      destroySn (tipo) {
        try {
          if (tipo==='crear') {
            if ($('#snCrear').data('summernote'))     $('#snCrear').summernote('destroy');
            if ($('#snFotoCrear').data('summernote')) $('#snFotoCrear').summernote('destroy');
            this.snCrearInit = this.snFotoCrearInit = false;
          } else if (tipo==='editar') {
            if ($('#snEditar').data('summernote'))   $('#snEditar').summernote('destroy');
            this.snEditarInit = false;
          } else if (tipo==='foto') {
            if ($('#snFoto').data('summernote'))     $('#snFoto').summernote('destroy');
            this.snFotoInit = false;
          }
        } catch(e){}
      },

      abrirModalCrear () {
        this.nuevo = {
          desc01:'', desc02:'', tipo_pmt_id:null,
          prompt:'', img_file:null, img_preview:null,
          foto_html:'', foto_base64:'', foto_info:''
        };

        $('#modalCrearModelo')
          .off('shown hidden')
          .on('shown', () => {
            this.$nextTick(() => {
              setTimeout(() => {
                try {
                  // limpia cualquier resto y re-inicializa SIEMPRE en vacío
                  this.resetFotoCrear();
                  this.initSummernote('crear','');       // Prompt
                  this.initSummernoteFotoCrear('');      // Foto
                  // por si acaso, fuerza vacío
                  $('#snFotoCrear').summernote('code','');
                } catch (err) { console.error('Error iniciando SN:', err); }
              }, 0);
            });
          })
          .on('hidden', () => {
            // destruye y deja el div vacío para la próxima apertura
            this.destroySn('crear');
            this.resetFotoCrear();
          });

        $('#modalCrearModelo').modal('show');
      }, 

    esc (t) {
      return String(t ?? '').replace(/[&<>"']/g, s => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
      }[s]));
    },

    escUrl (u) {
      const map = {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'};
      u = String(u ?? '').trim();
      // opcional: permitir solo http(s) o rutas absolutas
      if (!/^https?:\/\//i.test(u) && !u.startsWith('/')) return '';
      return u.replace(/[&<>"']/g, s => map[s]);
    },


    /* ==================== Detalle ====================== */
    abrirModalDetalle (m) {
      axios.get(`${this.apphost}/modelo_pmt/detalle/${m.modelo_pmt_id}`)
        .then(({data}) => { this.detalle = data || m; })
        .finally(() => $('#modalDetalleModelo').modal('show'));
    },


    /* ==================== Crear ======================== */

    onFileChangeCrear (e) {
      const f = e.target.files && e.target.files[0];
      if (!f) return;
      this.nuevo.img_file = f;
      this.nuevo.img_preview = URL.createObjectURL(f);
    },
    abrirModalFoto (m) {
      $.blockUI({ message:'<h4>Cargando foto…</h4>', css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'} });
      axios.get(`${this.apphost}/modelo_pmt/detalle/${m.modelo_pmt_id}`)
        .then(r => {
          const row = r.data || {};
          this.fotoForm = {
            modelo_pmt_id: m.modelo_pmt_id,
            foto: row.foto || ''   // viene desde el detalle (m.*)
          };
          $('#modalFotoModelo').off('shown').on('shown', () => this.initSummernote('foto', this.fotoForm.foto));
          $('#modalFotoModelo').modal('show');
        })
        .finally(() => $.unblockUI());
    },

    guardarFoto () {
      if (!this.fotoForm.modelo_pmt_id) return apprise('ID inválido');

      // Toma el primer <img> del HTML del summernote
      const dataUrl = this.extractDataUrl(this.fotoForm.foto); // ya tienes esta función
      if (!dataUrl || !dataUrl.startsWith('data:image/')) {
        return apprise('Pega o inserta una imagen en el editor (se necesita en base64).');
      }

      $.blockUI({ message:'<h4>Reemplazando imagen…</h4>', css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'} });

      const fd = new FormData();
      fd.append('modelo_pmt_id', this.fotoForm.modelo_pmt_id);
      fd.append('foto_base64', dataUrl);

      axios.post(`${this.apphost}/modelo_pmt/foto`, fd)
        .then(({data}) => {
          $('#modalFotoModelo').modal('hide');
          apprise('¡Imagen actualizada!');
          // opcional: refresca sin reconsultar todo
          this.listar();
        })
        .finally(() => {
          $.unblockUI();
          this.destroySn('foto');
        });
    },

    // Eliminar el registro actual directamente desde el modal HTML renderizado
    eliminarDesdeModalHtml() {
      // Tomamos el ID directamente del formulario de edición activo
      const idModelo = this.form.modelo_pmt_id;

      if (!idModelo || idModelo <= 0) {
        return apprise('No hay un registro válido seleccionado para eliminar');
      }

      apprise(`¿Eliminar modelo <b>#${idModelo}</b>?`, { confirm: true }, ok => {
        if (!ok) return;

        // Ocultamos el modal HTML renderizado y el modal de edición principal si está abierto
        $('#modalHtmlEditarModelo').modal('hide');
        $('#modalEditarModelo').modal('hide');

        $.blockUI({ message: '<h4>Eliminando...</h4>' });

        axios.post(`${this.apphost}/modelo_pmt/eliminar`, { modelo_pmt_id: idModelo })
          .then(() => {
            apprise('¡Modelo eliminado correctamente!');
            this.listar(); // Refresca la tabla principal
          })
          .catch(err => {
            console.error('Error al eliminar:', err);
            apprise('Ocurrió un error al eliminar el modelo');
          })
          .finally(() => {
            $.unblockUI();
            this.destroySn('editar');
          });
      });
    },


    getTipoId(val) {
      if (val == null) return '';
      // si es objeto, tomar su clave; si ya es número/string, devolver tal cual
      return (typeof val === 'object') ? (val.tipo_pmt_id || '') : val;
    },

    crearModelo () {
      if (!this.nuevo.desc01.trim()) return apprise('Desc 01 es obligatorio');
      const tipoId = this.getTipoId(this.nuevo.tipo_pmt_id);
      if (!tipoId) return apprise('Seleccione un Tipo PMT');

      // 👇 DEBUG PAYLOAD (solo campos simples + v-select)
      const debugPayload = {
        desc01: this.nuevo.desc01,
        tipo_pmt_id: tipoId
      };

      console.group('📦 Payload crear modelo');
      console.log(debugPayload);
      console.groupEnd();

      $.blockUI({ message:'<h4>Creando modelo…</h4>', css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'} });

      const fd = new FormData();
      fd.append('desc01', this.nuevo.desc01);
      fd.append('tipo_pmt_id', tipoId);        // <<<<<<<< CAMBIO
      fd.append('prompt', this.nuevo.prompt || '');
      if (this.nuevo.img_file) fd.append('img', this.nuevo.img_file);

      if (this.nuevo.img_file) fd.append('img', this.nuevo.img_file);

      // ⬇️ Foto pegada (base64). El backend la puede procesar si no llega 'img'
      if (this.nuevo.foto_base64) fd.append('foto_base64', this.nuevo.foto_base64);

      axios.post(`${this.apphost}/modelo_pmt/crear`, fd)
        .then(() => { $('#modalCrearModelo').modal('hide'); })
        .finally(() => { $.unblockUI(); this.unbindFotoPegaCrear(); this.destroySn('crear'); this.listar(); });
    },

    copiarPromptDetalle() {
      const el = this.$refs.promptDetalle;

      if (!el) {
        return apprise('No se pudo acceder al contenido');
      }

      // Texto visible (sin HTML)
      const text = el.innerText || el.textContent || '';

      if (!text.trim()) {
        return apprise('No hay contenido para copiar');
      }

      // Método moderno
      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(text)
          .then(() => {
            apprise('📋 Prompt copiado al portapapeles');
          })
          .catch(() => {
            this._copiarFallback(text);
          });
      } else {
        // Fallback viejo
        this._copiarFallback(text);
      }
    },

    eliminarDesdeDetalle() {
      if (!this.detalle || !this.detalle.modelo_pmt_id) return;
      
      const modelo = { ...this.detalle };
      apprise(`¿Eliminar modelo <b>#${modelo.modelo_pmt_id}</b>?`, { confirm: true }, ok => {
        if (!ok) return;
        
        $('#modalDetalleModelo').modal('hide');
        $.blockUI({ message: '<h4>Eliminando…</h4>' });
        
        axios.post(`${this.apphost}/modelo_pmt/eliminar`, { modelo_pmt_id: modelo.modelo_pmt_id })
          .then(() => {
            this.listar();
          })
          .catch(err => {
            console.error('Error al eliminar:', err);
            apprise('Ocurrió un error al eliminar el modelo');
          })
          .finally(() => $.unblockUI());
      });
    },

    _copiarFallback(text) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.setAttribute('readonly', '');
      ta.style.position = 'fixed';
      ta.style.top = '-9999px';
      document.body.appendChild(ta);

      ta.focus();
      ta.select();

      try {
        document.execCommand('copy');
        apprise('📋 Prompt copiado al portapapeles');
      } catch (e) {
        apprise('No se pudo copiar el contenido');
      }

      document.body.removeChild(ta);
    },

    abrirModalFavoritos() {
          $('#modalFavoritosPmt')
            .off('shown')
            .on('shown', () => this.listarFavoritos());

          $('#modalFavoritosPmt').modal('show');
        },

        listarFavoritos() {

          axios.get(`${this.apphost}/tipo_pmt/listar`)
            .then(r => {

              this.favoritos = (r.data || []).filter(x => x.is_favorito == 1);

              if (this.dtFavoritos) {
                this.dtFavoritos.clear().destroy();
                this.dtFavoritos = null;
              }

              this.$nextTick(() => {

                this.dtFavoritos = $('#tablaFavoritosPmt').DataTable({
                  dom:'frtip',
                  order:[[0,'desc']]
                });

                this.favoritos.forEach(t => {

                  this.dtFavoritos.row.add([
                    t.tipo_pmt_id,

                    `<span class="pill-fav js-select-fav" data-desc="${this.esc(t.descripcion)}">
                      ${this.esc(t.descripcion)}
                    </span>`,

                    `<button class="btn btn-mini btn-danger js-remove-fav" 
                             data-id="${t.tipo_pmt_id}">
                       Eliminar
                     </button>`
                  ]);
                });

                this.dtFavoritos.draw(false);

                const self = this;

                $('#tablaFavoritosPmt tbody')
                  .off()

                  // CLICK EN PILL
                  .on('click', '.js-select-fav', function(e){
                    e.preventDefault();
                    const desc = $(this).data('desc');

                    const $input = $('#tablaModeloPmt_filter input[type="search"]');

                    $input.val(desc).trigger('input');
                    self.dt.search(desc).draw();

                    $('#modalFavoritosPmt').modal('hide');
                  })

                  // CLICK EN ELIMINAR
                  .on('click', '.js-remove-fav', function(e){
                    e.preventDefault();
                    const id = $(this).data('id');

                    apprise('¿Desea quitar este tipo de favoritos?', {confirm:true}, ok=>{
                      if (!ok) return;

                      axios.post(`${self.apphost}/tipo_pmt/favorito`, {
                        tipo_pmt_id:id
                      })
                      .then(()=>{
                        self.listarFavoritos();
                        self.cargarTipos();
                      });
                    });
                  });
              });
            });
        },





    /* ==================== Editar ======================= */
    abrirModalEditar (m) {
      $.blockUI({ message: '<h4>Cargando modelo…</h4>' });

      axios.get(`${this.apphost}/modelo_pmt/detalle/${m.modelo_pmt_id}`)
        .then(({ data }) => {

          this.form = {
            modelo_pmt_id: data.modelo_pmt_id,
            desc01: data.desc01 || '',
            prompt: data.prompt || '',
            img_url: data.img_url || null,

            // 👇 objeto completo para vue-select
            tipo_pmt: {
              tipo_pmt_id: Number(data.tipo_pmt_id),
              descripcion: data.tipo_pmt_desc
            }
          };



          // 🔹 abrir modal y cargar Summernote
          $('#modalEditarModelo')
            .off('shown')
            .on('shown', () => {
              this.initSummernote('editar', this.form.prompt);
            })
            .modal('show');
        })
        .finally(() => $.unblockUI());
    },

    onFileChangeEditar (e) {
      const f = e.target.files && e.target.files[0];
      if (!f) return;
      this.form.img_file = f;
      this.form.img_preview = URL.createObjectURL(f);
    },
    extractDataUrl (html) {
      const s = String(html || '');
      // ① si viene como HTML de summernote
      let m = s.match(/src\s*=\s*"(data:image\/[a-zA-Z0-9.+-]+;base64,[^"]+)"/i);
      if (!m) m = s.match(/src\s*=\s*'(data:image\/[a-zA-Z0-9.+-]+;base64,[^']+)'/i);
      if (m) return m[1];
      // ② si ya guardaste directamente el data URL
      return s.startsWith('data:image/') ? s : '';
    },
  
    guardarEdicion () {
      // ===== Validaciones =====
      if (!this.form.desc01 || !this.form.desc01.trim()) {
        return apprise('Desc 01 es obligatorio');
      }

      // 👇 EXTRAER EL ID DESDE EL OBJETO
      const tipoId = this.form.tipo_pmt
        ? Number(this.form.tipo_pmt.tipo_pmt_id)
        : 0;

      if (!tipoId) {
        return apprise('Seleccione un Tipo PMT');
      }

      // ===== UI bloqueada =====
      $.blockUI({
        message: '<h4>Actualizando modelo…</h4>',
        css:{
          border:'none',
          padding:'15px',
          background:'#000',
          opacity:.6,
          color:'#fff'
        }
      });

      // ===== FormData (CLAVE DEL PROBLEMA) =====
      const fd = new FormData();
      fd.append('modelo_pmt_id', String(this.form.modelo_pmt_id));
      fd.append('desc01', this.form.desc01);
      fd.append('tipo_pmt_id', tipoId);          // 👈 CLAVE
      fd.append('prompt', this.form.prompt || '');

      if (this.form.img_file instanceof File) {
        fd.append('img', this.form.img_file);
      }

      // ===== LOG DE PAYLOAD (PREVIEW SEGURO) =====
      const truncate = txt =>
        txt ? String(txt).substring(0, 20) + '...' : '';

      console.group('📦 Payload enviado (editar modelo)');
      console.log({
        modelo_pmt_id: this.form.modelo_pmt_id,
        desc01: this.form.desc01,
        desc02: this.form.desc02 || '',
        tipo_pmt_id: tipoId,
        prompt: truncate(this.form.prompt),
        borrar_img: this.form.borrar_img ? 1 : 0,
        img: this.form.img_file ? this.form.img_file.name : null
      });
      console.groupEnd();
      // =========================================

      // ===== POST MULTIPART (NO JSON) =====
      axios.post(`${this.apphost}/modelo_pmt/editar`, fd, {
        headers: {
          'Content-Type': 'multipart/form-data'
        }
      })
      .then(() => {
        $('#modalEditarModelo').modal('hide');
      })
      .catch(err => {
        console.error('❌ Error al editar modelo:', err);
        apprise('Ocurrió un error al actualizar el modelo');
      })
      .finally(() => {
        $.unblockUI();
        this.destroySn('editar');
        this.listar();
      });
    },



    /* ==================== Eliminar ===================== */
    eliminarModelo (m) {
      apprise(`¿Eliminar modelo <b>#${m.modelo_pmt_id}</b>?`, {confirm:true}, ok=>{
        if(!ok) return;
        axios.post(`${this.apphost}/modelo_pmt/eliminar`, { modelo_pmt_id: m.modelo_pmt_id })
             .finally(() => this.listar());
      });
    },

    /* ==================== Summernote =================== */
    initSummernote (tipo, initialHtml='') {
      const vm = this;
      if (tipo === 'crear') {
        if (this.snCrearInit) $('#snCrear').summernote('destroy');
        $('#snCrear').html(initialHtml || '');
        $('#snCrear').summernote({
          height: 220,
          placeholder: 'Escribe el prompt…',
          callbacks: { onChange: contents => { vm.nuevo.prompt = contents; } }
        });
        this.snCrearInit = true;

      } else if (tipo === 'editar') {
        if (this.snEditarInit) $('#snEditar').summernote('destroy');
        $('#snEditar').html(initialHtml || '');
        $('#snEditar').summernote({
          height: 220,
          callbacks: { onChange: contents => { vm.form.prompt = contents; } }
        });
        this.snEditarInit = true;

      } else if (tipo === 'foto') {
        if (this.snFotoInit) $('#snFoto').summernote('destroy');
        $('#snFoto').html(initialHtml || '');
        $('#snFoto').summernote({
          height: 220,
          placeholder: 'Pega aquí el HTML de la foto…',
          callbacks: { onChange: contents => { vm.fotoForm.foto = contents; } }
        });
        this.snFotoInit = true;
      }
    },
    destroySn (tipo) {
      try {
        if (tipo==='crear' && $('#snCrear').data('summernote'))     $('#snCrear').summernote('destroy');
        if (tipo==='crear' && $('#snFotoCrear').data('summernote')) $('#snFotoCrear').summernote('destroy');
        if (tipo==='editar' && $('#snEditar').data('summernote'))   $('#snEditar').summernote('destroy');
      } catch(e){}
    },

    abrirModalTipos() {
      $('#modalTiposPmt')
        .off('shown')
        .on('shown', () => this.listarTipos());
      $('#modalTiposPmt').modal('show');
    },

    listarTipos() {
        axios.get(`${this.apphost}/tipo_pmt/listar`)
          .then(r => {
            this.tipos = r.data || [];

            if (this.dtTipos) {
              this.dtTipos.clear().destroy();
              this.dtTipos = null;
            }

            this.$nextTick(() => {

              this.dtTipos = $('#tablaTiposPmt').DataTable({
                dom: 'frtip',
                order: [[0, 'desc']]
              });

              this.tipos.forEach(t => {

                const favIcon = (t.is_favorito == 1)
                  ? '<i class="fa fa-heart" style="color:red;"></i>'
                  : '';

                this.dtTipos.row.add([
                  t.tipo_pmt_id,
                  favIcon,
                  this.esc(t.descripcion),
                  `
                  <div class="btn-group">
                    <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                      Opciones <span class="caret"></span>
                    </button>
                    <ul class="dropdown-menu">
                      <li><a href="#" class="editar-tipo" data-id="${t.tipo_pmt_id}">Editar</a></li>
                      <li><a href="#" class="favorito-tipo" data-id="${t.tipo_pmt_id}" data-fav="${t.is_favorito}">
                        Favorito
                      </a></li>
                      <li><a href="#" class="eliminar-tipo" data-id="${t.tipo_pmt_id}">Eliminar</a></li>
                    </ul>
                  </div>
                  `
                ]);
              });

              this.dtTipos.draw(false);

              const self = this;

              $('#tablaTiposPmt tbody')
                .off()

                .on('click', 'a.editar-tipo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.tipos.find(x => x.tipo_pmt_id == id);
                  if (it) self.abrirEditarTipo(it);
                })

                .on('click', 'a.favorito-tipo', function(e){
                  e.preventDefault();

                  const id  = $(this).data('id');
                  const fav = parseInt($(this).data('fav'));

                  const mensaje = (fav == 1)
                    ? '¿Quitar de favoritos este tipo?'
                    : '¿Marcar como favorito este tipo?';

                  apprise(mensaje, {confirm:true}, ok => {
                    if (!ok) return;

                    axios.post(`${self.apphost}/tipo_pmt/favorito`, {
                      tipo_pmt_id: id
                    })
                    .then(() => {
                      self.listarTipos();
                      self.cargarTipos();
                    });
                  });
                })

                .on('click', 'a.eliminar-tipo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.tipos.find(x => x.tipo_pmt_id == id);
                  if (it) self.eliminarTipo(it);
                });
            });
          });
      },


    abrirEditarTipo(t) {
      this.tipoForm = { ...t };
      $('#modalTiposPmt').modal('hide');
      $('#modalEditarTipoPmt').modal('show');
    },

    guardarTipo() {
      axios.post(`${this.apphost}/tipo_pmt/editar`, this.tipoForm)
        .then(() => {
          $('#modalEditarTipoPmt').modal('hide');
          this.abrirModalTipos();
          this.cargarTipos(); // refresca v-select
        });
    },

    eliminarTipo(t) {
      apprise(`¿Eliminar el tipo <b>${t.descripcion}</b>?`, {confirm:true}, ok=>{
        if (!ok) return;
        axios.post(`${this.apphost}/tipo_pmt/eliminar`, { tipo_pmt_id: t.tipo_pmt_id })
          .then(() => {
            this.listarTipos();
            this.cargarTipos();
          });
      });
    },
    abrirCrearTipo() {
      this.tipoNuevo = { descripcion: '' };
      $('#modalTiposPmt').modal('hide');
      $('#modalCrearTipoPmt').modal('show');
    },

    editarDesdeDetalle() {
      const modelo = { ...this.detalle };
      $('#modalDetalleModelo').modal('hide');

      setTimeout(() => {
        this.abrirModalEditar(modelo);
      }, 300);
    },

    guardarTipoNuevo() {
      if (!this.tipoNuevo.descripcion.trim()) {
        return apprise('La descripción es obligatoria');
      }

      axios.post(`${this.apphost}/tipo_pmt/crear`, this.tipoNuevo)
        .then(() => {
          $('#modalCrearTipoPmt').modal('hide');
          this.abrirModalTipos();   // 🔁 vuelve al modal anterior
          this.cargarTipos();       // refresca v-select
        });
    }
  },
  mounted() {
    this.cargarTipos();
    this.listar();
  }
});
</script>

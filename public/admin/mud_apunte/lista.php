<!-- ===================== APUNTES (Bootstrap 2.3.2 + Vue2 + axios) ===================== -->
<div class="row-fluid" id="appApunte">
  <div class="span12">
    <h2 class="muted">Apuntes</h2>

    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Apunte
      </button>
    </div>

    <table id="tablaApunte" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th style="width:30px;">ID</th>
          <th style="width:70px;">Tipo</th>
          <th>Texto</th>
          <th style="width:100px;">Fecha</th>
          <th style="width:70px;">Acciones</th>
        </tr>
      </thead>
      <tbody><!-- filas se inyectan vía DataTables --></tbody>
    </table>

    <!-- =================== Modal Detalle =================== -->
    <div id="modalDetalleApunte" class="modal hide fade fullscreen" tabindex="-1">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Detalle del Apunte</h3>
      </div>
      <div class="modal-body">
        <p><strong>ID:</strong> {{ detalle.apunte_id }}</p>
        <p>
          <strong>Tipo:</strong>
          <span class="label" :style="{backgroundColor: detalle.color||'#777'}">
            {{ detalle.tipo || '—' }}
          </span>
        </p>
        <p><strong>Título:</strong> {{ detalle.titulo || '—' }}</p>
        <p><strong>Fecha:</strong> {{ detalle.fecha_creacion || '—' }}</p>
        <p><strong>Visto:</strong>
          <span :class="['label', detalle.is_visto ? 'label-success' : 'label-important']">
            {{ detalle.is_visto ? 'Sí' : 'No' }}
          </span>
        </p>
        <hr>
        <div><strong>Texto:</strong></div>
        <div class="well" v-html="detalle.texto"></div>
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

    <!-- =================== Modal Crear =================== -->
    <div id="modalCrearApunte" class="modal hide fade fullscreen" tabindex="-1">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Nuevo Apunte</h3>
      </div>
      <div class="modal-body">
        <div class="control-group">
          <label class="control-label">Tipo</label>
          <div class="controls">
            <!-- vue-select -->
            <v-select
              :options="tipos"
              label="descripcion"
              :reduce="o => o"
              v-model="nuevo.tipo_sel"
              placeholder="Seleccione un tipo…">
            </v-select>
          </div>
        </div>

        <div class="control-group">
          <label class="control-label">Título (opcional)</label>
          <div class="controls">
            <input v-model.trim="nuevo.titulo" class="input-xxlarge" maxlength="200">
          </div>
        </div>

        <div class="control-group">
          <label class="control-label">Texto</label>
          <div class="controls">
            <!-- Summernote -->
            <textarea id="snCrear" class="input-xxlarge" rows="5"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="crearApunte">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- =================== Modal Editar =================== -->
    <div id="modalEditarApunte" class="modal hide fade fullscreen" tabindex="-1">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">×</button>
        <h3>Editar Apunte #{{ form.apunte_id }}</h3>
      </div>
      <div class="modal-body">
        <div class="control-group">
          <label class="control-label">Tipo</label>
          <div class="controls">
            <v-select
              :options="tipos"
              label="descripcion"
              :reduce="o => o"
              v-model="form.tipo_sel"
              placeholder="Seleccione un tipo…">
            </v-select>
          </div>
        </div>

        <div class="control-group">
          <label class="control-label">Título (opcional)</label>
          <div class="controls">
            <input v-model.trim="form.titulo" class="input-xxlarge" maxlength="200">
          </div>
        </div>

        <div class="control-group">
          <label class="control-label">Texto</label>
          <div class="controls">
            <textarea id="snEditar" class="input-xxlarge" rows="5"></textarea>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarEdicion">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

  </div>
</div>

<script>
// Registrar vue-select 2.6.4 (asegúrate de tener cargado vue-select-2-6-4.min.js)
if (window.VueSelect && window.VueSelect.VueSelect) {
  Vue.component('v-select', VueSelect.VueSelect);
}

const appApunte = new Vue({
  el: '#appApunte',
  data: {
    apphost: (typeof apphost !== 'undefined' ? apphost : ''),

    // Data
    apuntes: [],
    tipos: [],

    // Modelos
    nuevo: { tipo_sel: null, titulo: '', texto: '' },
    form:  { apunte_id: null, tipo_sel: null, titulo: '', texto: '' },
    detalle: {},

    // DataTable handler
    dt: null
  },
  methods: {
    // ----------------------- UTIL -----------------------
    shortHtml(html, n=120){
      const tmp = document.createElement('div');
      tmp.innerHTML = html || '';
      const txt = (tmp.textContent || tmp.innerText || '').replace(/\s+/g,' ').trim();
      return txt.length > n ? txt.slice(0, n) + '…' : txt;
    },

    badgeTipo(row){
      const color = row.color || '#888';
      const txt   = row.tipo || '—';
      return `<span class="label" style="background:${color};">${this.escapeHtml(txt)}</span>`;
    },

    escapeHtml(s=''){
      return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    },

    // ----------------------- DATA -----------------------
    cargarTipos(){
      // console.log("rr→", `${this.apphost}/tipo_apunte/listar`);
      return axios.get(`${this.apphost}/tipo_apunte/listar`).then(r=>{
        // r.data = [{tipo_apunte_id, descripcion, color?}]
        this.tipos = r.data || [];
      });
    },

    listar(){
      $.blockUI({
        message: '<h4>Cargando apuntes…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.get(`${this.apphost}/apunte/listar`)
        .then(r=>{
          this.apuntes = r.data || [];

          this.$nextTick(()=>{
            // Inicializar o limpiar DataTable
            if (!this.dt) {
              this.dt = $('#tablaApunte').DataTable({
                scrollX: true,
                dom: 'frtip',
                order: [[0,'desc']]
              });

              const self = this;
              $('#tablaApunte tbody')
                .on('click','a.detalle-ap', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const row = self.apuntes.find(x=>x.apunte_id==id);
                  if(row) self.abrirModalDetalle(row);
                })
                .on('click','a.editar-ap', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const row = self.apuntes.find(x=>x.apunte_id==id);
                  if(row) self.abrirModalEditar(row);
                })
                .on('click','a.eliminar-ap', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const row = self.apuntes.find(x=>x.apunte_id==id);
                  if(row) self.eliminarApunte(row);
                });
            }

            // Rellenar filas
            this.dt.clear();
            this.apuntes.forEach(ap=>{
              const acciones = `
                <div class="btn-group">
                  <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                    Opciones <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a href="#" class="detalle-ap"  data-id="${ap.apunte_id}">Detalle</a></li>
                    <li><a href="#" class="editar-ap"   data-id="${ap.apunte_id}">Editar</a></li>
                    <li><a href="#" class="eliminar-ap" data-id="${ap.apunte_id}">Eliminar</a></li>
                  </ul>
                </div>`;

              const cellTexto = `
                              <div style="
                                width: 600px;
                                overflow: hidden;
                                white-space: nowrap;
                                text-overflow: ellipsis;
                              ">
                                ${ap.texto}
                              </div>
                            `;                

              const visto = ap.is_visto
                ? '<span class="label label-success">Sí</span>'
                : '<span class="label label-important">No</span>';

              this.dt.row.add([
                ap.apunte_id,
                this.badgeTipo(ap),
                cellTexto,
                ap.fecha_creacion || '—',
                acciones
              ]);
            });
            this.dt.draw(false);
          });
        })
        .finally(()=> $.unblockUI());
    },

    // ----------------------- DETALLE -----------------------
    abrirModalDetalle(row){
      this.detalle = Object.assign({}, row);
      $('#modalDetalleApunte').modal('show');
    },

    // ----------------------- CREAR -----------------------
    abrirModalCrear(){
      // cargar tipos si aún no
      const p = this.tipos.length ? Promise.resolve() : this.cargarTipos();

      p.then(()=>{
        this.nuevo = { tipo_sel: null, titulo: '', texto: '' };
        $('#modalCrearApunte').modal('show');

        // Inicializar Summernote al mostrar
        $('#modalCrearApunte').one('shown', ()=>{
          // destruir si existiera
          if ($('#snCrear').data('summernote')) $('#snCrear').summernote('destroy');
          $('#snCrear').summernote({
            height: 180,
            placeholder: 'Escribe el contenido del apunte…',
            toolbar: [
              ['style', ['bold','italic','underline','clear']],
              ['para', ['ul','ol','paragraph']],
              ['insert', ['link','picture']],
              ['view', ['codeview']]
            ]
          });
        });

        // Destruir al cerrar para evitar fugas
        $('#modalCrearApunte').one('hidden', ()=>{
          if ($('#snCrear').data('summernote')) $('#snCrear').summernote('destroy');
        });
      });
    },

    crearApunte(){
      const tipo = this.nuevo.tipo_sel;
      const html = ($('#snCrear').data('summernote') ? $('#snCrear').summernote('code') : '').trim();

      if (!tipo) return apprise('Selecciona un <b>Tipo</b>.');
      if (!html) return apprise('Escribe el <b>Texto</b>.');

      $.blockUI({
        message: '<h4>Creando apunte…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.post(`${this.apphost}/apunte/crear`, {
        tipo_apunte_id: tipo.tipo_apunte_id,
        texto: html,
        // si tu backend ya acepta 'titulo', viajará aquí:
        titulo: this.nuevo.titulo || null
      })
      .then(()=>{
        $('#modalCrearApunte').modal('hide');
        // apprise('¡Apunte creado!');
      })
      .finally(()=>{
        $.unblockUI();
        this.listar();
      });
    },

    // ----------------------- EDITAR -----------------------
    abrirModalEditar(row){
      const setForm = ()=>{
        // mapear el tipo seleccionado con la lista de tipos
        const sel = this.tipos.find(t => t.tipo_apunte_id == row.tipo_apunte_id) || null;
        this.form = {
          apunte_id: row.apunte_id,
          tipo_sel: sel,
          titulo: row.titulo || '',
          texto: row.texto || ''
        };

        $('#modalEditarApunte').modal('show');

        $('#modalEditarApunte').one('shown', ()=>{
          if ($('#snEditar').data('summernote')) $('#snEditar').summernote('destroy');
          $('#snEditar').summernote({
            height: 200,
            toolbar: [
              ['style', ['bold','italic','underline','clear']],
              ['para', ['ul','ol','paragraph']],
              ['insert', ['link','picture']],
              ['view', ['codeview']]
            ]
          });
          $('#snEditar').summernote('code', this.form.texto);
        });

        $('#modalEditarApunte').one('hidden', ()=>{
          if ($('#snEditar').data('summernote')) $('#snEditar').summernote('destroy');
        });
      };

      // Asegurar tipos cargados antes de abrir
      if (this.tipos.length) setForm();
      else this.cargarTipos().then(setForm);
    },

    guardarEdicion(){
      const tipo = this.form.tipo_sel;
      const html = ($('#snEditar').data('summernote') ? $('#snEditar').summernote('code') : '').trim();

      if (!tipo) return apprise('Selecciona un <b>Tipo</b>.');
      if (!html) return apprise('Escribe el <b>Texto</b>.');

      $.blockUI({
        message: '<h4>Actualizando apunte…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.post(`${this.apphost}/apunte/editar`, {
        apunte_id: this.form.apunte_id,
        tipo_apunte_id: tipo.tipo_apunte_id,
        texto: html,
        // si tu backend ya acepta 'titulo', viajará aquí:
        titulo: this.form.titulo || null
      })
      .then(()=>{
        $('#modalEditarApunte').modal('hide');
        // apprise('¡Apunte actualizado!');
      })
      .finally(()=>{
        $.unblockUI();
        this.listar();
      });
    },

    // ----------------------- ELIMINAR -----------------------
    eliminarApunte(row){
      apprise(`¿Eliminar apunte <b>#${row.apunte_id}</b>?`, {confirm:true}, ok=>{
        if (!ok) return;
        axios.post(`${this.apphost}/apunte/eliminar`, { id: row.apunte_id })
             .finally(()=> this.listar());
      });
    }
  },

  mounted(){
    // Cargar tipos y lista inicial
    this.cargarTipos().then(()=> this.listar());
  }
});
</script>

<!-- /public/admin/tab_tipo_pmt/inicio.php -->
<!-- Requiere en tu layout: jQuery, Bootstrap 2.3.2, DataTables, axios, Vue 2 standalone, blockUI, apprise -->

<div class="row-fluid" id="appTipoPmt">
  <div class="span6">
    <h2>Tipos de Pago/PMT</h2>

    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Tipo de PMT
      </button>
    </div>

    <table id="tablaTipoPmt" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Descripción</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <!-- Filas renderizadas por Vue (compat con tu patrón); DataTables repuebla también por JS -->
        <tr v-for="t in tipos" :key="t.tipo_pmt_id">
          <td>{{ t.tipo_pmt_id }}</td>
          <td>{{ t.descripcion }}</td>
          <td>
            <div class="btn-group">
              <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                Opciones <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                <li><a href="#" @click.prevent="abrirModalDetalle(t)">Detalle</a></li>
                <li><a href="#" @click.prevent="abrirModalEditar(t)">Editar</a></li>
                <li><a href="#" @click.prevent="eliminarTipo(t)">Eliminar</a></li>
              </ul>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Modal Detalle -->
    <div id="modalDetalleTipo" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Detalle</h3></div>
      <div class="modal-body">
        <p><strong>ID:</strong> {{ detalle.tipo_pmt_id }}</p>
        <p><strong>Descripción:</strong> {{ detalle.descripcion }}</p>
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

    <!-- Modal Crear -->
    <div id="modalCrearTipo" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Nuevo Tipo de PMT</h3></div>
      <div class="modal-body">
        <div class="control-group">
          <label class="control-label">Descripción</label>
          <div class="controls">
            <input v-model.trim="nuevo.descripcion" class="input-xxlarge" placeholder="Descripción">
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="crearTipo">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- Modal Editar -->
    <div id="modalEditarTipo" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Editar Tipo de PMT</h3></div>
      <div class="modal-body">
        <div class="control-group">
          <label class="control-label">Descripción</label>
          <div class="controls">
            <input v-model.trim="form.descripcion" class="input-xxlarge">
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
/* global apphost, $, axios, apprise */
const appTipoPmt = new Vue({
  el: '#appTipoPmt',
  data: {
    apphost: apphost,
    tipos: [],
    nuevo: { descripcion: '' },
    form:  {},
    detalle: {},
    dt: null
  },
  methods: {
    listar () {
      $.blockUI({
        message: '<h4>Cargando tipos…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.get(`${this.apphost}/tipo_pmt/listar`)
        .then(r => {
          this.tipos = r.data || [];

          this.$nextTick(() => {
            if (!this.dt) {
              this.dt = $('#tablaTipoPmt').DataTable({
                scrollX: true,
                dom: 'frtip',
                order:[[0,'desc']]
              });

              // Delegar eventos en tbody para filas de DataTables
              const self = this;
              $('#tablaTipoPmt tbody')
                .on('click','a.detalle-tipo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.tipos.find(x=>x.tipo_pmt_id==id);
                  if(it) self.abrirModalDetalle(it);
                })
                .on('click','a.editar-tipo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.tipos.find(x=>x.tipo_pmt_id==id);
                  if(it) self.abrirModalEditar(it);
                })
                .on('click','a.eliminar-tipo', function(e){
                  e.preventDefault();
                  const id = $(this).data('id');
                  const it = self.tipos.find(x=>x.tipo_pmt_id==id);
                  if(it) self.eliminarTipo(it);
                });
            }

            // Repoblar filas de DataTable
            this.dt.clear();
            this.tipos.forEach(tp => {
              const actions = `
                <div class="btn-group">
                  <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                    Opciones <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a href="#" class="detalle-tipo"  data-id="${tp.tipo_pmt_id}">Detalle</a></li>
                    <li><a href="#" class="editar-tipo"   data-id="${tp.tipo_pmt_id}">Editar</a></li>
                    <li><a href="#" class="eliminar-tipo" data-id="${tp.tipo_pmt_id}">Eliminar</a></li>
                  </ul>
                </div>`;
              this.dt.row.add([ tp.tipo_pmt_id, this.esc(tp.descripcion), actions ]);
            });
            this.dt.draw(false);
          });
        })
        .finally(() => $.unblockUI());
    },

    esc (t) {
      return String(t ?? '').replace(/[&<>"']/g, s => ({
        '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
      }[s]));
    },

    abrirModalDetalle (t) {
      this.detalle = t;
      $('#modalDetalleTipo').modal('show');
    },

    abrirModalCrear () {
      this.nuevo = { descripcion: '' };
      $('#modalCrearTipo').modal('show');
    },

    crearTipo () {
      if(!this.nuevo.descripcion.trim()) return apprise('Escribe una descripción');

      $.blockUI({
        message: '<h4>Creando tipo…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.post(`${this.apphost}/tipo_pmt/crear`, this.nuevo)
        .then(() => {
          $('#modalCrearTipo').modal('hide');
          apprise('¡Creado!');
        })
        .finally(() => {
          $.unblockUI();
          this.listar();
        });
    },

    abrirModalEditar (t) {
      this.form = Object.assign({}, t);
      $('#modalEditarTipo').modal('show');
    },

    guardarEdicion () {
      if(!this.form.descripcion.trim()) return apprise('Escribe una descripción');

      $.blockUI({
        message: '<h4>Actualizando tipo…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.post(`${this.apphost}/tipo_pmt/editar`, this.form)
        .then(() => {
          $('#modalEditarTipo').modal('hide');
          apprise('¡Actualizado!');
        })
        .finally(() => {
          $.unblockUI();
          this.listar();
        });
    },

    eliminarTipo (t) {
      apprise(`¿Eliminar tipo <b>#${t.tipo_pmt_id}</b>?`, {confirm:true}, ok=>{
        if(!ok) return;
        axios.post(`${this.apphost}/tipo_pmt/eliminar`, { tipo_pmt_id: t.tipo_pmt_id })
             .finally(() => this.listar());
      });
    }
  },
  mounted() {
    this.listar();
  }
});
</script>

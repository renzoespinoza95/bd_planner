<!-- =========================
     Gestión de Proyectos (proy)
     ========================= -->
<div id="appProy" class="row-fluid">
  <div class="span4">

    <h2>Gestión de Proyectos</h2>

    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Proyecto
      </button>
    </div>

    <table id="tablaProy" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Descripción</th>
          <th class="span4">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="p in proyectos" :key="p.proy_id">
          <td>{{ p.proy_id }}</td>
          <td>{{ p.descripcion }}</td>
          <td>
            <div class="btn-group">
              <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                Opciones <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                <li><a href="#" @click.prevent="abrirModalEditar(p)">Editar</a></li>
                <li><a href="#" @click.prevent="eliminarProyecto(p)">Eliminar</a></li>
                <li><a href="#" @click.prevent="abrirModalDetalle(p)">Detalle</a></li>
                <li><a href="#" @click.prevent="abrirModalImagen(p)">Imagen</a></li>
              </ul>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Tabla auxiliar – último creado -->
    <table v-if="ultimoCreado"
           class="table table-bordered"
           style="margin-top:15px; background:#eee;">
      <thead>
        <tr>
          <th>ID</th>
          <th>Descripción</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>{{ ultimoCreado.proy_id }}</td>
          <td>{{ ultimoCreado.descripcion }}</td>
        </tr>
      </tbody>
    </table>

    <!-- Mensaje vacío -->
    <div v-else style="margin-top:15px; font-style:italic; color:#888;">
      (vacío)
    </div>


    <!-- ===== Modal Crear ===== -->
    <div id="modalCrearProy" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Nuevo Proyecto</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Descripción</label>
            <div class="controls">
              <input v-model="nuevoProy.descripcion" class="input-xxlarge">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="crearProyecto">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- ===== Modal Editar ===== -->
    <div id="modalEditarProy" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Editar Proyecto</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Descripción</label>
            <div class="controls">
              <input v-model="formulario.descripcion" class="input-xxlarge">
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarEdicion">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- ===== Modal Detalle ===== -->
    <div id="modalDetalleProy" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Detalle del Proyecto</h3></div>
      <div class="modal-body">
        <p><strong>ID:</strong> {{ detalle.proy_id }}</p>
        <p><strong>Descripción:</strong> {{ detalle.descripcion }}</p>
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

    <!-- ===== Modal Imagen (placeholder) ===== -->
    <div id="modalImagenProy" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>(Opcional) Subir Imagen</h3></div>
      <div class="modal-body">
        <p>La tabla <code>proy</code> no tiene campo imagen; conserva este flujo por si lo añades luego.</p>
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

  </div>
</div>

<script>
const appProy = new Vue({
  el: '#appProy',
  data: {
    apphost,                          // definida globalmente
    proyectos: [],
    nuevoProy:  { descripcion: '' },
    formulario: {},
    detalle: {},
    ultimoCreado: null,        // <<--- NUEVO
    proySeleccionado: null
  },
  methods: {
    /* ---------- CRUD ---------- */
    obtenerProyectos() {
      axios.get(this.apphost + '/proy/listar')
        .then(r => {
          this.proyectos = r.data;
          this.$nextTick(() => {
            if ($.fn.DataTable.isDataTable('#tablaProy')) {
              $('#tablaProy').DataTable().destroy();
            }
            $('#tablaProy').DataTable({ scrollX: true, dom: 'frtip' });
          });
        });
    },
    /* 1. CREAR */
    abrirModalCrear() {
      this.nuevoProy = { descripcion: '' };
      $('#modalCrearProy').modal('show');
    },
    crearProyecto() {
        axios.post(this.apphost + '/proy/crear', this.nuevoProy)
          .then(r => {
            $('#modalCrearProy').modal('hide');
            this.obtenerProyectos();
            this.ultimoCreado = {               // <<--- guarda el recién creado
              proy_id: r.data.id,
              descripcion: this.nuevoProy.descripcion
            };
            apprise('Proyecto creado');
          });
      },
      /* EDITAR */
      guardarEdicion() {
        axios.post(this.apphost + '/proy/editar', this.formulario)
          .then(() => {
            $('#modalEditarProy').modal('hide');
            this.obtenerProyectos();
            this.ultimoCreado = null;           // <<--- oculta la tabla
            apprise('Proyecto actualizado');
          });
      },
    guardarEdicion() {
      axios.post(this.apphost + '/proy/editar', this.formulario)
        .then(() => {
          $('#modalEditarProy').modal('hide');
          this.obtenerProyectos();
          this.ultimoCreado = null;           // <<--- oculta la tabla
          apprise('Proyecto actualizado');
        });
    },
    /* 3. DETALLE */
    abrirModalDetalle(p) {
      this.detalle = { ...p };
      $('#modalDetalleProy').modal('show');
    },
    /* 4. ELIMINAR */
    eliminarProyecto(p) {
      apprise(`¿Eliminar proyecto "<b>${p.descripcion}</b>"?`, { confirm: true }, r => {
        if (r) {
          axios.post(this.apphost + '/proy/eliminar', { id: p.proy_id })
            .then(() => {
              this.obtenerProyectos();
              apprise('Proyecto eliminado');
            });
        }
      });
    },
    /* 5. IMAGEN placeholder */
    abrirModalImagen() { $('#modalImagenProy').modal('show'); }
  },
  mounted() { this.obtenerProyectos(); }
});
</script>

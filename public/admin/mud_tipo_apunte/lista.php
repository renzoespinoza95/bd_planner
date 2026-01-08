<div id="appApuntes" class="span4">

  <h2 class="page-header">Tipos de Apunte</h2>

  <!-- Botón crear -->
  <div class="form-actions">
    <button class="btn btn-success" @click="abrirModalCrear">
      <i class="icon-plus icon-white"></i> Nuevo Tipo
    </button>
  </div>

  <!-- Tabla -->
  <table id="tablaApuntes" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th style="width: 80px;">ID</th>
        <th>Descripción</th>
        <th style="width: 120px;">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="apunte in apuntes" :key="apunte.tipo_apunte_id">
        <td>{{ apunte.tipo_apunte_id }}</td>
        <td>{{ apunte.descripcion }}</td>
        <td>
          <span class="badge" :style="{ backgroundColor: apunte.color }">
            {{ apunte.color }}
          </span>
        </td>
        <td>
          <div class="btn-group">
            <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
              Opciones <span class="caret"></span>
            </button>
            <ul class="dropdown-menu">
              <li><a href="#" @click.prevent="abrirModalEditar(apunte)">Editar</a></li>
              <li><a href="#" @click.prevent="eliminarApunte(apunte)">Eliminar</a></li>
              <!-- Botón Detalle debajo de Eliminar -->
              <li><a href="#" @click.prevent="abrirModalDetalle(apunte)">Detalle</a></li>
            </ul>
          </div>
        </td>
      </tr>
    </tbody>
  </table>

  <!-- ─────────────── Modal CREAR ─────────────── -->
  <div id="modalCrear" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Nuevo Tipo de Apunte</h3></div>
    <div class="modal-body">
      <form class="form-horizontal">
        <div class="control-group">
          <label class="control-label">Descripción</label>
          <div class="controls">
            <input v-model="nuevo.descripcion" class="input-xxlarge">
          </div>
        </div>
      <!-- Color -->
      <div class="control-group">
        <label class="control-label">Color</label>
        <div class="controls">
          <input type="color" v-model="nuevo.color">
        </div>
      </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-primary" @click="crearApunte">Crear</button>
      <button class="btn" data-dismiss="modal">Cancelar</button>
    </div>
  </div>

  <!-- ─────────────── Modal EDITAR ─────────────── -->
  <div id="modalEditar" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Editar Tipo de Apunte</h3></div>
    <div class="modal-body">
      <form class="form-horizontal">
        <div class="control-group">
          <label class="control-label">Descripción</label>
          <div class="controls">
            <input v-model="form.descripcion" class="input-xxlarge">
          </div>
        </div>
      <!-- Color -->
      <div class="control-group">
        <label class="control-label">Color</label>
        <div class="controls">
          <input type="color" v-model="form.color">
        </div>
      </div>        
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-primary" @click="guardarEdicion">Guardar</button>
      <button class="btn" data-dismiss="modal">Cancelar</button>
    </div>
  </div>

  <!-- ─────────────── Modal DETALLE ─────────────── -->
  <div id="modalDetalle" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Detalle Tipo de Apunte</h3></div>
    <div class="modal-body">
      <table class="table table-bordered">
        <tr><th style="width:120px;">ID</th><td>{{ detalle.tipo_apunte_id }}</td></tr>
        <tr><th>Descripción</th><td>{{ detalle.descripcion }}</td></tr>
        <tr>
          <th>Color</th>
          <td>
            <span class="badge" :style="{ backgroundColor: detalle.color }">
              {{ detalle.color }}
            </span>
          </td>
        </tr>        
      </table>
    </div>
    <div class="modal-footer">
      <button class="btn" data-dismiss="modal">Cerrar</button>
    </div>
  </div>

  <!-- ─────────────── Modal CONFIRMAR ELIMINAR ─────────────── -->
  <div id="modalEliminar" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Eliminar Tipo de Apunte</h3></div>
    <div class="modal-body">
      <p>¿Seguro que desea eliminar <strong>{{ detalle.descripcion }}</strong>?</p>
    </div>
    <div class="modal-footer">
      <button class="btn btn-danger" @click="eliminarApunte">Sí, eliminar</button>
      <button class="btn" data-dismiss="modal">Cancelar</button>
    </div>
  </div>

</div><!-- /#appApuntes -->

<script>
const appApuntes = new Vue({
  el: '#appApuntes',
  data: {
    apuntes: [],
    nuevo:   { descripcion: '', color: '#000000' },
    form:    { tipo_apunte_id: 0, descripcion: '', color: '#000000' },
    detalle: { tipo_apunte_id: 0, descripcion: '', color: '' },
    apunteSeleccionado: null,
    apphost: apphost   // asume que ya existe en tu layout
  },
  methods: {
    listar() {
      axios.get(`${this.apphost}/tipo_apunte/listar`)
           .then(r => { this.apuntes = r.data; })
           // Espera a que Vue actualice el DOM y luego re-arma el DataTable
           .finally(() => this.$nextTick(this.rearmarDT));
    },
    abrirModalCrear() {
      this.nuevo = { descripcion: '' };
      $('#modalCrear').modal('show');
    },
    crearApunte() {
        if (!this.nuevo.descripcion.trim()) {
          return apprise('Ingrese descripción');
        }
        axios.post(`${this.apphost}/tipo_apunte/crear`, {
          descripcion: this.nuevo.descripcion,
          color:       this.nuevo.color
        })
        .then(() => {
          $('#modalCrear').modal('hide');
          apprise('Creado');
        })
        .catch(() => apprise('Error al crear'))
        .finally(() => this.listar());
    },
    abrirModalEditar(ap) {
      this.form = Object.assign({}, ap);
      $('#modalEditar').modal('show');
    },
    guardarEdicion() {
      axios.post(`${this.apphost}/tipo_apunte/editar`, {
        tipo_apunte_id: this.form.tipo_apunte_id,
        descripcion:    this.form.descripcion,
        color:          this.form.color
      })
      .then(() => {
        $('#modalEditar').modal('hide');
        this.listar();
        apprise('Actualizado');
      });
    },
    eliminarApunte(ap) {
      apprise(`¿Eliminar "<b>${ap.descripcion}</b>"?`, { confirm:true }, r => {
        if (r) {
          axios.post(`${this.apphost}/tipo_apunte/eliminar`, { id: ap.tipo_apunte_id })
               .then(() => { this.listar(); apprise('Eliminado'); });
        }
      });
    },
    abrirModalDetalle(ap) {
      this.detalle = ap;
      $('#modalDetalle').modal('show');
    },
rearmarDT() {
  const $t = $('#tablaApuntes');

  // Si ya existía, destrúyelo
  if ($.fn.DataTable.isDataTable($t)) {
    $t.DataTable().destroy();
  }

  // Vue ya pintó las filas → crea el DataTable sin 'language'
  $t.DataTable({
    scrollX: true,
    dom: 'frtip'   // sin combo “Show 10 entries”
  });
}

  },
  mounted() { this.listar(); }
});
</script>
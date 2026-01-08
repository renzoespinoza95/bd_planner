<!-- Gestión de Conceptos – SIN imagen – Bootstrap 2.3.2 + Vue 2 standalone + Axios -->
<div id="appConce" class="row-fluid">
  <div class="span12">

    <h2>Gestión de Conceptos</h2>

    <!-- Botón NUEVO -->
    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Concepto
      </button>
    </div>

    <!-- TABLA PRINCIPAL -->
    <table id="tablaConce" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Código</th>
          <th>Descripción</th>
          <th>Visible</th>
          <th>Proyecto</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in conceList" :key="item.conce_id">
          <td>{{ item.cod }}</td>
          <td>{{ item.descripcion }}</td>
          <td>{{ item.is_visible == 1 ? 'Si' : 'No' }}</td>
          <td>{{ item.proy_descripcion }}</td>
          <td>
            <div class="btn-group">
              <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                Opciones <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                <li><a href="#" @click.prevent="abrirModalEditar(item)">Editar</a></li>
                <li><a href="#" @click.prevent="eliminar(item)">Eliminar</a></li>
                <li><a href="#" @click.prevent="abrirModalDetalle(item)">Detalle</a></li>
              </ul>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- TABLA ÚLTIMO REGISTRO AGREGADO -->
    <h4>Último Concepto Agregado</h4>
    <div v-if="ultimo">
      <table class="table table-bordered" style="background:#f5f5f5;">
        <thead style="background:#ccc;">
          <tr>
            <th>Código</th>
            <th>Descripción</th>
            <th>Visible</th>
            <th>Proyecto</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>{{ ultimo.cod }}</td>
            <td>{{ ultimo.descripcion }}</td>
            <td>{{ ultimo.is_visible == 1 ? 'Si' : 'No' }}</td>
            <td>{{ ultimo.proy_descripcion }}</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p v-else>(vacío)</p>

    <!-- ──────────── MODALES ──────────── -->

    <!-- CREAR -->
    <div id="modalCrear" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Nuevo Concepto</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Código</label>
            <div class="controls"><input v-model="form.cod" class="input-medium"></div>
          </div>
          <div class="control-group">
            <label class="control-label">Descripción</label>
            <div class="controls"><input v-model="form.descripcion" class="input-xxlarge"></div>
          </div>
          <div class="control-group">
            <label class="control-label">Visible</label>
            <div class="controls">
              <select v-model.number="form.is_visible">
                <option :value="1">Si</option>
                <option :value="0">No</option>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Proyecto</label>
            <div class="controls">
              <select id="selectProyCrear" style="width:100%;"></select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="crear">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- EDITAR -->
    <div id="modalEditar" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Editar Concepto</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Código</label>
            <div class="controls"><input v-model="form.cod" class="input-medium"></div>
          </div>
          <div class="control-group">
            <label class="control-label">Descripción</label>
            <div class="controls"><input v-model="form.descripcion" class="input-xxlarge"></div>
          </div>
          <div class="control-group">
            <label class="control-label">Visible</label>
            <div class="controls">
              <select v-model.number="form.is_visible">
                <option :value="1">Si</option>
                <option :value="0">No</option>
              </select>
            </div>
          </div>
          <div class="control-group">
            <label class="control-label">Proyecto</label>
            <div class="controls">
              <select id="selectProyEditar" style="width:100%;"></select>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="actualizar">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- DETALLE -->
    <div id="modalDetalle" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Detalle de Concepto</h3></div>
      <div class="modal-body">
        <p><strong>Código:</strong> {{ seleccionado.cod }}</p>
        <p><strong>Descripción:</strong> {{ seleccionado.descripcion }}</p>
        <p><strong>Visible:</strong> {{ seleccionado.is_visible == 1 ? 'Si' : 'No' }}</p>
        <p><strong>Proyecto:</strong> {{ seleccionado.proy_descripcion }}</p>
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

  </div>
</div>

<script>
/* Requiere: vue@2.x, axios, jquery, bootstrap 2.3.2, select2, apprise */
new Vue({
  el: '#appConce',
  data: {
    apphost: typeof apphost !== 'undefined' ? apphost : '',
    conceList: [],
    form:    { conce_id: null, cod: '', descripcion: '', is_visible: 1, proy_id: null },
    ultimo:  null,
    seleccionado: {}
  },
  methods: {
    /* ───── CRUD ───────────────────────────────── */
    obtener() {
      axios.get(this.apphost + '/conce/listar')
           .then(r => (this.conceList = r.data));
    },
    crear() {
      axios.post(this.apphost + '/conce/crear', this.form)
           .then(r => {
             this.ultimo = r.data;           // mostrar nuevo
             $('#modalCrear').modal('hide');
             this.obtener();
             apprise('Concepto creado');
           });
    },
    actualizar() {
      axios.post(this.apphost + '/conce/editar', this.form)
           .then(() => {
             this.ultimo = null;             // quitar tabla gris tras edición
             $('#modalEditar').modal('hide');
             this.obtener();
             apprise('Concepto actualizado');
           });
    },
    eliminar(item) {
      apprise(`¿Eliminar \"<b>${item.descripcion}</b>\"?`, { confirm: true }, resp => {
        if (!resp) return;
        axios.post(this.apphost + '/conce/eliminar', { conce_id: item.conce_id })
             .then(() => {
               if (this.ultimo && this.ultimo.conce_id === item.conce_id) this.ultimo = null;
               this.obtener();
               apprise('Eliminado');
             });
      });
    },

    /* ───── MODALES ───────────────────────────── */
    abrirModalCrear () {
      this.form = { conce_id:null, cod:'', descripcion:'', is_visible:1, proy_id:null };
      $('#modalCrear').modal('show');
      this.$nextTick(() => {
        this.initSelect2('#selectProyCrear', null,
                         v => (this.form.proy_id = v),
                         '#modalCrear');
      });
    },
    abrirModalEditar (item) {
      this.form = Object.assign({}, item);
      $('#modalEditar').modal('show');
      this.$nextTick(() => {
        this.initSelect2('#selectProyEditar', item.proy_id,
                         v => (this.form.proy_id = v),
                         '#modalEditar');
      });
    },
    abrirModalDetalle(item) {
      this.seleccionado = item;
      $('#modalDetalle').modal('show');
    },

    /* ───── SELECT2 helper ────────────────────── */
    // helper definitivo: llama SIEMPRE que abras el modal
    initSelect2 (selector, selected, cb, parentSel) {
        axios.get(this.apphost + '/proy/listar').then(r => {
          const sel    = $(selector);
          const parent = $(parentSel);

          /* 1) Destruir instancia previa */
          if (sel.data('select2')) {
            sel.select2('destroy');
          }

          /* 2) Eliminar explícitamente cualquier contenedor huérfano */
          sel.next('.select2').remove();

          /* 3) Vaciar opciones y limpiar selección */
          sel.empty().val(null);

          /* 4) Dataset – ids como cadena */
          const items = r.data.map(x => ({ id: String(x.proy_id), text: x.descripcion }));

          /* 5) Crear Select2 */
          sel.select2({
            data: items,
            placeholder: 'Seleccione proyecto…',
            allowClear: true,
            dropdownParent: parent,
            width: 'resolve',
            minimumResultsForSearch: 0        // buscador siempre visible
          });

          /* 6) Valor inicial */
          if (selected != null) {
            sel.val(String(selected)).trigger('change');
          } else {
            cb(null);
          }

          /* 7) Propagar cambios */
          sel.off('change._proy')             // namespace para evitar duplicados
             .on('change._proy', e => {
               const v = $(e.target).val();
               cb(v ? parseInt(v, 10) : null);
             });
        });
      }
  },
  mounted() {
    this.obtener();
  }
});
</script>

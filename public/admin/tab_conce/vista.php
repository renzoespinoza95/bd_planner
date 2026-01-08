<!-- Gestión de Conceptos – Bootstrap 2.3.2 + Vue 2 standalone + Axios + DataTables -->
<div id="appConce" class="row-fluid">
  <div class="span6">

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
          <td class="text-right">
            {{ parseFloat(item.monto).toFixed(2) }}    <!-- ← formateo -->
          </td>          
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
            <td class="text-right">
              {{ parseFloat(item.monto).toFixed(2) }}    <!-- ← formateo -->
            </td>            
          </tr>
        </tbody>
      </table>
    </div>
    <p v-else>(vacío)</p>

    <!-- ======================== MODALES ======================== -->

    <!-- CREAR -->
    <div id="modalCrear" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Nuevo Concepto</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Código</label>
            <div class="controls"><input v-model="form.cod" class="input-medium" readonly></div>
          </div>
          <div class="control-group">
            <label class="control-label">Proyecto</label>
            <div class="controls"><select id="selectProyCrear" style="width:100%;"></select></div>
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
            <label class="control-label">Monto</label>
            <div class="controls">
              <input type="number" 
                     step="0.01" 
                     v-model.number="form.monto" 
                     class="input-small">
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
            <label class="control-label">Monto</label>
            <div class="controls">
              <input type="number" 
                     step="0.01" 
                     v-model.number="form.monto" 
                     class="input-small">
            </div>
          </div>
          
          <div class="control-group">
            <label class="control-label">Proyecto</label>
            <div class="controls"><select id="selectProyEditar" style="width:100%;"></select></div>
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
      <div class="modal-footer"><button class="btn" data-dismiss="modal">Cerrar</button></div>
    </div>

  </div>
</div>

<script>
/* Requiere: Vue 2, Axios, jQuery, Bootstrap 2.3.2, DataTables, Select2, Apprise */
new Vue({
  el: '#appConce',
  data: {
    apphost: typeof apphost !== 'undefined' ? apphost : '',
    conceList: [],
    form: { 
      conce_id: null, cod: '', descripcion: '', 
      is_visible: 1, proy_id: null, monto: 0      // ← monto por defecto
    },
    ultimo: null,
    seleccionado: {}
  },
  methods: {
    /* ---------- DataTables helper ---------- */
    reinitDataTable () {
      this.$nextTick(() => {
        if ($.fn.DataTable.isDataTable('#tablaConce')) {
          $('#tablaConce').DataTable().destroy();
        }
        $('#tablaConce').DataTable({ scrollX:true, dom:'frtip' });
      });
    },

    /* ---------- CRUD ---------- */
    obtener () {
      axios.get(this.apphost + '/conce/listar').then(r => {
        this.conceList = r.data;
        this.reinitDataTable();
      });
    },
    crear () {
      axios.post(this.apphost + '/conce/crear', this.form).then(resp => {
        const data = resp.data; // puede ser objeto o null

        /* Si el backend devolvió un registro válido, úsalo; si no,
           crea una copia local con un ID temporal y el texto de proyecto */
        const nuevo = (data && data.conce_id)
          ? data
          : {
              ...this.form,
              conce_id: Date.now(),              // ID temporal sólo para la tabla
              proy_descripcion: this.proyTextById(this.form.proy_id)
            };

        /* 1- Muestra en la tabla gris */
        this.ultimo = nuevo;
        /* 2- Inserta en la tabla principal (arriba) */
        this.conceList.unshift(nuevo);
        /* 3- Re-inicializa DataTables */
        this.reinitDataTable();
        /* 4- Cierra modal y notifica */
        $('#modalCrear').modal('hide');
        apprise('Concepto creado');
      }).catch(() => apprise('Error al crear. Revisa el servidor.'));
    },

    actualizar () {
      axios.post(this.apphost + '/conce/editar', this.form).then(() => {
        const idx = this.conceList.findIndex(x => x.conce_id === this.form.conce_id);
        if (idx !== -1) {
          const updated = { ...this.form, proy_descripcion: this.proyTextById(this.form.proy_id) };
          this.conceList.splice(idx, 1, updated);
        }
        this.ultimo = null;
        this.reinitDataTable();
        $('#modalEditar').modal('hide');
        apprise('Concepto actualizado');
      });
    },
    eliminar (item) {
      apprise(`¿Eliminar \"<b>${item.descripcion}</b>\"?`, { confirm:true }, ok => {
        if (!ok) return;
        axios.post(this.apphost + '/conce/eliminar', { conce_id:item.conce_id }).then(() => {
          this.conceList = this.conceList.filter(x => x.conce_id !== item.conce_id);
          if (this.ultimo && this.ultimo.conce_id === item.conce_id) this.ultimo = null;
          this.reinitDataTable();
          apprise('Eliminado');
        });
      });
    },
    /* ---------- Texto del proyecto ---------- */
    proyTextById (id) {
      const opt = this.cachedProys.find(p => p.proy_id === id);
      return opt ? opt.descripcion : '';
    },

    /* ---------- MODALES ---------- */
    abrirModalCrear () {
      this.form = { 
        conce_id:null, 
        cod: this.nextCodigo(),
        descripcion:'', is_visible:1, proy_id:null };
      $('#modalCrear').modal('show');
      this.$nextTick(() => {
        this.initSelect2('#selectProyCrear', null, v => (this.form.proy_id = v), '#modalCrear');
      });
    },
    abrirModalEditar (item) {
      this.form = { ...item };
      $('#modalEditar').modal('show');
      this.$nextTick(() => {
        this.initSelect2('#selectProyEditar', item.proy_id, v => (this.form.proy_id = v), '#modalEditar');
      });
    },
    abrirModalDetalle (item) {
      this.seleccionado = item;
      $('#modalDetalle').modal('show');
    },

    /* ---------- Select2 helper ---------- */
    initSelect2 (selector, selected, cb, parentSel) {
        axios.get(this.apphost + '/proy/listar').then(r => {

          /* refs */
          const sel    = $(selector);
          const parent = $(parentSel);

          /* destruir y limpiar */
          if (sel.data('select2')) sel.select2('destroy');
          sel.next('.select2').remove();
          sel.empty();                         // fuera todo

          /* 1️⃣ ───── opción vacía para el placeholder */
          sel.append(new Option('', '', true, true));   // label vacío, value '', seleccionado=false

          /* 2️⃣ ───── resto de opciones */
          r.data.forEach(p => sel.append(new Option(p.descripcion, p.proy_id)));

          /* 3️⃣ ───── crear Select2 */
          sel.select2({
            placeholder: 'Seleccione proyecto…',
            allowClear: true,
            dropdownParent: parent,
            width: 'resolve',
            minimumResultsForSearch: 0
          });

          /* 4️⃣ ───── valor inicial */
          if (selected != null) {
            sel.val(String(selected)).trigger('change');
          } else {
            sel.val(null).trigger('change');   // fuerza mostrar placeholder
            cb(null);                          // modelo = null
          }

          /* 5️⃣ ───── propagar cambios */
          sel.off('change._proy').on('change._proy', e => {
            const v = $(e.target).val();
            cb(v ? parseInt(v,10) : null);
          });
        });
      },
      nextCodigo () {
        const max = this.conceList.reduce((m, c) => {
          const n = parseInt(c.cod, 10);         // ignora códigos no numéricos
          return isNaN(n) ? m : Math.max(m, n);
        }, 0);
        return String(max + 1).padStart(4, '0'); // 0001 → 0002 …
      }

  },
  mounted () {
    this.cachedProys = [];   // caché local de proyectos
    this.obtener();
  }
});
</script>

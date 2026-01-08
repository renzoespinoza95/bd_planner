<!-- ==================== APUNTES ==================== -->
<div id="appApuntes" class="row-fluid">
  <div class="span10">

    <h2>Gestión de Apuntes</h2>

    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Apunte
      </button>
    </div>

    <!-- ===== Tabla ===== -->
    <table id="tablaApuntes" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th style="width:70px;">ID</th>
          <th>Tipo</th>
          <th>Fecha</th>
          <th>Visto</th>
          <th>Texto</th>
          <th style="width:120px;">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr 
        v-for="ap in apuntes" 
        :key="ap.apunte_id"
        :style="{ backgroundColor: ap.color }"
        >
          <td>{{ ap.apunte_id }}</td>
          <td>{{ ap.tipo }}</td>
          <td>{{ ap.fecha_creacion }}</td>
          <td>{{ ap.is_visto == 1 ? 'Sí' : 'No' }}</td>          
          <td v-html="ap.texto"></td>
          <td>
            <div class="btn-group">
              <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                Opciones <span class="caret"></span>
              </button>
              <ul class="dropdown-menu">
                <li><a href="#" @click.prevent="abrirModalEditar(ap)">Editar</a></li>
                <li><a href="#" @click.prevent="eliminarApunte(ap)">Eliminar</a></li>
                <!-- botón Detalle debajo de Eliminar -->
                <li><a href="#" @click.prevent="abrirModalDetalle(ap)">Detalle</a></li>
              </ul>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- ===== Modal CREAR ===== -->
    <div id="modalCrear" class="modal hide fade fullscreen" tabindex="-1">
      <div class="modal-header"><h3>Nuevo Apunte</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Tipo</label>
            <div class="controls">
              <select v-model="nuevo.tipo_apunte_id">
                <option v-for="t in tipos" :value="t.tipo_apunte_id">{{ t.descripcion }}</option>
              </select>
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Texto</label>
            <div class="controls">
              <textarea id="summernoteCrear" ref="summernoteCrear" rows="6" class="input-xxlarge"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="crearApunte">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- ===== Modal EDITAR ===== -->
    <div id="modalEditar" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Editar Apunte</h3></div>
      <div class="modal-body">
        <form class="form-horizontal">
          <div class="control-group">
            <label class="control-label">Tipo</label>
            <div class="controls">
              <select v-model="form.tipo_apunte_id">
                <option v-for="t in tipos" :value="t.tipo_apunte_id">{{ t.descripcion }}</option>
              </select>
            </div>
          </div>

          <div class="control-group">
            <label class="control-label">Texto</label>
            <div class="controls">
              <textarea id="summernoteEditar" ref="summernoteEditar" rows="6" class="input-xxlarge"></textarea>
            </div>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarEdicion">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- ===== Modal DETALLE ===== -->
    <div id="modalDetalle" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Detalle del Apunte</h3></div>
      <div class="modal-body">
        <table class="table table-bordered">
          <tr><th style="width:120px;">ID</th><td>{{ detalle.apunte_id }}</td></tr>
          <tr><th>Tipo</th><td>{{ detalle.tipo }}</td></tr>
          <tr><th>Fecha</th><td>{{ detalle.fecha_creacion }}</td></tr>
          <tr><th>Visto</th><td>{{ detalle.is_visto ? 'Sí' : 'No' }}</td></tr>
          <tr><th>Texto</th><td v-html="detalle.texto"></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

  </div>
</div>

<script>
window.vmAp = new Vue({
  el: '#appApuntes',
  data: {
    apphost: apphost,           // tu URL base ya definida
    apuntes: [],
    tipos: [],
    nuevo: { tipo_apunte_id: '', texto:'' },
    form:  { apunte_id:0, tipo_apunte_id:'', texto:'' },
    detalle: {},
    dt: null      // instancia de DataTable
  },
  methods:{
    /* ---------- Carga inicial ---------- */
      listar() {
      // 1️⃣ Mostrar bloqueo
      $.blockUI({ 
        message: '<h4>Cargando apuntes…</h4>',
        css: { 
          border: 'none',
          padding: '15px',
          backgroundColor: '#000',
          '-webkit-border-radius': '10px',
          '-moz-border-radius': '10px',
          opacity: .6,
          color: '#fff'
        }
      });

      // 2️⃣ Petición AJAX
      axios.get(`${this.apphost}/apunte/listar`)
        .then(r => {
          // 3️⃣ Actualizar array
          this.apuntes = r.data;

          // 4️⃣ Esperar al próximo render
          this.$nextTick(() => {
            // 5️⃣ Limpiar la tabla
            this.dt.clear();

            // 6️⃣ Añadir cada fila y colorear
            this.apuntes.forEach(ap => {
              // 5ª columna con ancho fijo 200px
              const cellTexto = `
                <div style="
                  width: 500px;
                  overflow: hidden;
                  white-space: nowrap;
                  text-overflow: ellipsis;
                ">
                  ${ap.texto}
                </div>
              `;

              // HTML de acciones con clases y data-id
              const actionsHtml = `
                <div class="btn-group">
                  <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                    Opciones <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li>
                      <a href="#" class="editar-apunte" data-id="${ap.apunte_id}">
                        Editar
                      </a>
                    </li>
                    <li>
                      <a href="#" class="eliminar-apunte" data-id="${ap.apunte_id}">
                        Eliminar
                      </a>
                    </li>
                    <li>
                      <a href="#" class="detalle-apunte" data-id="${ap.apunte_id}">
                        Detalle
                      </a>
                    </li>
                  </ul>
                </div>
              `;

              // 7️⃣ Agregar fila a DataTable
              const rowNode = this.dt.row.add([
                ap.apunte_id,
                ap.tipo,
                ap.fecha_creacion,                
                cellTexto,
                actionsHtml
              ]).node();

              // 8️⃣ Aplicar color de fondo
              $(rowNode).css('background-color', ap.color);
            });

            // 9️⃣ Redibujar sin resetear paginación
            this.dt.draw(false);
          });
        })
        .finally(() => {
          // 🔟 Quitar bloqueo
          $.unblockUI();
        });
    },
    cargarTipos(){
      axios.get(`${this.apphost}/tipo_apunte/listar`)
           .then(r=>{ this.tipos = r.data; });
    },

    /* ---------- DataTable ---------- */
    rearmarDT(){
      const $t = $('#tablaApuntes');
      if ($.fn.DataTable.isDataTable($t)) $t.DataTable().destroy();
      $t.DataTable({
        scrollX: true,
        dom: 'frtip',
        order: [[ 0, 'desc' ]]  // índice 0 = primera columna, 'desc' = descendente
      });
    },

    /* ---------- Crear ---------- */
    abrirModalCrear(){
      this.nuevo = { tipo_apunte_id:'', texto:'' };
      $('#modalCrear').modal('show');
      this.$nextTick(()=> $(this.$refs.summernoteCrear).summernote('code', ''));
    },
    crearApunte(){
      this.nuevo.texto = $(this.$refs.summernoteCrear).summernote('code');
      if(!this.nuevo.tipo_apunte_id||!this.nuevo.texto.trim()) return apprise('Complete los campos');

      $.blockUI({ 
        message: '<h4>Creando apunte…</h4>',
        css: { 
          border: 'none', 
          padding: '15px', 
          backgroundColor: '#000', 
          '-webkit-border-radius': '10px', 
          '-moz-border-radius': '10px', 
          opacity: .6, 
          color: '#fff' 
        }
      });

      axios.post(`${this.apphost}/apunte/crear`, this.nuevo)
           .then(()=>{ $('#modalCrear').modal('hide'); apprise('Creado'); })
           .finally(() => {
             $.unblockUI();
             this.listar();
           });
    },

    /* ---------- Editar ---------- */
    abrirModalEditar(ap){
      this.form = Object.assign({}, ap);                // clonar
      $('#modalEditar').modal('show');
      this.$nextTick(()=> $(this.$refs.summernoteEditar).summernote('code', this.form.texto));
    },
    guardarEdicion(){
      this.form.texto = $(this.$refs.summernoteEditar).summernote('code');

         // Mostrar bloqueo
      $.blockUI({ 
        message: '<h4>Actualizando apunte…</h4>',
        css: { 
          border: 'none', 
          padding: '15px', 
          backgroundColor: '#000', 
          '-webkit-border-radius': '10px', 
          '-moz-border-radius': '10px', 
          opacity: .6, 
          color: '#fff' 
        }
      });
      
      axios.post(`${this.apphost}/apunte/editar`, this.form)
           .then(()=>{ $('#modalEditar').modal('hide'); apprise('Actualizado'); })
           .finally(() => {
             $.unblockUI();
             this.listar();
           });
    },

    /* ---------- Eliminar ---------- */
    eliminarApunte(ap){
      apprise(`¿Eliminar apunte <b>#${ap.apunte_id}</b>?`, {confirm:true}, r=>{
        if(r){
          axios.post(`${this.apphost}/apunte/eliminar`, { id: ap.apunte_id })               
               .finally(()=> this.listar());
        }
      });
    },

    /* ---------- Detalle ---------- */
    abrirModalDetalle(ap){
      this.detalle = ap;
      $('#modalDetalle').modal('show');
    }
  },
  mounted(){
    this.cargarTipos();    
    // inicializas solo una vez
    this.dt = $('#tablaApuntes').DataTable({
      scrollX: true,
      dom: 'frtip',
      order: [[0, 'desc']]
    });

    // Delegamos los clicks sobre cada acción:
   const self = this;
  $('#tablaApuntes tbody')
    .on('click', 'a.editar-apunte', function(e){
      e.preventDefault();
      const id = $(this).data('id');           // puede venir string o number
      const ap = self.apuntes.find(a => a.apunte_id == id);
      if (!ap) {
        console.error(`Apunte no encontrado para id=${id}`, self.apuntes);
        return;
      }
      self.abrirModalEditar(ap);
    })
    .on('click', 'a.eliminar-apunte', function(e){
      e.preventDefault();
      const id = $(this).data('id');
      const ap = self.apuntes.find(a => a.apunte_id == id);
      if (!ap) return;
      self.eliminarApunte(ap);
    })
    .on('click', 'a.detalle-apunte', function(e){
      e.preventDefault();
      const id = $(this).data('id');
      const ap = self.apuntes.find(a => a.apunte_id == id);
      if (!ap) {
        console.error(`Apunte no encontrado para id=${id}`, self.apuntes);
        return;
      }
      self.abrirModalDetalle(ap);
    });

    // inicializa Summernote (se reutiliza en ambos modales)
    $(this.$refs.summernoteCrear).summernote({ height:200 });
    $(this.$refs.summernoteEditar).summernote({ height:200 });

    this.listar();
  }
});
</script>

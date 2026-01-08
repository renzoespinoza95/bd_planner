<div class="container-fluid" id="appMes">

  <h2>Gestión de Meses</h2>

  <div class="form-actions">
    <button class="btn btn-success" @click="abrirModalCrear">
      <i class="icon-plus icon-white"></i> Nuevo Mes
    </button>
  </div>

  <table id="tablaMes" class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>ID</th>
        <th>Año</th>
        <th>Nombre</th>
        <th>Actual</th>
        <th class="span10">Acciones</th>
      </tr>
    </thead>
    <tbody>
      <tr v-for="m in meses" :key="m.mes_id">
        <td>{{ m.mes_id }}</td>
        <td>{{ m.anio }}</td>
        <td>{{ m.nombre }}</td>
        <td>{{ m.is_actual }}</td>
        <td>
          <div class="btn-group">
            <button class="btn btn-mini btn-primary dropdown-toggle"
                    data-toggle="dropdown">
              Opciones <span class="caret"></span>
            </button>
            <ul class="dropdown-menu">
              <li><a href="#" @click.prevent="abrirModalEditar(m)">Editar</a></li>
              <li><a href="#" @click.prevent="eliminarMes(m)">Eliminar</a></li>
              <li><a href="#" @click.prevent="abrirModalDetalle(m)">Detalle</a></li><!-- ⬅ botón debajo -->
            </ul>
          </div>
        </td>
      </tr>
    </tbody>
  </table>

  <!-- ========== MODAL CREAR ========== -->
  <div id="modalCrear" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Nuevo Mes</h3></div>
    <div class="modal-body">
      <form class="form-horizontal">
        <div class="control-group"><label class="control-label">Año</label>
          <div class="controls">
            <input v-model.number="nuevoMes.anio" type="number" class="input-small">
          </div>
        </div>

        <div class="control-group"><label class="control-label">Nombre</label>
          <div class="controls">
            <input v-model="nuevoMes.nombre" class="input-medium">
          </div>
        </div>

        <div class="control-group"><label class="control-label">Actual</label>
          <div class="controls">
            <select v-model.number="nuevoMes.is_actual" class="input-small">
              <option :value="1">Sí</option>
              <option :value="0">No</option>
            </select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-primary" @click="crearMes">Crear</button>
      <button class="btn" data-dismiss="modal">Cancelar</button>
    </div>
  </div>

  <!-- ========== MODAL EDITAR ========== -->
  <div id="modalEditar" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Editar Mes</h3></div>
    <div class="modal-body">
      <form class="form-horizontal">
        <div class="control-group"><label class="control-label">Año</label>
          <div class="controls">
            <input v-model.number="formMes.anio" type="number" class="input-small">
          </div>
        </div>

        <div class="control-group"><label class="control-label">Nombre</label>
          <div class="controls">
            <input v-model="formMes.nombre" class="input-medium">
          </div>
        </div>

        <div class="control-group"><label class="control-label">Actual</label>
          <div class="controls">
            <select v-model.number="formMes.is_actual" class="input-small">
              <option :value="1">Sí</option>
              <option :value="0">No</option>
            </select>
          </div>
        </div>
      </form>
    </div>
    <div class="modal-footer">
      <button class="btn btn-primary" @click="guardarMes">Guardar</button>
      <button class="btn" data-dismiss="modal">Cancelar</button>
    </div>
  </div>

  <!-- ========== MODAL DETALLE ========== -->
  <div id="modalDetalle" class="modal hide fade" tabindex="-1">
    <div class="modal-header"><h3>Detalle del Mes</h3></div>
    <div class="modal-body">
      <table class="table table-bordered table-striped">
        <tr><th>ID</th><td>{{ detalleMes.mes_id }}</td></tr>
        <tr><th>Año</th><td>{{ detalleMes.anio }}</td></tr>
        <tr><th>Nombre</th><td>{{ detalleMes.nombre }}</td></tr>
        <tr><th>Actual</th><td>{{ detalleMes.is_actual }}</td></tr>
      </table>
    </div>
    <div class="modal-footer">
      <button class="btn" data-dismiss="modal">Cerrar</button>
    </div>
  </div>

</div><!-- /#appMes -->
<script>
new Vue({
  el: '#appMes',
  data: {
    meses: [],
    nuevoMes: {anio: new Date().getFullYear(), nombre:'', is_actual:0},
    formMes:  {},
    detalleMes:{}
  },
  methods:{
    /* ---- DataTable + carga ---- */
    cargarMeses(){
      axios.get(apphost+'/mes/listar')
        .then(r=>{
          this.meses = r.data;
          this.$nextTick(()=>{
            if($.fn.DataTable.isDataTable('#tablaMes')){
              $('#tablaMes').DataTable().destroy();
            }
            $('#tablaMes').DataTable({scrollX:true, dom:'frtip'});
          });
        });
    },

    /* ---- Crear ---- */
    abrirModalCrear(){
      this.nuevoMes = {anio:new Date().getFullYear(), nombre:'', is_actual:0};
      $('#modalCrear').modal('show');
    },
    crearMes(){
      axios.post(apphost+'/mes/crear', this.nuevoMes)
        .then(()=>{
          $('#modalCrear').modal('hide');
          this.cargarMeses();
          apprise('Mes creado');
        });
    },

    /* ---- Editar ---- */
    abrirModalEditar(m){
      this.formMes = Object.assign({}, m);
      $('#modalEditar').modal('show');
    },
    guardarMes(){
      axios.post(apphost+'/mes/editar', this.formMes)
        .then(()=>{
          $('#modalEditar').modal('hide');
          this.cargarMeses();
          apprise('Mes actualizado');
        });
    },

    /* ---- Eliminar ---- */
    eliminarMes(m){
      apprise(`¿Eliminar mes <b>${m.nombre} ${m.anio}</b>?`, {confirm:true}, resp=>{
        if(resp){
          axios.post(apphost+'/mes/eliminar', {mes_id:m.mes_id})
            .then(()=>{
              this.cargarMeses();
              apprise('Mes eliminado');
            });
        }
      });
    },

    /* ---- Detalle ---- */
    abrirModalDetalle(m){
      this.detalleMes = m;
      $('#modalDetalle').modal('show');
    }
  },
  mounted(){ this.cargarMeses(); }
});
</script>
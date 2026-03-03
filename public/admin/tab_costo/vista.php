<div class="wrapper" id="appVida">

  <!-- TABS -->
  <div class="tabs-top clearfix">

    <div style="float:left;">
      <button :class="{'active-tab':tab==='costo'}"
              @click="tab='costo'">Costo</button>

      <button :class="{'active-tab':tab==='proyecto'}"
              @click="tab='proyecto'">Proyecto</button>
    </div>

    <div class="dropdown" style="float:right;">
      <button class="btn dropdown-toggle"
              data-toggle="dropdown">
        Opciones <span class="caret"></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-right">
        <li>
          <a href="#" @click.prevent="abrirModalProyectos">
            Proyectos
          </a>
        </li>

        <li>
          <a href="#" @click.prevent="abrirModalGastos">
            Gastos
          </a>
        </li>
      </ul>
    </div>

  </div>


  <div class="panel-main">

    <!-- HEADER MES -->
    <div class="calendar-header">
      <span class="nav-arrow" @click="mesAnterior">&#8249;</span>
      <span class="month-title">{{ nombreMes }} {{ anio }}</span>
      <span class="nav-arrow" @click="mesSiguiente">&#8250;</span>
    </div>

    <div class="calendar-body">

      <!-- LEYENDA -->
      <div class="legend">

        <!-- 🔴 TAB COSTO -->
        <div v-if="tab==='costo'">

          <div class="legend-item">
            <span class="legend-color" style="background:red"></span>
            Día consumido
          </div>

          <div class="resumen">
            <div style="color:lime; font-weight:bold;">
              Saldo actual: 
              {{ Number(saldoActual).toFixed(2) }}
              ({{ diasPosibles }} días)
            </div>

            <div class="consumido">
              Consumido: {{ Number(consumido).toFixed(2) }}
            </div>

          </div>

        </div>


        <!-- 🟡 TAB PROYECTO -->
        <div v-if="tab==='proyecto'">

          <div v-for="p in proyectosSinInicio"
           :key="p.proyecto_id"
           class="legend-item">
            <span class="legend-color"
                  :style="{background:p.color}">
            </span>
            {{ p.nombre }}
          </div>

        </div>

      </div>

<div class="calendar-right">

    <div class="weekdays">
      <span>D</span>
      <span>L</span>
      <span>M</span>
      <span>M</span>
      <span>J</span>
      <span>V</span>
      <span>S</span>
    </div>

      <!-- CALENDARIO -->
      <div class="calendar-grid">

        <div v-for="d in dias"
             :key="d.fecha"
             class="day"
             :class="claseDia(d)"
             :style="estiloDia(d)"
             @click="clickDia(d)">
          <span class="numero">{{ d.numero }}</span>
        </div>

      </div>

  </div>

      </div>
  </div>


<div id="modalListaProyectos" class="modal hide fade">
  <div class="modal-header">
    <h3>Proyectos</h3>
  </div>

  <div class="modal-body">

    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Tipo</th>
          <th>Color</th>
          <th width="120">Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="p in listaProyectos"
            :key="p.proyecto_id">

          <td>{{ p.nombre }}</td>
          <td>{{ p.tipo_nombre }}</td>
          <td>
            <span :style="{background:p.color}"
                  style="display:inline-block;width:20px;height:20px;border-radius:50%;">
            </span>
          </td>

          <td>
            <div class="dropdown">
              <button class="btn btn-small dropdown-toggle"
                      data-toggle="dropdown">
                ⋮
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="#" @click.prevent="editarProyecto(p)">
                    Editar
                  </a>
                </li>
                <li>
                  <a href="#" @click.prevent="confirmarEliminar(p)">
                    Eliminar
                  </a>
                </li>
              </ul>
            </div>
          </td>

        </tr>
      </tbody>
    </table>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="abrirAgregarProyecto">
      Agregar
    </button>
    <button class="btn" data-dismiss="modal">Cerrar</button>
  </div>
</div>



<div id="modalEditarProyecto" class="modal hide fade">
  <div class="modal-header">
    <h3>Editar Proyecto</h3>
  </div>

  <div class="modal-body">

    <label>Nombre</label>
    <input type="text"
           v-model="formProyecto.nombre"
           class="input-xlarge">

    <label>Tipo</label>
    <select v-model="formProyecto.tipo_proyecto_id"
            class="input-xlarge">
      <option v-for="t in tiposProyecto"
              :value="t.tipo_proyecto_id">
        {{ t.nombre }}
      </option>
    </select>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="guardarEdicionProyecto">
      Guardar
    </button>
    <button class="btn" data-dismiss="modal">Cancelar</button>
  </div>
</div>



<div id="modalAgregarProyecto" class="modal hide fade">
  <div class="modal-header">
    <h3>Agregar Proyecto</h3>
  </div>

  <div class="modal-body">

    <label>Nombre</label>
    <input type="text"
           v-model="nuevoProyecto.nombre"
           class="input-xlarge">

    <label>Tipo</label>
    <select v-model="nuevoProyecto.tipo_proyecto_id"
            class="input-xlarge">
      <option v-for="t in tiposProyecto"
              :value="t.tipo_proyecto_id">
        {{ t.nombre }}
      </option>
    </select>

    <label>Color</label>
    <div>
      <span v-for="c in coloresBasicos"
            @click="nuevoProyecto.color=c"
            :style="{
               background:c,
               display:'inline-block',
               width:'25px',
               height:'25px',
               margin:'5px',
               cursor:'pointer',
               transition:'all .2s ease',
               border:nuevoProyecto.color===c
                      ? '3px solid black'
                      : '1px solid #ccc'
            }">
      </span>

    </div>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="guardarNuevoProyecto">
      Crear
    </button>
    <button class="btn" data-dismiss="modal">Cancelar</button>
  </div>
</div>


<div id="modalListaGastos" class="modal hide fade">
  <div class="modal-header">
    <h3>Gastos</h3>
  </div>

  <div class="modal-body">

    <div style="margin-bottom:15px;
                font-weight:bold;
                color:#F6CB00;
                font-size:14px;">

      Gasto diario promedio:
      <span style="color:#00ff9d;">
        {{ Number(gastoDia).toFixed(2) }}
      </span>

    </div>

    <div style="margin-bottom:15px;
                font-weight:bold;
                color:#F6CB00;
                font-size:14px;">

      Total gastos:
      <span style="color:#ff7675;">
        {{ totalGastos.toFixed(2) }}
      </span>

    </div>    


    <table class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Monto</th>
          <th>Activo</th>
          <th width="120">Acciones</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="g in listaGastos"
            :key="g.gasto_id">

          <td>{{ g.motivo }}</td>
          <td>{{ Number(g.monto).toFixed(2) }}</td>
          <td>{{ g.is_activo==1 ? 'Sí' : 'No' }}</td>

          <td>
            <div class="dropdown">
              <button class="btn btn-small dropdown-toggle"
                      data-toggle="dropdown">
                ⋮
              </button>
              <ul class="dropdown-menu">
                <li>
                  <a href="#" @click.prevent="editarGasto(g)">
                    Editar
                  </a>
                </li>
                <li>
                  <a href="#" @click.prevent="confirmarEliminarGasto(g)">
                    Eliminar
                  </a>
                </li>
              </ul>
            </div>
          </td>

        </tr>
      </tbody>
    </table>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="abrirAgregarGasto">
      Agregar
    </button>
    <button class="btn" data-dismiss="modal">Cerrar</button>
  </div>
</div>


<div id="modalEditarGasto" class="modal hide fade">
  <div class="modal-header">
    <h3>Editar Gasto</h3>
  </div>

  <div class="modal-body">

    <label>Motivo</label>
    <input type="text"
           v-model="formGasto.motivo"
           class="input-xlarge">

    <label>Monto</label>
    <input type="number"
           step="0.01"
           v-model="formGasto.monto"
           class="input-xlarge">

    <label>
      <input type="checkbox"
             v-model="formGasto.is_activo"
             :true-value="1"
             :false-value="0">
      Activo
    </label>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="guardarEdicionGasto">
      Guardar
    </button>
    <button class="btn" data-dismiss="modal">Cancelar</button>
  </div>
</div>


<div id="modalAgregarGasto" class="modal hide fade">
  <div class="modal-header">
    <h3>Agregar Gasto</h3>
  </div>

  <div class="modal-body">

    <label>Nombre</label>
    <input type="text"
           v-model="nuevoGasto.motivo"
           class="input-xlarge">

    <label>Monto</label>
    <input type="number"
           step="0.01"
           v-model="nuevoGasto.monto"
           class="input-xlarge">

    <label>
      <input type="checkbox"
             v-model="nuevoGasto.is_activo"
             :true-value="1"
             :false-value="0">
      Activo
    </label>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="guardarNuevoGasto">
      Guardar
    </button>
    <button class="btn" data-dismiss="modal">Cancelar</button>
  </div>
</div>



<div id="modalEditarGasto" class="modal hide fade">
  <div class="modal-header">
    <h3>Editar Gasto</h3>
  </div>

  <div class="modal-body">

    <label>Nombre</label>
    <input type="text"
           v-model="formGasto.motivo"
           class="input-xlarge">

    <label>Monto</label>
    <input type="number"
           step="0.01"
           v-model="formGasto.monto"
           class="input-xlarge">

    <label>
      <input type="checkbox"
             v-model="formGasto.is_activo"
             :true-value="1"
             :false-value="0">
      Activo
    </label>

  </div>

  <div class="modal-footer">
    <button class="btn btn-primary"
            @click="guardarEdicionGasto">
      Guardar
    </button>
    <button class="btn" data-dismiss="modal">Cancelar</button>
  </div>
</div>





</div>


<style>

.container {
    max-width: 1100px;
    margin: 0 auto;
}

#appVida {
    width: 100%;
    max-width: 100%;
}


/* WRAPPER */
.wrapper{
  width:1000px;
  margin:40px auto;
  transition: all .3s ease;
}

/* Cuando la pantalla sea menor o igual a 980px */
@media (max-width: 980px){

  .wrapper{
    width:95%;
    margin:80px auto;
  }

}

/* TABS */
.tabs-top{
  margin-bottom:-1px;
}
.tabs-top button{
  padding:8px 25px;
  border:1px solid #aaa;
  background:#eee;
  cursor:pointer;
  font-weight:bold;
  border-radius:5px 5px 0 0;
}
.tabs-top button.active-tab{
  background:#e36b23;
}

/* PANEL */
.panel-main{
  border:1px solid #aaa;
  padding:30px;
}

/* HEADER */
.calendar-header{
  text-align:center;
  font-size:20px;
  margin-bottom:30px;
  position:relative;
}
.nav-arrow{
  cursor:pointer;
  font-size:25px;
  padding:0 20px;
}
.month-title{
  font-weight:600;
}

/* BODY */
.calendar-body{
  display:flex;
}

/* LEGEND */
.legend{
  width:200px;
}
.legend-item{
  margin-bottom:20px;
  font-size:14px;
}
.legend-color{
  width:18px;
  height:18px;
  border-radius:50%;
  display:inline-block;
  margin-right:10px;
}

.resumen{
  margin-top:40px;
}
.consumido{
  color:red;
  font-weight:bold;
}
.restante{
  color:green;
  font-weight:bold;
}

/* CALENDAR GRID */
.calendar-grid{
  flex:1;
  display:grid;
  grid-template-columns:repeat(7,1fr);
  gap:25px;
  justify-items:center;
}

/* COSTO DONA ROJA */
.day.consumido{
  border:6px solid red;
}


/* DAY BASE */
.day{
  width:55px;
  height:55px;
  line-height:55px;
  text-align:center;
  border-radius:50%;
  font-weight:600;
  cursor:pointer;
  position:relative;
  display:flex;
  align-items:center;
  justify-content:center;
  z-index:1;
}

/* Dona */
.day.proyecto-dona{
  position:relative;
}

/* Centro hueco */
.day.proyecto-dona::after{
  content:"";
  position:absolute;
  width:65%;
  height:65%;
  background:#2f3b46; /* mismo fondo */
  border-radius:50%;
  z-index:1; /* debajo del número */
}

/* 🔥 El número por encima */
.day{
  color:#fff;
}

.day::before{
  content:attr(data-num);
  position:absolute;
  z-index:2;
}



.calendar-right{
  flex:1;
}

.weekdays{
  display:grid;
  color: #F6CB00;
  grid-template-columns:repeat(7,1fr);
  margin-bottom:20px;
  text-align:center;
  font-weight:bold;
  font-size:13px;
  opacity:.7;
}


.numero{
  position:relative;
  z-index:2;
}

@media (max-width: 980px){

  .weekdays{
    padding-left:0;
  }

}

</style>

<script>
new Vue({
  el:'#appVida',

  data:{
    tab:'costo',
    anio:new Date().getFullYear(),
    mes:new Date().getMonth()+1,
    dias:[],
    gastoDia: 0,


    valor_dia:0,
    saldo_total:0,
    consumido:0,
    restante:0,
    saldoActual: 0,
    diasPosibles: 0,


    proyectosLeyenda:[],
    proyectosSinInicio:[],
    proyectosPorDia:{},
    diasConsumidos: [],

    listaProyectos: [],
    tiposProyecto: [],
    formProyecto: {},
    nuevoProyecto: {
      nombre:'',
      tipo_proyecto_id:null,
      color:'#3498db'
    },
    coloresBasicos:[
      '#E53935', // rojo intenso
      '#1E88E5', // azul brillante
      '#43A047', // verde fuerte
      '#FDD835', // amarillo vibrante
      '#8E24AA', // morado fuerte
      '#FB8C00', // naranja brillante
      '#00ACC1', // cyan intenso
      '#EC407A'  // rosa fuerte
    ],

    listaGastos: [],
    formGasto: {},
    nuevoGasto:{
      motivo:'',
      monto:0,
      is_activo:1
    },

    apphost: apphost,
  },

  computed:{
    nombreMes(){
      return new Date(this.anio,this.mes-1)
        .toLocaleString('default',{month:'long'});
    },

    totalGastos(){
      return this.listaGastos.reduce((acc,g)=>{
        return acc + Number(g.monto);
      },0);
    }

  },

  methods:{

    /* ============================
       CARGA INICIAL
    ============================ */

    cargarResumen(){
      axios.get(apphost + '/vida/resumen')
      .then(r=>{

        this.valor_dia = r.data.costo_total_dia;
        this.consumido = r.data.consumido;
        this.restante  = r.data.restante;

        // 🔥 NUEVO
        this.saldoActual = r.data.saldo_actual;
        this.diasPosibles = r.data.dias_posibles;

        this.gastoDia = r.data.gasto_dia;


      });
    },


    cargarProyectos(){
      axios.get(apphost + '/vida/proyectos')
      .then(r=>{
        this.proyectosSinInicio = r.data.sin_inicio || [];
        this.proyectosPorDia    = r.data.por_dia || {};  // 🔥 clave

      })
      .catch(()=>{

        // si falla backend, que no rompa
        this.proyectosPorDia = {};
      });
    },


    /* ============================
       CALENDARIO
    ============================ */

    generarCalendario(){
      this.dias=[];
      let total = new Date(this.anio,this.mes,0).getDate();

      for(let i=1;i<=total;i++){
        let fecha = `${this.anio}-${String(this.mes).padStart(2,'0')}-${String(i).padStart(2,'0')}`;

        this.dias.push({
          numero:i,
          fecha:fecha,
          consumido:false
        });
      }
    },

    /* ============================
       CLASES
    ============================ */

    claseDia(d){

      // 🔴 TAB COSTO → días comprados
      if(this.tab==='costo' && this.diasConsumidos.includes(d.fecha))
        return 'consumido';

      // 🟡 TAB PROYECTO → dona multicolor
      if(this.tab==='proyecto' && this.proyectosPorDia[d.fecha])
        return 'proyecto-dona';

      return '';
    },


    estiloDia(d){

      if(this.tab==='proyecto' && this.proyectosPorDia[d.fecha]){

        let colores = this.proyectosPorDia[d.fecha];
        let step = 100 / colores.length;
        let grad = 'conic-gradient(';

        colores.forEach((c,i)=>{
          let inicio = i*step;
          let fin = (i+1)*step;
          grad += `${c} ${inicio}% ${fin}%,`;
        });

        grad = grad.slice(0,-1) + ')';

        return {
          background: grad
        };
      }

      return {};
    },



    /* ============================
       CLICK DIA
    ============================ */

    clickDia(d){

      if(this.tab === 'costo'){

        // 🔴 Si ya está consumido → bloquear
        if(this.diasConsumidos.includes(d.fecha)){
          apprise('Debe seleccionar un día disponible.\nNo se pueden usar días ya consumidos.');
          return;
        }

        this.confirmarConsumo(d.fecha);
      }

      if(this.tab === 'proyecto'){
        this.mostrarModalProyecto(d.fecha);
      }

    },


    /* ============================
       CONSUMIR VIDA
    ============================ */

    confirmarConsumo(fecha){

      // 🔴 Validación antes del confirm
      if(Number(this.restante) < Number(this.costo_total_dia)){

          apprise(
            'Saldo insuficiente para comprar 1 día.\n' +
            'Costo por día: ' + Number(this.costo_total_dia).toFixed(2)
          );

          return;
      }

      // ✅ Si alcanza → recién preguntar
      apprise('¿Usar esta fecha como inicio de consumo?', {confirm:true}, ok=>{

        if(!ok) return;

        $.blockUI({message:'Procesando...'});

        axios.post(apphost + '/vida/consumir',{
          fecha_inicio:fecha
        })
        .then(()=>{
          this.cargarResumen();
          this.cargarProyectos();
          this.cargarDiasConsumidos();
        })
        .finally(()=>{
          $.unblockUI();
        });

      });

    },



    /* ============================
       INICIAR PROYECTO
    ============================ */

    mostrarModalProyecto(fecha){

      Promise.all([
        axios.get(apphost + '/vida/proyectos'),
        axios.get(apphost + '/vida/proyectos/por-dia/' + fecha)
      ])
      .then(([r1, r2])=>{

        let proyectos = r1.data.sin_inicio || [];
        let asignados = r2.data.data || [];

        /* =============================
           SELECT (solo si hay pendientes)
        ============================= */

        let selectHTML = '';
        let proyectoSeleccionado = null;

        if(proyectos.length > 0){

          let opciones = proyectos
            .map(p => `<option value="${p.proyecto_id}">
                          ${p.nombre}
                       </option>`)
            .join('');

          selectHTML = `
            <div style="margin-bottom:15px;">
              <select id="selProyecto" class="input-xlarge">
                ${opciones}
              </select>
            </div>
          `;
        }

        /* =============================
           TABLA PROYECTOS ACTIVOS ESE DIA
        ============================= */

        let tabla = '';

        if(asignados.length > 0){

          tabla += `
            <table class="table table-condensed table-bordered" style="color: white;">
              <thead>
                <tr>
                  <th>Proyecto</th>
                  <th>Días restantes</th>
                </tr>
              </thead>
              <tbody>
          `;

          asignados.forEach(p=>{

            let color = p.dias_restantes <= 2 
                        ? 'red'
                        : p.dias_restantes <= 5
                          ? 'orange'
                          : 'green';

            tabla += `
              <tr>
                <td>${p.nombre}</td>
                <td style="color:${color};font-weight:bold;">
                  ${p.dias_restantes}
                </td>
              </tr>
            `;
          });

          tabla += `
              </tbody>
            </table>
          `;

        } else {

          tabla = `
            <div style="font-size:12px;color:#777;">
              No hay proyectos activos en esta fecha
            </div>
          `;
        }

        /* =============================
           HTML FINAL
        ============================= */

        let html = `
          <div>
            ${selectHTML}
            ${tabla}
          </div>
        `;

        apprise(html, {confirm:true}, (ok)=>{

          if(!ok) return;

          // 🔥 Si no hay proyectos pendientes → no hacer nada
          if(proyectos.length === 0){
            return;
          }

          if(!proyectoSeleccionado){
            return;
          }

          $.blockUI({message:'Procesando...'});

          axios.post(apphost + '/vida/proyecto/iniciar',{
            proyecto_id: proyectoSeleccionado,
            fecha_inicio: fecha
          })
          .then(()=>{
            this.cargarResumen();
            this.cargarProyectos();
          })
          .finally(()=>{
            $.unblockUI();
          });

        });

        /* =============================
           CAPTURAR SELECT (si existe)
        ============================= */

        if(proyectos.length > 0){

          setTimeout(()=>{
            $('#selProyecto').on('change', function(){
              proyectoSeleccionado = $(this).val();
            });

            proyectoSeleccionado = $('#selProyecto').val();
          },100);

        }

      });

    },



    abrirModalProyectos(){
      this.cargarListaProyectos();
      $('#modalListaProyectos').modal('show');
    },

    cargarListaProyectos(){
      axios.get(apphost+'/vida/proyecto/lista')
      .then(r=>{
        this.listaProyectos = r.data.proyectos;
        this.tiposProyecto = r.data.tipos;
      });
    },

    confirmarEliminar(p){
      apprise('¿Eliminar proyecto?', {confirm:true}, ok=>{
        if(!ok) return;

        axios.post(apphost+'/vida/proyecto/eliminar',{
          proyecto_id:p.proyecto_id
        }).then(()=>{
          this.cargarListaProyectos();
        });
      });
    },

    editarProyecto(p){
      $('#modalListaProyectos').modal('hide');
      this.formProyecto = {...p};
      $('#modalEditarProyecto').modal('show');
    },

    guardarEdicionProyecto(){
      axios.post(apphost+'/vida/proyecto/editar',
        this.formProyecto
      ).then(()=>{
        $('#modalEditarProyecto').modal('hide');
        this.cargarListaProyectos();
      });
    },

    abrirAgregarProyecto(){

      $('#modalListaProyectos').modal('hide');

      // 🔥 resetear completamente el formulario
      this.nuevoProyecto = {
        nombre:'',
        tipo_proyecto_id: this.tiposProyecto.length > 0 
                          ? this.tiposProyecto[0].tipo_proyecto_id 
                          : null,
        color:'#3498db'
      };

      $('#modalAgregarProyecto').modal('show');
    },


    guardarNuevoProyecto(){
      axios.post(apphost+'/vida/proyecto/crear',
        this.nuevoProyecto
      ).then(()=>{
        $('#modalAgregarProyecto').modal('hide');
        this.cargarListaProyectos();
        this.cargarResumen(); // 🔥 AGREGAR ESTO
        this.cargarProyectos(); // 🔥 ESTA ES LA CLAVE
      });
    },



    cargarDiasConsumidos(){

      axios.get(apphost + `/costo/dias/${this.anio}/${this.mes}`)
      .then(r=>{

        this.diasConsumidos = r.data.map(d => d.fecha);

      })
      .catch(()=>{
        this.diasConsumidos = [];
      });

    },


    /* ============================
       NAVEGACION
    ============================ */

    mesAnterior(){
      this.mes--;
      if(this.mes<1){
        this.mes=12;
        this.anio--;
      }
      this.generarCalendario();
      this.cargarDiasConsumidos(); // 🔥
    },

    mesSiguiente(){
      this.mes++;
      if(this.mes>12){
        this.mes=1;
        this.anio++;
      }
      this.generarCalendario();
      this.cargarDiasConsumidos(); // 🔥
    },

    abrirModalGastos(){
      this.cargarListaGastos();
      $('#modalListaGastos').modal('show');
    },

    cargarListaGastos(){
      axios.get(apphost+'/vida/gasto/lista')
      .then(r=>{
        this.listaGastos = r.data.gastos;
      });
    },

    editarGasto(g){
      $('#modalListaGastos').modal('hide');
      this.formGasto = {...g};
      $('#modalEditarGasto').modal('show');
    },

    guardarEdicionGasto(){

      axios.post(apphost+'/vida/gasto/editar',
        this.formGasto
      ).then(()=>{

        $('#modalEditarGasto').modal('hide');

        this.cargarListaGastos();
        this.cargarResumen();

        // 🔥 volver a abrir lista
        setTimeout(()=>{
          $('#modalListaGastos').modal('show');
        },300);

      });

    },
    confirmarEliminarGasto(g){
      apprise('¿Eliminar gasto?', {confirm:true}, ok=>{
        if(!ok) return;

        axios.post(apphost+'/vida/gasto/eliminar',{
          gasto_id:g.gasto_id
        }).then(()=>{
          this.cargarListaGastos();
          this.cargarResumen(); // 🔥 importante
        });
      });
    },

    abrirAgregarGasto(){
      $('#modalListaGastos').modal('hide');
      $('#modalAgregarGasto').modal('show');
    },

    guardarNuevoGasto(){
      axios.post(apphost+'/vida/gasto/crear',
        this.nuevoGasto
      ).then(()=>{
        $('#modalAgregarGasto').modal('hide');
        this.cargarListaGastos();
        this.cargarResumen(); // 🔥 importante
      });
    },


  },

  mounted(){
    this.generarCalendario();
    this.cargarResumen();
    this.cargarProyectos();
    this.cargarDiasConsumidos(); // 🔥 IMPORTANTE
  },

  watch:{
    tab(nuevo){

      if(nuevo === 'proyecto'){
        this.cargarProyectos();
      }

      if(nuevo === 'costo'){
        this.cargarResumen();
        this.cargarDiasConsumidos();
      }

    }
  },


});
</script>


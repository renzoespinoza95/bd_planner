<div class="wrapper" id="appVida">

  <!-- TABS -->
  <div class="tabs-top">
    <button :class="{'active-tab':tab==='costo'}"
            @click="tab='costo'">Costo</button>
    <button :class="{'active-tab':tab==='proyecto'}"
            @click="tab='proyecto'">Proyecto</button>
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
        <div v-for="p in proyectosLeyenda"
             class="legend-item">
          <span class="legend-color"
                :style="{background:p.color}"></span>
          {{ p.nombre }} ({{ p.monto }})
        </div>

        <div v-if="tab==='costo'" class="resumen">
          <div class="consumido">
            Consumido: {{ consumido.toFixed(2) }}
          </div>
          <div class="restante">
            Restante: {{ restante.toFixed(2) }}
          </div>
        </div>

      </div>

      <!-- CALENDARIO -->
      <div class="calendar-grid">

        <div v-for="d in dias"
             :key="d.fecha"
             class="day"
             :class="claseDia(d)"
             :style="estiloDia(d)"
             @click="clickDia(d)">
          {{ d.numero }}
        </div>

      </div>

    </div>
  </div>
</div>


<style>

/* WRAPPER */
.wrapper{
  width:1000px;
  margin:40px auto;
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
  background:#b8c9db;
}

/* PANEL */
.panel-main{
  border:1px solid #aaa;
  padding:30px;
  background:#f9f9f9;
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
}

/* COSTO DONA ROJA */
.day.consumido{
  border:6px solid red;
}

/* PROYECTO DONA MULTICOLOR */
.day.proyecto-dona{
  border-radius:50%;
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

    valor_dia:0,
    saldo_total:0,
    consumido:0,
    restante:0,

    proyectosLeyenda:[],
    proyectosSinInicio:[],
    proyectosPorDia:{},

    apphost:'' // si necesitas prefijo
  },

  computed:{
    nombreMes(){
      return new Date(this.anio,this.mes-1)
        .toLocaleString('default',{month:'long'});
    }
  },

  methods:{

    /* ============================
       CARGA INICIAL
    ============================ */

    cargarResumen(){
      axios.get(apphost + '/vida/resumen')
      .then(r=>{
        this.valor_dia = r.data.valor_dia;
        this.saldo_total = r.data.saldo_total;
        this.consumido = r.data.consumido;
        this.restante = r.data.restante;
      });
    },

    cargarProyectos(){
      axios.get(apphost +'/vida/proyectos')
      .then(r=>{
        this.proyectosLeyenda = r.data.todos;
        this.proyectosSinInicio = r.data.sin_inicio;
        this.proyectosPorDia = r.data.por_dia;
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

      if(this.tab==='costo' && this.proyectosPorDia[d.fecha])
        return 'consumido';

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

        return { background:grad };
      }

      return {};
    },

    /* ============================
       CLICK DIA
    ============================ */

    clickDia(d){

      if(this.tab==='costo'){
        this.confirmarConsumo(d.fecha);
      }

      if(this.tab==='proyecto'){
        this.mostrarModalProyecto(d.fecha);
      }

    },

    /* ============================
       CONSUMIR VIDA
    ============================ */

    confirmarConsumo(fecha){

      apprise('¿Usar esta fecha como inicio de consumo?', {confirm:true}, ok=>{
        if(!ok) return;

        $.blockUI({message:'Procesando...'});

        axios.post(apphost + '/vida/consumir',{
          fecha_inicio:fecha
        })
        .then(()=>{
          this.cargarResumen();
          this.cargarProyectos();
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

      if(this.proyectosSinInicio.length===0){
        apprise('No hay proyectos pendientes');
        return;
      }

      let opciones = this.proyectosSinInicio
        .map(p=>`<option value="${p.proyecto_id}">${p.nombre}</option>`)
        .join('');

      let html = `
        <div>
          <select id="selProyecto" class="input-xlarge">
            ${opciones}
          </select>
          <br><br>
          <button id="btnIniciar" class="btn btn-primary">
            Empezar
          </button>
        </div>
      `;

      apprise(html,{verify:false}, ()=>{});

      setTimeout(()=>{
        $('#btnIniciar').click(()=>{
          let id = $('#selProyecto').val();

          $.blockUI({message:'Procesando...'});

          axios.post(apphost + '/vida/proyecto/iniciar',{
            proyecto_id:id,
            fecha_inicio:fecha
          })
          .then(()=>{
            $('.appriseOverlay').remove();
            this.cargarResumen();
            this.cargarProyectos();
          })
          .finally(()=>{
            $.unblockUI();
          });
        });
      },300);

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
    },

    mesSiguiente(){
      this.mes++;
      if(this.mes>12){
        this.mes=1;
        this.anio++;
      }
      this.generarCalendario();
    }

  },

  mounted(){
    this.generarCalendario();
    this.cargarResumen();
    this.cargarProyectos();
  }

});
</script>


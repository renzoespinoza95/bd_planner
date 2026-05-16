<div id="appLog" class="row-fluid">

  <!-- ====== GRÁFICO ====== -->
  <div class="span12" id="mGrafico">
    <div id="chartWrap" style="height:360px; position:relative;">
      <canvas id="scatterChart"></canvas>
    </div>
  </div>

  <!-- ====== RANGO / CONTROLES ====== -->
  <div class="span12" style="margin-top:15px;">
    <div class="well" style="padding:15px;">

      <h3 style="margin-top:0;">Seleccionar rango</h3>

      <div class="row-fluid">

        <!-- Calendario -->
        <div class="span4">
          <label style="display:block;margin-bottom:6px;">
            Fecha
          </label>

          <div id="cal"></div>
        </div>

        <!-- Hora + botón -->
        <div class="span8">

          <div class="row-fluid" style="margin-top:10px;">

            <div class="span6">

              <label for="selHora">
                Hora de inicio
              </label>

              <select
                id="selHora"
                v-model="horaSel"
                style="width:100%;">

                <option value="00:00:00">00:00</option>
                <option value="01:00:00">01:00</option>
                <option value="02:00:00">02:00</option>
                <option value="03:00:00">03:00</option>
                <option value="04:00:00">04:00</option>
                <option value="05:00:00">05:00</option>
                <option value="06:00:00">06:00</option>
                <option value="07:00:00">07:00</option>
                <option value="08:00:00">08:00</option>
                <option value="09:00:00">09:00</option>
                <option value="10:00:00">10:00</option>
                <option value="11:00:00">11:00</option>
                <option value="12:00:00">12:00</option>
                <option value="13:00:00">13:00</option>
                <option value="14:00:00">14:00</option>
                <option value="15:00:00">15:00</option>
                <option value="16:00:00">16:00</option>
                <option value="17:00:00">17:00</option>
                <option value="18:00:00">18:00</option>
                <option value="19:00:00">19:00</option>
                <option value="20:00:00">20:00</option>
                <option value="21:00:00">21:00</option>
                <option value="22:00:00">22:00</option>
                <option value="23:00:00">23:00</option>

              </select>

            </div>

            <!-- =========================
                 BOTONES
            ========================= -->
            <div class="span6">

              <label>&nbsp;</label>

              <button
                class="btn btn-large btn-inverse btn-block"
                @click="graficar">

                GRAFICAR

              </button>

              <button
                class="btn btn-large btn-success btn-block"
                style="margin-top:10px;"
                @click="toggleMonitoreo">

                {{ monitoreando ? 'DETENER MONITOREO' : 'MONITOREAR' }}

              </button>

            </div>

          </div>

        </div>

      </div>

    </div>
  </div>

  <!-- =====================================
     MODAL ERROR MONITOR
===================================== -->
<div
  id="modalErrorMonitor"
  class="modal hide fade"
  tabindex="-1"
  role="dialog"
  aria-hidden="true">

  <div class="modal-header" style="background:#c0392b;color:#fff;">

    <h3 style="margin:0;">
      ⚠ ERROR SERVIDOR
    </h3>

  </div>

  <div class="modal-body">

    <p
      id="txtErrorMonitor"
      style="
        font-size:18px;
        text-align:center;
        margin:20px 0;
      ">

      Error servidor

    </p>

  </div>

</div>

</div>

<style>

  .btn-block{
    display:block;
    width:100%;
  }

  #chartWrap canvas{
    width:100% !important;
    height:100% !important;
  }

  .supercal td.dia-seleccionado{
    border:2px solid #007BFF !important;
    border-radius:50% !important;
    color:#007BFF !important;
    font-weight:bold;
  }

  #selHora{
    height:40px;
    font-size:16px;
  }

</style>

<script>

new Vue({

  el: '#appLog',

  data: {

    apphost: window.apphost || '',

    fechaSel: null,

    horaSel: '05:00:00',

    chart: null,

    dataset: [],

    monitoreando: false,

    monitorInterval: null,

    monitorInicio: null

  },

  methods: {

    initCalendar(dateObj){

      const self = this;

      $('#cal')
        .off('dateselect')
        .empty();

      $('#cal').supercal({

        mode: 'widget',

        weekStart: 0,

        format: 'Y-m-d',

        todayButton: true,

        date: dateObj

      });

      $('#cal').on('dateselect', function(e, d){

        self.fechaSel = d;

        self.marcarSeleccion(d);

      });

      this.fechaSel = dateObj;

      this.marcarSeleccion(dateObj);

    },

    marcarSeleccion(d){

      $('#cal td').removeClass('dia-seleccionado');

      const day = d.getDate();

      $('#cal td').filter(function(){

        return parseInt($(this).text(),10) === day
            && !$(this).hasClass('old')
            && !$(this).hasClass('new');

      }).addClass('dia-seleccionado');

    },

    async graficar(){

      if(!this.fechaSel){
        this.fechaSel = new Date();
      }

      const y = this.fechaSel.getFullYear();

      const m = ('0'+(this.fechaSel.getMonth()+1)).slice(-2);

      const d = ('0'+this.fechaSel.getDate()).slice(-2);

      const start = `${y}-${m}-${d} ${this.horaSel}`;

      $.blockUI({

        message:'<h4>Cargando…</h4>',

        css:{
          border:'none',
          padding:'15px',
          background:'#000',
          opacity:.6,
          color:'#fff'
        }

      });

      try {

        const { data } = await axios.get(

          apphost + '/scatter_plot',

          {
            params:{ start }
          }

        );

        this.dataset = (data || []).map(r => ({

          x: r.fecha_check,

          y: Number(r.tiempo_total_ms)

        }));

        this.renderChart(false);

      } catch(e){

        console.error(e);

        apprise && apprise('No se pudo cargar el gráfico');

      } finally {

        $.unblockUI();

      }

    },

    mostrarErrorModal(msg){

  $('#txtErrorMonitor').html(
    '🚨 ' + msg
  );

  $('#modalErrorMonitor').modal({

    backdrop:false,

    keyboard:false

  });

  setTimeout(() => {

    $('#modalErrorMonitor').modal('hide');

  }, 4000);

},

    async ejecutarPolling(){

  try {

    const { data } = await axios.get(
      apphost + '/runrun'
    );

    const ahora = new Date();

    /* =========================
       SI EL SERVER DEVUELVE ERROR
    ========================= */

    const totalMs = Number(

  data.timings_ms
    ? data.timings_ms.total
    : -1

);

    /* ======================================
       ERROR SERVIDOR
    ====================================== */

    if(

      data.status === 'error'
      ||
      totalMs <= 0

    ){

      this.dataset.push({

        x: ahora,

        y: -1,

        estado: 'ERROR'

      });

      this.mostrarErrorModal(

        '🚨 ERROR SERVIDOR'

      );

    } else {

      this.dataset.push({

        x: ahora,

        y: totalMs,

        estado: data.estado_servidor

      });

    }

    /* =========================
       SOLO 4 MINUTOS
    ========================= */

    const limite = new Date(

      ahora.getTime()
      -
      (4 * 60 * 1000)

    );

    this.dataset = this.dataset.filter(p => {

      return new Date(p.x) >= limite;

    });

    this.renderChart(true);

  } catch(e){

    console.error(e);

    /* =========================
       ERROR HTTP / SERVER MUERTO
    ========================= */

    this.dataset.push({

      x: new Date(),

      y: -1,

      estado: 'OFFLINE'

    });

    this.mostrarErrorModal(
  'NO RESPONDE EL SERVIDOR'
);

    this.renderChart(true);

  }

},

    toggleMonitoreo(){

      if(this.monitoreando){

        clearInterval(
          this.monitorInterval
        );

        this.monitorInterval = null;

        this.monitoreando = false;

        return;
      }

      this.monitoreando = true;

      this.dataset = [];

      this.monitorInicio = new Date();

      /* =========================
         PRIMERA EJECUCIÓN
      ========================= */

      this.ejecutarPolling();

      /* =========================
         CADA 2 SEGUNDOS
      ========================= */

      this.monitorInterval = setInterval(() => {

        this.ejecutarPolling();

      }, 2000);

    },

renderChart(modoTiempoReal = false){

  const ctx = document
    .getElementById('scatterChart')
    .getContext('2d');

  /* ======================================
     COLORES DINÁMICOS POR ESTADO
  ====================================== */

  const pointColors = this.dataset.map(p => {

    if(p.estado === 'ERROR'){
      return '#ff0000';
    }

    if(p.estado === 'OFFLINE'){
      return '#000000';
    }

    if(p.estado === 'DEGRADED'){
      return '#ff9900';
    }

    if(p.estado === 'DOWN'){
      return '#990000';
    }

    return '#00cc66';

  });

  /* ======================================
     CONFIG
  ====================================== */

  const cfg = {

    type: 'line',

    data: {

      datasets: [{

        label: 'Tiempo total (ms)',

        data: this.dataset,

        fill: false,

        lineTension: 0,

        borderWidth: 2,

        pointRadius: 5,

        pointHoverRadius: 7,

        backgroundColor: 'rgba(0,0,0,0)',

        borderColor: '#4a90e2',

        pointBackgroundColor: pointColors,

        pointBorderColor: '#ffffff',

        pointBorderWidth: 2

      }]

    },

    options: {

      responsive: true,

      maintainAspectRatio: false,

      animation: false,

      legend: {

        display: true

      },

      tooltips: {

        callbacks: {

          label: function(tooltipItem, data){

            const punto = data.datasets[
              tooltipItem.datasetIndex
            ].data[
              tooltipItem.index
            ];

            const estado = punto.estado || 'UP';

            const y = tooltipItem.yLabel;

            if(
              estado === 'ERROR'
              ||
              estado === 'OFFLINE'
              ||
              estado === 'DOWN'
            ){

              return ' ERROR SERVIDOR';

            }

            return `${y} ms (${estado})`;

          }

        }

      },

      scales: {

        xAxes: [{

          type: 'time',

          time: {

            tooltipFormat: 'HH:mm:ss',

            unit: modoTiempoReal
              ? 'second'
              : 'hour',

            stepSize: modoTiempoReal
              ? 2
              : 2,

            displayFormats: {

              second: 'HH:mm:ss',

              minute: 'HH:mm',

              hour: 'HH:mm'

            }

          },

          ticks: {

            autoSkip: true,

            maxTicksLimit: modoTiempoReal
              ? 120
              : 12

          },

          scaleLabel: {

            display: true,

            labelString: 'Hora'

          }

        }],

        yAxes: [{

          ticks: {

            beginAtZero: false,

            suggestedMin: -5,

            callback: function(value){

              if(value < 0){
                return 'ERROR';
              }

              return value + ' ms';

            }

          },

          scaleLabel: {

            display: true,

            labelString: 'Tiempo total'

          }

        }]

      }

    }

  };

  /* ======================================
     UPDATE
  ====================================== */

  if(this.chart){

    this.chart.data.datasets[0].data =
      this.dataset;

    this.chart.data.datasets[0]
      .pointBackgroundColor =
      pointColors;

    this.chart.options
      .scales
      .xAxes[0]
      .time
      .unit = modoTiempoReal
        ? 'second'
        : 'hour';

    this.chart.options
      .scales
      .xAxes[0]
      .time
      .stepSize = modoTiempoReal
        ? 2
        : 2;

    this.chart.update();

  } else {

    this.chart = new Chart(
      ctx,
      cfg
    );

  }

}

  },

  mounted(){

    const hoy = new Date();

    this.initCalendar(hoy);

    this.graficar();

    $('#cal').on(
      'click',
      'button.supercal-today',
      () => {

        const today = new Date();

        $('#cal').trigger(
          'dateselect',
          [ today ]
        );

      }
    );

  },

  beforeDestroy(){

    if(this.monitorInterval){

      clearInterval(
        this.monitorInterval
      );

    }

  }

});

</script>
<style>
#mGrafico {
  padding-top: 100px;
}  
</style>
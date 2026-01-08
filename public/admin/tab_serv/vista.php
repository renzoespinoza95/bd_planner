<div id="appLog" class="row-fluid">

  <!-- ====== GRÁFICO ====== -->
  <div class="span12">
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
          <label style="display:block;margin-bottom:6px;">Fecha</label>
          <div id="cal"></div>
        </div>

        <!-- Hora + botón -->
        <div class="span8">
          <div class="row-fluid" style="margin-top:10px;">
            <div class="span6">
              <label for="selHora">
                Hora de inicio
                <span class="muted s2txt" data-for="selHora"></span>
              </label>
              <select id="selHora" class="select2" style="width:100%;">
                <!-- horas en punto -->
                <option value="00:00:00">00:00</option>
                <option value="01:00:00">01:00</option>
                <option value="02:00:00">02:00</option>
                <option value="03:00:00">03:00</option>
                <option value="04:00:00">04:00</option>
                <option value="05:00:00" selected>05:00</option>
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

            <div class="span6">
              <label>&nbsp;</label>
              <button class="btn btn-large btn-inverse btn-block" @click="graficar">
                GRAFICAR
              </button>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<style>
  /* que el botón ocupe todo (BS 2.3.2 no lo trae en todos los builds) */
  .btn-block { display:block; width:100%; }
  /* canvas responsivo */
  #chartWrap canvas { width:100% !important; height:100% !important; }
  /* borde al día seleccionado (igual al ejemplo que usas) */
  .supercal td.dia-seleccionado {
    border:2px solid #007BFF !important; border-radius:50% !important;
    color:#007BFF !important; font-weight:bold;
  }
</style>

<script>
/* =========================
   APP (Vue 2 standalone)
   ========================= */
new Vue({
  el: '#appLog',
  data: {
    apphost: window.apphost || '',     // <- usa tu global existente
    fechaSel: null,                    // Date()
    horaSel: '05:00:00',
    chart: null,
    dataset: []                        // {x: Date/string, y: Number}
  },
  methods: {
    /* Inicializa calendario Supercal */
    initCalendar(dateObj) {
      const self = this;
      // limpia e init
      $('#cal').off('dateselect').empty();
      $('#cal').supercal({
        mode: 'widget',
        weekStart: 0,            // lunes
        format: 'Y-m-d',
        todayButton: true,
        date: dateObj
      });

      // seleccionar fecha
      $('#cal').on('dateselect', function(e, d){
        self.fechaSel = d;
        self.marcarSeleccion(d);
      });

      // set default
      this.fechaSel = dateObj;
      this.marcarSeleccion(dateObj);
    },

    marcarSeleccion(d){
      // pinta el td del día
      $('#cal td').removeClass('dia-seleccionado');
      const day = d.getDate();
      $('#cal td').filter(function(){
        return parseInt($(this).text(),10) === day
            && !$(this).hasClass('old')
            && !$(this).hasClass('new');
      }).addClass('dia-seleccionado');
    },

    /* Select2 genérico + texto en label */
    initSelect2All(ctx) {
      const self = this;
      const $ctx = ctx ? $(ctx) : $(document);
      $ctx.find('select.select2').each(function(){
        const $sel   = $(this);
        const selId  = $sel.attr('id');
        const $label = $('span.s2txt[data-for="'+selId+'"]');

        if ($sel.data('select2')) $sel.select2('destroy');
        $sel.select2({ allowClear:true, width:'resolve', placeholder: 'Seleccione…' });

        const refreshTxt = () => {
          const t = $sel.find('option:selected').text() || '';
          $label.text(t ? ' — ' + t : '');
          if (selId === 'selHora') { self.horaSel = $sel.val() || '00:00:00'; }
        };

        $sel.off('change.s2lbl').on('change.s2lbl', refreshTxt);
        refreshTxt();
      });
    },

    /* Carga datos del endpoint y pinta/actualiza Chart.js */
    async graficar() {
      if (!this.fechaSel) this.fechaSel = new Date();
      const y = this.fechaSel.getFullYear();
      const m = ('0'+(this.fechaSel.getMonth()+1)).slice(-2);
      const d = ('0'+ this.fechaSel.getDate()).slice(-2);

      const start = `${y}-${m}-${d} ${this.horaSel}`;

      // bloqueo opcional
      $.blockUI({
        message:'<h4>Cargando…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      try {
        const { data } = await axios.get(apphost + '/scatter_plot', { params:{ start }});
        // Espera: [{fecha_check, tiempo_total_ms}, ...]
        this.dataset = (data || []).map(r => ({
          x: r.fecha_check,      // Chart.js (time) reconoce ISO
          y: Number(r.tiempo_total_ms)
        }));
        this.renderChart();
      } catch (e) {
        console.error(e);
        apprise && apprise('No se pudo cargar el gráfico');
      } finally {
        $.unblockUI();
      }
    },

    renderChart() {
  const ctx = document.getElementById('scatterChart').getContext('2d');

  const cfg = {
    type: 'scatter',
    data: {
      datasets: [{
        label: 'Tiempo total (ms)',
        data: this.dataset,
        showLine: false,
        pointRadius: 3,
        pointHoverRadius: 5,
        backgroundColor: 'red' // <- Cambia los puntos a rojo
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      legend: { display: true },
      tooltips: {
        callbacks: {
          label: function(tooltipItem, data){
            const y = tooltipItem.yLabel;
            const x = tooltipItem.xLabel;
            return ` ${y} ms — ${x}`;
          }
        }
      },
      scales: {
        xAxes: [{
          type: 'time',
          time: {
            tooltipFormat: 'YYYY-MM-DD HH:mm',
            displayFormats: { minute: 'HH:mm', hour: 'HH:mm' }
          },
          scaleLabel: { display: true, labelString: 'Fecha y hora' },
          ticks: { autoSkip: true, maxTicksLimit: 12 }
        }],
        yAxes: [{
          scaleLabel: { display: true, labelString: 'Tiempo total (ms)' },
          ticks: { beginAtZero: true }
        }]
      }
    }
  };

  if (this.chart) {
    this.chart.data.datasets[0].data = this.dataset;
    this.chart.data.datasets[0].backgroundColor = 'red'; // <- Asegura que se actualice
    this.chart.update();
  } else {
    this.chart = new Chart(ctx, cfg);
  }
}
  },

  mounted() {
    // inicia calendario hoy y select2
    const hoy = new Date();
    this.initCalendar(hoy);
    this.initSelect2All(document);

    // grafica de arranque (hoy + hora por defecto del select)
    this.graficar();

    // Botón “Hoy” del supercal (si lo usas)
    $('#cal').on('click', 'button.supercal-today', () => {
      const today = new Date();
      $('#cal').trigger('dateselect', [ today ]);
    });
  }
});
</script>

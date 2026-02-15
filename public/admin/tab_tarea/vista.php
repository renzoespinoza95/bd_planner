  <div class="row-fluid" id="app">
    <!-- Calendario (4 columnas de 12) -->
    <div class="span4">
      <!-- contenedor Supercal -->
      <div id="cal"></div>

        <h4>Fechas con pendientes</h4>
        <button class="btn btn-small btn-info"
                @click="cargarPendientes">
          Actualizar
        </button>
        <table class="table table-bordered table-condensed" style="margin-top:0.5em;">
          <thead>
            <tr><th>Fecha</th></tr>
          </thead>
          <tbody>
            <tr v-for="f in pendingDates" :key="f">
              <td>
                <a href="#" @click.prevent="irFecha(f)">{{ f }}</a>
              </td>
            </tr>
          </tbody>
        </table>

    </div>

    <!-- Tabla (8 columnas de 12) -->
    <div class="span8">
      <h3>{{ encabezado }}</h3>

      <table id="tabla-tareas" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th style="width:20%;">HI</th>
            <th style="width:20%;">HT</th>
            <th>Título</th>
            <th style="width:20%;">Acción</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="t in tareas"
              :key="t.tarea_id"
              :class="{
                'fila-gray' : t.is_terminado == 1,
                'fila-red'  : t.is_pendiente == 1 && t.is_terminado != 1,
                'fila-green': t.is_terminado != 1 && t.is_pendiente != 1,
                'texto-rojo' : !!t.titulo && t.titulo.trim() !== ''
              }">
                  <td>{{ t.hi }}</td>
                  <td>{{ t.ht }}</td>
                  <td
                    :class="{
                      tachado : t.is_terminado == 1,
                      cursiva : t.is_pendiente == 1 && t.is_terminado != 1
                    }"
                  >
                    {{ (t.conce_id && t.conce_id != 0)
                          ? (t.conce_desc || '(sin producto)')
                          : (t.titulo     || '(vacío)') }}
                  </td>
              <td>
                <div class="btn-group">
                  <button class="btn btn-mini dropdown-toggle" data-toggle="dropdown">
                    Editar <span class="caret"></span>
                  </button>
                  <ul class="dropdown-menu">
                    <li><a href="#" @click.prevent="abrirModal(t,'titulo')">Asignar</a></li>
                    <li><a href="#" @click.prevent="abrirModal(t,'apunte')">Apunte/Renombrar</a></li>

                    <li><a href="#" @click.prevent="accion(t,'finalizado')">Finalizado</a></li>
                    <li class="divider"></li>
                    <li><a href="#" @click.prevent="abrirModal(t,'copiar')">Continuar</a></li>
                  </ul>
                </div>
              </td>
            </tr>
        </tbody>
      </table>
    </div>
<!-- Modal Editar Título -->
<div id="modalTitulo" class="modal hide fade" tabindex="-1">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">×</button>
    <h4>Editar actividad</h4>
  </div>

  <div class="modal-body">
    <label>Tiempo</label>
    <input type="text" class="input-medium uneditable-input"
           :value="modal.hi + '-' + modal.ht" readonly>

    <label>Actividad</label>
    <input type="text" class="input-xxlarge"
           v-model="modal.titulo"
           placeholder="Escribe aquí…"
           @keyup.enter="guardarTitulo">
  </div>

  <div class="modal-footer">
    <button class="btn btn-success" @click="guardarTitulo">GUARDAR</button>
    <button class="btn btn-info" data-dismiss="modal">CANCELAR</button>
  </div>
</div>    


<div id="modalApunte" class="modal hide fade" tabindex="-1">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">×</button>
    <h4>Apunte</h4>
  </div>

  <div class="modal-body">
    <label>Tiempo</label>
    <input type="text" class="input-medium uneditable-input"
           :value="modal.hi + '-' + modal.ht" readonly>

    <label>Apunte</label>
    <input type="text"
           class="input-xxlarge"
           v-model="modal.titulo"
           placeholder="Escribe tu apunte…"
           @keyup.enter="guardarApunte">
  </div>

  <div class="modal-footer">
    <button class="btn btn-success" @click="guardarApunte">GUARDAR</button>
    <button class="btn btn-info" data-dismiss="modal">CANCELAR</button>
  </div>
</div>



<!-- ▒▒▒ NUEVO MODAL: Mover tarea ▒▒▒ -->
<div id="modalMover" class="modal hide fade" tabindex="-1">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">×</button>
    <h4>Mover tarea</h4>
  </div>

  <div class="modal-body">
    <label>Producto</label>
    <!-- solo lectura -->
    <input type="text" class="input-xxlarge uneditable-input"
           :value="modal.producto" readonly>

    <label>Nuevo tiempo</label>
    <select id="selectMoverTime" style="width:100%;"></select>
  </div>

  <div class="modal-footer">
    <button class="btn btn-success" @click="guardarMover">GUARDAR</button>
    <button class="btn btn-info" data-dismiss="modal">CANCELAR</button>
  </div>
</div>


<div id="modalCopiar" class="modal hide fade" tabindex="-1">
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal">×</button>
    <h4>Copiar actividad</h4>
  </div>

  <div class="modal-body">
    <label>Actividad</label>
    <input type="text" class="input-xxlarge uneditable-input"
           :value="modal.titulo" readonly>

    <label>Copiar a partir de:</label>
      <select v-model="modal.dest_tarea_id" class="input-xxlarge">
        <option disabled value="">Seleccione hora destino…</option>
        <option
          v-for="opt in opcionesCopiar"
          :key="opt.tarea_id"
          :value="opt.tarea_id"
        >
          {{ opt.label }}
        </option>
      </select>

  </div>

  <div class="modal-footer">
    <button class="btn btn-success" @click="guardarCopiar">COPIAR</button>
    <button class="btn btn-info" data-dismiss="modal">CANCELAR</button>
  </div>
</div>


<!-- ── Sección “Pendientes” ── -->

  

 




<!-- FIN DE APP  -->
  </div>



  <!-- App -->
  <script>
  // ---------- VUE ----------
  const vm = new Vue({
    el:'#app',
    data:{
      fechaSel: null,          // Date JS
      encabezado: 'Seleccione una fecha',
      nuevo_dest_tarea_id: null,
      tareas: [],
      opcionesCopiar: [],
      pendingDates: [],     // ← lista de fechas con pendientes
      cachedConce: [],
      modal: {           // ← inicializamos aquí
        tarea_id: null,
        hi:       '',
        ht:       '',
        titulo:   '',
        producto : '', 
        conce_id: null,
        nuevo_hi : null,
        nuevo_ht : null,
        dest_tarea_id:null
      }
    },
    methods:{
      cargarTareas(fechaISO){
        // Mostrar bloqueo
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
        axios.get(apphost + '/tarea/listar/' + fechaISO)
          .then(r => {
            this.tareas   = r.data.tareas;
            this.encabezado = r.data.encabezado; // ej. "Martes, 10 Junio 2025"
          })             
          .catch(err => console.error(err))
          .finally(() => {
             // Ocultar bloqueo
             $.unblockUI();
          });
      },

    // 1) Carga las fechas pendienes
    cargarPendientes() {
      axios.get(apphost + '/tarea/pendientes')
        .then(r => {
          this.pendingDates = r.data.fechas;
        })
        .catch(console.error);
    },

      // 2) “Navega” a una fecha concreta
     irFecha(fechaISO) {
        const d = new Date(fechaISO);
        initCalendar(d);          // ← re-inicializo vista en ese mes/día
        this.cargarTareas(fechaISO);
      },

    /* Abre modal y precarga datos */
    abrirModal(t, tipo) {

      switch (tipo) {

        case 'titulo':

          this.modal = {
            tarea_id: t.tarea_id,
            hi:       t.hi,
            ht:       t.ht,
            titulo:   t.titulo
          };

          $('#modalTitulo').modal('show');
          break;


        case 'copiar':

          this.modal = {
            tarea_id: t.tarea_id,
            titulo:   t.titulo,
            hi:       t.hi,
            dest_tarea_id: ''
          };

          // Generar opciones en adelante
          this.opcionesCopiar = this.tareas
            .filter(x => x.hi > t.hi)
            .map(x => ({
              tarea_id: x.tarea_id,
              label: `${x.hi}-${x.ht}`
            }));

          $('#modalCopiar').modal('show');
          break;


      case 'apunte':

        this.modal = {
          tarea_id: t.tarea_id,
          hi:       t.hi,
          ht:       t.ht,
          titulo:   t.titulo
        };

        $('#modalApunte').modal('show');
        break;         


        case 'mover':

          this.modal = {
            tarea_id : t.tarea_id,
            hi       : t.hi,
            ht       : t.ht,
            conce_id : t.conce_id,
            producto : t.conce_desc || t.titulo || '(vacío)',
            nuevo_hi : null,
            nuevo_ht : null
          };

          $('#modalMover').modal('show');
          this.$nextTick(() => this.initSelect2Mover(t));
          break;

      }

    },


    initSelect2Copiar(tActual) {

      const opciones = this.tareas
        .filter(x => x.hi > tActual.hi)
        .map(x => ({
          tarea_id : x.tarea_id,
          label    : `${x.hi}-${x.ht}`
        }));

      const sel = $('#selectCopiarTime');
      if (sel.data('select2')) sel.select2('destroy');
      sel.next('.select2').remove();
      sel.empty();

      sel.append(new Option('', '', true, true));

      opciones.forEach(o => 
        sel.append(new Option(o.label, o.tarea_id))
      );

      sel.select2({
        placeholder: 'Seleccione hora destino…',
        allowClear : true,
        dropdownParent: $('#modalCopiar'),
        width: 'resolve',
        minimumResultsForSearch: 0
      });

      sel.off('change._copy').on('change._copy', e => {
        const id = $(e.target).val();
        this.modal.dest_tarea_id = id ? parseInt(id,10) : null;
      });

    },

    guardarCopiar() {

      if (!this.modal.dest_tarea_id) return;

      axios.post(apphost + '/tarea/copiar', {
        src_id : this.modal.tarea_id,
        dst_id : this.modal.dest_tarea_id
      })
      .then(() => {

        const index = this.tareas.findIndex(
          t => t.tarea_id == this.modal.dest_tarea_id
        );

        if (index !== -1) {

          // primer slot
          this.tareas[index].titulo = this.modal.titulo;
          this.tareas[index].is_pendiente = 1;

          // segundo slot consecutivo
          if (this.tareas[index + 1]) {
            this.tareas[index + 1].titulo = this.modal.titulo;
            this.tareas[index + 1].is_pendiente = 1;
          }

        }

        $('#modalCopiar').modal('hide');

      })
      .catch(console.error);

    },

    guardarApunte() {

      axios.post(apphost + '/tarea/apunte', {
        tarea_id: this.modal.tarea_id,
        titulo:   this.modal.titulo
      })
      .then(() => {

        const fila = this.tareas.find(
          x => x.tarea_id === this.modal.tarea_id
        );

        if (fila) {
          fila.titulo = this.modal.titulo;
          fila.is_pendiente = 1;
        }

        $('#modalApunte').modal('hide');

      })
      .catch(console.error);

    },    


    /* Enviar al backend y refrescar tabla */
    guardarTitulo(){
        axios.post(apphost + '/tarea/modificarTitulo', {
          tarea_id: this.modal.tarea_id,
          titulo:   this.modal.titulo
        })
        .then(() => {

          // Buscar índice real en el array
          const index = this.tareas.findIndex(
            t => t.tarea_id === this.modal.tarea_id
          );

          if (index !== -1) {

            // Actual fila
            this.tareas[index].titulo = this.modal.titulo;
            this.tareas[index].is_pendiente = 1;

            // Siguiente fila por posición visual
            if (this.tareas[index + 1]) {
              this.tareas[index + 1].titulo = this.modal.titulo;
              this.tareas[index + 1].is_pendiente = 1;
            }

          }

          $('#modalTitulo').modal('hide');

        })
        .catch(err => console.error(err));
      },



    accion(t, tipo) {
        if (tipo === 'finalizado') {
          axios.post(apphost + '/tarea/finalizar', {
            tarea_id: t.tarea_id
          })
          .then(() => {
            t.is_terminado  = 1;
            t.is_pendiente  = 0;
          })
          .catch(err => console.error(err));

        } else if (tipo === 'pendiente') {
          axios.post(apphost + '/tarea/pendiente', {
            tarea_id: t.tarea_id
          })
          .then(() => {
            t.is_pendiente = 1;
          })
          .catch(err => console.error(err));

        }
    },    

    initSelect2Mover (tActual) {
      // intervalos posteriores al HI actual
      const opciones = this.tareas
      .filter(x => x.hi > tActual.hi)
      .map(x => ({
        tarea_id : x.tarea_id,
        label    : `${x.hi}-${x.ht}`          // lo que verá el usuario
      }));

      const sel = $('#selectMoverTime');
      if (sel.data('select2')) sel.select2('destroy');
      sel.next('.select2').remove();
      sel.empty();

      sel.append(new Option('', '', true, true));             // placeholder
      opciones.forEach(o => sel.append(new Option(o.label, o.tarea_id)));

      sel.select2({
        placeholder: 'Seleccione nuevo tiempo…',
        allowClear : true,
        dropdownParent: $('#modalMover'),
        width: 'resolve',
        minimumResultsForSearch: 0
      });

      sel.off('change._mov').on('change._mov', e => {
        const id = $(e.target).val();
        this.modal.dest_tarea_id = id ? parseInt(id,10) : null;
      });

    },

    guardarMover () {
      if (!this.modal.dest_tarea_id) return;

      axios.post(apphost + '/tarea/mover', {
        src_id : this.modal.tarea_id,
        dst_id : this.modal.dest_tarea_id
      })
      .then(() => {
        const src = this.tareas.find(x => x.tarea_id == this.modal.tarea_id);
        const dst = this.tareas.find(x => x.tarea_id == this.modal.dest_tarea_id);

        if (src && dst) {
          // copia producto al destino
          dst.conce_id   = src.conce_id;
          dst.conce_desc = src.conce_desc;

          // limpia la fila origen
          src.conce_id   = 0;
          src.conce_desc = '';
          src.titulo     = '';

          // no se duplican intervalos, no hace falta re-ordenar
        }
        $('#modalMover').modal('hide');
      })
      .catch(console.error);
    },



    /* helper Select2 ─ usa /conce/listar */
    initSelect2Producto () {
      axios.get(apphost + '/conce/listar').then(r => {

        /* 🟢 caché ahora incluye la etiqueta tal como se ve en el select */
        this.cachedConce = r.data.map(c => ({
          conce_id : c.conce_id,
          label    : `${c.cod} ${c.descripcion}`.trim()
        }));

        const sel = $('#selectProducto');
        if (sel.data('select2')) sel.select2('destroy');
        sel.next('.select2').remove();
        sel.empty();

        /* placeholder vacío */
        sel.append(new Option('', '', true, true));

        /* opciones con la misma etiqueta */
        this.cachedConce.forEach(c =>
          sel.append(new Option(c.label, c.conce_id))
        );

        sel.select2({
          placeholder: 'Seleccione producto…',
          allowClear : true,
          dropdownParent: $('#modalProducto'),
          width: 'resolve',
          minimumResultsForSearch: 0
        });

        if (this.modal.conce_id) {
          sel.val(String(this.modal.conce_id)).trigger('change');
        }

        sel.off('change._prod').on('change._prod', e => {
          const v = $(e.target).val();
          this.modal.conce_id = v ? parseInt(v, 10) : null;
        });
      });
    },

    //+++ FIN METHODS +++      
    },
    mounted() {
        const hoy = new Date();
        const iso = fechaISOlocal(hoy);   // ← ahora usa hora de Lima
        initCalendar(hoy);
        this.cargarTareas(iso);
        this.cargarPendientes();
    }
  });

  $('#cal').on('click', 'button.supercal-today', function(){
    // 1) Creamos un Date() con hoy
    const today = new Date();
    // 2) Disparamos nuestro handler de dateselect
    $('#cal').trigger('dateselect', [ today ]);
  });

  // Escuchar selección de fecha
  $('#cal').on('dateselect', function(e, dateObj){
     const iso = fechaISOlocal(dateObj); // y aquí también
     vm.cargarTareas(iso);
  });

  /**
 * Inicializa el calendario Supercal en #cal
 * @param {Date} dateObj  La fecha que queremos mostrar y seleccionar
 */
function initCalendar(dateObj) {
  // 1) Destruyo cualquier instancia previa (borro HTML y off handlers)
  $('#cal').off('dateselect').empty();

  // 2) Re-inicializo con la fecha que me pasan
  $('#cal').supercal({
    mode: 'widget',
    weekStart: 0,             // Lunes
    format: 'Y-m-d',
    todayButton: true,
    date: dateObj
  });

  // 3) Mismo listener que antes, para recargar tareas y marcar borde
  $('#cal').on('dateselect', function(e, d) {
    const iso = fechaISOlocal(d);
    vm.cargarTareas(iso);

    // marco el td seleccionado
    $('#cal td').removeClass('dia-seleccionado');
    const day = d.getDate();
    $('#cal td').filter(function() {
      return parseInt($(this).text()) === day
             && !$(this).hasClass('old')
             && !$(this).hasClass('new');
    }).addClass('dia-seleccionado');
  });
}


  function fechaISOlocal(dateObj) {
    const y = dateObj.getFullYear();
    const m = ('0' + (dateObj.getMonth() + 1)).slice(-2); // +1 porque enero = 0
    const d = ('0' +  dateObj.getDate()).slice(-2);
    return `${y}-${m}-${d}`;
  }
  </script>
<style>
  /* verde por defecto */
  .fila-green  { background: #D4F4D1 !important; color: #000 !important; }
  /* gris para terminadas */
  .fila-gray   { background: #EEEEEE !important; color: #666  !important; }
  /* rojo para pendientes */
  .fila-red    { background: #F2DEDE !important; color: #A94442!important; }

  /* elimina zebra-striping */
  .table-striped tbody > tr > td,
  .table-striped tbody > tr > th {
    background: none !important;
  }

  #tabla-tareas td, #tabla-tareas th {
    padding: 6px 8px;
    vertical-align: middle;
  }

  /* Quita fondo por defecto de today/selected */
.supercal .table-condensed td.today,
.supercal .table-condensed td.selected {
  background: none !important;
}

/* Pinta sólo el borde redondo en rojo */
.supercal .table-condensed td.today.selected {
  position: relative;
  border: 2px solid red !important;
  border-radius: 50% !important;
  padding: 0.25em !important;      /* ajusta para que el círculo quede proporcional */
  color: red !important;
}

/* Centra el número dentro del td */
.supercal .table-condensed td.today.selected {
  text-align: center !important;
  vertical-align: middle !important;
}

.tachado {
  text-decoration: line-through;   /* línea que tacha */
}

.cursiva {
  font-style: italic;              /* texto inclinado */
}

/* fuerza el color rojo en el texto de toda la fila */
.texto-rojo td {
  color: red !important;
}

/* Borde azul para el día seleccionado */
.supercal td.dia-seleccionado {
  border: 2px solid #007BFF !important;
  border-radius: 50% !important;
  color: #007BFF !important;
  font-weight: bold;
}

</style>


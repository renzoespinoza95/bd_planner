<div class="row-fluid" id="appPmtFinal">
  <div class="span10">
    <h2>Prompts Finales</h2>

    <div class="form-actions">
      <button class="btn btn-success" @click="abrirModalCrear">
        <i class="icon-plus icon-white"></i> Nuevo Prompt Final
      </button>
    </div>

    <table id="tablaPmtFinal" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>ID</th>
          <th>Chars</th>
          <th>Fecha creación</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>

    <!-- Modal Detalle -->
    <div id="modalDetallePmtFinal" class="modal hide fade" tabindex="-1">
      <div class="modal-header">
        <h3>Detalle del Prompt Final</h3>
      </div>

      <div class="modal-body">
        <p><strong>ID:</strong> {{ detalle.pmt_final_id }}</p>
        <p><strong>Fecha:</strong> {{ detalle.fecha_creacion }}</p>

        <h4>Texto EN</h4>
        <div v-html="detalle.texto_en"></div>

        <h4>Texto ES</h4>
        <div v-html="detalle.texto_es"></div>

        <h4>Imagen</h4>
        <div v-if="detalle.img">
          <img :src="detalle.img" style="max-width:100%;">
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

    <!-- Modal Crear -->
    <div id="modalCrearPmtFinal" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Nuevo Prompt Final</h3></div>
      <div class="modal-body">

        <h4>Texto EN</h4>
        <textarea id="nuevo_texto_en"></textarea>

        <h4>Texto ES</h4>
        <textarea id="nuevo_texto_es"></textarea>

        <h4>Imagen</h4>
        <textarea id="nuevo_img"></textarea>

      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="crear">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- Modal Editar -->
    <div id="modalEditarPmtFinal" class="modal hide fade" tabindex="-1">
      <div class="modal-header"><h3>Editar Prompt Final</h3></div>
      <div class="modal-body">

        <h4>Texto EN</h4>
        <textarea id="editar_texto_en"></textarea>

        <h4>Texto ES</h4>
        <textarea id="editar_texto_es"></textarea>

        <h4>Imagen</h4>
        <textarea id="editar_img"></textarea>

      </div>
      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarEdicion">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>

<script>
const appPmtFinal = new Vue({
  el: "#appPmtFinal",
  data: {
    apphost: (typeof apphost !== 'undefined' ? apphost : ''),
    finales: [],
    detalle: {},
    form: {},
    dt: null
  },
  methods: {

    listar() {
      $.blockUI({
        message: '<h4>Cargando…</h4>',
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      });

      axios.get(`${this.apphost}/pmt_final/listar`)
      .then(r => {
        this.finales = r.data;

        this.$nextTick(() => {
          if (!this.dt) {

            // Crear DataTable
            this.dt = $('#tablaPmtFinal').DataTable({
              scrollX: true,
              dom: 'frtip',
              order:[[0,'desc']]
            });

            const self = this;
            $('#tablaPmtFinal tbody')
              .on('click','.detalle-final',function(){
                const id = $(this).data('id');
                const item = self.finales.find(x=>x.pmt_final_id==id);
                if(item) self.abrirModalDetalle(item);
              })
              .on('click','.editar-final',function(){
                const id = $(this).data('id');
                const item = self.finales.find(x=>x.pmt_final_id==id);
                if(item) self.abrirModalEditar(item);
              })
              .on('click','.eliminar-final',function(){
                const id = $(this).data('id');
                const item = self.finales.find(x=>x.pmt_final_id==id);
                if(item) self.eliminar(item);
              });

          }

          // llenar tabla
          this.dt.clear();
          this.finales.forEach(f => {
            const actions = `
              <div class="btn-group">
                <button class="btn btn-mini btn-primary dropdown-toggle" data-toggle="dropdown">
                  Opciones <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  <li><a href="#" class="detalle-final" data-id="${f.pmt_final_id}">Detalle</a></li>
                  <li><a href="#" class="editar-final" data-id="${f.pmt_final_id}">Editar</a></li>
                  <li><a href="#" class="eliminar-final" data-id="${f.pmt_final_id}">Eliminar</a></li>
                </ul>
              </div>
            `;
            this.dt.row.add([
              f.pmt_final_id,
              f.cant_chars,
              f.fecha_creacion,
              actions
            ]);
          });
          this.dt.draw(false);
        });

      }).finally(() => $.unblockUI());
    },

    abrirModalDetalle(item){
      this.detalle = item;
      $("#modalDetallePmtFinal").modal("show");
    },

    abrirModalCrear(){
      $("#modalCrearPmtFinal").modal("show");

      $('#nuevo_texto_en').summernote({ height:150 });
      $('#nuevo_texto_es').summernote({ height:150 });
      $('#nuevo_img').summernote({ height:120 });
    },

    crear(){
      let texto_en = $('#nuevo_texto_en').summernote('code');
      let texto_es = $('#nuevo_texto_es').summernote('code');
      let img      = $('#nuevo_img').summernote('code');

      let totalChars = (texto_en + texto_es).length;

      const payload = {
        texto_en,
        texto_es,
        img,
        cant_chars: totalChars
      };

      $.blockUI({ message:'<h4>Guardando…</h4>' });

      axios.post(`${this.apphost}/pmt_final/crear`, payload)
      .then(()=>{
        $("#modalCrearPmtFinal").modal("hide");
        apprise("¡Creado!");
      })
      .finally(()=>{
        this.listar();
        $.unblockUI();
      });
    },

    abrirModalEditar(item){
      this.form = Object.assign({}, item);

      $("#modalEditarPmtFinal").modal("show");

      $('#editar_texto_en').summernote({ height:150 });
      $('#editar_texto_es').summernote({ height:150 });
      $('#editar_img').summernote({ height:120 });

      $('#editar_texto_en').summernote('code', this.form.texto_en);
      $('#editar_texto_es').summernote('code', this.form.texto_es);
      $('#editar_img').summernote('code', this.form.img);
    },

    guardarEdicion(){
      this.form.texto_en = $('#editar_texto_en').summernote('code');
      this.form.texto_es = $('#editar_texto_es').summernote('code');
      this.form.img      = $('#editar_img').summernote('code');

      this.form.cant_chars = (this.form.texto_en + this.form.texto_es).length;

      $.blockUI({ message:'<h4>Actualizando…</h4>' });

      axios.post(`${this.apphost}/pmt_final/editar`, this.form)
      .then(()=>{
        $("#modalEditarPmtFinal").modal("hide");
        apprise("Actualizado");
      })
      .finally(()=>{
        this.listar();
        $.unblockUI();
      });
    },

    eliminar(item){
      apprise(`¿Eliminar #${item.pmt_final_id}?`, {confirm:true}, ok=>{
        if(!ok) return;

        axios.post(`${this.apphost}/pmt_final/eliminar`, { id:item.pmt_final_id })
        .finally(() => this.listar());
      });
    }

  },
  mounted(){
    this.listar();
  }
});
</script>

<!-- ========================= -->
<!--   DEPENDENCIAS GLOBALES  -->
<!-- ========================= -->

<!-- jQuery UI 1.10.3 (SORTABLE compatible con jQuery 2.0) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.10.3/css/base/jquery.ui.all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.10.3/jquery-ui.min.js"></script>
<script type="text/javascript">
document.getElementById = new Proxy(document.getElementById, {
  apply(target, thisArg, args) {
    if (args[0] === "") return null;
    return Reflect.apply(target, thisArg, args);
  }
});
  
</script>

<!-- ========================= -->
<!--      ESTILOS CUSTOM       -->
<!-- ========================= -->
<style>
  #sortableBody tr {
    color: black;
  }
  /* Fila visible = verde */
  tr.visible-row {
    background: #e0ffd9 !important;
  }

  /* Fila NO visible = gris */
  tr.hidden-row {
    background: #f0f0f0 !important;
    opacity: 0.6;
  }

  /* Icono de mover filas */
  .drag-handle {
    cursor: move;
    font-size: 18px;
    color: #444;
    width: 30px;
    text-align: center;
  }

  .elem-img {
    width: 45px;
    height: 45px;
    border-radius: 6px;
    object-fit: cover;
  }

  .check-col {
    text-align: center;
    width: 40px;
  }

  .order-col {
    width: 30px;
    text-align: center;
  }

  .tipo-col {
    width: 120px;
  }

  /* Botón Agragar */
  .btn-agregar {
    margin-bottom: 15px;
  }

  /* Summernote dentro de Bootstrap 2.3 */
  .note-editor {
    border: 1px solid #bbb;
  }

  .txt-col {
    max-width: 350px;
    white-space: normal !important;
    word-break: break-word;
  }

</style>

<!-- ========================= -->
<!--      LAYOUT BASE          -->
<!-- ========================= -->

<div class="container-fluid" id="appPmtFinal">
  <div class="row-fluid">
    <div class="span12">

      <h2>{{ modoTitulo }}</h2>     
      <!-- ========================= -->
      <!--   TABLA DE ELEMENTOS      -->
      <!-- ========================= -->
      <div class="row-fluid" style="margin-bottom:10px;">
          <div class="span4" style="display:flex; gap:10px; align-items:center;">
              <button class="btn btn-info" id="btnDatos" @click="abrirModalDatos">
                  <i class="icon-list-alt icon-white"></i> Datos
              </button>

              <button class="btn btn-success" id="btnAgregar" @click="abrirModalAgregar">
                  <i class="icon-plus icon-white"></i> Agregar
              </button>
          </div>

          <div class="span4" style="text-align:right; font-size:16px;">
              <strong>Total Texto EN:</strong> {{ totalTextoEN }}
          </div>          
      </div>

      <table class="table table-bordered" id="tablaElem">
        <thead>
          <tr>
            <th></th> <!-- Drag -->
            <th>Img</th>
            <th class="tipo-col">Tipo</th>
            <th>Texto EN</th>
            <th>Texto ES</th>
            <th>Cant</th>
            <th class="check-col">Visible</th>
            <th class="order-col">Orden</th>
            <th></th> <!-- Eliminar -->
          </tr>
        </thead>
        <tbody id="sortableBody">
          <!-- se llena dinámicamente -->
        </tbody>
      </table>

    </div>
  </div>

    <!-- INCLUYE AQUÍ LOS MODALES EN LOS BLOQUES SIGUIENTES -->
    <!-- MODAL LISTA PMT_ELEM -->
    <div id="modalListaElem" class="modal hide fade fullscreen">
      <div class="modal-header">
        <h3>Seleccionar Elemento</h3>
      </div>

      <div class="modal-body">
        <button class="btn btn-success" @click="abrirModalNuevoElem">
          <i class="icon-plus icon-white"></i> Nuevo elemento
        </button>
        <br><br>

        <table id="tablaTodosPmtElem" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>ID</th>
              <th>Img</th>
              <th>Tipo</th>
              <th>Chars</th>
              <th>Texto EN</th>
              <th>Texto ES</th>
              <th>Agregar</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>

      <div class="modal-footer">
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>

    <div id="modalNuevoElem" class="modal hide fade fullscreen">
      <div class="modal-header">
        <h3>Nuevo Elemento</h3>
      </div>

      <div class="modal-body">

        <label>Tipo de elemento</label>
        <select v-model="newElem.tipelem_id" class="input-xlarge">
          <option value="">-- Seleccionar --</option>
          <option v-for="t in tipos" :value="t.tipelem_id">
            {{ t.descripcion }}
          </option>
        </select>

        <label>Texto EN</label>
        <textarea id="newElem_en"></textarea>

        <label>Texto ES</label>
        <textarea id="newElem_es"></textarea>

        <label>Imagen</label>
        <textarea id="newElem_img"></textarea>

      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" @click="crearPmtElem">Crear</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- ===================================================== -->
    <!--   MODAL DATOS DEL PROMPT FINAL                        -->
    <!-- ===================================================== -->
    <div id="modalDatos" class="modal hide fade fullscreen">
      <div class="modal-header">
        <h3>Datos del Prompt Final</h3>
      </div>

      <div class="modal-body">

        <label><strong>Contenido EN</strong></label>
        <textarea id="modal_cont_en"></textarea>

        <label><strong>Contenido ES</strong></label>
        <textarea id="modal_cont_es"></textarea>


        <label><strong>Imagen</strong></label>
        <textarea id="modal_txt_img"></textarea>

        <div style="margin-top:10px;font-size:16px">
          Total chars: <strong>{{ totalChars }}</strong>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-primary" @click="guardarPmtEdit">Guardar</button>
        <button class="btn" data-dismiss="modal">Cerrar</button>
      </div>
    </div>


    <div id="modalEditarElem" class="modal hide fade" tabindex="-1">
      <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">×</button>
          <h3>Editar Elemento</h3>
      </div>

      <div class="modal-body">

          <input type="hidden" id="edit_pmt_elem_id">

          <label>Tipo de elemento</label>
          <select id="edit_tipelem" class="input-block-level"></select>

          <label>Texto EN</label>
          <textarea id="edit_texto_en" class="summer"></textarea>

          <label>Texto ES</label>
          <textarea id="edit_texto_es" class="summer"></textarea>

          <label>Imagen</label>
          <textarea id="edit_img" class="summer"></textarea>

      </div>

      <div class="modal-footer">
          <button class="btn btn-primary" id="btnGuardarEdicionElem">Guardar</button>
          <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>



</div>
<script>
const appPmtFinal = new Vue({
  el: "#appPmtFinal",
  data: {
    modoTitulo: "Editar Prompt Final",
    pmt_edit_id: null,
    totalChars: 0,
    elementos: [],
    dtElems: null,
    totalTextoEN: 0,

    newElem: {
      tipelem_id: '',
      texto_en: '',
      texto_es: '',
      img: ''
    },

    tipos: [],
  },

  methods: {

    /* =====================================================
       Inicializar Summernote PRINCIPAL
    ===================================================== */
    initSummernote() {
      const self = this;

      $('#txt_en').summernote({
        height: 150,
        callbacks: {
          onChange: function() { self.updateChars(); },
          onImageUpload: function(files) { self.uploadImage(files[0], '#txt_en'); }
        }
      });

      $('#txt_es').summernote({
        height: 150,
        callbacks: {
          onChange: function() { self.updateChars(); },
          onImageUpload: function(files) { self.uploadImage(files[0], '#txt_es'); }
        }
      });

      $('#txt_img').summernote({
        height: 120,
        callbacks: {
          onImageUpload: function(files) { self.uploadImage(files[0], '#txt_img'); }
        }
      });
    },

    /* =====================================================
       Cargar datos de pmt_edit por ID
    ===================================================== */
    cargarPmtEdit() {
      axios.get(apphost + `/pmt_edit/get/${this.pmt_edit_id}`)
        .then(r => {
          let d = r.data;

          $('#txt_en').summernote('code', d.texto_en);
          $('#txt_es').summernote('code', d.texto_es);
          $('#txt_img').summernote('code', d.img);

          this.updateChars();
        });
    },

    /* =====================================================
       Guardar cambios del PROMPT EDIT
    ===================================================== */
    guardarPmtEdit() {

        let payload = {
            pmt_edit_id: this.pmt_edit_id,
            cont_en: $('#modal_cont_en').summernote('code'),
            cont_es: $('#modal_cont_es').summernote('code')
        };

        $.blockUI({ message: "<h3>Guardando...</h3>" });

        axios.post(apphost + '/pmt_edit/update', payload)
            .then(() => {
                apprise("¡Cambios guardados!");
            })
            .finally(() => {
                $.unblockUI();
                $('#modalDatos').modal('hide');
            });
    },



    /* =====================================================
        Abrir modal "Datos"
    ===================================================== */
    abrirModalDatos() {
        // Concatenar solo elementos visibles (filas verdes)
        let concatEN = "";
        let concatES = "";

        this.elementos.forEach(e => {
            if (Number(e.is_visible) === 1) {

                const en = (e.texto_en || "");
                const es = (e.texto_es || "");

                concatEN += en + "<br>";
                concatES += es + "<br>";
            }
        });

        // Cargar en los summernotes del modal
        $('#modal_cont_en').summernote('code', concatEN);
        $('#modal_cont_es').summernote('code', concatES);

        $('#modalDatos').modal('show');
    },


    /* =====================================================
       Actualización de caracteres
    ===================================================== */
    updateChars() {
      let en = $('#txt_en').summernote('code') || '';
      let es = $('#txt_es').summernote('code') || '';
      this.totalChars = (en + es).length;
    },

    /* =====================================================
       Subida de imagen a Bunny
    ===================================================== */
    uploadImage(file, target) {
      const reader = new FileReader();
      reader.onload = (e) => {
        axios.post(apphost + '/pmt/pt_img', { base64: e.target.result })
          .then(r => {
            if (r.data.url) $(target).summernote('insertImage', r.data.url);
          });
      };
      reader.readAsDataURL(file);
    },

    /* =====================================================
        Modal para agregar elemento
    ===================================================== */
    abrirModalAgregar() {
      $('#modalListaElem').modal('show');
      this.cargarTablaPmtElem();
    },

    cargarTablaPmtElem() {
      const self = this;

      if (this.dtElems) return this.dtElems.ajax.reload();

      this.dtElems = $('#tablaTodosPmtElem').DataTable({
        ajax: apphost + '/pmt_elem/listar',
        columns: [
            { data: 'pmt_elem_id', title: 'ID' },

            { 
                data: 'img',
                title: 'Img',
                render: d => d ? `<img src="${d}" style="width:40px;height:40px;border-radius:5px">` : ''
            },

            { data: 'descripcion_tipo', title: 'Tipo' },

            { data: 'cant_chars', title: 'Chars' },

            { data: 'texto_en_limpio', title: 'Texto EN' },

            { data: 'texto_es_limpio', title: 'Texto ES' },

            {
                data: null,
                title: 'Agregar',
                render: function (data) {
                    return `
                        <button class="btn btn-mini btn-success btnAgregarElem" 
                            data-id="${data.pmt_elem_id}">
                            Agregar
                        </button>

                        <button class="btn btn-mini btn-info btnEditarElem"
                            data-id="${data.pmt_elem_id}">
                            Editar
                        </button>
                    `;
                }
            }
        ],

        fnDrawCallback: function() {

            // BOTÓN AGREGAR (ya lo tienes pero lo dejo corregido)
            $('#tablaTodosPmtElem .btnAgregarElem').off().on('click', function() {
                let id = $(this).data('id');
                self.agregarElem(id);
            });

            // 🟦 BOTÓN EDITAR NUEVO
            $('#tablaTodosPmtElem .btnEditarElem').off().on('click', function () {
                let id = $(this).data('id');
                self.abrirModalEditarElem(id);
            });
        },

      });
    },

    /* =====================================================
       Agregar elemento al pmt_edit
    ===================================================== */
    async agregarElem(pmt_elem_id) {

      await axios.post(apphost + "/elemxfinal/agregar", {
        pmt_edit_id: this.pmt_edit_id,
        pmt_elem_id
      });

      this.cargarElementos();
      $('#modalListaElem').modal('hide');
    },

    /* =====================================================
       Cargar elementos del pmt_edit
    ===================================================== */
    async cargarElementos() {
        try {
            // 1) Obtener lista base
            const r = await axios.get(apphost + `/elemxfinal/listar/${this.pmt_edit_id}`);
            const lista = r.data;

            // 2) Recorrer y cargar texto_en / texto_es de cada pmt_elem
            for (let e of lista) {
                const det = await axios.get(apphost + `/pmt_elem/get/${e.pmt_elem_id}`);
                e.texto_en = det.data.texto_en || "";
                e.texto_es = det.data.texto_es || "";
            }

            this.elementos = lista;
            this.renderTablaElementos();
            this.calcularTotalTextoEn();  // ✔ LLAMADA FINAL Y CORRECTA

        } catch (err) {
            console.error(err);
        }
    },

    abrirModalEditarElem(pmt_elem_id) {
        const self = this;

        // Limpiar summernotes
        $('#edit_texto_en').summernote('destroy');
        $('#edit_texto_es').summernote('destroy');
        $('#edit_img').summernote('destroy');

        axios.get(apphost + `/pmt_elem/get/${pmt_elem_id}`)
            .then(r => {
                let d = r.data;

                // Guardar temporalmente
                self.editElem = d;

                // Llenar selects y campos simples
                $('#edit_pmt_elem_id').val(d.pmt_elem_id);

                // Llenar select de tipos
                $('#edit_tipelem').html(
                    self.tipos.map(t =>
                        `<option value="${t.tipelem_id}" ${t.tipelem_id == d.tipelem_id ? 'selected':''}>
                            ${t.descripcion}
                        </option>`
                    ).join('')
                );

                // Inicializar Summernotes
                $('#edit_texto_en').summernote({ height:120 });
                $('#edit_texto_es').summernote({ height:120 });
                $('#edit_img').summernote({ height:120 });

                $('#edit_texto_en').summernote('code', d.texto_en);
                $('#edit_texto_es').summernote('code', d.texto_es);
                $('#edit_img').summernote('code', d.img);

                // Mostrar modal
                $('#modalEditarElem').modal('show');
            });
    },

    guardarEdicionElem() {
        const payload = {
            pmt_elem_id: $('#edit_pmt_elem_id').val(),
            tipelem_id:  $('#edit_tipelem').val(),
            texto_en:    $('#edit_texto_en').summernote('code'),
            texto_es:    $('#edit_texto_es').summernote('code'),
            img:         $('#edit_img').summernote('code')
        };

        axios.post(apphost + '/pmt_elem/update', payload)
            .then(() => {
                apprise("Elemento actualizado");

                // Recargar tabla del modal
                this.cargarTablaPmtElem();

                // Recargar tabla principal
                this.cargarElementos();

                // Cerrar modal
                $('#modalEditarElem').modal('hide');
            });
    },

    renderTablaElementos() {
      const tbody = $('#sortableBody');
      tbody.html("");

      this.elementos.forEach(e => {
        const textoEnLimpio = (e.texto_en || '').replace(/<[^>]*>/g, '');
        const chars = textoEnLimpio.length;

        tbody.append(`
          <tr data-id="${e.elemxfinal_id}" 
              class="${Number(e.is_visible) === 1 ? 'visible-row' : 'hidden-row'}">

            <td class="drag-handle"><i class="icon-move"></i></td>

            <td><img src="${e.img_elem}" class="elem-img"></td>

            <td>${e.descripcion_tipo}</td>

            <td>${e.texto_en}</td>

            <td>${e.texto_es}</td>

            <td>${chars}</td>

            <td>
              <input type="checkbox" class="chk-visible" data-id="${e.elemxfinal_id}"
                ${Number(e.is_visible) === 1 ? 'checked' : ''}>
            </td>

            <td>${e.orden}</td>

            <td>
              <button class="btn btn-mini btn-danger btn-del" data-id="${e.elemxfinal_id}">
                <i class="icon-trash icon-white"></i>
              </button>
            </td>
          </tr>
        `);

      });

      const self = this;
      $('.chk-visible').off().on('change', function () {
            const id = $(this).data('id');
            const visible = $(this).is(':checked') ? 1 : 0;

            axios.post(apphost + '/elemxfinal/estado', {
                elemxfinal_id: id,
                is_visible: visible
            }).then(() => {
                self.cargarElementos();  // aquí dentro se recalcula solo ❤️
            });
      });


      this.bindEventsTabla();
      this.initSortable();
      this.calcularTotalTextoEn();
    },

    initSummernoteModal() {
        const self = this;

        $('#modal_cont_en').summernote({
            height: 180,
            callbacks: {
                onImageUpload: function(files){ self.uploadImage(files[0], '#modal_cont_en'); }
            }
        });

        $('#modal_cont_es').summernote({
            height: 180,
            callbacks: {
                onImageUpload: function(files){ self.uploadImage(files[0], '#modal_cont_es'); }
            }
        });

        $('#modal_txt_img').summernote({
            height: 120,
            callbacks: {
                onImageUpload: function(files){ self.uploadImage(files[0], '#modal_txt_img'); }
            }
        });
    },

    cargarEdit() {
        const id = this.pmt_edit_id;
        if (!id) return;

        axios.get(apphost + '/pmt_edit/get/' + id)
            .then(r => {
                $('#txt_en').summernote('code', r.data.texto_en);
                $('#txt_es').summernote('code', r.data.texto_es);
                $('#txt_img').summernote('code', r.data.img);
                this.totalChars = r.data.cant_chars;

                this.cargarElementos();
            });
    },

    bindEventsTabla() {
      const self = this;

      // visible
      $('#sortableBody .chk-visible').off().on('change', function() {
        let id = $(this).data('id');
        let visible = $(this).is(':checked') ? 1 : 0;

        axios.post(apphost + '/elemxfinal/estado', {
          elemxfinal_id: id,
          is_visible: visible
        }).then(() => self.cargarElementos());
      });

      // delete
      $('#sortableBody .btn-del').off().on('click', function() {
        let id = $(this).data('id');

        apprise("¿Eliminar?", { confirm: true }, ok => {
          if (!ok) return;
          axios.post(apphost + '/elemxfinal/eliminar', { elemxfinal_id:id })
               .then(() => self.cargarElementos());
        });
      });
    },

    calcularTotalTextoEn() {
        let total = 0;

        this.elementos.forEach(e => {
            if (Number(e.is_visible) === 1) {

                let txt = e.texto_en || "";

                // Si viene serializado tipo a:2{s:...} → limpiar
                if (txt.startsWith("a:")) {
                    // evitar errores
                    txt = "";
                }

                // Quitar HTML si existe
                txt = txt.replace(/<[^>]*>/g, '');

                total += txt.length;
            }
        });

        this.totalTextoEN = total;
    },


    initSortable() {
      const self = this;

      $('#sortableBody').sortable({
        handle: ".drag-handle",
        update: function() {
          const ordenes = [];
          $('#sortableBody tr').each(function(i){
            ordenes.push({
              elemxfinal_id: $(this).data('id'),
              orden: i+1
            });
          });

          axios.post(apphost + '/elemxfinal/ordenar', { ordenes })
               .then(() => self.cargarElementos());
        }
      });
    },

    cargarTipos() {
      axios.get(apphost + '/tipelem/listar')
        .then(r => this.tipos = r.data);
    },

    abrirModalNuevoElem() {
      this.newElem = { tipelem_id:'', texto_en:'', texto_es:'', img:'' };

      $('#newElem_en').summernote({ height:120 });
      $('#newElem_es').summernote({ height:120 });
      $('#newElem_img').summernote({ height:120 });

      $('#modalNuevoElem').modal('show');
    },

    crearPmtElem() {
      const payload = {
        tipelem_id: this.newElem.tipelem_id,
        texto_en:   $('#newElem_en').summernote('code'),
        texto_es:   $('#newElem_es').summernote('code'),
        img:        $('#newElem_img').summernote('code')
      };

      axios.post(apphost + '/pmt_elem/crear', payload)
        .then(() => {
          apprise("Elemento creado");
          $('#modalNuevoElem').modal('hide');
          this.cargarTablaPmtElem();
        });
    }
  },

  mounted() {

      // Extraer ID numérico desde la URL
      const match = window.location.pathname.match(/(\d+)$/);
      this.pmt_edit_id = match ? match[1] : null;

      console.log("pmt_edit_id =", this.pmt_edit_id);

      this.initSummernote();
      this.initSummernoteModal();
      this.cargarTipos();

      const self = this;
      this.$nextTick(() => {
          self.cargarEdit();
          this.cargarElementos();
      });

      

      // Conectar botón GUARDAR del modal editar
      $('#btnGuardarEdicionElem').off().on('click', () => {
          this.guardarEdicionElem();
      });
  }



});
</script>

<!-- =========================================
     PLAN URL PAGINA (Bootstrap 2.3.2 / jQuery2 / Vue2 / Axios / DataTables)
========================================= -->
<style>
#appPlan {
  margin-top: 50px;
}  
</style>
<div class="row-fluid" id="appPlan">
  <div class="span12">

    <div class="titulo-fijo clearfix">

      <div style="float:left;">
        <h2 style="margin:0;">Plan URL Página</h2>
      </div>

      <div class="btn-group pull-right">
        <button class="btn btn-info dropdown-toggle" data-toggle="dropdown">
          <i class="fa fa-link"></i>
          <span class="caret"></span>
        </button>

        <ul class="dropdown-menu pull-right">
          <li>
            <a href="#" @click.prevent="abrirModalCrear">
              <i class="fa fa-plus"></i> Nuevo URL
            </a>
          </li>
        </ul>
      </div>

    </div>

    <div class="span12 tabla_esp_sup">

      <!-- TABLA -->
      <table id="tablaPlan" class="table table-bordered table-condensed">
        <thead>
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>URL</th>
            <th>Visitas</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>

    </div>

    <!-- =========================
         MODAL CREAR
    ========================== -->
    <div id="modalCrear" class="modal hide fade fullscreen">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">×</button>
        <h3>Nuevo URL</h3>
      </div>

      <div class="modal-body">

        <div class="control-group">
          <label>Nombre</label>
          <div class="controls">
            <input v-model="nuevo.nombre" class="input-xxlarge">
          </div>
        </div>

        <div class="control-group">
          <label>URL</label>
          <div class="controls">
            <input v-model="nuevo.url" class="input-xxlarge">
          </div>
        </div>

        <div class="control-group">
          <label>Visita</label>
          <div class="controls">
            <input v-model="nuevo.visita" class="input-small">
          </div>
        </div>

      </div>

      <div class="modal-footer" style="text-align: left;">
        <button class="btn btn-primary" @click="crear">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

    <!-- =========================
         MODAL EDITAR
    ========================== -->
    <div id="modalEditar" class="modal hide fade fullscreen">
      <div class="modal-header">
        <button class="close" data-dismiss="modal">×</button>
        <h3>Editar URL</h3>
      </div>

      <div class="modal-body">

        <div class="control-group">
          <label>Nombre</label>
          <div class="controls">
            <input v-model="form.nombre" class="input-xxlarge">
          </div>
        </div>

        <div class="control-group">
          <label>URL</label>
          <div class="controls">
            <input v-model="form.url" class="input-xxlarge">
          </div>
        </div>

        <div class="control-group">
          <label>Visita</label>
          <div class="controls">
            <input v-model="form.visita" class="input-small">
          </div>
        </div>

      </div>

      <div class="modal-footer" style="text-align: left;">
        <button class="btn btn-primary" @click="guardar">Guardar</button>
        <button class="btn" data-dismiss="modal">Cancelar</button>
      </div>
    </div>

  </div>
</div>

<script>
const appPlan = new Vue({
  el: '#appPlan',

  data: {
    apphost: (typeof apphost !== 'undefined' ? apphost : ''),

    lista: [],
    dt: null,

    nuevo: { nombre:'', url:'', visita:0 },
    form: { url_pagina_id:0, nombre:'', url:'', visita:0 }
  },

  methods: {

    bloquear(msg){
      $.blockUI({
        message: `<h4>${msg}</h4>`,
        css:{border:'none',padding:'15px',background:'#000',opacity:.6,color:'#fff'}
      })
    },

    /* =========================
       LISTAR
    ========================== */
    listar(){

      this.bloquear('Cargando...')

      axios.get(`${this.apphost}/plnn/url/listar`)
      .then(r=>{

        this.lista = r.data.data || []

        this.$nextTick(()=>{

          if(!this.dt){

            this.dt = $('#tablaPlan').DataTable({
              scrollX:true,
              order:[[0,'desc']]
            })

            const self = this

            $('#tablaPlan tbody')
            .on('click','.editar',function(e){
              e.preventDefault()
              const id=$(this).data('id')
              const row=self.lista.find(x=>parseInt(x.url_pagina_id)==id)
              if(row) self.abrirEditar(row)
            })
            .on('click','.link-url',function(e){
              e.preventDefault()

              const id  = $(this).data('id')
              const url = $(this).data('url')

              const self = appPlan

              $.blockUI({ message:'<h4>Redirigiendo...</h4>' })

              axios.post(`${self.apphost}/plnn/url/visitar`,{
                url_pagina_id:id
              })
              .then(()=>{
                window.open(url, '_blank')
                $.unblockUI()
              })
              .catch(()=>{
                $.unblockUI()
                apprise('Error al registrar visita')
              })

            })
            .on('click','.eliminar',function(e){
              e.preventDefault()
              const id=$(this).data('id')
              const row=self.lista.find(x=>parseInt(x.url_pagina_id)==id)
              if(row) self.eliminar(row)
            })

          }

          this.dt.clear()

          this.lista.forEach(x=>{

            const link = `
              <a href="#" 
                 class="link-url" 
                 data-id="${x.url_pagina_id}" 
                 data-url="${x.url}"
                 target="_blank">
                ${x.url}
              </a>
            `
            const acciones=`
              <div class="btn-group">
                <button class="btn btn-mini dropdown-toggle" data-toggle="dropdown">
                  ⚙ <span class="caret"></span>
                </button>
                <ul class="dropdown-menu">
                  <li><a href="#" class="editar" data-id="${x.url_pagina_id}">Editar</a></li>
                  <li><a href="#" class="eliminar" data-id="${x.url_pagina_id}">Eliminar</a></li>
                </ul>
              </div>
            `

            this.dt.row.add([
              x.url_pagina_id,
              x.nombre||'',
              link,
              x.visita||0,
              acciones
            ])

          })

          this.dt.draw(false)

        })

      })
      .finally(()=>$.unblockUI())

    },

    /* =========================
       CREAR
    ========================== */
    abrirModalCrear(){
      this.nuevo={nombre:'',url:'',visita:0}
      $('#modalCrear').modal('show')
    },

    crear(){

      if(!this.nuevo.nombre) return apprise('Nombre requerido')
      if(!this.nuevo.url) return apprise('URL requerida')

      this.bloquear('Guardando...')

      axios.post(`${this.apphost}/plnn/url/crear`,this.nuevo)
      .then(()=>{
        $('#modalCrear').modal('hide')
        apprise('Creado')
      })
      .finally(()=>{
        $.unblockUI()
        this.listar()
      })

    },

    /* =========================
       EDITAR
    ========================== */
    abrirEditar(x){

      this.form={
        url_pagina_id:x.url_pagina_id,
        nombre:x.nombre||'',
        url:x.url||'',
        visita:x.visita||0
      }

      $('#modalEditar').modal('show')
    },

    guardar(){

      if(!this.form.nombre) return apprise('Nombre requerido')
      if(!this.form.url) return apprise('URL requerida')

      this.bloquear('Actualizando...')

      axios.post(`${this.apphost}/plnn/url/editar`,this.form)
      .then(()=>{
        $('#modalEditar').modal('hide')
        apprise('Actualizado')
      })
      .finally(()=>{
        $.unblockUI()
        this.listar()
      })

    },

    /* =========================
       ELIMINAR
    ========================== */
    eliminar(x){

      apprise(`¿Eliminar <b>#${x.url_pagina_id}</b>?`,{confirm:true},ok=>{

        if(!ok) return

        this.bloquear('Eliminando...')

        axios.post(`${this.apphost}/plnn/url/eliminar`,{
          url_pagina_id:x.url_pagina_id
        })
        .then(()=>apprise('Eliminado'))
        .finally(()=>{
          $.unblockUI()
          this.listar()
        })

      })

    }

  },

  mounted(){
    this.listar()
  }

})
</script>
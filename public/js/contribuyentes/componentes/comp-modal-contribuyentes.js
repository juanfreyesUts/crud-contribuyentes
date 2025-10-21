Vue.component("comp-modal-contribuyentes", {
  data: function () {
    return {
      botonMostrar: "",
      registro: {
        id: "",
        tipo_documento: "",
        documento: "",
        nombres: "",
        apellidos: "",
        telefono: "",
        celular: "",
        email: "",
        direccion: "",
      },
    };
  },
  methods: {
    vaciarCampos() {
      this.registro.id = "";
      this.registro.tipo_documento = "";
      this.registro.documento = "";
      this.registro.nombres = "";
      this.registro.apellidos = "";
      this.registro.razon_social = "";
      this.registro.telefono = "";
      this.registro.email = "";
      this.registro.direccion = "";
      $("#sel_tipo_documento").val(0).trigger("change");
      var modal = "#standard-modal-contribuyentes";
      $("#sel_tipo_documento").select2({
        dropdownParent: $(modal),
      });
    },
    Nuevo() {
      this.vaciarCampos();
      var modal = "#standard-modal-contribuyentes";
      $(modal).modal("show");
      $(modal).css("display", "block");
      $("#btn_crear").css("display", "block");
      setTimeout(() => {
        this.botonMostrar = "Nuevo";
      }, 100);
    },
    Crear() {
      let tipo_documento = $("#sel_tipo_documento").val();
      if (tipo_documento == "0" || tipo_documento == undefined) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor seleccione tipo documento",
          timer: 1500,
        });
        return false;
      }
      if (
        this.registro.documento == "" ||
        this.registro.documento == undefined
      ) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese documento",
          timer: 1500,
        });
        return false;
      }
      if (
        this.registro.nombres == "" ||
        this.registro.nombres == undefined
      ) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese nombres",
          timer: 1500,
        });
        return false;
      }
      if (
        this.registro.apellidos == "" ||
        this.registro.apellidos == undefined
      ) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese apellidos",
          timer: 1500,
        });
        return false;
      }
      if (this.registro.email == "" || this.registro.email == undefined) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese email",
          timer: 1500,
        });
        return false;
      }
      if (
        this.registro.telefono == "" ||
        this.registro.telefono == undefined
      ) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese teléfono",
          timer: 1500,
        });
        return false;
      }
      if (
        this.registro.celular == "" ||
        this.registro.celular == undefined
      ) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese celular",
          timer: 1500,
        });
        return false;
      }
      if (
        this.registro.direccion == "" ||
        this.registro.direccion == undefined
      ) {
        Swal.fire({
          icon: "warning",
          title: "Alerta",
          text: "Por favor ingrese dirección",
          timer: 1500,
        });
        return false;
      }
      
      this.registro.tipo_documento = tipo_documento;
      vue_global.ajax_peticion("GuardarContribuyente", this.registro, [
        (respuesta) => {
          Swal.fire({
            icon: respuesta.Tipo,
            title: respuesta.Titulo,
            text: respuesta.Respuesta,
            timer: 1500,
          });
          if (respuesta.Tipo == "success") {
            $("#standard-modal-contribuyentes").modal("hide");
            setTimeout(() => {
              vue_contribuyentes.Listar();
              
            }, 200);
          }
        },
      ]);
    },
    Eliminar(id) {
      this.registro.id = id;
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "Alerta",
          text: "¿Está seguro que desea eliminar este registro?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, eliminar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            vue_global.ajax_peticion("EliminarContribuyente", this.registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
                  timer: 1500,
                });
                if (respuesta.Tipo == "success") {
                  setTimeout(() => {
                    vue_contribuyentes.Listar();
                    
                  }, 200);
                }
              },
            ]);
          }
        });
    },
    Mostrar(id, accion) {
      this.botonMostrar = "Mostrar";
      this.registro.id = id;
      vue_global.ajax_peticion("MostrarContribuyente", this.registro, [
        (respuesta) => {
          var modal = "#standard-modal-contribuyentes";
          $(modal).modal("show");
          this.registro.id = respuesta.contribuyente.id;
          this.registro.tipo_documento = respuesta.contribuyente.tipo_documento;
          this.registro.documento = respuesta.contribuyente.documento;
          this.registro.nombres = respuesta.contribuyente.nombres;
          this.registro.apellidos = respuesta.contribuyente.apellidos;
          this.registro.telefono = respuesta.contribuyente.telefono;
          this.registro.celular = respuesta.contribuyente.celular;
          this.registro.email = respuesta.contribuyente.email;
          this.registro.direccion = respuesta.contribuyente.direccion;
          $("#sel_tipo_documento").val(respuesta.contribuyente.tipo_documento).trigger("change");
          switch (accion) {
            case "editar":
              this.botonMostrar = "Editar";
              $(".accion").prop("disabled", false);
              $("#btn_actualizar").show();
              break;
            case "ver":
              $(".accion").prop("disabled", true);
              $("#btn_actualizar").hide();
              break;
          }
        },
      ]);
    },
    Actualizar() {
      const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
          confirmButton: "btn btn-success",
          cancelButton: "btn btn-danger",
        },
        buttonsStyling: false,
      });
      swalWithBootstrapButtons
        .fire({
          title: "Alerta",
          text: "¿Está seguro que desea actualizar este registro?",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "Sí, actualizar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            let tipo_documento = $("#sel_tipo_documento").val();
            if (tipo_documento == "0" || tipo_documento == undefined) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor seleccione tipo documento",
                timer: 1500,
              });
              return false;
            }
            if (
              this.registro.documento == "" ||
              this.registro.documento == undefined
            ) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese documento",
                timer: 1500,
              });
              return false;
            }
            if (
              this.registro.nombres == "" ||
              this.registro.nombres == undefined
            ) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese nombres",
                timer: 1500,
              });
              return false;
            }
            if (
              this.registro.apellidos == "" ||
              this.registro.apellidos == undefined
            ) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese apellidos",
                timer: 1500,
              });
              return false;
            }
            if (this.registro.email == "" || this.registro.email == undefined) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese email",
                timer: 1500,
              });
              return false;
            }
            if (
              this.registro.telefono == "" ||
              this.registro.telefono == undefined
            ) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese teléfono",
                timer: 1500,
              });
              return false;
            }
            if (
              this.registro.celular == "" ||
              this.registro.celular == undefined
            ) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese celular",
                timer: 1500,
              });
              return false;
            }
            if (
              this.registro.direccion == "" ||
              this.registro.direccion == undefined
            ) {
              Swal.fire({
                icon: "warning",
                title: "Alerta",
                text: "Por favor ingrese dirección",
                timer: 1500,
              });
              return false;
            }
            this.registro.tipo_documento = tipo_documento;
            vue_global.ajax_peticion("ActualizarContribuyente", this.registro, [
              (respuesta) => {
                if (respuesta.Tipo == "success") {
                  var modal = "#standard-modal-contribuyentes";
                  $(modal).modal("hide");
                  setTimeout(() => {
                    vue_contribuyentes.Listar();
                    
                  }, 200);
                }
              },
            ]);
          }
        });
    },
  },
  mounted() {

  },
  template: /* vue-html */ `
        <div id="standard-modal-contribuyentes" class="modal fade show modal-static" data-bs-backdrop="static" data-bs-keyboard="false" 
            tabindex="-1" aria-labelledby="staticBackdropLabel" style="display: none;" aria-modal="true" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header border-0 custom-modal-header">
                        <div class="page-title">
                            <h4>
                                <font style="vertical-align: inherit;">
                                    <font style="vertical-align: inherit;">Crear Contribuyente</font>
                                </font>
                            </h4>
                        </div>
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Cerca">
                            <span aria-hidden="true">
                                <font style="vertical-align: inherit;">
                                    <font style="vertical-align: inherit;">×</font>
                                </font>
                            </span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-6 pb-3">
                                <label class="mb-1" for="">Tipo Documento</label>
                                <select id="sel_tipo_documento" class="select2ModalContribuyentes form-control accion"
                                style="width:100%; ">
                                    <option value="0">Seleccione...</option>
                                    <option value="1">Cédula de Ciudadanía</option>
                                    <option value="2">Nit</option>
                                </select>
                            </div>
                            <div class="col-6 pb-3">
                                <label class="mb-1" for="">Documento</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese documento"
                                    v-model="registro.documento">
                            </div>
                        </div>                  
                        <div class="row">
                            <div class="col-6 pb-3">
                                <label class="mb-1" for="">Nombres</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese nombres"
                                    v-model="registro.nombres">
                            </div>
                            <div class="col-6 pb-3">
                                <label class="mb-1" for="">Apellidos</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese apellidos"
                                    v-model="registro.apellidos">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 pb-3">
                                <label class="mb-1" for="">Email</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese email"
                                    v-model="registro.email">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 pb-3">
                                <label class="mb-1" for="">Télefono</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese télefono"
                                    v-model="registro.telefono">
                            </div>
                            <div class="col-6 pb-3">
                                <label class="mb-1" for="">Celular</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese celular"
                                    v-model="registro.celular">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12 pb-3">
                                <label class="mb-1" for="">Dirección</label>
                                <input type="text" class="form-control accion" placeholder="Ingrese dirección"
                                    v-model="registro.direccion">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-success" v-show="botonMostrar=='Nuevo'"
                            @click="Crear">Guardar</button>
                        <button type="button" class="btn btn-success" v-show="botonMostrar=='Editar'"
                            @click="Actualizar">Actualizar</button>
                    </div>
                </div>
            </div>
        </div>
    `,
});

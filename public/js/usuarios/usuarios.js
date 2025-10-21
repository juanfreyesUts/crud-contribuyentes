var vm = new Vue({
  el: "#app",
  data: {
    tipo_user: "",
    usuarios: [],
    usuariosold: [],
    registro: {
      id: "",
      name: "",
      email: "",
      password: "",
      role: "",
    },
    botonMostrar: "",
  },
  methods: {
    vaciarCampos() {
      this.registro.id = "";
      this.registro.name = "";
      this.registro.email = "";
      this.registro.password = "";
      this.registro.role = "";
      $("#sel_registro_role").val("").trigger("change");
      $(".select2")
        .select2({ dropdownParent: $("#standard-modal") })
        .trigger("change");
    },
    Nuevo() {
      this.vaciarCampos();
      $("#standard-modal").modal("show");
      $(".accion").prop("disabled", false);
      this.botonMostrar = "Nuevo";
      setTimeout(() => {
        $("#btn_guardar").css("display", "");
      }, 1000);
    },
    Crear() {
      var sel = $("#sel_registro_role").val();
      this.registro.role = sel;
      vue_global.ajax_peticion("CrearUsuario", this.registro, [
        (respuesta) => {
          Swal.fire({
            icon: respuesta.Tipo,
            title: respuesta.Titulo,
            text: respuesta.Respuesta,
            timer: 2000,
          });
          if (respuesta.Tipo == "success") {
            this.CerrarModal();
            this.vaciarCampos();
            this.Listar();
          }
        },
      ]);
    },
    Listar() {
      vue_global.ajax_peticion("ListarUsuarios", null, [
        (respuesta) => {
          this.usuarios = respuesta.usuarios;
          this.tipo_user = respuesta.tipo_user;
          if ($.fn.dataTable.isDataTable("#table_usuarios")) {
            var table = $("#table_usuarios").DataTable();
            table.destroy();
          }
          this.$nextTick(() => {
            $("#table_usuarios").css("visibility", "visible");
            vue_global.ajax_datatable_peticion("table_usuarios");
          });
        },
      ]);
    },
    
    Mostrar(id, accion) {
      $("#sel_registro_role").val("").trigger("change");
      this.botonMostrar = "Mostrar";
      this.registro.id = id;
      vue_global.ajax_peticion("MostrarUsuario", this.registro, [
        (respuesta) => {
          $("#standard-modal").modal("show");
          this.registro.id = respuesta.usuario.id;
          this.registro.name = respuesta.usuario.name;
          this.registro.email = respuesta.usuario.email;
          let role = respuesta.usuario.role;
          $("#sel_registro_role").val(role).trigger("change");
          
          switch (accion) {
            case "editar":
              $(".accion").prop("disabled", false);
              $("#btn_actualizar").show();
              this.botonMostrar = "Editar";
              break;
            case "ver":
              $(".accion").prop("disabled", true);
              $("#btn_actualizar").hide();
              break;
          }
          setTimeout(() => {
            $("#standard-modal").modal("show");
          }, 1000);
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
          title: "¿Está seguro que desea eliminar este registro?",
          text: "El registro se eliminara permanentemente",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "SI, eliminar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            console.log(this.registro);
            vue_global.ajax_peticion("EliminarUsuario", this.registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
                  timer: 1500,
                });
                if (respuesta.Tipo == "success") {
                  if ($.fn.dataTable.isDataTable("#table_usuarios")) {
                    var table = $("#table_usuarios").DataTable();
                    table.destroy();
                  }
                  this.Listar();
                }
              },
            ]);
          }
        });
    },
    CerrarModal() {
      $("#standard-modal").modal("hide");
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
          title: "¿Está seguro que desea actualizar este registro?",
          text: "El registro se tomara los cambios",
          icon: "warning",
          showCancelButton: true,
          showCloseButton: true,
          confirmButtonText: "SI, actualizar!",
          cancelButtonText: "No, cancelar!",
          reverseButtons: true,
        })
        .then((result) => {
          if (result.isConfirmed) {
            var sel = $("#sel_registro_role").select2("val");
            this.registro.role = sel;
            vue_global.ajax_peticion("ActualizarUsuario", this.registro, [
              (respuesta) => {
                Swal.fire({
                  icon: respuesta.Tipo,
                  title: respuesta.Titulo,
                  text: respuesta.Respuesta,
                  timer: 1500,
                });
                if (respuesta.Tipo == "success") {
                  this.Listar();
                  this.CerrarModal();
                }
              },
            ]);
          }
        });
    },
    ValidateEmail(input) {
      var validRegex =
        /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/;
      if (input.match(validRegex)) {
        return true;
      } else {
        return false;
      }
    },
  },
  mounted() {
    this.Listar();
    $(".select2").select2({
      dropdownParent: $("#standard-modal"),
    });
  },
});
$("#sel_registro_role").on("change", function () {
  var idRole = $("#sel_registro_role").val();
  vm.registro.role = idRole;
});

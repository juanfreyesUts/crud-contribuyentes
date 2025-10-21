var vue_contribuyentes = new Vue({
    el: "#app",
    data: {
        tipo_user: "",
        tipo_documentos: [],
        contribuyentes: [],
        contribuyentesold: [],
        currentRoute: "",
    },
    methods: {
        Listar() {
            // Destruir instancia DataTable si ya existe
            if ($.fn.dataTable.isDataTable("#table_contribuyentes")) {
                var table = $("#table_contribuyentes").DataTable();
                table.destroy();
            }
            this.contribuyentes = [];
            vue_global.ajax_peticion("ListarContribuyentes", null, [
                (respuesta) => {
                    if (respuesta.Tipo == "success") {
                        this.tipo_documentos = respuesta.tipo_documentos;
                        this.tipo_user = respuesta.tipo_user;
                        this.contribuyentes = respuesta.contribuyentes;
                        this.contribuyentesold = respuesta.contribuyentes;
                        this.$nextTick(() => {
                        $("#table_contribuyentes").css("visibility", "visible");
                            vue_global.ajax_datatable_peticion("table_contribuyentes");
                        });
                    }
                },
            ]);
        },
        Nuevo() {
            this.$refs.CompModalContribuyentes.Nuevo();
        },
        Crear() {
            this.$refs.CompModalContribuyentes.Crear();
        },
        Eliminar(id) {
            this.$refs.CompModalContribuyentes.Eliminar(id);
        },
        Mostrar(id, accion) {
            this.$refs.CompModalContribuyentes.Mostrar(id, accion);
        },
        Actualizar() {
            this.$refs.CompModalContribuyentes.Actualizar();
        },
        iniciarTabla(idtabla) {
            if ($.fn.dataTable.isDataTable("#" + idtabla)) {
                var table = $("#" + idtabla).DataTable();
                table.destroy();
            }
            vue_global.ajax_datatable_peticion(idtabla);
        },
    },
    mounted() {
        this.Listar();
        $(".select2ModalContribuyentes").select2({
            dropdownParent: $("#standard-modal-contribuyentes"),
        });
    },
});

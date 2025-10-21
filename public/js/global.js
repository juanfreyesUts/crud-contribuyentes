var vue_global = new Vue({
    data: {
        mensaje_carga: "",
        ajax_estado: 2,
    },
    methods: {
        ajax_peticion(url, datos = null, callback = []) {
            this.mensaje_carga = "Cargando resultados por favor espere...";
            this.ajax_estado = 1;
            var formData = new FormData();
            //Pregunto si se estan enviando datos para operaciones
            if (datos != null) {
                var str_datos = JSON.stringify(datos);
                formData.append("data", str_datos);
            }
            axios.post(url, formData, {
                headers: { "Content-type": "multipart/form-data" },
            }).then((respuesta) => {
                if (callback.length > 0) {
                    this.mensaje_carga = "";
                    this.ajax_estado = 0;
                    callback.forEach((element) => {
                    if (element != null) {
                        element(respuesta.data);
                        $("#customizerclose-btn").click();
                    }
                    });
                }
            }).catch((error) => {
                console.error("Error en la solicitud:", error);
            });
        },
        ajax_datatable_peticion(id, pageLength = 10, order = [0, "desc"]) {
            if ($.fn.dataTable.isDataTable(`#${id}`)) {
                const table = $(`#${id}`).DataTable();
                table.destroy();
            }
            
            this.$nextTick(() => {
                $(`#${id}`).DataTable({
                order: [order],
                pageLength: pageLength,
                pagingType: "simple_numbers", // Configuración de paginación similar
                searching: false,
                destroy: true,
                bPaginate: true,
                bLengthChange: false,
                bInfo: true,
                bFilter: true,
                language: {
                    decimal: "",
                    emptyTable: "No hay información",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ Entradas",
                    infoEmpty: "Mostrando 0 a 0 de 0 Entradas",
                    infoFiltered: "(Filtrado de _MAX_ total entradas)",
                    lengthMenu: "Mostrar _MENU_ Entradas",
                    loadingRecords: "Cargando...",
                    processing: "Procesando...",
                    search: "Buscar:",
                    zeroRecords: "Sin resultados encontrados",
                    paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>',
                    },
                },
                });
            });
        },
    },
    mounted() {
        
    },
});

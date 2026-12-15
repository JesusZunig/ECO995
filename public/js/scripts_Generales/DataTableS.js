$(document).ready(function () {
    new DataTable("#DatosEnTabla", {
        language: {
            // idioma español
            url: "https://cdn.datatables.net/plug-ins/1.10.16/i18n/Spanish.json",
        },
        responsive: true,
        scrollX: true,
        bDestroy: true,
        initComplete: function () {
            // Ajusta las columnas y añade los filtros cuando la tabla esté completamente inicializada
            // table.columns.adjust().draw();
            this.api().columns().every(function () {
                let column = this;
                let title = column.footer().textContent;

                let input = document.createElement('input');
                input.placeholder = title;
                input.id = title;
                input.name = title;
                input.style.width = '100%';
                input.style.boxSizing = 'border-box';
                column.footer().innerHTML = '';
                column.footer().appendChild(input);

                input.addEventListener('keyup', function () {
                    if (column.search() !== this.value) {
                        column.search(this.value).draw();
                    }
                });
            });
        }


    });
});

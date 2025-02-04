"use strict";

// Datatable (jquery)
$(function () {
    // Variable declaration for table

    var dt_marking_table = $(".table-movements"),
        dt_product_table = $(".table-products"),
        select2 = $(".select2"),
        submit = $(".data-submit"),
        dataDoc,
        offCanvasForm = $("#offCanvasAddMarking"),
        reasonDiv = $("#reasonDiv"),
        textarea = document.querySelector("#reason");

    if (textarea) {
        autosize(textarea);
    }

    select2.length &&
        select2.each(function () {
            var e = $(this);
            select2Focus(e),
                e.wrap('<div class="position-relative"></div>').select2({
                    placeholder: e.data("placeholder"),
                    dropdownParent: e.parent(),
                });
        });

    var oneMonthAgo = new Date();

    // Formatear las fechas en formato ISO
    var startDate = formatDate(oneMonthAgo);

    // ajax setup
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    $("#flatpickr-range").flatpickr({
        mode: "range",
        dateFormat: "Y-m-d",
        defaultDate: [startDate, startDate],
        locale: {
            firstDayOfWeek: 1,
            rangeSeparator: " Hasta ",
            weekdays: {
                shorthand: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
                longhand: [
                    "Domingo",
                    "Lunes",
                    "Martes",
                    "Miércoles",
                    "Jueves",
                    "Viernes",
                    "Sábado",
                ],
            },
            months: {
                shorthand: [
                    "Ene",
                    "Feb",
                    "Mar",
                    "Abr",
                    "May",
                    "Jun",
                    "Jul",
                    "Ago",
                    "Sep",
                    "Оct",
                    "Nov",
                    "Dic",
                ],
                longhand: [
                    "Enero",
                    "Febrero",
                    "Marzo",
                    "Abril",
                    "Mayo",
                    "Junio",
                    "Julio",
                    "Agosto",
                    "Septiembre",
                    "Octubre",
                    "Noviembre",
                    "Diciembre",
                ],
            },
        },
        onChange: function (selectedDates, dateStr, instance) {
            if (selectedDates && selectedDates.length === 2) {
                var startDate = selectedDates[0].toISOString();
                var endDate = selectedDates[1].toISOString();
                var company = $("#company").val();

                blockUI();

                // Realiza las dos solicitudes de AJAX en paralelo
                $.when(
                    fetchTableData("table_markings", {
                        startDate,
                        endDate,
                        company,
                    }),
                    fetchTableData("table_markings_edits", {
                        startDate,
                        endDate,
                        company,
                    })
                )
                    .done(function (markingsResponse, editsResponse) {
                        const markingsData = markingsResponse[0].data;
                        const editsData = editsResponse[0].data;

                        dt_marking.clear().rows.add(markingsData).draw();
                        dt_edits.clear().rows.add(editsData).draw();
                    })
                    .fail(function (error) {
                        console.error(
                            "Error en una o ambas solicitudes:",
                            error.responseText
                        );
                    })
                    .always(function () {
                        $.unblockUI();
                    });
            }
        },
    });

    // movements datatable
    if (dt_marking_table.length) {
        var dt_marking = dt_marking_table.DataTable({
            processing: true,
            ajax: {
                url: "table_movements",
                data: function (d) {
                    var selectedDates = $("#flatpickr-range").val(); // Obtén las fechas seleccionadas

                    if (selectedDates) {
                        var dates = selectedDates.split(" Hasta "); // Separa las fechas
                        d.startDate = dates[0]; // Asigna la fecha de inicio
                        d.endDate = dates[1] ?? dates[0]; // Asigna la fecha de fin (puede ser la misma si no se seleccionó un rango)
                    }
                },
            },
            columns: [
                // columns according to JSON
                { data: "" },
                { data: "user" },
                { data: "module" },
                { data: "kiosk" },
                { data: "product" },
                { data: "quantity" },
                { data: "type" },
                { data: "note" },
                { data: "movement_date" },
                { data: "" },
            ],
            columnDefs: [
                {
                    // For Responsive
                    className: "control",
                    searchable: false,
                    orderable: false,
                    responsivePriority: 2,
                    targets: 0,
                    render: function (data, type, full, meta) {
                        return "";
                    },
                },
                {
                    targets: 4,
                    render: function (data, type, full, meta) {
                        return moment(data).format("DD/MM/YYYY");
                    },
                },
                {
                    targets: 5,
                    render: function (data, type, full, meta) {
                        //format 12 hours with AM/PM
                        return moment(data, "HH:mm:ss").format("hh:mm A");
                    },
                },
                {
                    // Actions
                    targets: -1,
                    title: "Acciones",
                    searchable: false,
                    orderable: false,
                    render: function (data, type, full, meta) {
                        return `<div class="d-flex align-items-center gap-50">
              <button class="btn btn-sm btn-icon edit-marking btn-text-secondary rounded-pill waves-effect"><i class="ri-edit-box-line ri-20px"></i></button>
              <button class="btn btn-sm btn-icon delete-marking btn-text-secondary rounded-pill waves-effect"><i class="ri-delete-bin-7-line ri-20px"></i></button>
              </div>`;
                    },
                },
            ],
            dom:
                '<"card-header d-flex rounded-0 flex-wrap pb-md-0 pt-0"' +
                '<"me-5 ms-n2"f>' +
                '<"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center gap-4"lB>>' +
                ">t" +
                '<"row mx-1"' +
                '<"col-sm-12 col-md-6"i>' +
                '<"col-sm-12 col-md-6"p>' +
                ">",
            lengthMenu: [10, 20, 50, 70, 100], //for length of menu
            order: [
                [3, "asc"],
                [4, "asc"],
                [5, "asc"],
            ], //order on 4th column
            language: {
                url: "json/datatable-spanish.json",
            },
            // Buttons with Dropdown
            buttons: [
                {
                    extend: "collection",
                    className:
                        "btn btn-outline-secondary dropdown-toggle me-4 waves-effect waves-light",
                    text: '<i class="ri-upload-2-line ri-16px me-2"></i><span class="d-none d-sm-inline-block">Exportar </span>',
                    buttons: [
                        {
                            extend: "print",
                            title: "Marcaciones",
                            text: '<i class="ri-printer-line me-1" ></i>Print',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5],
                                // prevent avatar to be print
                                format: {
                                    body: function (inner, coldex, rowdex) {
                                        if (inner.length <= 0) return inner;
                                        var el = $.parseHTML(inner);
                                        var result = "";
                                        $.each(el, function (index, item) {
                                            if (
                                                item.classList !== undefined &&
                                                item.classList.contains(
                                                    "marking-name"
                                                )
                                            ) {
                                                result =
                                                    result +
                                                    item.lastChild.firstChild
                                                        .textContent;
                                            } else if (
                                                item.innerText === undefined
                                            ) {
                                                result =
                                                    result + item.textContent;
                                            } else
                                                result =
                                                    result + item.innerText;
                                        });
                                        return result;
                                    },
                                },
                            },
                            customize: function (win) {
                                //customize print view for dark
                                $(win.document.body)
                                    .css("color", config.colors.headingColor)
                                    .css(
                                        "border-color",
                                        config.colors.borderColor
                                    )
                                    .css(
                                        "background-color",
                                        config.colors.body
                                    );
                                $(win.document.body)
                                    .find("table")
                                    .addClass("compact")
                                    .css("color", "inherit")
                                    .css("border-color", "inherit")
                                    .css("background-color", "inherit");
                            },
                        },
                        {
                            extend: "csv",
                            title: "Marcaciones",
                            text: '<i class="ri-file-text-line me-1" ></i>Csv',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5],
                                // prevent avatar to be print
                                format: {
                                    body: function (inner, coldex, rowdex) {
                                        if (inner.length <= 0) return inner;
                                        var el = $.parseHTML(inner);
                                        var result = "";
                                        $.each(el, function (index, item) {
                                            if (
                                                item.classList !== undefined &&
                                                item.classList.contains(
                                                    "marking-name"
                                                )
                                            ) {
                                                result =
                                                    result +
                                                    item.lastChild.firstChild
                                                        .textContent;
                                            } else if (
                                                item.innerText === undefined
                                            ) {
                                                result =
                                                    result + item.textContent;
                                            } else
                                                result =
                                                    result + item.innerText;
                                        });
                                        return result;
                                    },
                                },
                            },
                        },
                        {
                            extend: "excel",
                            title: "Marcaciones",
                            text: '<i class="ri-file-excel-line me-1"></i>Excel',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5],
                                // prevent avatar to be display
                                format: {
                                    body: function (inner, coldex, rowdex) {
                                        if (inner.length <= 0) return inner;
                                        var el = $.parseHTML(inner);
                                        var result = "";
                                        $.each(el, function (index, item) {
                                            if (
                                                item.classList !== undefined &&
                                                item.classList.contains(
                                                    "marking-name"
                                                )
                                            ) {
                                                result =
                                                    result +
                                                    item.lastChild.firstChild
                                                        .textContent;
                                            } else if (
                                                item.innerText === undefined
                                            ) {
                                                result =
                                                    result + item.textContent;
                                            } else
                                                result =
                                                    result + item.innerText;
                                        });
                                        return result;
                                    },
                                },
                            },
                        },
                        {
                            extend: "pdf",
                            title: "Marcaciones",
                            text: '<i class="ri-file-pdf-line me-1"></i>Pdf',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5],
                                // prevent avatar to be display
                                format: {
                                    body: function (inner, coldex, rowdex) {
                                        if (inner.length <= 0) return inner;
                                        var el = $.parseHTML(inner);
                                        var result = "";
                                        $.each(el, function (index, item) {
                                            if (
                                                item.classList !== undefined &&
                                                item.classList.contains(
                                                    "marking-name"
                                                )
                                            ) {
                                                result =
                                                    result +
                                                    item.lastChild.firstChild
                                                        .textContent;
                                            } else if (
                                                item.innerText === undefined
                                            ) {
                                                result =
                                                    result + item.textContent;
                                            } else
                                                result =
                                                    result + item.innerText;
                                        });
                                        return result;
                                    },
                                },
                            },
                        },
                        {
                            extend: "copy",
                            title: "Marcaciones",
                            text: '<i class="ri-file-copy-line me-1"></i>Copy',
                            className: "dropdown-item",
                            exportOptions: {
                                columns: [1, 2, 3, 4, 5],
                                // prevent avatar to be copy
                                format: {
                                    body: function (inner, coldex, rowdex) {
                                        if (inner.length <= 0) return inner;
                                        var el = $.parseHTML(inner);
                                        var result = "";
                                        $.each(el, function (index, item) {
                                            if (
                                                item.classList !== undefined &&
                                                item.classList.contains(
                                                    "marking-name"
                                                )
                                            ) {
                                                result =
                                                    result +
                                                    item.lastChild.firstChild
                                                        .textContent;
                                            } else if (
                                                item.innerText === undefined
                                            ) {
                                                result =
                                                    result + item.textContent;
                                            } else
                                                result =
                                                    result + item.innerText;
                                        });
                                        return result;
                                    },
                                },
                            },
                        },
                    ],
                },
                {
                    text: '<i class="ri-add-line ri-16px me-0 me-sm-2 align-baseline"></i><span class="d-none d-sm-inline-block">Nuevo Movimiento</span>',
                    className:
                        "btn btn-primary waves-effect waves-light redirect",

                },
            ],
            // For responsive popup
            responsive: {
                details: {
                    display: $.fn.dataTable.Responsive.display.modal({
                        header: function (row) {
                            var data = row.data();
                            return "Detalles de " + data["name"];
                        },
                    }),
                    type: "column",
                    renderer: function (api, rowIdx, columns) {
                        var data = $.map(columns, function (col, i) {
                            return col.title !== "" // ? Do not show row in modal popup if title is blank (for check box)
                                ? '<tr data-dt-row="' +
                                      col.rowIndex +
                                      '" data-dt-column="' +
                                      col.columnIndex +
                                      '">' +
                                      "<td>" +
                                      col.title +
                                      ":" +
                                      "</td> " +
                                      "<td>" +
                                      col.data +
                                      "</td>" +
                                      "</tr>"
                                : "";
                        }).join("");

                        return data
                            ? $('<table class="table"/><tbody />').append(data)
                            : false;
                    },
                },
            },
        });
    }

    $(document).on("click", ".redirect  ", function () {
        window.location.href = "Nuevo_Movimiento";
    });

    $("#flatpickr-date").flatpickr({
        enableTime: !0,
        dateFormat: "Y-m-d H:i",
        defaultDate: startDate,
        locale: {
            firstDayOfWeek: 1,
            weekdays: {
                shorthand: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
                longhand: [
                    "Domingo",
                    "Lunes",
                    "Martes",
                    "Miércoles",
                    "Jueves",
                    "Viernes",
                    "Sábado",
                ],
            },
            months: {
                shorthand: [
                    "Ene",
                    "Feb",
                    "Mar",
                    "Abr",
                    "May",
                    "Jun",
                    "Jul",
                    "Ago",
                    "Sep",
                    "Оct",
                    "Nov",
                    "Dic",
                ],
                longhand: [
                    "Enero",
                    "Febrero",
                    "Marzo",
                    "Abril",
                    "Mayo",
                    "Junio",
                    "Julio",
                    "Agosto",
                    "Septiembre",
                    "Octubre",
                    "Noviembre",
                    "Diciembre",
                ],
            },
        },
    });

    dt_marking.on("click", ".delete-marking", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        Swal.fire({
            title: "¿Estas seguro?",
            text: "¡No podrás revertir esto!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "¡Sí, bórralo!",
            customClass: {
                confirmButton: "btn btn-primary me-3",
                cancelButton: "btn btn-label-secondary",
            },
            buttonsStyling: false,
        }).then(function (result) {
            if (result.value) {
                $.ajax({
                    type: "POST",
                    url: `deleteMarking`,
                    data: {
                        id: rowData.registro,
                    },
                    success: function (data) {
                        console.log(data);

                        Swal.fire({
                            icon: data.icon,
                            title: data.title,
                            text: data.message,
                            customClass: {
                                confirmButton: "btn btn-success",
                            },
                        });

                        dt_marking.ajax.reload();
                    },
                    error: function (error) {
                        console.log(error);
                    },
                });
            }
        });
    });

    dt_marking.on("click", ".edit-marking", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        reasonDiv.css("display", "block");

        $("#addMarkingLabel").text("Editar Marcación");

        $("#id").val(rowData.registro);

        var newOption = new Option(rowData.employee, rowData.doc, true, true);
        $("#employee").append(newOption).trigger("change");

        $("#flatpickr-date").val(moment(rowData.date).format("YYYY-MM-DD"));
        $("#flatpickr-time").val(
            moment(rowData.hour, "HH:mm:ss").format("HH:mm")
        );

        $(".data-submit").text("Actualizar");

        offCanvasForm.offcanvas("show");
    });

    $(document).on("click", ".add-new", function () {
        reasonDiv.css("display", "none");

        $("#addMarkingLabel").text("Agregar Marcación");
        $(".data-submit").text("Guardar");
    });

    $("#company").on("change", function () {
        blockUI();
        dt_marking.ajax.reload(function () {
            // Recarga y ejecuta la función callback
            $.unblockUI(); // Desbloquea la interfaz después de la recarga
        });
    });

    $("#employee")
        .select2({
            dropdownParent: $("#offCanvasAddMarking"),
            ajax: {
                url: "employees/scopeEmployee",
                dataType: "json",
                delay: 250,
                data: function (params) {
                    return {
                        query: params.term,
                        company: $("#company").val(),
                    };
                },
                processResults: function (data) {
                    return {
                        results: $.map(data, function (row) {
                            return {
                                id: row.idempleado,
                                text: `${row.ap_paterno} ${row.ap_materno} ${row.nombres1} ${row.nombres2}`,
                                doc: row.numdoc.replace(/\s+/g, ""),
                            };
                        }),
                    };
                },
                cache: true,
            },
            placeholder: "Buscar Empleado",
            minimumInputLength: 2,
            language: {
                inputTooShort: function (args) {
                    var remainingChars = args.minimum - args.input.length;
                    return `Por favor, ingresa ${remainingChars} caracter${
                        remainingChars > 1 ? "es" : ""
                    } más`;
                },
                searching: function () {
                    return "Buscando...";
                },
                noResults: function () {
                    return "No se encontraron resultados";
                },
            },
        })
        .on("select2:select", function (e) {
            var selectedData = e.params.data;
            var option = $(this).find(
                'option[value="' + selectedData.id + '"]'
            );
            option.attr("data-doc", selectedData.doc);
            dataDoc = option.data("doc");
        });

    const f = document.getElementById("markingForm"),
        urlMap = {
            Actualizar: "updateMarking",
            Guardar: "addMarking",
        };

    const fv = FormValidation.formValidation(f, {
        fields: {
            employee: {
                validators: {
                    notEmpty: {
                        message: "Seleccionar un empleado",
                    },
                },
                dateMarking: {
                    validators: {
                        notEmpty: {
                            message: "Seleccionar una fecha",
                        },
                    },
                },
                timeMarking: {
                    validators: {
                        notEmpty: {
                            message: "Seleccionar una hora",
                        },
                    },
                },
            },
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({
                eleValidClass: "",
                rowSelector: function (field, ele) {
                    return ".mb-5";
                },
            }),
            submitButton: new FormValidation.plugins.SubmitButton(),
            autoFocus: new FormValidation.plugins.AutoFocus(),
        },
    }).on("core.form.valid", function () {
        let url = urlMap[submit.text()];

        $.ajax({
            data:
                $("#markingForm").serialize() +
                "&card=" +
                dataDoc +
                "&company=" +
                $("#company").val(),
            url: url,
            type: "POST",
        })
            .done(function (status) {
                console.log(status);

                dt_marking.ajax.reload();
                offCanvasForm.offcanvas("hide");
                Toast.fire({
                    icon: status.icon,
                    title: status.message,
                });
            })
            .fail(function (xhr, status, error) {
                Toast.fire({
                    icon: "error",
                    title: xhr.responseJSON.message,
                });
            });
    });

    offCanvasForm.on("hidden.bs.offcanvas", function () {
        fv.resetForm(true);
        $("#employee").val(null).trigger("change");
        $("#flatpickr-date").val(startDate);
        $("#flatpickr-time").val("12:00");
        reasonDiv.css("display", "none");
    });

    function fetchTableData(url, data) {
        return $.ajax({
            url: url,
            type: "GET",
            data: data,
        });
    }

    const Toast = Swal.mixin({
        toast: true,
        position: "top",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        },
    });

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, "0"); // Meses comienzan desde 0
        const day = String(date.getDate()).padStart(2, "0");
        const hours = String(date.getHours()).padStart(2, "0");
        const minutes = String(date.getMinutes()).padStart(2, "0");
        const seconds = String(date.getSeconds()).padStart(2, "0");

        // Retornar en formato deseado
        return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}.000`;
    }

    function blockUI() {
        $.blockUI({
            message:
                '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
            timeout: 1000,
            css: {
                backgroundColor: "transparent",
                border: "0",
            },
            overlayCSS: {
                opacity: 0.5,
            },
        });
    }
});

"use strict";
$(function () {
    let t, a, n;
    n = (
        isDarkStyle
            ? ((t = config.colors_dark.borderColor),
              (a = config.colors_dark.bodyBg),
              config.colors_dark)
            : ((t = config.colors.borderColor),
              (a = config.colors.bodyBg),
              config.colors)
    ).headingColor;

    // Obtener la fecha de hoy
    var today = new Date();

    // Obtener la fecha de ayer
    var yesterday = new Date();
    yesterday.setDate(today.getDate() - 1);

    // Función para formatear las fechas en formato ISO (YYYY-MM-DD)
    function formatDate(date) {
        return date.toISOString().split("T")[0]; // Solo la parte de la fecha
    }

    // Formatear la fecha de ayer
    var yesterdayFormatted = formatDate(yesterday);

    // Asignar la fecha de ayer a las variables
    var startDate = yesterdayFormatted;
    var endDate = yesterdayFormatted;
    var e,
        s = $(".datatables-entries"),
        i = $(".select2");

    let flatpickr = $("#flatpickr-range").flatpickr({
        mode: "range",
        dateFormat: "Y-m-d",
        defaultDate: [startDate, endDate],
        locale: {
            rangeSeparator: " Hasta ",
        },
        onChange: function (selectedDates, dateStr, instance) {
            if (selectedDates && selectedDates.length === 2) {
                $.blockUI({
                    message:
                        '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
                    css: { backgroundColor: "transparent", border: "0" },
                    overlayCSS: { opacity: 0.5 },
                });

                var module = $("#module").find("option:selected").data("table");

                var startDate = selectedDates[0].toISOString();
                var endDate = selectedDates[1].toISOString();

                $.ajax({
                    url: "getCountByDateRange",
                    type: "GET",
                    data: {
                        start_date: startDate,
                        end_date: endDate,
                        module: module,
                    },
                })
                    .done((response) => {
                        const arr = response.data;
                        e.clear().rows.add(arr).draw();
                        console.log(arr);

                        // ACTUALIZAR EL SELECT DE FILTRO
                        let selectFilter = $("#UserRole");
                        selectFilter
                            .empty()
                            .append(
                                '<option value=""> Seleccionar Kiosko </option>'
                            );

                        let uniqueValues = [
                            ...new Set(arr.map((item) => item.kiosk)),
                        ]; // Extrae valores únicos de la columna 4
                        uniqueValues.sort().forEach((value) => {
                            selectFilter.append(
                                `<option value="${value}">${value}</option>`
                            );
                        });

                        selectFilter.trigger("change"); // Forzar la actualización si hay un filtro activo
                    })
                    .fail(function (error) {
                        console.error("error:", error.responseText);
                    })
                    .always(function (response) {
                        $.unblockUI();
                    });
            }
        },
    });
    i.length &&
        i.length &&
        i.each(function () {
            var i = $(this);
            select2Focus(i),
                i.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: i.parent(),
                    placeholder: i.data("placeholder"),
                });
        }),
        s.length &&
            (e = s.DataTable({
                url: "getCountByDateRange",
                columns: [
                    { data: "id" },
                    { data: "sku" },
                    { data: "product" },
                    { data: "quantity" },
                    { data: "kiosk" },
                    { data: "user" },
                    { data: "date" },
                ],
                columnDefs: [
                    {
                        className: "control",
                        orderable: !1,
                        targets: 0,
                        responsivePriority: 3,
                        render: function (e, a, t, s) {
                            return "";
                        },
                    },
                    {
                        targets: [2, 6],
                        render: function (e, a, t, s) {
                            return ` <h6 class="text-truncate d-flex align-items-center mb-0">${e}</h6>`;
                        },
                    },
                    {
                        target: 3,
                        className: "text-center",
                    },
                ],
                order: [[4, "asc"]],
                dom: '<"row mx-2"<"col-md-2"<"me-3"l>><"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0 gap-3"fB>>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                language: {
                    sLengthMenu: "Mostrar _MENU_",
                    search: "",
                    searchPlaceholder: "Buscar..",
                },
                buttons: [
                    {
                        extend: "collection",
                        className:
                            "btn btn-label-secondary dropdown-toggle me-3 waves-effect waves-light",
                        text: '<i class="mdi mdi-export-variant me-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
                        buttons: [
                            {
                                extend: "print",
                                text: '<i class="mdi mdi-printer-outline me-1" ></i>Print',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6],
                                    format: {
                                        body: function (e, t, a) {
                                            var n;
                                            return e.length <= 0
                                                ? e
                                                : ((e = $.parseHTML(e)),
                                                  (n = ""),
                                                  $.each(e, function (e, t) {
                                                      void 0 !== t.classList &&
                                                      t.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (n +=
                                                                t.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            t.innerText
                                                          ? (n += t.textContent)
                                                          : (n += t.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                                customize: function (e) {
                                    $(e.document.body)
                                        .css("color", n)
                                        .css("border-color", t)
                                        .css("background-color", a),
                                        $(e.document.body)
                                            .find("table")
                                            .addClass("compact")
                                            .css("color", "inherit")
                                            .css("border-color", "inherit")
                                            .css("background-color", "inherit");
                                },
                            },
                            {
                                extend: "csv",
                                text: '<i class="mdi mdi-file-document-outline me-1" ></i>Csv',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6],
                                    format: {
                                        body: function (e, t, a) {
                                            var n;
                                            return e.length <= 0
                                                ? e
                                                : ((e = $.parseHTML(e)),
                                                  (n = ""),
                                                  $.each(e, function (e, t) {
                                                      void 0 !== t.classList &&
                                                      t.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (n +=
                                                                t.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            t.innerText
                                                          ? (n += t.textContent)
                                                          : (n += t.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                            },
                            {
                                extend: "excel",
                                text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6],
                                    format: {
                                        body: function (e, t, a) {
                                            var n;
                                            return e.length <= 0
                                                ? e
                                                : ((e = $.parseHTML(e)),
                                                  (n = ""),
                                                  $.each(e, function (e, t) {
                                                      void 0 !== t.classList &&
                                                      t.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (n +=
                                                                t.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            t.innerText
                                                          ? (n += t.textContent)
                                                          : (n += t.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                            },
                            {
                                extend: "pdf",
                                text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6],
                                    format: {
                                        body: function (e, t, a) {
                                            var n;
                                            return e.length <= 0
                                                ? e
                                                : ((e = $.parseHTML(e)),
                                                  (n = ""),
                                                  $.each(e, function (e, t) {
                                                      void 0 !== t.classList &&
                                                      t.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (n +=
                                                                t.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            t.innerText
                                                          ? (n += t.textContent)
                                                          : (n += t.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                            },
                            {
                                extend: "copy",
                                text: '<i class="mdi mdi-content-copy me-1"></i>Copy',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6],
                                    format: {
                                        body: function (e, t, a) {
                                            var n;
                                            return e.length <= 0
                                                ? e
                                                : ((e = $.parseHTML(e)),
                                                  (n = ""),
                                                  $.each(e, function (e, t) {
                                                      void 0 !== t.classList &&
                                                      t.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (n +=
                                                                t.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            t.innerText
                                                          ? (n += t.textContent)
                                                          : (n += t.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                            },
                        ],
                    },
                ],
                responsive: {
                    details: {
                        display: $.fn.dataTable.Responsive.display.modal({
                            header: function (e) {
                                return "Details of " + e.data().full_name;
                            },
                        }),
                        type: "column",
                        renderer: function (e, t, a) {
                            a = $.map(a, function (e, t) {
                                return "" !== e.title
                                    ? '<tr data-dt-row="' +
                                          e.rowIndex +
                                          '" data-dt-column="' +
                                          e.columnIndex +
                                          '"><td>' +
                                          e.title +
                                          ":</td> <td>" +
                                          e.data +
                                          "</td></tr>"
                                    : "";
                            }).join("");
                            return (
                                !!a &&
                                $('<table class="table"/><tbody />').append(a)
                            );
                        },
                    },
                },
                initComplete: function () {
                    this.api()
                        .columns(4)
                        .every(function () {
                            var t = this;

                            var selectContainer = $(
                                '<div class="form-floating form-floating-outline"></div>'
                            );
                            var selectElement = $(
                                '<select id="UserRole" class="select2 form-select text-capitalize"><option value="">Seleccionar Kiosko</option></select>'
                            );

                            selectContainer
                                .append(selectElement)
                                .appendTo(".module_kiosk");

                            selectElement.on("change", function () {
                                var e = $.fn.dataTable.util.escapeRegex(
                                    $(this).val()
                                );
                                t.search(e ? "^" + e + "$" : "", !0, !1).draw();
                            });

                            t.data()
                                .unique()
                                .sort()
                                .each(function (e, t) {
                                    selectElement.append(
                                        '<option value="' +
                                            e +
                                            '">' +
                                            e +
                                            "</option>"
                                    );
                                });
                        });
                },
            })),
        setTimeout(() => {
            $(".dataTables_filter .form-control").removeClass(
                "form-control-sm"
            ),
                $(".dataTables_length .form-select").removeClass(
                    "form-select-sm"
                );
        }, 300);
    function formatDate(date) {
        var year = date.getFullYear();
        var month = (date.getMonth() + 1).toString().padStart(2, "0");
        var day = date.getDate().toString().padStart(2, "0");
        var hours = date.getHours().toString().padStart(2, "0");
        var minutes = date.getMinutes().toString().padStart(2, "0");
        var seconds = date.getSeconds().toString().padStart(2, "0");
        return `${year}-${month}-${day}T${hours}:${minutes}:${seconds}`;
    }

    $("#module").change(function () {
        $.blockUI({
            message:
                '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
            css: { backgroundColor: "transparent", border: "0" },
            overlayCSS: { opacity: 0.5 },
        });
        var data = $("#module").find("option:selected").data("table");

        var startDate = flatpickr.selectedDates[0];
        var endDate = flatpickr.selectedDates[1];

        startDate = startDate.toISOString();
        endDate = endDate.toISOString();

        $.ajax({
            url: "getCountByDateRange",
            type: "GET",
            data: {
                start_date: startDate,
                end_date: endDate,
                module: data,
            },
        })
            .done((response) => {
                const arr = response.data;
                e.clear().rows.add(arr).draw();

                let selectFilter = $("#UserRole");
                selectFilter
                    .empty()
                    .append('<option value=""> Seleccionar Kiosko </option>');

                let uniqueValues = [...new Set(arr.map((item) => item.kiosk))];
                uniqueValues.sort().forEach((value) => {
                    selectFilter.append(
                        `<option value="${value}">${value}</option>`
                    );
                });

                selectFilter.trigger("change");
            })
            .fail(function (error) {
                console.error("error:", error.responseText);
            })
            .always(function (response) {
                $.unblockUI();
            });
    });
}),
    (function () {})();

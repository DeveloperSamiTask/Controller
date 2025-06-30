"use strict";

$(function () {
    let e, n, s, today = new Date();
    let csrfToken = $('meta[name="csrf-token"]').attr("content");
    let startDate, endDate;
    s = (
        isDarkStyle
            ? ((e = config.colors_dark.borderColor),
              (n = config.colors_dark.bodyBg),
              config.colors_dark)
            : ((e = config.colors.borderColor),
              (n = config.colors.bodyBg),
              config.colors)
    ).headingColor;
    let t = $(".datatables-kardexes"),
        o = $(".select2"),
        l = document.querySelector("#date");
        l &&
            l.flatpickr({
                mode: "range",
                dateFormat: "Y-m-d",
                locale: {
                    rangeSeparator: " Hasta ",
                },
            });
    o.length &&
        o.each(function () {
            var t = $(this);
            const placeholders = {
                module: "modulo",
                kiosk: "kiosko",
                product: "producto",
            };
            select2Focus(t),
                t.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: t.parent(),
                    placeholder: `Seleccionar ${placeholders[t[0].id]}`,
                });
        }),
        t.length &&
            (t.DataTable({
                ajax: {
                    url: urlKardex,
                    type: "GET",
                    data: function (d) {
                        d.module = $("#module").val();
                        d.kiosk = $("#kiosk").val();
                        d.product = $("#product").val();
                        d.start_date = startDate;
                        d.end_date = endDate;
                    },
                },
                columns: [
                    { data: "" },
                    { data: "code" },
                    { data: "concept" },
                    { data: "date" },
                    { data: "date_emision" },
                    { data: "module" },
                    { data: "kiosk" },
                    { data: "product" },
                    { data: "previous_quantity" },
                    { data: "quantity" },
                    { data: "current_quantity" },
                ],
                columnDefs: [
                    {
                        className: "control",
                        searchable: !1,
                        orderable: !1,
                        responsivePriority: 1,
                        targets: 0,
                        render: function (t, e, n, s) {
                            return "";
                        },
                    },
                    {
                        targets: 2,
                        orderable: !1,
                        render: function (t, e, s, n) {
                            return `<a href="#"><span>${t}</span></a>`;
                        },
                    },
                    {
                        targets: 3,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                    {
                        targets: 4,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                    {
                        targets: 5,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                    {
                        targets: 6,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                    {
                        targets: 7,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                ],
                order: [4, "desc"],
                dom: '<"card-header d-flex rounded-0 flex-wrap py-md-0"<"me-5 ms-n2"f><"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center mb-3 mb-sm-0 gap-3"lB>>>t<"row mx-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                lengthMenu: [7, 10, 20, 50, 70, 100],
                language: {
                    sLengthMenu: "_MENU_",
                    search: "",
                    searchPlaceholder: "Buscar Dato",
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
                                    columns: [1, 2,, 3, 4, 5, 6, 7, 8, 9],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (s = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (s +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (s += e.textContent)
                                                          : (s += e.innerText);
                                                  }),
                                                  s);
                                        },
                                    },
                                },
                                customize: function (t) {
                                    $(t.document.body)
                                        .css("color", s)
                                        .css("border-color", e)
                                        .css("background-color", n),
                                        $(t.document.body)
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
                                    columns: [1, 2,, 3, 4, 5, 6, 7, 8, 9],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (s = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (s +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (s += e.textContent)
                                                          : (s += e.innerText);
                                                  }),
                                                  s);
                                        },
                                    },
                                },
                            },
                            {
                                extend: "excel",
                                text: '<i class="mdi mdi-file-excel-outline me-1"></i>Excel',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2,, 3, 4, 5, 6, 7, 8, 9],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (s = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (s +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (s += e.textContent)
                                                          : (s += e.innerText);
                                                  }),
                                                  s);
                                        },
                                    },
                                },
                            },
                            {
                                extend: "pdf",
                                text: '<i class="mdi mdi-file-pdf-box me-1"></i>Pdf',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2,, 3, 4, 5, 6, 7, 8, 9],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (s = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (s +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (s += e.textContent)
                                                          : (s += e.innerText);
                                                  }),
                                                  s);
                                        },
                                    },
                                },
                            },
                            {
                                extend: "copy",
                                text: '<i class="mdi mdi-content-copy me-1"></i>Copy',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2,, 3, 4, 5, 6, 7, 8, 9],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (s = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "user-name"
                                                      )
                                                          ? (s +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (s += e.textContent)
                                                          : (s += e.innerText);
                                                  }),
                                                  s);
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
                            header: function (t) {
                                return "Detalles de " + t.data().kardexes;
                            },
                        }),
                        type: "column",
                        renderer: function (t, e, n) {
                            n = $.map(n, function (t, e) {
                                return "" !== t.title
                                    ? '<tr data-dt-row="' +
                                          t.rowIndex +
                                          '" data-dt-column="' +
                                          t.columnIndex +
                                          '"><td> ' +
                                          t.title +
                                          ':</td> <td class="ps-0">' +
                                          t.data +
                                          "</td></tr>"
                                    : "";
                            }).join("");
                            return (
                                !!n &&
                                $('<table class="table"/><tbody />').append(n)
                            );
                        },
                    },
                },
            }),
            $(".dataTables_length").addClass("mt-0 mt-md-3"),
            $(".dt-action-buttons").addClass("pt-0")),
        setTimeout(() => {
            $(".dataTables_filter .form-control").removeClass(
                "form-control-sm"
            ),
                $(".dataTables_length .form-select").removeClass(
                    "form-select-sm"
                );
        }, 300);


    t.on("click", ".datatable_edit", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

    });

    $("#module").change(function () {
        var module = $(this).val();
        resetButton();
        selectModule(module);
    });

    $("#kiosk").change(function () {
        var kiosk = $(this).val();
        resetButton();
        selectKiosk(kiosk);
    });

    $('#product').change(function () {
        resetButton();
    })

    $('#date').change(function () {
        var date = $(this).val();
        resetButton();

        startDate = date;
        endDate = date;

        if (date.includes('Hasta')) {
            var dates = date.split(' Hasta ');
            startDate = dates[0];
            endDate = dates[1];
        }
    })

    $(".data-search").on("click", function () {
        const module = $('#module').val();
        const kiosk = $('#kiosk').val();
        const product = $('#product').val();

        blockUI();
        $.ajax({
            url: urlKardex,
            method: "GET",
            data: { module: module, kiosk: kiosk, product: product, start_date: startDate, end_date: endDate,},
        })
            .done((data) => {
                $('.card-table').show();
                t.DataTable().ajax.reload();
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });

    });

    // Función para cambiar el estilo del botón durante la carga y deshabilitarlo
    function setLoadingState(btnElement) {
        // Guardar el estado original del botón
        const originalContent = btnElement.innerHTML;
        const originalDisabled = btnElement.disabled;

        // Cambiar el contenido del botón a un spinner y "Loading..."
        btnElement.innerHTML =
            '<span class="spinner-border me-1" role="status" aria-hidden="true"></span>Cargando ...';
        btnElement.disabled = true;

        // Devolver la función para restaurar el contenido original del botón y habilitarlo nuevamente
        return function resetBtn() {
            btnElement.innerHTML = originalContent;
            btnElement.disabled = originalDisabled;
        };
    }

    function selectModule(module, code) {
        blockUI();
        $.ajax({
            url: "/selectModule",
            method: "POST",
            data: { module_id: module },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                $("#kiosk").empty();
                $("#kiosk").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccione un kiosko",
                    })
                );
                $("#product").empty();
                $("#product").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccione un kiosko",
                    })
                );
                $.each(data, function (index, group) {
                    $("#kiosk").append(
                        $("<option>", {
                            value: group.id,
                            text: group.name,
                        })
                    );
                });
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });
    }

    function selectKiosk(kiosk, code) {
        blockUI();
        $.ajax({
            url: "/selectKiosk",
            method: "POST",
            data: { kiosk_id: kiosk },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                $("#product").empty();
                $("#product").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccionar productos",
                    })
                );

                $.each(data.data, function (index, group) {
                    $("#product").append(
                        $("<option>", {
                            value: group.id,
                            text: group.product,
                            "data-name": group.product,
                        })
                    );
                });
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });
    }

    function resetButton() {
        $('.data-search').addClass('disabled').prop('disabled', true);

        if($('#date').val() && $('#module').val() && $('#kiosk').val() && $('#product').val()){
            return $('.data-search').removeClass('disabled').prop('disabled', false);
        }
    }

    function blockUI() {
        $.blockUI({
            message:
                '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
            css: { backgroundColor: "transparent", border: "0" },
            overlayCSS: { opacity: 0.5 },
        });
    }

    const Toast = Swal.mixin({
        toast: true,
        position: "top-end",
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        },
    });
});

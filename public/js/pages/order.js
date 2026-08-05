"use strict";
$(function () {
    let csrfToken = $('meta[name="csrf-token"]').attr("content");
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

    var e,
        s = $(".datatables-orders"),
        i = $(".select2"),
        status = {
            0: {
                title: "EN REVISION",
                class: "rounded-pill bg-label-info",
            },
            1: {
                title: "PENDIENTE",
                class: "rounded-pill bg-label-warning",
            },
            2: {
                title: "ATENDIDO",
                class: "rounded-pill bg-label-success",
            },
            3: {
                title: "CANCELADO",
                class: "rounded-pill bg-label-danger",
            },
        },
        ps = document.getElementById("vertical-scrollbar");

    const eventIcons = {
        order_created: "mdi-cart-plus", // Pedido creado
        order_received: "mdi-package-variant", // Pedido recibido
        order_authorized: "mdi-check-circle", // Pedido autorizado
        order_canceled: "mdi-cancel", // Pedido cancelado
        product_increased: "mdi-plus-box", // Producto aumentado
        product_decreased: "mdi-minus-box", // Producto disminuido
    };

    const eventColors = {
        order_created: "timeline-indicator-primary", // Azul
        order_received: "timeline-indicator-info", // Celeste
        order_authorized: "timeline-indicator-success", // Verde
        order_canceled: "timeline-indicator-danger", // Rojo
        product_increased: "timeline-indicator-warning", // Amarillo
        product_decreased: "timeline-indicator-danger", // Negro/Gris
    };

    ps && new PerfectScrollbar(ps, { wheelPropagation: !1 });

    var today = new Date();
    var oneMonthAgo = new Date();
    oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);

    // Formatear las fechas en formato ISO
    var startDate = formatDate(oneMonthAgo);
    var endDate = formatDate(today);

    $("#flatpickr-range").flatpickr({
        mode: "range",
        dateFormat: "Y-m-d",
        defaultDate: [startDate, endDate],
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
                $.blockUI({
                    message:
                        '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
                    css: { backgroundColor: "transparent", border: "0" },
                    overlayCSS: { opacity: 0.5 },
                });

                var startDate = selectedDates[0].toLocaleDateString("fr-CA"); // YYYY-MM-DD
                var endDate = selectedDates[1].toLocaleDateString("fr-CA"); // YYYY-MM-D

                $.ajax({
                    url: "showOrders",
                    type: "GET",
                    data: {
                        startDate: startDate,
                        endDate: endDate,
                    },
                })
                    .done((response) => {
                        const arr = response.data;

                        e.clear().rows.add(arr).draw();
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
                ajax: {
                    url: "showOrders",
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
                    { data: "id" },
                    { data: "code" },
                    { data: "user" },
                    { data: "module" },
                    { data: "kiosk" },
                    { data: "fulfillment_type" },
                    { data: "date" },
                    { data: "issue_date" },
                    { data: "observation" },
                    { data: "status" },
                    { data: "" },
                ],
                columnDefs: [
                    {
                        className: "control",
                        searchable: !1,
                        orderable: !1,
                        responsivePriority: 2,
                        targets: 0,
                        render: function (e, t, a, n) {
                            return "";
                        },
                    },

                    {
                        targets: 1,
                        render: function (e, t, a, n) {
                            return `<a href="PedidoDetalle/${a.id}"><span>#${e}</span></a>`;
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
                        render: function (value) {
                            if (value === "purchase") {
                                return '<span class="badge bg-label-primary">Comprar</span>';
                            }

                            if (value === "dispatch") {
                                return '<span class="badge bg-label-success">Despachar</span>';
                            }

                            return '<span class="text-muted">Sin definir</span>';
                        },
                    },
                    {
                        targets: -2,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            const info = status[t];

                            // Lista de roles con permiso
                            const rolesPermitidos = [
                                "Administrador",
                                "Almacen",
                            ];

                            // Solo para estado PENDIENTE
                            if (parseInt(t) == 1) {
                                if (rolesPermitidos.includes(currentUserRole)) {
                                    return `
                                            <form class="upload-signature-form d-inline" data-id="${n.id}">
                                                <input type="file" name="signature" accept="image/*" style="display:none;" class="input-signature" />
                                                <button type="button" class="btn ${info.class} btn-upload-signature">
                                                    ${info.title}
                                                </button>
                                            </form>
                                        `;
                                } else {
                                    return `<span class="btn ${info.class}">${info.title}</span>`;
                                }
                            }

                            // Atendido = 2 → Mostrar botón que abre modal
                            if (parseInt(t) === 2) {
                                if (n.img) {
                                    return `
                                        <button type="button" class="btn ${info.class} btn-view-signature"
                                            data-signature="${n.img}">
                                            ${info.title}
                                        </button>
                                    `;
                                } else {
                                    return `<span class="badge bg-secondary">Sin firma</span>`;
                                }
                            }

                            // Para otros estados, solo texto
                            return `<span class="btn ${info.class}">${info.title}</span>`;
                        },
                    },
                    {
                        targets: -1,
                        title: "Acciones",
                        searchable: !1,
                        orderable: !1,
                        className: "text-center",
                        render: function (t, e, n, s) {
                            return `<div class="d-flex align-items-sm-center justify-content-sm-center">
                                        <a href="PedidoDetalle/${n.id}" class="btn btn-sm btn-icon datatable_detail me-2"><i class="mdi mdi-magnify-plus-outline fs-2"></i></a>
                                        <a href="javascript:void(0);" class="btn btn-sm btn-icon btnTimeLine"><i class="mdi mdi-timeline-text-outline fs-2"></i></a>
                                    </div>`;
                        },
                    },
                ],
                order: [[0, "desc"]],
                dom: '<"row mx-2"<"col-md-2"<"me-3"l>><"col-md-10"<"dt-action-buttons text-xl-end text-lg-start text-md-end text-start d-flex align-items-center justify-content-end flex-md-row flex-column mb-3 mb-md-0 gap-3"fB>>>t<"row mx-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                language: {
                    sLengthMenu: "Mostrar _MENU_",
                    search: "",
                    searchPlaceholder: "Buscar Pedido",
                },
                buttons: [
                    {
                        extend: "collection",
                        className:
                            "btn btn-label-secondary dropdown-toggle me-3 waves-effect waves-light",
                        text: '<i class="mdi mdi-export-variant me-1"></i> <span class="d-none d-sm-inline-block">Exportar</span>',
                        buttons: [
                            {
                                extend: "print",
                                text: '<i class="mdi mdi-printer-outline me-1" ></i>Print',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5, 6, 7],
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
                                    columns: [
                                        1, 2, 3, 4, 5, 6, 7, 11, 12,
                                        13, 14,
                                    ],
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
                                    columns: [
                                        1, 2, 3, 4, 5, 6, 7, 11, 12,
                                        13, 14,
                                    ],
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
                                    columns: [
                                        1, 2, 3, 4, 5, 6, 7, 11, 12,
                                        13, 14,
                                    ],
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
                                    columns: [
                                        1, 2, 3, 4, 5, 6, 7, 11, 12,
                                        13, 14,
                                    ],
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
                    {
                        text: '<i class="mdi mdi-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Nuevo Pedido</span>',
                        className: "btn btn-primary waves-effect waves-light",
                        action: function () {
                            location.href = "PedidoDetalle";
                        },
                    },
                ],
                responsive: false, // asegúrate que esto esté en false
                scrollX: true,
                initComplete: function () {
                    this.api()
                        .columns(3)
                        .every(function () {
                            var t = this,
                                a = $(
                                    '<select id="UserRole" class="select2 form-select text-capitalize"><option value=""> Seleccionar Modulo </option></select>'
                                )
                                    .appendTo(".mov_module")
                                    .on("change", function () {
                                        var e = $.fn.dataTable.util.escapeRegex(
                                            $(this).val()
                                        );
                                        t.search(
                                            e ? "^" + e + "$" : "",
                                            !0,
                                            !1
                                        ).draw();
                                    });
                            t.data()
                                .unique()
                                .sort()
                                .each(function (e, t) {
                                    a.append(
                                        '<option value="' +
                                            e +
                                            '">' +
                                            e +
                                            "</option>"
                                    );
                                });
                        }),
                        this.api()
                            .columns(4)
                            .every(function () {
                                var t = this,
                                    a = $(
                                        '<select id="UserPlan" class="select2 form-select text-capitalize"><option value=""> Seleccionar Kiosko</option></select>'
                                    )
                                        .appendTo(".mov_kiosk")
                                        .on("change", function () {
                                            var e =
                                                $.fn.dataTable.util.escapeRegex(
                                                    $(this).val()
                                                );
                                            t.search(
                                                e ? "^" + e + "$" : "",
                                                !0,
                                                !1
                                            ).draw();
                                        });
                                t.data()
                                    .unique()
                                    .sort()
                                    .each(function (e, t) {
                                        a.append(
                                            '<option value="' +
                                                e +
                                                '">' +
                                                e +
                                                "</option>"
                                        );
                                    });
                            }),
                        this.api()
                            .columns(9)
                            .every(function () {
                                var t = this,
                                    a = $(
                                        '<select id="FilterTransaction" class="select2 form-select text-capitalize"><option value=""> Seleccionar Estado </option></select>'
                                    )
                                        .appendTo(".mov_status")
                                        .on("change", function () {
                                            var e =
                                                $.fn.dataTable.util.escapeRegex(
                                                    $(this).val()
                                                );
                                            t.search(
                                                e ? "^" + e + "$" : "",
                                                !0,
                                                !1
                                            ).draw();
                                        });
                                t.data()
                                    .unique()
                                    .sort()
                                    .each(function (e, t) {
                                        a.append(
                                            '<option value="' +
                                                status[t].title +
                                                '" class="text-capitalize">' +
                                                status[t].title +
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

    e.on("click", ".updateStatus", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();
        var selectedStatus = $(this).text();

        blockUI();
        $.ajax({
            url: "updateOrder",
            method: "POST",
            data: { order_id: rowData.id, status: selectedStatus },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                s.DataTable().ajax.reload();
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });
    });

    e.on("click", ".btnTimeLine", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        fetch(`${urlHistory}?order_id=${rowData.id}`, {
            method: "GET",
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error(
                        "Hubo un problema al procesar el formulario."
                    );
                }
                return response.json();
            })
            .then((data) => {
                $("#timeline").empty();
                console.log(data);

                data.forEach((event, index) => {
                    const productInfo = event.product
                        ? `<p>Producto: ${event.product.description}</p>`
                        : "";

                    const direction =
                        index % 2 === 0 ? "fade-left" : "fade-right"; // Alterna entre izquierda y derecha
                    const iconClass =
                        eventIcons[event.event_type] || "mdi-alert-circle"; // Usa un icono por defecto si no se encuentra
                    const indicatorColor =
                        eventColors[event.event_type] ||
                        "timeline-indicator-secondary"; // Color por defecto

                    const listItem = document.createElement("li");
                    listItem.classList.add("timeline-item");
                    listItem.setAttribute("data-aos", direction);

                    listItem.innerHTML = `
                        <span class="timeline-indicator ${indicatorColor}" data-aos="zoom-in" data-aos-delay="200">
                            <i class="mdi ${iconClass}"></i>
                        </span>
                        <div class="timeline-event card p-0">
                            <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                                <h6 class="card-title mb-0">${event.event_text
                                    .replace("_", " ")
                                    .toUpperCase()}</h6>
                                <div class="meta">
                                </div>
                            </div>
                            <div class="card-body">
                             ${productInfo}
                                <p>${event.reason}</p>
                                <p>Fecha: ${new Date(
                                    event.created_at
                                ).toLocaleDateString()}</p>
                                <p>Usuario: ${event.supervisor.name}</p>
                            </div>
                            <div class="timeline-event-time">${new Date(
                                event.created_at
                            ).toLocaleDateString()}</div>
                        </div>
                    `;

                    timeline.appendChild(listItem);
                });
            })
            .catch((error) => {
                console.error("Error:", error.message);
            })
            .finally(() => {});

        $("#timeLineModal").modal("show");
    });

    e.on("click", ".btn-upload-signature", function () {
        $(this).closest("form").find(".input-signature").click();
    });

    e.on("change", ".input-signature", function () {
        const form = $(this).closest("form");
        const id = form.data("id");
        const file = this.files[0];

        if (!file) return;

        const formData = new FormData();
        formData.append("record_id", id);
        formData.append("signature", file);

        $.ajax({
            url: "/upload-signature",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                e.ajax.reload();
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });
    });

    e.on("click", ".btn-view-signature", function () {
        const imgSrc = $(this).data("signature");
        $("#modalSignatureImage").attr("src", imgSrc);
        $("#signatureModal").modal("show");
    });

    $("#offcanvasOrder").on("hidden.bs.offcanvas", function () {
        f.reset();
        fv.resetForm(true);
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
}),
    (function () {})();

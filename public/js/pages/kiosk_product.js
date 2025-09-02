"use strict";
$(function () {
    let csrfToken = $('meta[name="csrf-token"]').attr("content");
    let e, s, n, d;
    n = (
        isDarkStyle
            ? ((e = config.colors_dark.borderColor),
              (s = config.colors_dark.bodyBg),
              config.colors_dark)
            : ((e = config.colors.borderColor),
              (s = config.colors.bodyBg),
              config.colors)
    ).headingColor;

    var t = $(".datatables-products"),
        m = $(".select2");

    m.length &&
        m.each(function () {
            var sm = $(this);
            const placeholders = {
                module: "modulo",
                kiosk: "kiosko",
                products: "productos",
            };
            select2Focus(sm),
                sm.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: sm.parent(),
                    placeholder: `Seleccionar ${placeholders[sm[0].id]}`,
                });
        }),
        t.length &&
            ((d = t.DataTable({
                columns: [
                    { data: "id" },
                    { data: "position" },
                    { data: "product" },
                    { data: "measure" },
                    { data: "status" },
                ],
                columnDefs: [
                    {
                        targets: 0,
                        visible: !1,
                    },
                    {
                        targets: 1,
                        render: function (t, e, s, n) {
                            return `<a href="javascript:;" class="updatePosition" data-bs-toggle="modal" data-bs-target="#modalUpdatePosition">${t}</a>`;
                        },
                    },
                    {   
                        targets: 4,
                        render: function (t, e, s, n) {
                            return `<label class="switch switch-success">
                                        <input type="checkbox" id="statusProduct" class="switch-input" ${
                                            Number(t) ? "checked" : ""
                                        } />
                                        <span class="switch-toggle-slider">
                                        <span class="switch-on">
                                            <i class="bx bx-check"></i>
                                        </span>
                                        <span class="switch-off">
                                            <i class="bx bx-x"></i>
                                        </span>
                                        </span>
                                        <span class="switch-label">${
                                            t ? "Activo" : "Inactivo"
                                        }</span>
                                    </label>`;
                        },
                    },
                ],
                order: [1, "asc"],
                dom: '<"card-header d-flex border-top rounded-0 flex-wrap py-md-0"<"me-5 ms-n2"f><"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center mb-3 mb-sm-0 gap-3"l>>>t<"row mx-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                lengthMenu: [10, 20, 50, 70, 100],
                language: {
                    sLengthMenu: "_MENU_",
                    search: "",
                    searchPlaceholder: "Buscar Producto",
                    info: "Mostrando de _START_ al _END_ de  _TOTAL_ registros",
                    oPaginate: {
                        sFirst: "Primero",
                        sLast: "Último",
                        sNext: "Siguiente",
                        sPrevious: "Anterior",
                    },
                },
                responsive: {
                    details: {
                        display: $.fn.dataTable.Responsive.display.modal({
                            header: function (t) {
                                return "Detalles de " + t.data().name;
                            },
                        }),
                        type: "column",
                        renderer: function (t, e, s) {
                            s = $.map(s, function (t, e) {
                                return "" !== t.title
                                    ? '<tr data-dt-row="' +
                                          t.rowIndex +
                                          '" data-dt-column="' +
                                          t.columnIndex +
                                          '"><td>' +
                                          t.title +
                                          ":</td> <td>" +
                                          t.data +
                                          "</td></tr>"
                                    : "";
                            }).join("");
                            return (
                                !!s &&
                                $('<table class="table"/><tbody />').append(s)
                            );
                        },
                    },
                },
            })),
            $(".dataTables_length").addClass("mt-0 mt-md-3"),
            $(".dt-action-buttons").addClass("pt-0"),
            $(".dt-buttons").addClass("d-flex flex-wrap")),
        setTimeout(() => {
            $(".dataTables_filter .form-control").removeClass(
                "form-control-sm"
            ),
                $(".dataTables_length .form-select").removeClass(
                    "form-select-sm"
                );
        }, 300);

    $(".add-new").on("click", function () {
        $("#offcanvasTitle").text("Agregar Producto");
        $(".data-submit").text("Agregar");
    });

    $("#module").change(function () {
        var module = $(this).val();
        selectModule(module);
    });

    $("#kiosk").change(function () {
        var kiosk = $(this).val();
        selectKiosk(kiosk);
    });

    $("#products").change(function () {
        var product = $(this).val();
        $("#addProducts").attr("disabled", true);
        if (product.length > 0) {
            $("#addProducts").attr("disabled", false);
        }
    });

    $(document).on("change", "#statusProduct", function () {
        var status = $(this).prop("checked") ? 'active' : 'inactive';
        var kiosk = $("#kiosk").val();
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        blockUI();
        $.ajax({
            url: "updateStatus",
            method: "POST",
            data: { kiosk: kiosk, product: rowData.id, status: status },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                selectKiosk(kiosk);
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

    t.on("click", ".updatePosition", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();
        $("#productId").val(rowData.id);
        $("#position").val(rowData.position);
    });

    $("#addProducts").on("click", function () {
        const products = $("#products").val();
        const kiosk = $("#kiosk").val();

        if (products.length > 0) {
            blockUI();
            $.ajax({
                url: "insertKioskProduct",
                method: "POST",
                data: { kiosk: kiosk, products: products },
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
            })
                .done((data) => {
                    selectKiosk(kiosk);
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
        }
    });

    $("#savePosition").on("click", function () {
        const productId = $("#productId").val();
        const position = $("#position").val();
        const kiosk = $("#kiosk").val();
        blockUI();
        $.ajax({
            url: "updatePosition",
            method: "POST",
            data: { kioskId: kiosk, productId: productId, position: position },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                selectKiosk(kiosk);
                $("#modalUpdatePosition").modal("hide");
                $("#productId").val(null);
                $("#position").val(null);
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

    $("#offcanvasProduct").on("hidden.bs.offcanvas", function () {
        f.reset();
        fv.resetForm(true);

        $("#category").val(null).trigger("change");
        $("#family").val(null).trigger("change");
        $("#measure").val(null).trigger("change");
        $("#line").append(
            $("<option>", {
                value: "",
                text: "Seleccione una linea",
            })
        );
    });

    function blockUI() {
        $.blockUI({
            message:
                '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
            css: { backgroundColor: "transparent", border: "0" },
            overlayCSS: { opacity: 0.5 },
        });
    }

    function selectModule(module, code) {
        blockUI();
        $.ajax({
            url: "selectModule",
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
            url: "selectKiosk",
            method: "POST",
            data: { kiosk_id: kiosk },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                d.clear();
                d.rows.add(data.data).draw();
                $("#products").empty();
                $("#products").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccionar productos",
                    })
                );
                $.each(data.selectProducts, function (index, group) {
                    $("#products").append(
                        $("<option>", {
                            value: group.id,
                            text: group.description,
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

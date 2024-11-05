"use strict";
$(function () {
    let csrfToken = $('meta[name="csrf-token"]').attr("content");
    let e, s, n;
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
                category: 'categoria',
                family: 'familia',
                line: 'linea',
                group: 'grupo',
            };
            select2Focus(sm),
                sm.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: sm.parent(),
                    placeholder: `Seleccionar ${placeholders[sm[0].id]}`,
                });
        }),
        t.length &&
            (t.DataTable({
                columns: [
                    { data: "id" },
                    { data: "product" },
                    { data: "measure" },
                    { data: "status" },
                    { data: "" },
                ],
                columnDefs: [
                    {
                        targets: 0,
                        visible: !1,
                    },
                    {
                        targets: -1,
                        title: "Acciones",
                        searchable: !1,
                        orderable: !1,
                        className: "text-center",
                        render: function (t, e, n, s) {
                            return (
                                '<div class="d-flex align-items-sm-center justify-content-sm-center">' +
                                '<button class="btn btn-sm btn-icon datatable_edit"><i class="mdi mdi-pencil-outline"></i></button>' +
                                '<a href="app-invoice-preview.html" data-bs-toggle="tooltip" class="text-body" data-bs-placement="top" aria-label="Preview Invoice" data-bs-original-title="Preview Invoice"><i class="mdi mdi-eye-outline mdi-20px mx-1"></i></a><a href="javascript:;" data-bs-toggle="tooltip" class="text-body datatable_delete" data-bs-placement="top" aria-label="Eliminar producto" data-bs-original-title="Delete Invoice"><i class="mdi mdi-delete-outline mdi-20px mx-1"></i></a></div>'
                            );
                        },
                    },
                ],
                order: [2, "asc"],
                dom: '<"card-header d-flex border-top rounded-0 flex-wrap py-md-0"<"me-5 ms-n2"f><"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center mb-3 mb-sm-0 gap-3"lB>>>t<"row mx-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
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
                buttons: [
                    {
                        extend: "collection",
                        className:
                            "btn btn-label-secondary dropdown-toggle me-3 waves-effect waves-light",
                        text: '<i class="mdi mdi-export-variant me-1"></i><span class="d-none d-sm-inline-block">Export </span>',
                        buttons: [
                            {
                                extend: "print",
                                text: '<i class="mdi mdi-printer-outline me-1" ></i>Print',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, s) {
                                            var n;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (n = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "product-name"
                                                      )
                                                          ? (n +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (n += e.textContent)
                                                          : (n += e.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                                customize: function (t) {
                                    $(t.document.body)
                                        .css("color", n)
                                        .css("border-color", e)
                                        .css("background-color", s),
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, s) {
                                            var n;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (n = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "product-name"
                                                      )
                                                          ? (n +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (n += e.textContent)
                                                          : (n += e.innerText);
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, s) {
                                            var n;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (n = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "product-name"
                                                      )
                                                          ? (n +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (n += e.textContent)
                                                          : (n += e.innerText);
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, s) {
                                            var n;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (n = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "product-name"
                                                      )
                                                          ? (n +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (n += e.textContent)
                                                          : (n += e.innerText);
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, s) {
                                            var n;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                  (n = ""),
                                                  $.each(t, function (t, e) {
                                                      void 0 !== e.classList &&
                                                      e.classList.contains(
                                                          "product-name"
                                                      )
                                                          ? (n +=
                                                                e.lastChild
                                                                    .firstChild
                                                                    .textContent)
                                                          : void 0 ===
                                                            e.innerText
                                                          ? (n += e.textContent)
                                                          : (n += e.innerText);
                                                  }),
                                                  n);
                                        },
                                    },
                                },
                            },
                        ],
                    },
                    {
                        text: '<i class="mdi mdi-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Agregar</span>',
                        className:
                            "add-new btn btn-primary mb-3 mb-md-0 waves-effect waves-light",
                        attr: {
                            "data-bs-toggle": "offcanvas",
                            "data-bs-target": "#offcanvasProduct",
                        },
                        init: function (e, t, a) {
                            $(t).removeClass("btn-secondary");
                        },
                    },
                ],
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
            }),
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

    t.on("click", ".datatable_delete", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        Swal.fire({
            title: "¿Estás seguro?",
            text: "Esta acción no se puede deshacer",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminar",
        }).then((willDelete) => {
            if (willDelete.isConfirmed) {
                // `isConfirmed` es la propiedad correcta para verificar la confirmación
                blockUI();

                $.ajax({
                    url: "deleteProduct/" + rowData.id,
                    type: "DELETE",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                    },
                    dataType: "json",
                })
                    .done((data) => {
                        t.DataTable().ajax.reload();
                        Toast.fire({
                            icon: data.icon,
                            title: data.message,
                        });
                    })
                    .fail((error) => {
                        console.error("Error:", error);
                    })
                    .always(() => {
                        $.unblockUI();
                    });
            } else {
                Swal.close();
            }
        });
    });

    const f = document.getElementById("productForm"),
        urlMap = {
            "Agregar Producto": "insertProduct",
            "Editar Producto": "updateProduct",
        };

    function sendDataServe(url) {
        blockUI();

        let formData = new FormData(f);
        formData.append("_token", csrfToken);

        fetch(url, {
            method: "POST",
            body: formData,
        })
            .then((response) => {
                if (!response.ok) {
                    throw new Error("Error en la solicitud");
                }
                return response.json();
            })
            .then((data) => {
                t.DataTable().ajax.reload();
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
                resetForm();
            })
            .catch((error) => {
                console.error("Error:", error);
            })
            .finally(() => {
                $.unblockUI();
            });
    }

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
                console.log(data);
                $("#products").empty();
                $("#products").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccionar productos",
                    })
                );
                $.each(data, function (index, group) {
                    console.log(group);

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

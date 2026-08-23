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
        m = $(".select2"),
        placeholders = {
            category: "categoria",
            family: "familia",
            line: "linea",
            group: "grupo",
            measure: "unidad de medida",
            product_group: "grupo del producto",
        };

    m.length &&
        m.each(function () {
            var sm = $(this);
            select2Focus(sm),
                sm.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: sm.parent(),
                    placeholder: `Seleccionar ${placeholders[sm[0].id]}`,
                });
        }),
        t.length &&
            (t.DataTable({
                ajax: "showProducts",
                columns: [
                    { data: "id" },
                    { data: "sku" },
                    { data: "sku_starsoft" },
                    { data: "description" },
                    { data: "category" },
                    { data: "family" },
                    { data: "line" },
                    { data: "group" },
                    { data: "measure" },
                    { data: "d_parafait" },
                    { data: "d_book" },
                    { data: "" },
                ],
                columnDefs: [
                    {
                        targets: [0, 9, 10],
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
                                '<a href="javascript:;" data-bs-toggle="tooltip" class="text-body datatable_delete" data-bs-placement="top" aria-label="Eliminar producto" data-bs-original-title="Delete Invoice"><i class="mdi mdi-delete-outline mdi-20px mx-1"></i></a></div>'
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

    $("#family").change(function () {
        var familyCode = $(this).val();
        selectFamily(familyCode);
    });

    $("#line").change(function () {
        var lineCode = $(this).val();
        selectLine(lineCode);
    });

    t.on("click", ".datatable_edit", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        $("#offcanvasTitle").text("Editar Producto");

        $("#productId").val(rowData.id);
        $("#sku_starsoft").val(rowData.sku_starsoft);
        $("#category").val(rowData.category_code).trigger("change");
        $("#family").val(rowData.family_code).trigger("change");
        $("#line").val(rowData.line_code).trigger("change");
        $("#group").val(rowData.group_code).trigger("change");
        $("#measure").val(rowData.measure_code).trigger("change");
        $("#product_group").val(rowData.group_id).trigger("change");
        $("#description").val(rowData.description);
        $("#d_parafait").val(rowData.d_parafait);
        $("#d_book").val(rowData.d_book);
        $("#unit_measure").val(rowData.unit_measure);

        $("#offcanvasProduct").offcanvas("show");
        $(".data-submit").text("Editar");
    });
    t.on("click", ".datatable_delete", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        Swal.fire({
            title: "¿Estás seguro?",
            text: "¡No podrás recuperar este registro!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Si, eliminar",
            customClass: {
                confirmButton: "btn btn-primary me-3 waves-effect waves-light",
                cancelButton: "btn btn-outline-secondary waves-effect",
            },
            buttonsStyling: false,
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

    const fv = FormValidation.formValidation(f, {
        fields: {
            description: {
                validators: {
                    notEmpty: { message: "Ingresa un nombre de producto" },
                },
            },
            category: {
                validators: {
                    notEmpty: { message: "selecciona una categoría" },
                },
            },
            family: {
                validators: {
                    notEmpty: { message: "selecciona una familia" },
                },
            },
            group: {
                validators: {
                    notEmpty: { message: "selecciona un grupo" },
                },
            },
            line: {
                validators: {
                    notEmpty: { message: "selecciona una linea" },
                },
            },
            measure: {
                validators: {
                    notEmpty: { message: "selecciona una medida" },
                },
            },
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({
                eleValidClass: "is-valid",
                rowSelector: function (t, e) {
                    return ".mb-4";
                },
            }),
            submitButton: new FormValidation.plugins.SubmitButton(),
            autoFocus: new FormValidation.plugins.AutoFocus(),
        },
    });

    fv.on("core.form.valid", function () {
        const method = $("#offcanvasTitle").text();
        sendDataServe(urlMap[method]);
    });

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
                // $("#offcanvasProduct").offcanvas("hide");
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
        $("#category, #family, #line, #group, #measure, #product_group")
            .val(null)
            .trigger("change");
    });

    function selectFamily(family, code) {
        if (family) {
            blockUI();
            $.ajax({
                url: "selectFamily",
                method: "POST",
                data: { family_code: family },
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
                dataType: "json",
                async: false,
            })
                .done((data) => {
                    $("#line").empty();
                    $("#line").append(
                        $("<option>", {
                            value: "",
                            text: "Seleccione una linea",
                        })
                    );
                    $("#group").empty();
                    $("#group").append(
                        $("<option>", {
                            value: "",
                            text: "Seleccione un grupo",
                        })
                    );
                    $.each(data, function (index, group) {
                        $("#line").append(
                            $("<option>", {
                                value: group.code,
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
    }

    function selectLine(line, code) {
        if (line) {
            blockUI();
            $.ajax({
                url: "selectLine",
                method: "POST",
                data: { line_code: line },
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
            })
                .done((data) => {
                    $("#group").empty();
                    $("#group").append(
                        $("<option>", {
                            value: "",
                            text: "Seleccione un grupo",
                        })
                    );
                    $.each(data, function (index, group) {
                        $("#group").append(
                            $("<option>", {
                                value: group.code,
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
    }

    function resetForm() {
        f.reset();
        fv.resetForm(true);
        $("#category, #family, #line, #group, #measure, #product_group")
            .val(null)
            .trigger("change");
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

    const importForm = document.getElementById("importProductsForm");

    if (importForm) {
        importForm.addEventListener("submit", function (event) {
            event.preventDefault();

            const importButton = document.getElementById("importProductsButton");
            const importError = document.getElementById("importProductsError");
            const originalButtonText = importButton.textContent;

            importError.classList.add("d-none");
            importError.textContent = "";
            importButton.disabled = true;
            importButton.textContent = "Importando...";

            const formData = new FormData(importForm);
            formData.append("_token", csrfToken);

            fetch("importProducts", {
                method: "POST",
                body: formData,
            })
                .then(async (response) => {
                    const data = await response.json();

                    if (!response.ok) {
                        throw new Error(data.message || "No se pudo importar el archivo.");
                    }

                    return data;
                })
                .then((data) => {
                    t.DataTable().ajax.reload();
                    bootstrap.Modal.getInstance(
                        document.getElementById("importProductsModal")
                    ).hide();
                    importForm.reset();
                    Toast.fire({ icon: "success", title: data.message });
                })
                .catch((error) => {
                    importError.textContent = error.message;
                    importError.classList.remove("d-none");
                })
                .finally(() => {
                    importButton.disabled = false;
                    importButton.textContent = originalButtonText;
                });
        });
    }
});

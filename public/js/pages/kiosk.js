"use strict";

$(function () {
    let e, n, s;
    s = (
        isDarkStyle
            ? ((e = config.colors_dark.borderColor),
                (n = config.colors_dark.bodyBg),
                config.colors_dark)
            : ((e = config.colors.borderColor),
                (n = config.colors.bodyBg),
                config.colors)
    ).headingColor;
    let t = $(".datatables-kiosks"),
        o = $(".select2");
    o.length &&
        o.each(function () {
            var t = $(this);
            select2Focus(t),
                t.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: t.parent(),
                    placeholder: t.data("placeholder"),
                });
        }),
        t.length &&
            (t.DataTable({
                ajax: "showKiosks",
                columns: [
                    { data: "" },
                    { data: "id" },
                    { data: "module.name" },
                    { data: "name" },
                    { data: "" },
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
                        targets: 1,
                        orderable: !1,
                        render: function (t, e, s, n) {
                            return `${t}`;
                        },
                    },
                    {
                        targets: 2,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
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
                        targets: -1,
                        title: "Acciones",
                        searchable: !1,
                        orderable: !1,
                        render: function (t, e, n, s) {
                            return (`<div class="d-flex align-items-sm-center justify-content-sm-center">
                                <button class="btn btn-sm btn-icon datatable_edit"><i class="mdi mdi-pencil-outline"></i></button>
                                <button class="btn btn-sm btn-icon datatable_delete"><i class="mdi mdi-trash-can-outline"></i></button>
                                </div>`);
                },
                    },
                ],
                order: [0, "desc"],
                dom: '<"card-header d-flex rounded-0 flex-wrap py-md-0"<"me-5 ms-n2"f><"d-flex justify-content-start justify-content-md-end align-items-baseline"<"dt-action-buttons d-flex align-items-start align-items-md-center justify-content-sm-center mb-3 mb-sm-0 gap-3"lB>>>t<"row mx-1"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                lengthMenu: [7, 10, 20, 50, 70, 100],
                language: {
                    sLengthMenu: "_MENU_",
                    search: "",
                    searchPlaceholder: "Buscar Kiosko",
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                    (s = ""),
                                                    $.each(
                                                        t,
                                                        function (t, e) {
                                                            void 0 !==
                                                                e.classList &&
                                                            e.classList.contains(
                                                                "user-name"
                                                            )
                                                                ? (s +=
                                                                    e
                                                                        .lastChild
                                                                        .firstChild
                                                                        .textContent)
                                                                : void 0 ===
                                                                e.innerText
                                                                ? (s +=
                                                                    e.textContent)
                                                                : (s +=
                                                                    e.innerText);
                                                        }
                                                    ),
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
                                            .css(
                                                "background-color",
                                                "inherit"
                                            );
                                },
                            },
                            {
                                extend: "csv",
                                text: '<i class="mdi mdi-file-document-outline me-1" ></i>Csv',
                                className: "dropdown-item",
                                exportOptions: {
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                    (s = ""),
                                                    $.each(
                                                        t,
                                                        function (t, e) {
                                                            void 0 !==
                                                                e.classList &&
                                                            e.classList.contains(
                                                                "user-name"
                                                            )
                                                                ? (s +=
                                                                    e
                                                                        .lastChild
                                                                        .firstChild
                                                                        .textContent)
                                                                : void 0 ===
                                                                e.innerText
                                                                ? (s +=
                                                                    e.textContent)
                                                                : (s +=
                                                                    e.innerText);
                                                        }
                                                    ),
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                    (s = ""),
                                                    $.each(
                                                        t,
                                                        function (t, e) {
                                                            void 0 !==
                                                                e.classList &&
                                                            e.classList.contains(
                                                                "user-name"
                                                            )
                                                                ? (s +=
                                                                    e
                                                                        .lastChild
                                                                        .firstChild
                                                                        .textContent)
                                                                : void 0 ===
                                                                e.innerText
                                                                ? (s +=
                                                                    e.textContent)
                                                                : (s +=
                                                                    e.innerText);
                                                        }
                                                    ),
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                    (s = ""),
                                                    $.each(
                                                        t,
                                                        function (t, e) {
                                                            void 0 !==
                                                                e.classList &&
                                                            e.classList.contains(
                                                                "user-name"
                                                            )
                                                                ? (s +=
                                                                    e
                                                                        .lastChild
                                                                        .firstChild
                                                                        .textContent)
                                                                : void 0 ===
                                                                e.innerText
                                                                ? (s +=
                                                                    e.textContent)
                                                                : (s +=
                                                                    e.innerText);
                                                        }
                                                    ),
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
                                    columns: [1, 2, 3, 4, 5],
                                    format: {
                                        body: function (t, e, n) {
                                            var s;
                                            return t.length <= 0
                                                ? t
                                                : ((t = $.parseHTML(t)),
                                                    (s = ""),
                                                    $.each(
                                                        t,
                                                        function (t, e) {
                                                            void 0 !==
                                                                e.classList &&
                                                            e.classList.contains(
                                                                "user-name"
                                                            )
                                                                ? (s +=
                                                                    e
                                                                        .lastChild
                                                                        .firstChild
                                                                        .textContent)
                                                                : void 0 ===
                                                                e.innerText
                                                                ? (s +=
                                                                    e.textContent)
                                                                : (s +=
                                                                    e.innerText);
                                                        }
                                                    ),
                                                    s);
                                        },
                                    },
                                },
                            },
                        ],
                    },
                    {
                        text: '<i class="mdi mdi-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Agregar</span>',
                        className:
                            "add-new btn btn-primary ms-n1 waves-effect waves-light",
                        attr: {
                            "data-bs-toggle": "offcanvas",
                            "data-bs-target": "#offcanvasKiosk",
                        },
                    },
                ],
                responsive: {
                    details: {
                        display: $.fn.dataTable.Responsive.display.modal({
                            header: function (t) {
                                return "Detalles de " + t.data().kiosks;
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
                                $('<table class="table"/><tbody />').append(
                                    n
                                )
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

        $(".add-new").on("click", function () {
            $("#offcanvasTitle").text("Agregar Kiosko");
            $(".data-submit").text("Agregar");
        });

        t.on("click", ".datatable_edit", function () {
            let row = $(this).closest("tr");
            let rowData = $(this).closest("table").DataTable().row(row).data();

            $("#offcanvasTitle").text("Editar Kiosko");

            $("#name").val(rowData.name);
            $("#module_id").val(rowData.module.id).trigger("change");

            $("#offcanvasKiosk").offcanvas("show");
            $("#kioskId").val(rowData.id);
            $(".data-submit").text("Editar");
        });

        t.on("click", ".datatable_delete", function () {
            let row = $(this).closest("tr");
            let rowData = $(this).closest("table").DataTable().row(row).data();
            const formData = new FormData(f);
            formData.append("_token", $('meta[name="csrf-token"]').attr("content"));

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
              }).then(function (confirm) {
                if (confirm.isConfirmed) {
                    // Aquí se hace la solicitud AJAX para eliminar el registro
                    $.ajax({
                        url: '/deleteKiosk/' + rowData.id, // Cambia esta URL según tu API
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function (response) {
                            Swal.fire({
                                icon: "success",
                                title: "Eliminado!",
                                text: "El registro se eliminó con éxito.",
                                customClass: { confirmButton: "btn btn-success waves-effect" },
                            });
                            t.DataTable().ajax.reload();
                        },
                        error: function (error) {
                            Swal.fire({
                                icon: "error",
                                title: "Error!",
                                text: "Hubo un problema al eliminar el registro.",
                                customClass: { confirmButton: "btn btn-danger waves-effect" },
                            });
                        }
                    });
                }
            });

        });

        $("#offcanvasKiosk").on("hidden.bs.offcanvas", function () {
            f.reset();
            fv.resetForm(true);
            $("#module_id").val(null).trigger("change");
        });

        const f = document.getElementById("addNewKioskForm"),
        urlMap = {
            "Agregar Kiosko": "insertKiosk",
            "Editar Kiosko": "updateKiosk",
        };

        const fv = FormValidation.formValidation(f, {
            fields: {
                name: {
                    validators: {
                        notEmpty: {
                            message:
                                "Obligatorio ingresar el nombre del kiosko",
                        },
                    },
                },
                module_id: {
                    validators: {
                        notEmpty: {
                            message:
                                "Obligatorio seleccionar el modulo",
                        },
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

            const submitBtn = document.querySelector(".data-submit");

            // Cambiar el estilo del botón y obtener la función de restablecimiento
            const resetBtn = setLoadingState(submitBtn);

            const formData = new FormData(f);

            formData.append("_token", $('meta[name="csrf-token"]').attr("content"));

            fetch(url, {
                method: "POST",
                body: formData,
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
                    t.DataTable().ajax.reload();
                    Toast.fire({
                        icon: data.icon,
                        title: data.message,
                    });
                    $("#offcanvasKiosk").offcanvas("hide");
                })
                .catch((error) => {
                    console.error("Error:", error.message);
                })
                .finally(() => {
                    resetBtn();
                });
        }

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

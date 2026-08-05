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

    var t = $(".datatables-order-details"),
        m = $(".select2");

    m.length &&
        m.each(function () {
            var sm = $(this);
            const placeholders = {
                module: "modulo",
                kiosk: "kiosko",
                product_id: "producto",
            };
            select2Focus(sm),
                sm.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: sm.parent(),
                    placeholder: `Seleccionar ${placeholders[sm[0].id]}`,
                });
        }),
        t.length &&
            ((d = t.DataTable({
                ajax: {
                    url: urlOrderDetails,
                    type: "GET",
                    data: function (d) {
                        d.order_id = $("#orderId").val() || null;
                    },
                },
                columns: [
                    { data: "id" },
                    { data: "product" },
                    { data: "quantity" },
                    { data: "measure" },
                    { data: "observation" },
                    { data: "" },
                ],
                columnDefs: [
                    {
                        targets: 0,
                        visible: !1,
                    },
                    {
                        targets: 1,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                    {
                        targets: 2,
                        responsivePriority: 2,
                        render: function (t, e, n, s) {
                            if (parseInt(n.status) !== 0) {
                                return `<span class="r text-bold">${t}</span>`;
                            }
                            return `<a href="javascript:void(0)" class="datatable_quantity"><span class="text-bold">${t}</span></a>`;
                        },
                    },
                    {
                        targets: 4,
                        defaultContent: "",
                        render: function (value) {
                            if (!value) {
                                return '<span class="text-muted">Sin observaci\u00f3n</span>';
                            }

                            const safeValue = $("<div>").text(value).html();
                            return `<span>${safeValue}</span>`;
                        },
                    },
                    {
                        targets: -1,
                        title: "Acciones",
                        visible: status === 0,
                        searchable: !1,
                        orderable: !1,
                        className: "text-center",
                        render: function (t, e, n, s) {
                            if (parseInt(n.status) !== 0) {
                                return "";
                            }

                            return `<div class="d-flex align-items-sm-center justify-content-sm-center">
                                    <button class="btn btn-sm btn-icon datatable_delete"><i class="mdi mdi-trash-can-outline"></i></button>
                                </div>`;
                        },
                    },
                ],
                order: [1, "asc"],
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
                        text: '<i class="mdi mdi-plus me-0 me-sm-1"></i><span class="d-none d-sm-inline-block">Agregar</span>',
                        className:
                            "add-new btn disabled btn-primary ms-n1 waves-effect waves-light",
                        attr: {
                            "data-bs-toggle": "offcanvas",
                            "data-bs-target": "#offcanvasOrderDetails",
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

    d.on("click", ".datatable_quantity", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        // Verificamos si el usuario tiene un rol con permisos TOTALES (Supervisor/Administrador)
        const hasFullAccess = role == "Supervisor" || role == "Administrador";

        // Verificamos si el usuario tiene acceso al kiosko específico (si no tiene permisos totales)
        const hasKioskAccess = kiosksAllowed.includes(kiosk.toString());

        // Si NO tiene permisos totales Y NO tiene acceso al kiosko → BLOQUEAR
        if (!hasFullAccess && !hasKioskAccess) {
            Toast.fire({
                icon: "warning",
                title: "No tienes permisos para editar este registro",
            });
            return false;
        }

        $("#product_modal").val(rowData.id);
        $("#measure_modal").val(rowData.measure);
        $("#quantity_modal").val(rowData.quantity);

        $("#modalQuantity").modal("show");

        setTimeout(() => {
            $("#quantity_modal").focus();
        }, 500);
    });

    d.on("click", ".datatable_edit", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        $("#offcanvasTitle").text("Editar Producto");

        $("#orderDetailsId").val(rowData.id);
        $("#product_id").val(rowData.product_id).trigger("change");
        $("#quantity").val(rowData.quantity);
        $("#item_observation").val(rowData.observation || "");

        $("#offcanvasOrderDetails").offcanvas("show");
        $(".data-submit").text("Editar");
    });

    d.on("click", ".datatable_delete", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        if (userId != rowData.user) {
            Toast.fire({
                icon: "warning",
                title: "No tienes permisos para editar este registro",
            });
            return false;
        }

        Swal.fire({
            title: "¿Estás seguro?",
            text: "¡No podrás recuperar este registro!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Si, eliminar",
            cancelButtonText: "No, cancelar",
            customClass: {
                confirmButton: "btn btn-primary me-3 waves-effect waves-light",
                cancelButton: "btn btn-outline-secondary waves-effect",
            },
            buttonsStyling: false,
        }).then((willDelete) => {
            if (willDelete.isConfirmed) {
                // `isConfirmed` es la propiedad correcta para verificar la confirmación
                blockUI();

                let deleteUrl = urlDelete.replace(":id", rowData.id);

                $.ajax({
                    url: deleteUrl,
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": csrfToken,
                    },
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

    $("#orderId").change(function () {
        var order = $(this).val();
    });

    $("#module").change(function () {
        var module = $(this).val();
        selectModule(module);
    });

    $("#kiosk").change(function () {
        var kiosk = $(this).val();
        selectKiosk(kiosk);
        if (status === 0) {
            $(".add-new").removeClass("disabled").prop("disabled", false);
        }
    });

    $("#offcanvasOrderDetails").on("hidden.bs.offcanvas", function () {
        f.reset();
        fv.resetForm(true);
        $("#product_id").val(null).trigger("change");
    });

    const f = document.getElementById("addNewOrderDetailsForm"),
        urlMap = {
            "Agregar Producto": "insertOrder",
            "Editar Producto": "updateDetalle",
        };

    const fv = FormValidation.formValidation(f, {
        fields: {
            product_id: {
                validators: {
                    notEmpty: {
                        message: "Obligatorio seleccionar el producto",
                    },
                },
            },
            quantity: {
                validators: {
                    notEmpty: {
                        message: "Obligatorio ingresar la cantidad a pedir",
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

    const fq = document.getElementById("formQuantity");

    const fvq = FormValidation.formValidation(fq, {
        fields: {
            quantity_modal: {
                validators: {
                    notEmpty: {
                        message: "Obligatorio ingresar la cantidad a pedir",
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

    fvq.on("core.form.valid", function () {
        blockUI();

        const formQ = new FormData(fq);
        formQ.append("_token", $('meta[name="csrf-token"]').attr("content"));

        fetch(urlQuantity, {
            method: "POST",
            body: formQ,
        })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const validationMessage = data.errors
                        ? Object.values(data.errors).flat().join(" ")
                        : null;

                    throw new Error(
                        validationMessage ||
                            data.message ||
                            "Hubo un problema al procesar el formulario."
                    );
                }

                return data;
            })
            .then((data) => {
                t.DataTable().ajax.reload();
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
                $("#modalQuantity").modal("hide");
            })
            .catch((error) => {
                Toast.fire({
                    icon: error.icon,
                    title: error.message,
                });
            })
            .finally(() => {
                $.unblockUI();
            });
    });

    function sendDataServe(url) {
        const isNewOrder = !$("#orderId").val();

        if (
            isNewOrder &&
            (!$("#module").val() ||
                !$("#kiosk").val() ||
                !$("#fulfillment_type").val() ||
                !$("#required_date").val())
        ) {
            Toast.fire({
                icon: "warning",
                title: "Completa m\u00f3dulo, kiosko, tipo de atenci\u00f3n y fecha de requerimiento",
            });
            return;
        }

        const submitBtn = document.querySelector(".data-submit");

        // Cambiar el estilo del botón y obtener la función de restablecimiento
        const resetBtn = setLoadingState(submitBtn);

        const formData = new FormData(f);

        formData.append("_token", $('meta[name="csrf-token"]').attr("content"));
        formData.append("order_id", $("#orderId").val() || null);
        formData.append("order_details_id", $("#orderDetailsId").val() || null);
        formData.append("module_id", $("#module").val());
        formData.append("kiosk_id", $("#kiosk").val());
        formData.append("observation", $("#observation").val());
        formData.append("fulfillment_type", $("#fulfillment_type").val());
        formData.append("required_date", $("#required_date").val());

        fetch(url, {
            method: "POST",
            body: formData,
        })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    const validationMessage = data.errors
                        ? Object.values(data.errors).flat().join(" ")
                        : null;

                    throw new Error(
                        validationMessage ||
                            data.message ||
                            "Hubo un problema al procesar el formulario."
                    );
                }

                return data;
            })
            .then((data) => {
                if ($("#offcanvasTitle").text() != "Editar Producto") {
                    resetForm();
                }
                $("#orderId").val(data.orderId);
                $("#orderCode").val(data.orderCode);
                $(".divOrderCode").show();
                $("#module").addClass("disabled").prop("disabled", true);
                $("#kiosk").addClass("disabled").prop("disabled", true);
                $("#fulfillment_type")
                    .addClass("disabled")
                    .prop("disabled", true);
                $("#required_date")
                    .addClass("disabled")
                    .prop("disabled", true);
                $("#observation").prop("disabled", true);
                $(".add-new").removeClass("disabled").prop("disabled", false);
                t.DataTable().ajax.reload();
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
            })
            .catch((error) => {
                Toast.fire({
                    icon: "error",
                    title: error.message,
                });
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
                $("#product_id").empty();
                $("#product_id").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccionar productos",
                    })
                );
                console.log(data);

                $.each(data.data, function (index, group) {
                    $("#product_id").append(
                        $("<option>", {
                            value: group.id,
                            text: group.product,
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

    function resetForm() {
        f.reset();
        fv.resetForm(true);
        $("#product_id").val(null).trigger("change");
    }

    function blockUI() {
        $.blockUI({
            message:
                '<div class="sk-wave mx-auto"><div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div> <div class="sk-rect sk-wave-rect"></div></div>',
            css: { backgroundColor: "transparent", border: "0" },
            overlayCSS: { opacity: 0.5 },
        });
    }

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

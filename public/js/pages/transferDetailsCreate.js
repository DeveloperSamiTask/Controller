"use strict";
$(function () {
    let csrfToken = $('meta[name="csrf-token"]').attr("content");
    let e, s, n, d, today = new Date();
    n = (
        isDarkStyle
            ? ((e = config.colors_dark.borderColor),
              (s = config.colors_dark.bodyBg),
              config.colors_dark)
            : ((e = config.colors.borderColor),
              (s = config.colors.bodyBg),
              config.colors)
    ).headingColor;

    var t = $(".datatables-transfer-details"),
        m = $(".select2"),
        l = document.querySelector("#date");
        l &&
            l.flatpickr({
                dateFormat: "d-m-Y",
                defaultDate: today,
            }),
    m.length &&
        m.each(function () {
            var sm = $(this);
            const placeholders = {
                origin_module_id: "modulo",
                origin_kiosk_id: "kiosko",
                product_id: "producto",
                destination_module_id: "modulo",
                destination_kiosk_id: "kiosko",
            };
            select2Focus(sm),
                sm.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: sm.parent(),
                    placeholder: `Seleccionar ${placeholders[sm[0].id]}`,
                });
        }),
        t.length &&
            ((d = t.DataTable({
                // ajax: {
                //     url: urlOrderDetails,
                //     type: "GET",
                //     data: function (d) {
                //         d.order_id = $("#orderId").val() || null;
                //     },
                // },
                // columns: [
                //     { data: "product" },
                //     { data: "quantity" },
                //     { data: "" },
                // ],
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
                            return `<span class="h6 ps-0">${t}</span>`;
                        },
                    },
                    {
                        targets: -1,
                        title: "Acciones",
                        searchable: !1,
                        orderable: !1,
                        className: "text-center",
                        render: function (t, e, n, s) {
                            return (`<div class="d-flex align-items-sm-center justify-content-sm-center">
                                        <button class="btn btn-sm btn-icon datatable_edit"><i class="mdi mdi-pencil-outline"></i></button>
                                        <button class="btn btn-sm btn-icon datatable_delete"><i class="mdi mdi-trash-can-outline"></i></button>
                                        </div>`);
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
                            "data-bs-target": "#offcanvasTransferDetails",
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

    d.on("click", ".datatable_edit", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();

        $("#offcanvasTitle").text("Editar Producto");

        $("#product_id").val(rowData[0]).trigger("change");
        $("#quantity").val(rowData[2]);

        $("#offcanvasTransferDetails").offcanvas("show");
        $(".data-submit").text("Editar");
    });

    d.on("click", ".datatable_delete", function () {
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
                // blockUI();
                d.row($(this).parents('tr')).remove().draw();
                if (d.rows().count() == 0) {
                    resetSelectDestination();
                }
                // $.ajax({
                //     url: "deleteDetalle/" + rowData.id,
                //     type: "POST",
                //     headers: {
                //         "X-CSRF-TOKEN": csrfToken,
                //     },
                // })
                //     .done((data) => {
                //         t.DataTable().ajax.reload();
                //         Toast.fire({
                //             icon: data.icon,
                //             title: data.message,
                //         });
                //     })
                //     .fail((error) => {
                //         console.error("Error:", error);
                //     })
                //     .always(() => {
                //         $.unblockUI();
                //     });
            } else {
                Swal.close();
            }
        });

    });

    $("#origin_module_id").change(function () {
        var origin_module = $(this).val();
        selectModuleOrigin(origin_module);
    });

    $("#origin_kiosk_id").change(function () {
        var origin_kiosk = $(this).val();
        selectKioskOrigin(origin_kiosk);
        $('.add-new').removeClass('disabled').prop('disabled', false);
    });

    $("#destination_module_id").change(function () {
        var destination_module = $(this).val();
        selectModuleDestination(destination_module);
    });

    $("#destination_kiosk_id").change(function () {
        $('.data-transfer').removeClass('disabled').prop('disabled', false);
    });

    $("#offcanvasTransferDetails").on("hidden.bs.offcanvas", function () {
        resetForm();
    });

    const f = document.getElementById("addNewTransferDetailsForm"),
        urlMap = {
            "Agregar Producto": 'insertTransfer',
            "Editar Producto": 'updateDetalle',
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
        // sendDataServe(urlMap[method]);
        addRowToDataTable();
    });

    function addRowToDataTable() {
        const product = document.getElementById('product_id').value;
        const quantity = document.getElementById('quantity').value;
        const productName = document.querySelector(`#product_id option[value="${product}"]`).getAttribute('data-name');

        const existingRow = d.rows().data().toArray().find(row => row[0] == product); // Verfica si el prodcuto ya existe en la tabla
        if($("#offcanvasTitle").text() != 'Editar Producto'){
            resetForm();
        }

        if(existingRow){
            const rowIndex = d.rows().data().toArray().findIndex(row => row[0] == product); // Indice de la fila para poder actualizarlo
            return d.row(rowIndex).data([
                product,
                productName,
                quantity,
                '',
            ]).draw();
        }

        d.row.add([
            product,
            productName,
            quantity,
            '',
        ]).draw();

        $('#destination_module_id').removeClass('disabled').prop('disabled', false);
        $('#destination_kiosk_id').removeClass('disabled').prop('disabled', false);
    }

    $(".data-transfer").on("click", function () {
        const submitBtn = document.querySelector(".data-transfer");
        const resetBtn = setLoadingState(submitBtn);

        const tableData = d.rows().data().toArray();
        // Se verifica si hay datos en la tabla
        if (tableData.length == 0) {
            Toast.fire({
                icon: 'warning',
                title: 'No hay ningun producto seleccionado',
            });
            resetBtn();  // Resetear el estado del botón
            return;
        }

        const dataSend = {
            productList: tableData,
            originModule: $("#origin_module_id").val(),
            originKiosk: $("#origin_kiosk_id").val(),
            destinationModule: $("#destination_module_id").val(),
            destinationKiosk: $("#destination_kiosk_id").val(),
            date: $("#date").val(),
        };

        fetch('insertTransfer', {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify(dataSend),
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
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
                setTimeout(function(){
                    location.reload();
                }, 1000)
            })
            .catch((error) => {
                console.error("Error:", error.message);
            })
            .finally(() => {
                resetBtn();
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

    function selectModuleOrigin(module, code) {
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
                $("#origin_kiosk_id").empty();
                $("#origin_kiosk_id").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccione un kiosko",
                    })
                );
                $.each(data, function (index, group) {
                    $("#origin_kiosk_id").append(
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

    function selectKioskOrigin(kiosk, code) {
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

                $.each(data.data, function (index, group) {
                    $("#product_id").append(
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

    function selectModuleDestination(module, code) {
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
                $("#destination_kiosk_id").empty();
                $("#destination_kiosk_id").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccione un kiosko",
                    })
                );
                $.each(data, function (index, group) {
                    $("#destination_kiosk_id").append(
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

    function resetForm() {
        f.reset();
        fv.resetForm(true);
        $("#product_id").val(null).trigger("change");
        $("#edit_row_index").val('');
    }

    function resetSelectDestination() {
        $("#destination_kiosk_id").val(null).trigger("change");
        $("#destination_module_id").val(null).trigger("change");
        $('#destination_module_id').addClass('disabled').prop('disabled', true);
        $('#destination_kiosk_id').addClass('disabled').prop('disabled', true);
        $('.data-transfer').addClass('disabled').prop('disabled', true);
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

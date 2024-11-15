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
                recipe: "receta",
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
                    { data: "sku" },
                    { data: "name" },
                    { data: "measure" },
                    { data: "quantity" },
                    { data: "" },
                ],
                columnDefs: [
                    {
                        targets: -2,
                        render: function (t, e, n, s) {
                            return `<a href="javascript:void(0)" class="datatable_quantity" data-bs-target="#modalUpdatePosition">${t}</a>`;
                        },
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

    $("#kiosk").change(function () {
        var kiosk = $(this).val();
        selectKiosk(kiosk);
    });

    $("#recipe").change(function () {
        var recipe = $(this).val();
        selectFormula(recipe);
    });

    $("#products").change(function () {
        var product = $(this).val();
        $("#addProducts").attr("disabled", true);
        if (product.length > 0) {
            $("#addProducts").attr("disabled", false);
        }
    });

    d.on("click", ".datatable_quantity", function () {
        let row = $(this).closest("tr");
        let rowData = $(this).closest("table").DataTable().row(row).data();
        $("#productId").val(rowData.id);
        $("#quantity").val(rowData.quantity);
        $("#modalUpdate").modal("show");
    });

    $("#updateQuantity").on("click", function () {
        let row = $("#productId").val();
        let quantity = $("#quantity").val();
        var recipe = $("#recipe").val();

        blockUI();
        $.ajax({
            url: "updateQuantity",
            method: "POST",
            data: { productId: row, quantity: quantity, recipeId: recipe },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                selectFormula(recipe);
                Toast.fire({
                    icon: data.icon,
                    title: data.message,
                });
                $("#modalUpdate").modal("hide");
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });
    });

    $("#addProducts").on("click", function () {
        const products = $("#products").val();
        const recipe = $("#recipe").val();

        if (products.length > 0) {
            blockUI();
            $.ajax({
                url: "insertFormulaProduct",
                method: "POST",
                data: { recipe: recipe, products: products },
                headers: {
                    "X-CSRF-TOKEN": csrfToken,
                },
            })
                .done((data) => {
                    selectFormula(recipe);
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

    function selectKiosk(kiosk, code) {
        blockUI();
        $.ajax({
            url: "KioskFormula",
            method: "POST",
            data: { kiosk: kiosk },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                console.log(data);

                $("#recipe").empty();
                $("#recipe").append(
                    $("<option>", {
                        value: "",
                        text: "Seleccione una receta",
                    })
                );
                $.each(data, function (index, recipe) {
                    $("#recipe").append(
                        $("<option>", {
                            value: recipe.id,
                            text: recipe.name,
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

    function selectFormula(recipe, code) {
        blockUI();
        $.ajax({
            url: "formulaProducts",
            method: "POST",
            data: { recipe: recipe },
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

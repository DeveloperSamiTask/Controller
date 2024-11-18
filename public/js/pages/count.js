"use strict";

$(function () {
    let e,
        n,
        s,
        t,
        today = new Date();

    s = (
        isDarkStyle
            ? ((e = config.colors_dark.borderColor),
              (n = config.colors_dark.bodyBg),
              config.colors_dark)
            : ((e = config.colors.borderColor),
              (n = config.colors.bodyBg),
              config.colors)
    ).headingColor;
    let o = $(".select2"),
        l = document.querySelector("#date_filter");
    l &&
        l.flatpickr({
            dateFormat: "d-m-Y",
            defaultDate: today,
            minDate: today,
        });
    o.length &&
        o.each(function () {
            var t = $(this);
            select2Focus(t),
                t.wrap('<div class="position-relative"></div>').select2({
                    dropdownParent: t.parent(),
                    placeholder: t.data("placeholder"),
                });
        });

    // TODO: INIT EDITABLE
    let isCellEdited = false;
    let editedDataCell;
    let editedCellValue;
    let editedRecordId;
    let editedAttribute;

    // Function to enable cell editing
    function enableEditing(cell) {
        $(cell).attr("contenteditable", true); // Habilitar la edición
        $(cell).attr("inputmode", "numeric"); // Establecer el tipo de entrada a numérico para cantidades

        // Guardar los datos relevantes para saber qué se está editando
        editedDataCell = $(cell);
        editedCellValue = $(cell).text();
        editedRecordId = $(cell).data("record-id");
        editedAttribute = $(cell).data("attribute"); // "quantity" o "observation"

        // Focus en la celda para mejorar la experiencia del usuario
        $(cell).focus();
        isCellEdited = true;
    }

    // Function to disable cell editing
    function disableEditing(cell) {
        $(cell).removeAttr("contenteditable"); // Deshabilitar la edición
        isCellEdited = false;
    }

    // Enable editing when clicking on an editable cell
    $(".editable").click(function () {
        // Antes de habilitar la nueva celda, guarda los cambios de la celda actual
        if (
            editedDataCell !== undefined &&
            editedCellValue !== undefined &&
            editedRecordId !== undefined
        ) {
        }

        // Habilita la celda actual para su edición
        enableEditing(this);
    });

    // Opcionalmente, guarda los cambios al presionar la tecla 'Enter' o al perder el foco
    $(".editable").on("blur", function () {
        // Guarda los cambios cuando el foco se pierde (click fuera de la celda)
        if (isCellEdited) {
        }
    });

    $(".editable").on("keydown", function (event) {
        // Guarda los cambios cuando se presiona la tecla 'Enter'
        if (event.key === "Enter") {
            event.preventDefault(); // Evita que se cree una nueva línea
        }
    });

    // Aplicar la restricción al evento 'input' en celdas editables
    $(".editable").on("input", function (event) {
        restrictInput(event);
    });

    // Función para permitir solo números y puntos
    function restrictInput(event) {
        const currentValue = event.target.textContent;
        // Usar una expresión regular para permitir solo números y puntos
        const allowedValue = currentValue.replace(/[^0-9.]/g, ""); // Eliminar todo excepto números y puntos

        // Actualizar el contenido de la celda con el valor permitido
        event.target.textContent = allowedValue;
    }

    $("#module").change(function () {
        var kiosk = $(this).val();
        var table = $(this).find("option:selected").data("table");
        var module = $(this).find("option:selected").data("module");
        var date = $("#date_filter").val();

        getProducts(kiosk, module, table, date);
    });

    $("#date_filter").change(function () {
        var kiosk = $("#module").val();
        var table = $("#module").find("option:selected").data("table");
        var module = $("#module").find("option:selected").data("module");

        getProducts(kiosk, module, table, this.value);
    });

    function getProducts(kiosk, module, table, date) {
        blockUI(); // Inicia el bloqueo de la interfaz de usuario (UI)

        $.ajax({
            url: "listProducts", // Endpoint de la API
            type: "GET", // Tipo de solicitud HTTP
            data: {
                module: module, // Parámetros de búsqueda
                kiosk: kiosk,
                date: date,
                table: table,
            },
            dataType: "json", // Espera recibir una respuesta en formato JSON
        })
            .done(function (response) {
                // Asegurarse de que la respuesta tenga los datos esperados
                if (response && response.length > 0) {
                    // Procesar los datos
                    renderTable(response); // Llamada a renderTable con los productos obtenidos
                }
            })
            .fail(function (error) {
                let tableBody = $("#table-count tbody"); // Suponiendo que tienes una tabla con el id 'table-count'
                tableBody.empty(); // Limpiar los datos existentes en la tabla
                console.error("Error:", error.responseText);
                Toast.fire({
                    icon: "warning",
                    title: "No hay ningun producto asiganado a este kiosko",
                });
            })
            .always(function () {
                $.unblockUI(); // Liberar el bloqueo de la interfaz de usuario
            });
    }

    function renderTable(products) {
        let tableBody = $("#table-count tbody"); // Suponiendo que tienes una tabla con el id 'table-count'
        tableBody.empty(); // Limpiar los datos existentes en la tabla

        // Recorrer cada producto y agregarlo como una fila
        products.forEach((product) => {
            let row = `<tr>
                <td class="text-dark">${product.product_name}</td>
                <td class="editable" data-attribute="quantity" data-record-id="${product.id}" contenteditable="true">${product.quantity}</td>
                <td>${product.record}</td>
                <td class="editable" data-attribute="observation" data-record-id="${product.id}" contenteditable="true">${product.observation}</td>
            </tr>`;
            tableBody.append(row); // Agregar la nueva fila a la tabla
        });

        // Hacer que las celdas sean editables y capturar los cambios
        $(".editable").on("blur", function () {
            var newValue = $(this).text(); // Obtener el nuevo valor de la celda
            var attribute = $(this).data("attribute");
            var recordId = $(this).data("record-id");

            // Validar los datos antes de enviarlos
            if (attribute === "quantity") {
                // Asegurarse de que la cantidad sea un número o punto
                if (!/^\d*\.?\d+$/.test(newValue)) {
                    alert("La cantidad debe ser un número válido");
                    return; // No enviar datos si la validación falla
                }
            }

            // Si el valor ha cambiado, proceder con la actualización
            if (newValue !== $(this).data("original-value")) {
                updateProduct(recordId, attribute, newValue);
            }
        });

        // Para evitar que el texto vuelva al valor original, almacenamos el valor inicial
        $(".editable").on("focus", function () {
            $(this).data("original-value", $(this).text());
        });

        // Evitar ingresar letras en las celdas de cantidad
        $(".editable[data-attribute='quantity']").on(
            "keypress",
            function (event) {
                // Permitimos solo números (0-9) y el punto (.)
                var key = event.key;
                if (!/[\d\.]/.test(key)) {
                    event.preventDefault(); // Bloquea la tecla presionada si no es un número o punto
                }
            }
        );

        // Seleccionar todo el contenido cuando se hace clic en una celda editable
        $(".editable").on("click", function () {
            // Seleccionar el contenido de la celda
            document.execCommand("selectAll", false, null);
            $(this).focus();
        });

        // Manejar el evento de pegar (paste)
        $(".editable[data-attribute='quantity']").on("paste", function (event) {
            // Obtener el contenido pegado
            var pastedData = event.originalEvent.clipboardData.getData("Text");

            // Procesar el contenido pegado
            var pastedValues = pastedData.split("\n"); // Dividir por filas (como en Excel)
            var rowIndex = $(this).closest("tr").index(); // Obtener el índice de la fila actual

            // Asegurarse de que haya suficientes filas para pegar
            pastedValues.forEach((value, index) => {
                if (rowIndex + index < products.length) {
                    let newValue = value.trim();
                    if (/^\d*\.?\d+$/.test(newValue)) {
                        // Validar que sea un número válido
                        // Actualizar la celda de la tabla
                        $(
                            `#table-count tbody tr:eq(${
                                rowIndex + index
                            }) .editable[data-attribute='quantity']`
                        ).text(newValue);
                        // También actualizar el valor en la base de datos o en la tabla
                        updateProduct(
                            products[rowIndex + index].id,
                            "quantity",
                            newValue
                        );
                    } else {
                        alert("Solo se permiten números o puntos.");
                    }
                }
            });

            // Prevenir que se pegue el texto por defecto en la celda
            event.preventDefault();
        });
    }

    function updateProduct(recordId, attribute, newValue) {
        var table = $("#module").find("option:selected").data("table"),
            csrf_token = $('meta[name="csrf-token"]').attr("content");
        console.log(recordId, attribute, newValue, table);

        $.ajax({
            url: "updateCount", // Endpoint para actualizar el producto
            type: "POST", // Tipo de solicitud HTTP
            data: {
                record_id: recordId,
                attribute: attribute,
                new_value: newValue,
                table: table,
                _token: csrf_token,
            },
            dataType: "json",
            success: function (response) {
                console.log(response);

                if (response.success) {
                    console.log("Producto actualizado correctamente");
                } else {
                    console.error("Error al actualizar el producto");
                }
            },
            error: function (error) {
                console.error("Error:", error.responseText);
            },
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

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

        console.log(this.value);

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
                    icon: 'warning',
                    title: 'No hay ningun producto asiganado a este kiosko',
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

            // Enviar el nuevo valor al servidor para actualizar el producto
            updateProduct(recordId, attribute, newValue);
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

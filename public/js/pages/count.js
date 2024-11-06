"use strict";

$(function () {
    let e,
        n,
        s,
        t,
        csrfToken = $('meta[name="csrf-token"]').attr("content"),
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

    //TODO: INIT EDITABLE */
    let isCellEdited = false;
    let editedDataTank;
    let editedCellValue;
    let editedDate;
    let nameBowl;

    // Function to enable cell editing
    function enableEditing(cell) {
        $(cell).attr("contenteditable", true);
        $(cell).attr("inputmode", "numeric");

        // Save the data-tank, cell value, and date
        editedDataTank = $(cell).data("tank");
        editedCellValue = $(cell).text();
        editedDate = $(cell).data("date");
        nameBowl = $(cell).data("name");

        // Focus on the cell for tablets
        $(cell).focus();
        isCellEdited = true;
    }

    // Function to disable cell editing
    function disableEditing(cell) {
        $(cell).removeAttr("contenteditable");
        isCellEdited = false;
    }

    // Enable editing when clicking on an editable cell1
    $(".editable").click(function () {
        // Before enabling the new cell, save the changes of the current cell
        if (
            editedDataTank !== undefined &&
            editedCellValue !== undefined &&
            editedDate !== undefined
        ) {
            saveChanges();
        }

        enableEditing(this);
    });

    $("#module").change(function () {
        var kiosk = $(this).val();
        var table = $(this).find("option:selected").data("table");
        var module = $(this).find("option:selected").data("module");
        var date = $("#date_filter").val();

        getProducts(kiosk, module, table, date);
    });

    function getProducts(kiosk, module, table, date) {
        blockUI();

        $.ajax({
            url: "listProducts",
            type: "GET",
            data: {
                module: module,
                kiosk: kiosk,
                date: date,
                table: table,
            },
            dataType: "json",
        })
            .done(function (response) {
                console.log(response);
            })
            .fail(function (error) {
                console.error("Error:", error.responseText);
            })
            .always(function (response) {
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
});

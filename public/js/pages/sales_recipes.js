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
        today = new Date(),
        m = $(".select2"),
        l = document.querySelector("#date_filter");
    l &&
        l.flatpickr({
            dateFormat: "d-m-Y",
            defaultDate: today,
            minDate: today,
        });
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
        });

    $("#kiosk").change(function () {
        var kiosk = $(this).val();
        selectKiosk(kiosk);
    });

    $("#date_filter").change(function () {
        var kiosk = $("#kiosk").val();
        selectKiosk(kiosk);
    });

    $("#products").change(function () {
        var product = $(this).val();
        $("#addProducts").attr("disabled", true);
        if (product.length > 0) {
            $("#addProducts").attr("disabled", false);
        }
    });

    $("#updateQuantity").on("click", function () {
        let row = $("#productId").val();
        let quantity = $("#quantity").val();
        var recipe = $("#recipe").val();

        blockUI();
        $.ajax({
            url: "updateQuantity",
            method: "POST",
            data: { productId: row, quantity: quantity },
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
    });

    function selectKiosk(kiosk) {
        blockUI();
        $.ajax({
            url: "getFormulas",
            method: "GET",
            data: { kiosk: kiosk, date: $("#date_filter").val() },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                console.log($("#date_filter").val());

                // Limpiamos el contenedor de recetas previo
                $("#recipeAccordion").empty();

                // Iteramos sobre cada receta y sus ingredientes
                data.data.forEach((recipe) => {
                    let ingredientIds = JSON.stringify(
                        recipe.ingredients.map((ingredient) => ingredient.id)
                    ); // Convierte a JSON

                    // Construimos el HTML para cada receta
                    let recipeHtml = `
                <div class="accordion-item">
                    <div class="accordion-header d-flex justify-content-between align-items-center flex-wrap flex-sm-nowrap" id="headingRecipe${recipe.kiosk_id}">
                        <a class="accordion-button collapsed px-2" data-bs-toggle="collapse" data-bs-target="#recipe${recipe.id}" aria-expanded="false" role="button">
                            <span class="accordion-button-information d-flex align-items-center gap-3">
                                <span class="d-flex flex-column">
                                    <span class="h5 mb-0">${recipe.name}</span>
                                    <span class="mb-0 text-body">ID: ${recipe.id}</span>
                                </span>
                            </span>
                        </a>
                        <!-- El input de cantidad que se mantendrá -->
                        <div class="d-flex gap-1 p-4 p-sm-2 py-sm-0 pt-0 ms-3 ms-sm-0">
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="mdi mdi-numeric-9-plus-box fs-3"></i></span>
                                <div class="form-floating form-floating-outline">
                                    <input type="text" class="form-control input_quantity" id="quantity_${recipe.id}" data-id="${recipe.id}" data-ingredient-ids='${ingredientIds}'  placeholder=""
                                        aria-label="Cantidad" aria-describedby="basic-addon11" value="${recipe.total_quantity_sold}">
                                    <label for="quantity_${recipe.id}">Cantidad</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="recipe${recipe.id}" class="accordion-collapse collapse" data-bs-parent="#recipeAccordion">
                        <div class="accordion-body ms-4 ps-3">
                            <div class="table-responsive w-100 text-nowrap table-sm table-borderless">
                                <table class="table w-100">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Producto</th>
                                            <th>Cantidad</th>
                                            <th>Medida</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-border-bottom-0">
                `;
                    // Agregamos cada ingrediente a la tabla de la receta
                    recipe.ingredients.forEach((ingredient) => {
                        recipeHtml += `
                    <tr>
                        <td class="text-dark font-weight-bold">${ingredient.product.description}</td>
                        <td class="text-dark font-weight-bold" id="quantity_${recipe.id}_${ingredient.id}">${ingredient.quantity}</td>
                        <td class="text-dark font-weight-bold">${ingredient.product.unit_measure}</td>
                        <td class="text-dark font-weight-bold" id="total_${recipe.id}_${ingredient.id}">00</td>
                    </tr>
                `;
                    });

                    // Cerramos la tabla y el contenedor de la receta
                    recipeHtml += `
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            `;

                    // Añadimos el HTML de esta receta al contenedor principal
                    $("#recipeAccordion").append(recipeHtml);
                });
            })
            .fail((error) => {
                console.log(error.responseText);
            })
            .always(() => {
                $.unblockUI();
            });
    }

    $(document).on("input", ".input_quantity", function () {
        // Obtiene el ID de la receta desde el atributo data-id
        let recipeId = $(this).data("id");

        // Convierte la cantidad ingresada a número, o usa 0 si está vacío
        let quantity = parseFloat($(this).val()) || 0;

        // Intenta parsear el atributo data-ingredient-ids como JSON
        try {
            // Obtenemos los IDs de los ingredientes de data-ingredient-ids
            let ingredientIds = JSON.parse($(this).attr("data-ingredient-ids"));
            // Lógica para manejar los ingredientes
            ingredientIds.forEach((ingredientId) => {
                // Obtiene la cantidad del ingrediente desde el <td> correspondiente
                let ingredientQuantity =
                    parseFloat(
                        $(`#quantity_${recipeId}_${ingredientId}`).text()
                    ) || 0;

                // Calcula el total multiplicando la cantidad del ingrediente por la cantidad ingresada
                let total = ingredientQuantity * quantity;

                // Actualiza el valor en el <td> correspondiente al total
                $(`#total_${recipeId}_${ingredientId}`).text(total.toFixed(2)); // Limita a dos decimales
            });
        } catch (error) {
            console.error("Error al parsear ingredientIds:", error);
        }
    });

    $("#saveData").on("click", function () {
        blockUI();
        // get the quantity of each ingredient in the recipe
        let ingredients = [];
        $(".input_quantity").each(function () {
            let ingredientId = $(this).data("id");
            let quantity = parseFloat($(this).val()) || 0;
            ingredients.push({ id: ingredientId, quantity: quantity });
        });

        let kiosk = $("#kiosk").val();
        let module = $("#kiosk").find(":selected").data("module");
        let table = $("#kiosk").find(":selected").data("table");

        let date = $("#date_filter").val();

        $.ajax({
            url: "insertSales",
            method: "POST",
            data: {
                ingredients: ingredients,
                kiosk: kiosk,
                module: module,
                table: table,
                date: date,
            },
            headers: {
                "X-CSRF-TOKEN": csrfToken,
            },
        })
            .done((data) => {
                console.log(data);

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

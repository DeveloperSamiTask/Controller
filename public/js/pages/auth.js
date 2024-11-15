"use strict";
const formAuthentication = document.querySelector("#formAuthentication");
document.addEventListener("DOMContentLoaded", function (e) {
    var t, fv;
    (fv = FormValidation.formValidation(formAuthentication, {
        fields: {
            email: {
                validators: {
                    notEmpty: {
                        message: "Por favor, ingrese su correo electronico",
                    },
                },
            },
            password: {
                validators: {
                    notEmpty: {
                        message: "Por favor, introduzca su contraseña",
                    },
                },
            },
        },
        plugins: {
            trigger: new FormValidation.plugins.Trigger(),
            bootstrap5: new FormValidation.plugins.Bootstrap5({
                eleValidClass: "",
                rowSelector: ".mb-3",
            }),
            submitButton: new FormValidation.plugins.SubmitButton(),
            autoFocus: new FormValidation.plugins.AutoFocus(),
        },
    }));

    fv.on("core.form.valid", function () {
        const submitBtn = document.querySelector(".data-submit");
        const resetBtn = setLoadingState(submitBtn);
        formAuthentication.submit();
    });

    function setLoadingState(btnElement) {
        const originalContent = btnElement.innerHTML;
        const originalDisabled = btnElement.disabled;

        btnElement.innerHTML =
            '<span class="spinner-border me-1" role="status" aria-hidden="true"></span>';
        btnElement.disabled = true;

        return function resetBtn() {
            btnElement.innerHTML = originalContent;
            btnElement.disabled = originalDisabled;
        };
    }
});

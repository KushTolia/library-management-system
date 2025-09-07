import "bootstrap";
import "./charts";
import "./sidebar";
import "./report-filters";
import "./request-modals";
import "./delete-modal";
import "./image-preview";
import "./borrowing-forms";
import "./import-form";
import "./overdue-modal";

document.addEventListener("DOMContentLoaded", function () {
    const forms = document.querySelectorAll("form");

    Array.from(forms).forEach(function (form) {
        if (form.id === "importForm") {
            return;
        }

        form.addEventListener(
            "submit",
            function (event) {
                const password = form.querySelector("#password");
                const confirm = form.querySelector("#password_confirmation");
                if (password && confirm) {
                    if (password.value !== confirm.value) {
                        confirm.setCustomValidity("Passwords do not match");
                    } else {
                        confirm.setCustomValidity(""); // Clear the error if they match
                    }
                }

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }

                form.classList.add("was-validated");
            },
            false
        );
    });
});

document.addEventListener("DOMContentLoaded", function() {

    var input = document.getElementById("searchInput");
    var table = document.getElementById("categoryTable");
    var box = document.getElementById("categoryFormBox");
    var show = document.getElementById("showFormBtn");
    var cancel = document.getElementById("cancelBtn");
    var form = document.getElementById("categoryForm");


    // Reset Form
    function resetForm() {
        if (!form) return;

        form.reset();

        document.getElementById("categoryId").value = "";
        document.getElementById("categoryFormType").value = "admin-category";
        document.getElementById("formTitle").textContent = "Add New Category";
        document.getElementById("submitBtn").textContent = "Add Category";
    }

    // Search Category
    if (input && table) {
        input.addEventListener("input", function() {

            var q = input.value.toLowerCase();

            for (var i = 1; i < table.rows.length; i++) {
                table.rows[i].style.display =
                    table.rows[i].textContent.toLowerCase().indexOf(q) > -1 ? "" : "none";
            }
        });
    }

    // Add New Category
    if (show && box) {
        show.addEventListener("click", function() {

            resetForm();

            box.classList.remove("hidden");
            show.classList.add("hidden");

            if (input) {
                input.classList.add("hidden");
            }
        });
    }

    // Edit Category
    window.editCategory = function(c) {

        if (show) {
            show.classList.add("hidden");
        }

        if (input) {
            input.classList.add("hidden");
        }

        box.classList.remove("hidden");

        document.getElementById("categoryId").value = c.id;
        document.getElementById("categoryName").value = c.category_name;
        document.getElementById("description").value = c.description || "";
        document.getElementById("status").value = c.status;

        document.getElementById("formTitle").textContent = "Edit Category";
        document.getElementById("submitBtn").textContent = "Save Changes";

        box.scrollIntoView({ behavior: "smooth" });
    };

    // Cancel Form
    if (cancel && box) {
        cancel.addEventListener("click", function() {

            box.classList.add("hidden");

            if (show) {
                show.classList.remove("hidden");
            }

            if (input) {
                input.classList.remove("hidden");
            }

            resetForm();
        });
    }

});

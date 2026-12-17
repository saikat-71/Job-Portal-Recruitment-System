document.addEventListener("DOMContentLoaded", function () {

    var box = document.getElementById("userFormBox");
    var show = document.getElementById("showFormBtn");
    var cancel = document.getElementById("cancelBtn");
    var search = document.getElementById("searchInput");
    var table = document.getElementById("usersTable");
    var form = document.getElementById("userForm");

    // Reset form
    function resetForm() {
        if (!form) return;

        form.reset();

        document.getElementById("userId").value = "";
        document.getElementById("userFormType").value = "admin-user";
        document.getElementById("formTitle").textContent = "Add New User";
        document.getElementById("submitBtn").textContent = "Add User";
        document.getElementById("password").required = true;
        document.getElementById("passwordHelp").textContent =
            "Enter a password of at least 8 characters.";
        document.getElementById("gender").value = "";
        document.getElementById("dob").value = "";
        document.getElementById("contact").value = "";
        document.getElementById("address").value = "";
    }

    // Show Add User Form
    if (show && box) {
        show.addEventListener("click", function () {
            resetForm();
            box.classList.remove("hidden");
            show.classList.add("hidden");
        });
    }

    // Cancel Form
    if (cancel && box) {
        cancel.addEventListener("click", function () {
            box.classList.add("hidden");
            show.classList.remove("hidden");
            resetForm();
        });
    }

    // Search Users
    if (search && table) {
        search.addEventListener("input", function () {
            var q = search.value.toLowerCase();

            for (var i = 1; i < table.rows.length; i++) {
                table.rows[i].style.display =
                    table.rows[i].textContent.toLowerCase().indexOf(q) > -1
                    ? ""
                    : "none";
            }
        });
    }

    // Edit User
    window.editUser = function (u) {

        show.classList.add("hidden");
        box.classList.remove("hidden");

        document.getElementById("userFormType").value = "admin-user-update";
        document.getElementById("userId").value = u.id;
        document.getElementById("name").value = u.name;
        document.getElementById("email").value = u.email;
        document.getElementById("gender").value = u.gender || "";
        document.getElementById("dob").value = u.dob || "";
        document.getElementById("contact").value = u.contact || "";
        document.getElementById("address").value = u.address || "";
        document.getElementById("role").value = u.role;
        document.getElementById("status").value = u.status;

        document.getElementById("password").value = "";
        document.getElementById("password").required = false;

        document.getElementById("passwordHelp").textContent =
            "Leave blank to keep the current password.";

        document.getElementById("formTitle").textContent = "Edit User";
        document.getElementById("submitBtn").textContent = "Save Changes";

        box.scrollIntoView({ behavior: "smooth" });
    };

});


// Admin page interactions
document.addEventListener("DOMContentLoaded", function () {

    var view = document.getElementById("viewProfileBtn");
    var dashboard = document.getElementById("dashboardContent");
    var section = document.getElementById("profileSection");

    var edit = document.getElementById("editProfileBtn");
    var save = document.getElementById("saveProfileBtn");
    var cancel = document.getElementById("cancelProfileBtn");
    var back = document.getElementById("backDashboardBtn");

    var form = document.getElementById("adminProfileForm");

    function fields(disabled) {
        if (!form) return;

        var ids = [
            "profilePicture",
            "profileEmail",
            "profileName",
            "profileGender",
            "profileDOB",
            "profileContact",
            "profileAddress"
        ];

        ids.forEach(function(id) {
            var element = document.getElementById(id);

            if (element) {
                element.disabled = disabled;
            }
        });
    }

    function resetForm() {
        if (form) {
            form.reset();
        }

        fields(true);

        if (edit) edit.style.display = "inline-block";
        if (save) save.style.display = "none";
        if (cancel) cancel.style.display = "none";
    }

    if (view) {
        view.addEventListener("click", function() {
            if (dashboard) dashboard.style.display = "none";
            if (section) section.style.display = "block";

            view.style.display = "none";
            resetForm();
        });
    }

    if (edit) {
        edit.addEventListener("click", function() {

            fields(false);

            edit.style.display = "none";

            if (save) save.style.display = "inline-block";
            if (cancel) cancel.style.display = "inline-block";
        });
    }

    if (cancel) {
        cancel.addEventListener("click", resetForm);
    }

    if (back) {
        back.addEventListener("click", function() {
            if (section) section.style.display = "none";
            if (dashboard) dashboard.style.display = "block";
            if (view) view.style.display = "inline-block";
        });
    }

    if (form) {
        form.addEventListener("submit", function() {
            var email = document.getElementById("profileEmail");

            if (email) {
                email.disabled = false;
            }
        });
    }

});

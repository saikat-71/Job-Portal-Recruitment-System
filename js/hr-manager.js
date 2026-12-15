// Basic form checks. PHP controllers validate and save submitted data.
document.addEventListener("DOMContentLoaded",function(){document.querySelectorAll(".hr-panel form").forEach(function(form){form.addEventListener("submit",function(event){if(!form.checkValidity()){event.preventDefault();form.reportValidity();}});});});

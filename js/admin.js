// Admin page interactions. Authentication is checked by PHP sessions and RBAC.
document.addEventListener("DOMContentLoaded", function () {
 var view=document.getElementById("viewProfileBtn"), dashboard=document.getElementById("dashboardContent"), section=document.getElementById("profileSection");
 var edit=document.getElementById("editProfileBtn"), save=document.getElementById("saveProfileBtn"), cancel=document.getElementById("cancelProfileBtn"), back=document.getElementById("backDashboardBtn"), form=document.getElementById("adminProfileForm");
 function fields(disabled){ if(!form)return; ["profileName","profileGender","profileDOB","profileContact","profileAddress"].forEach(function(id){var el=document.getElementById(id);if(el)el.disabled=disabled;}); }
 function reset(){if(form)form.reset();fields(true);if(edit)edit.style.display="inline-block";if(save)save.style.display="none";if(cancel)cancel.style.display="none";}
 if(view)view.onclick=function(){if(dashboard)dashboard.style.display="none";if(section)section.style.display="block";view.style.display="none";reset();};
 if(edit)edit.onclick=function(){fields(false);edit.style.display="none";if(save)save.style.display="inline-block";if(cancel)cancel.style.display="inline-block";};
 if(cancel)cancel.onclick=reset;
 if(back)back.onclick=function(){if(section)section.style.display="none";if(dashboard)dashboard.style.display="block";if(view)view.style.display="inline-block";};
 if(form)form.addEventListener("submit",function(event){var email=document.getElementById("profileEmail");if(email)email.disabled=false;});
});

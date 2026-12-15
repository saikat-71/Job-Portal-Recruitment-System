// Job Seeker interactions use normal HTML form submissions (no AJAX).
var seekerJobs = window.SEEKER_DATA.jobs || [];
var seekerResumes = window.SEEKER_DATA.resumes || [];
var seekerApplications = window.SEEKER_DATA.applications || [];
var seekerSaved = window.SEEKER_DATA.saved || [];
var selectedJobId = 0;
function showMessage(message) { var node=document.getElementById('seeker-message'); if(node) node.textContent=message; }
function showPage(name) { document.querySelectorAll('#content .page').forEach(function(page){page.style.display=page.id===name?'block':'none';}); }
function submitAction(action, fields, fileInput) {
    var form=document.createElement('form'); form.method='post'; form.enctype='multipart/form-data'; form.action=(window.APP_BASE||'')+'/controller/formController.php';
    function add(name,value){var input=document.createElement('input');input.type='hidden';input.name=name;input.value=value==null?'':value;form.appendChild(input);}
    add('csrf_token',window.CSRF_TOKEN||''); add('form_type','job-seeker-action'); add('return_page','job-seeker-dashboard'); add('action',action);
    Object.keys(fields||{}).forEach(function(key){add(key,fields[key]);});
    if(fileInput && fileInput.files && fileInput.files.length){fileInput.name='resume_file';form.appendChild(fileInput);}
    document.body.appendChild(form);form.submit();
}
function showJobDetails(){var select=document.getElementById('jobChoice');selectedJobId=Number(select.value||0);var job=seekerJobs.find(function(item){return Number(item.id)===selectedJobId;});document.getElementById('jobDetails').value=job?job.description+'\n\nLocation: '+job.location+'\nCompany: '+(job.company_name||'')+'\nRequirements: '+(job.requirements||''):'';}
function startApplication(){showJobDetails();if(!selectedJobId){showMessage('Please select a job first.');return;}document.getElementById('applicationJob').value=(seekerJobs.find(function(j){return Number(j.id)===selectedJobId;})||{}).title||'';showPage('applications');}
function saveJob(){showJobDetails();if(!selectedJobId){showMessage('Please select a job first.');return;}submitAction('save-job',{job_id:selectedJobId});}
function submitApplication(){if(!selectedJobId){showMessage('Select a job first.');return;}submitAction('apply-job',{job_id:selectedJobId,resume_id:document.getElementById('applicationResume').value,cover_letter:document.getElementById('coverLetter').value});}
function showApplication(){var id=Number(document.getElementById('applicationList').value||0);var app=seekerApplications.find(function(a){return Number(a.id)===id;});document.getElementById('applicationDetails').value=app?'Job: '+app.title+'\nStatus: '+app.status+'\nApplied: '+app.applied_at+'\nCover Letter: '+(app.cover_letter||''):'';}
function editApplication(){var id=Number(document.getElementById('applicationList').value||0);var app=seekerApplications.find(function(a){return Number(a.id)===id;});if(!app){showMessage('Select an application first.');return;}selectedJobId=Number(app.job_id);document.getElementById('applicationJob').value=app.title;document.getElementById('jobChoice').value=String(selectedJobId);document.getElementById('coverLetter').value=app.cover_letter||'';showPage('applications');}
function clearApplication(){document.getElementById('applicationJob').value='';document.getElementById('coverLetter').value='';document.getElementById('applicationResume').value='';selectedJobId=0;}
function withdrawApplication(){var id=Number(document.getElementById('applicationList').value||0);if(!id){showMessage('Select an application first.');return;}if(confirm('Withdraw this application?'))submitAction('withdraw-application',{record_id:id});}
function saveResume(){var title=document.getElementById('resumeTitle').value;var info=document.getElementById('resumeInformation').value;var id=document.getElementById('resumeList').value||'';if(!title.trim()||!info.trim()){showMessage('Resume title and information are required.');return;}submitAction('save-resume',{record_id:id,title:title,information:info},document.getElementById('resumeFile'));}
function showResume(){var id=Number(document.getElementById('resumeList').value||0);var resume=seekerResumes.find(function(r){return Number(r.id)===id;});document.getElementById('resumeDetails').value=resume?resume.title+'\n\n'+resume.information+'\n\nFile: '+(resume.file_path||'Not uploaded'):'';}
function editResume(){var id=Number(document.getElementById('resumeList').value||0);var resume=seekerResumes.find(function(r){return Number(r.id)===id;});if(!resume){showMessage('Select a resume first.');return;}document.getElementById('resumeTitle').value=resume.title;document.getElementById('resumeInformation').value=resume.information;}
function clearResume(){document.getElementById('resumeTitle').value='';document.getElementById('resumeInformation').value='';document.getElementById('resumeFile').value='';document.getElementById('resumeList').value='';document.getElementById('resumeDetails').value='';}
function deleteResume(){var id=Number(document.getElementById('resumeList').value||0);if(!id){showMessage('Select a resume first.');return;}if(confirm('Delete this resume?'))submitAction('delete-resume',{record_id:id});}
function showSavedJob(){var id=Number(document.getElementById('savedList').value||0);var saved=seekerSaved.find(function(s){return Number(s.id)===id;});document.getElementById('savedDetails').value=saved?saved.title+'\n'+saved.location+'\n'+saved.description:'';document.getElementById('savedNotes').value=saved?saved.notes||'':'';document.getElementById('savedPriority').value=saved?saved.priority||'Medium':'Medium';}
function updateSavedJob(){var id=Number(document.getElementById('savedList').value||0);if(!id){showMessage('Select a saved job first.');return;}submitAction('update-saved',{record_id:id,notes:document.getElementById('savedNotes').value,priority:document.getElementById('savedPriority').value});}
function removeSavedJob(){var id=Number(document.getElementById('savedList').value||0);if(!id){showMessage('Select a saved job first.');return;}if(confirm('Remove this saved job?'))submitAction('remove-saved',{record_id:id});}
function changePhoto(){showMessage('Use My Profile to update your profile photo.');}
function updateProfile(){window.location.href=(window.APP_BASE||'')+'/index.php?page=profile';}
function logout(){window.location.href=(window.APP_BASE||'')+'/controller/logoutController.php';}
document.addEventListener('DOMContentLoaded',function(){
 var data=window.SEEKER_DATA||{};
 function fill(id,rows,label,value,empty){var el=document.getElementById(id);if(!el)return;el.innerHTML='';var op=document.createElement('option');op.value='';op.textContent=empty;el.appendChild(op);rows.forEach(function(row){var o=document.createElement('option');o.value=row[value];o.textContent=row[label];el.appendChild(o);});}
 fill('jobChoice',seekerJobs,'title','id','Select a job');fill('applicationResume',seekerResumes,'title','id','Select a resume');fill('resumeList',seekerResumes,'title','id','Select a resume');fill('applicationList',seekerApplications.map(function(a){return Object.assign({},a,{label:a.title+' - '+a.status});}),'label','id','Select an application');fill('savedList',seekerSaved,'title','id','Select a saved job');
 var msg=document.getElementById('seeker-message');if(!msg){msg=document.createElement('p');msg.id='seeker-message';msg.setAttribute('role','status');document.getElementById('content').prepend(msg);}showPage('dashboard');
});

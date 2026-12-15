<?php
require_once __DIR__ . '/../Authentication/auth.php';
require_once __DIR__ . '/../../Model/Portal/PortalModel.php';
class PageController
{
    private $pages = [
        'home'=>'View/index.php','login'=>'View/login.php','register'=>'View/register.php','profile'=>'View/profile.php','reset-password'=>'View/reset-password.php',
        'admin-dashboard'=>'View/Admin/dashboard.php','admin-users'=>'View/Admin/users.php','admin-job-categories'=>'View/Admin/job-categories.php','admin-job-posts'=>'View/Admin/job-posts.php','admin-reports'=>'View/Admin/reports.php',
        'recruiter-dashboard'=>'View/Recruiter/dashboard.php','recruiter-manage-jobs'=>'View/Recruiter/manage-jobs.php','recruiter-applicants'=>'View/Recruiter/applicants.php','recruiter-company'=>'View/Recruiter/company.php',
        'job-seeker-dashboard'=>'View/Job-Seeker/dashboard.php','hr-manager-dashboard'=>'View/HR-Manager/dashboard.php','hr-manager-interviews'=>'View/HR-Manager/interviews.php','hr-manager-evaluations'=>'View/HR-Manager/evaluations.php','hr-manager-hiring'=>'View/HR-Manager/hiring.php'
    ];
    private $access = [
        'profile'=>['Admin','Recruiter','Job Seeker','HR Manager'],
        'admin-dashboard'=>['Admin'],'admin-users'=>['Admin'],'admin-job-categories'=>['Admin'],'admin-job-posts'=>['Admin'],'admin-reports'=>['Admin'],
        'recruiter-dashboard'=>['Recruiter'],'recruiter-manage-jobs'=>['Recruiter'],'recruiter-applicants'=>['Recruiter'],'recruiter-company'=>['Recruiter'],
        'job-seeker-dashboard'=>['Job Seeker'],
        'hr-manager-dashboard'=>['HR Manager'],'hr-manager-interviews'=>['HR Manager'],'hr-manager-evaluations'=>['HR Manager'],'hr-manager-hiring'=>['HR Manager']
    ];
    public function show($page){
        if(!isset($this->pages[$page]))$page='home';
        if(isset($this->access[$page]))requireRole($this->access[$page]);
        if(($page==='login'||$page==='register')&&isLoggedIn()){$page=roleHome($_SESSION['user']['role']);}
        if($page==='home' && isLoggedIn()) { /* public home remains available */ }
        $portal=new PortalModel();$user=currentUser();$pageData=[];
        try{
            // Load the signed-in user's saved profile photo for the page header.
            if ($user) $pageData['profile'] = (new UserModel())->getUserById($user['id']);
            if($page==='admin-users')$pageData['users']=(new UserModel())->getUserList();
            if($page==='admin-job-categories')$pageData['categories']=$portal->categories();
            if($page==='admin-job-posts')$pageData['jobs']=$portal->jobs();
            if($page==='admin-dashboard'){$pageData['counts']=$portal->dashboardCounts();}
            if($page==='admin-reports'){$pageData['reports']=$portal->reportCounts();$reportType=$_GET['report']??'';$pageData['report_details']=$portal->reportDetails(is_string($reportType)?$reportType:'');}
            if($page==='recruiter-dashboard')$pageData['recruiter_dashboard']=$portal->recruiterDashboard($user['id']);
            
            if($page==='recruiter-manage-jobs'){$pageData['jobs']=$portal->jobs($user['id']);$pageData['companies']=$portal->companies($user['id']);$pageData['categories']=$portal->categories();}
            if($page==='recruiter-company')$pageData['companies']=$portal->companies($user['id']);
            if($page==='recruiter-applicants'){$pageData['reviews']=$portal->reviews($user['id']);$pageData['applications']=$portal->applicationsForRecruiter($user['id']);}
            if($page==='hr-manager-interviews')$pageData['interviews']=$portal->interviews($user['id']);
            if($page==='hr-manager-evaluations')$pageData['evaluations']=$portal->evaluations($user['id']);
            if($page==='hr-manager-hiring')$pageData['hiring']=$portal->hiring($user['id']);
            if($page==='job-seeker-dashboard'){$pageData['jobs']=$portal->jobs(null,true);$pageData['resumes']=$portal->resumesForUser($user['id']);$pageData['applications']=$portal->applicationsForUser($user['id']);$pageData['saved_jobs']=$portal->savedJobsForUser($user['id']);}
            
        }catch(Throwable $e){error_log($e->getMessage());$_SESSION['form_error']='Database is not ready. Import db/setup.sql and check XAMPP MySQL.';}
        $viewFile=APP_ROOT.'/'.$this->pages[$page];
        if(!file_exists($viewFile)){http_response_code(404);echo 'Page not found';return;}
        require $viewFile;
    }
}

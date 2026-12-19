<?php
if (session_status() === PHP_SESSION_NONE) {
    // Use the same cookie path as the main page and logout controller.
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/Controller/Forms/formController.php'));
    $appBase = dirname($scriptDir, 2);
    $appBase = ($appBase === '/' || $appBase === '.') ? '' : rtrim($appBase, '/');
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params(['lifetime' => 0, 'path' => $appBase ?: '/', 'secure' => $https, 'httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__.'/../Authentication/auth.php';
require_once __DIR__.'/../../Model/User/UserModel.php';
require_once __DIR__.'/../../Model/Portal/PortalModel.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: '.APP_BASE.'/index.php');exit;}
verifyCsrf();
$type=$_POST['form_type']??'';$return=$_POST['return_page']??'home';
$allowed=['home','login','register','profile','reset-password','admin-dashboard','admin-users','admin-job-categories','admin-job-posts','admin-reports','recruiter-dashboard','recruiter-manage-jobs','recruiter-applicants','recruiter-company','job-seeker-dashboard','hr-manager-dashboard','hr-manager-interviews','hr-manager-evaluations','hr-manager-hiring'];
if(!in_array($return,$allowed,true))$return='home';
$users=new UserModel();$portal=new PortalModel();
function backTo($page){header('Location: '.APP_BASE.'/index.php?page='.urlencode($page));exit;}
function needRoleForPost($roles){requireRole($roles);}
try{
 switch($type){
  case 'login':
   $email=strtolower(trim($_POST['email']??''));$password=$_POST['password']??'';$role='';
   if(!filter_var($email,FILTER_VALIDATE_EMAIL)||$password==='')throw new Exception('Enter a valid email and password.');
   $user=$users->loginCheck($email,$password,$role);
   if(!$user)throw new Exception('Email or password is incorrect, or the account is inactive.');
   session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
   $_SESSION['csrf_token']=bin2hex(random_bytes(32));
   if(!empty($_POST['remember_me'])){$selector=bin2hex(random_bytes(12));$validator=bin2hex(random_bytes(32));$expires=time()+60*60*24*30;$users->saveRememberToken((int)$user['id'],$selector,hash('sha256',$validator),date('Y-m-d H:i:s',$expires));setcookie('jobportal_remember',$selector.':'.$validator,['expires'=>$expires,'path'=>APP_BASE ?: '/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);}
   $_SESSION['form_success']='Welcome back, '.$user['name'].'!';backTo(roleHome($user['role']));
  case 'register':
   $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$role=trim($_POST['role']??'');$password=$_POST['password']??'';$confirm=$_POST['confirm_password']??'';
   if($name===''||!filter_var($email,FILTER_VALIDATE_EMAIL))throw new Exception('Enter your name and a valid email address.');
   if(!in_array($role,['Job Seeker','Recruiter','HR Manager'],true))throw new Exception('Public registration is available for Job Seeker, Recruiter and HR Manager only.');
   if(strlen($password)<8)throw new Exception('Password must contain at least 8 characters.');if($password!==$confirm)throw new Exception('Password and confirm password do not match.');
   if($users->getUserByEmail($email))throw new Exception('This email is already registered.');
   $dob=trim($_POST['dob']??'');$dob=$dob!==''?$dob:null;$gender=trim($_POST['gender']??'');$contact=trim($_POST['contact']??'');$address=trim($_POST['address']??'');
   $users->registerUser($name,$email,$role,$password,$gender?:null,$dob,$contact?:null,$address?:null);
   $_SESSION['form_success']='Registration successful. Please login with your new account.';backTo('login');
  case 'logout':
   requireLogin();$selector='';if(!empty($_COOKIE['jobportal_remember'])){$parts=explode(':',$_COOKIE['jobportal_remember'],2);$selector=$parts[0]??'';if($selector!=='')$users->deleteRememberToken($selector);}
   setcookie('jobportal_remember','',['expires'=>time()-3600,'path'=>APP_BASE ?: '/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);$_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',['expires'=>time()-42000,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']);}session_destroy();header('Location: '.APP_BASE.'/index.php?page=login&logged_out=1');exit;

case 'profile-update':
    requireLogin();

    $id = (int)$_SESSION['user']['id'];

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));

    if ($name === '') {
        throw new Exception('Name is required.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Enter a valid email address.');
    }

    // Check whether another user already uses this email
    $existingEmail = $users->getUserByEmail($email);

    if ($existingEmail && (int)$existingEmail['id'] !== $id) {
        throw new Exception('This email is already in use.');
    }

    $picture = null;

    if (isset($_FILES['profile_picture']) &&
        $_FILES['profile_picture']['error'] !== UPLOAD_ERR_NO_FILE) {

        $file = $_FILES['profile_picture'];

        if ($file['error'] !== UPLOAD_ERR_OK ||
            $file['size'] > 2 * 1024 * 1024) {
            throw new Exception('Profile image must be 2 MB or smaller.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);

        $types = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp'
        ];

        if (!isset($types[$mime])) {
            throw new Exception('Only JPG, PNG, GIF and WEBP images are allowed.');
        }

        $folder = APP_ROOT . '/uploads';

        if (!is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $filename = 'profile_' . $id . '_' .
                    bin2hex(random_bytes(5)) . '.' . $types[$mime];

        if (!move_uploaded_file($file['tmp_name'], $folder . '/' . $filename)) {
            throw new Exception('Could not upload profile picture.');
        }

        $picture = 'uploads/' . $filename;
    }

    if (!$users->updateProfile(
        $id,
        $name,
        $email,
        trim($_POST['gender'] ?? ''),
        ($_POST['dob'] ?? '') ?: null,
        trim($_POST['contact'] ?? ''),
        trim($_POST['address'] ?? ''),
        $picture
    )) {
        throw new Exception('Profile could not be updated.');
    }

    $_SESSION['user']['name'] = $name;
    $_SESSION['user']['email'] = $email;

    $_SESSION['form_success'] = 'Profile information updated.';

    backTo($return);

  case 'password-change':
   requireLogin();$new=$_POST['new_password']??'';if(strlen($new)<8||$new!==($_POST['confirm_password']??''))throw new Exception('New password must be at least 8 characters and both password fields must match.');if(!$users->changePassword((int)$_SESSION['user']['id'],$_POST['current_password']??'',$new))throw new Exception('Current password is incorrect.');$_SESSION['form_success']='Password changed successfully.';backTo('profile');
  case 'reset-password': throw new Exception('Public password reset is disabled. Contact the system administrator.');
  case 'account-delete':
   requireLogin();$id=(int)$_SESSION['user']['id'];$user=$users->getUserByEmail($_SESSION['user']['email']);if(!$user||!password_verify($_POST['password']??'',$user['password']))throw new Exception('Enter your current password to delete the account.');$users->deleteUser($id,0);$_SESSION=[];session_destroy();header('Location: '.APP_BASE.'/index.php?page=home&account_deleted=1');exit;
  case 'admin-user':
    needRoleForPost(['Admin']);

    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $role = $_POST['role'] ?? '';
    $password = $_POST['password'] ?? '';
    $status = $_POST['status'] ?? 'Active';

    $gender = trim($_POST['gender'] ?? '');
    $dob = ($_POST['dob'] ?? '') ?: null;
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8 ||
        !in_array($role, ['Admin', 'Recruiter', 'Job Seeker', 'HR Manager'], true) ||
        !in_array($status, ['Active', 'Inactive'], true)
    ) {
        throw new Exception('Check user information. Password must be at least 8 characters.');
    }

    if ($users->getUserByEmail($email)) {
        throw new Exception('Email already exists.');
    }

    if (!$users->createByAdmin(
        $name,
        $email,
        $role,
        $password,
        $status,
        $gender ?: null,
        $dob,
        $contact ?: null,
        $address ?: null
    )) {
        throw new Exception('User account could not be created.');
    }

    $_SESSION['form_success'] = 'New user account created.';

    backTo($return);

case 'admin-user-update':

    needRoleForPost(['Admin']);

    $id = (int)($_POST['user_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $role = $_POST['role'] ?? '';
    $status = $_POST['status'] ?? '';
    $password = $_POST['password'] ?? '';

    $gender = trim($_POST['gender'] ?? '');
    $dob = ($_POST['dob'] ?? '') ?: null;
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (
        $id < 1 ||
        $name === '' ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !in_array($role, ['Admin', 'Recruiter', 'Job Seeker', 'HR Manager'], true) ||
        !in_array($status, ['Active', 'Inactive'], true) ||
        ($password !== '' && strlen($password) < 8)
    ) {
        throw new Exception('Check user information. A new password must contain at least 8 characters.');
    }

    if ($id === (int)$_SESSION['user']['id'] &&
        ($status !== 'Active' || $role !== 'Admin')) {
        throw new Exception('You cannot deactivate or change the role of your own Admin account.');
    }

    $old = $users->getUserById($id);

    if (!$old) {
        throw new Exception('User not found.');
    }

    if (
        $old['role'] === 'Admin' &&
        $old['status'] === 'Active' &&
        ($role !== 'Admin' || $status !== 'Active') &&
        $users->activeAdminCount() <= 1
    ) {
        throw new Exception('At least one active Admin account must remain.');
    }

    if (!$users->updateByAdmin(
        $id,
        $name,
        $email,
        $role,
        $status,
        $password,
        $gender ?: null,
        $dob,
        $contact ?: null,
        $address ?: null
    )) {
        throw new Exception('User could not be updated. The email may already be in use.');
    }

    $_SESSION['form_success'] = 'User information updated.';

    backTo('admin-users');
  case 'admin-user-status': needRoleForPost(['Admin']);$id=(int)($_POST['user_id']??0);$status=$_POST['status']??'Inactive';$target=$users->getUserById($id);if(!$target)throw new Exception('User not found.');if(!in_array($status,['Active','Inactive'],true))throw new Exception('Invalid user status.');if($id===(int)$_SESSION['user']['id']&&$status!=='Active')throw new Exception('You cannot deactivate your own account.');if($target['role']==='Admin'&&$target['status']==='Active'&&$status==='Inactive'&&$users->activeAdminCount()<=1)throw new Exception('At least one active Admin account must remain.');if(!$users->updateUserStatus($id,$status))throw new Exception('Could not update user status.');$_SESSION['form_success']='User status saved.';backTo('admin-users');
  case 'admin-user-delete': needRoleForPost(['Admin']);$deleteId=(int)($_POST['user_id']??0);$target=$users->getUserById($deleteId);if(!$target)throw new Exception('User not found.');if($target['role']==='Admin'&&$target['status']==='Active'&&$users->activeAdminCount()<=1)throw new Exception('At least one active Admin account must remain.');if(!$users->deleteUser($deleteId,(int)$_SESSION['user']['id']))throw new Exception('Could not delete this user.');$_SESSION['form_success']='User deleted.';backTo('admin-users');
  case 'admin-category': needRoleForPost(['Admin']);$name=trim($_POST['categoryname']??'');$desc=trim($_POST['description']??'');$status=$_POST['status']??'Active';$id=(int)($_POST['category_id']??0);if($name===''||$desc===''||!in_array($status,['Active','Inactive'],true))throw new Exception('Enter a category name, description and valid status.');if($id){if(!$portal->updateCategory($id,$name,$desc,$status))throw new Exception('Category could not be updated. Check whether the name is already used.');$_SESSION['form_success']='Job category updated.';}else{if(!$portal->createCategory($name,$desc,$status))throw new Exception('Category could not be created. The category name may already exist.');$_SESSION['form_success']='Job category created.';}backTo('admin-job-categories');
  case 'admin-category-delete': needRoleForPost(['Admin']);if(!$portal->deleteCategory((int)($_POST['category_id']??0)))throw new Exception('Category not found or could not be deleted.');$_SESSION['form_success']='Job category deleted. Jobs using this category will remain available without a category.';backTo('admin-job-categories');
  case 'admin-category-status': needRoleForPost(['Admin']);$id=(int)($_POST['category_id']??0);$status=$_POST['status']??'';if(!in_array($status,['Active','Inactive'],true))throw new Exception('Invalid category status.');if(!$portal->updateCategoryStatus($id,$status))throw new Exception('Category not found.');$_SESSION['form_success']='Category status saved.';backTo('admin-job-categories');
  case 'admin-job-status': needRoleForPost(['Admin']);$id=(int)($_POST['job_id']??0);$status=$_POST['status']??'';if(!in_array($status,['Open','Closed','Draft','Pending','Reviewed'],true))throw new Exception('Invalid job status.');if(!$portal->updateJobStatus($id,$status))throw new Exception('Job post not found.');$_SESSION['form_success']='Job status saved.';backTo('admin-job-posts');
  case 'admin-job-delete': needRoleForPost(['Admin']);if(!$portal->deleteJob((int)($_POST['job_id']??0)))throw new Exception('Job post not found or could not be deleted.');$_SESSION['form_success']='Job post deleted.';backTo('admin-job-posts');
  case 'recruiter-job':
   needRoleForPost(['Recruiter']);
   $uid=(int)$_SESSION['user']['id'];
   $company=(int)($_POST['company_id']??0); $category=(int)($_POST['category_id']??0);
   $title=trim($_POST['title']??''); $location=trim($_POST['location']??'');
   $description=trim($_POST['description']??''); $requirements=trim($_POST['requirements']??'');
   $status=$_POST['status']??'Draft'; $jobId=(int)($_POST['job_id']??0);
   if($company<1||$category<1||$title===''||$location===''||$description==='') throw new Exception('Complete all required job post fields.');
   if(strlen($title)>180||strlen($location)>180) throw new Exception('Job title and location must be 180 characters or fewer.');
   if(!in_array($status,['Open','Closed','Draft','Pending','Reviewed'],true)) throw new Exception('Choose a valid job status.');
   // Confirm that the selected company belongs to this Recruiter.
   $dbCheck=(new DBConn())->connect();
   $companyCheck=$dbCheck->prepare('SELECT id FROM companies WHERE id=? AND user_id=?');
   $companyCheck->bind_param('ii',$company,$uid); $companyCheck->execute(); $companyValid=$companyCheck->get_result()->fetch_assoc(); $companyCheck->close();
   // An inactive category may only stay on a job that already uses it.
   $categoryCheck=$dbCheck->prepare("SELECT id FROM job_categories WHERE id=? AND (status='Active' OR id=(SELECT category_id FROM jobs WHERE id=? AND recruiter_id=?))");
   $categoryCheck->bind_param('iii',$category,$jobId,$uid); $categoryCheck->execute(); $categoryValid=$categoryCheck->get_result()->fetch_assoc(); $categoryCheck->close(); $dbCheck->close();
   if(!$companyValid||!$categoryValid) throw new Exception('Choose one of your company profiles and an active job category.');
   if($jobId){
    if(!$portal->updateJob($jobId,$uid,$company,$category,$title,$location,$description,$requirements,$status)) throw new Exception('Job post not found or does not belong to your account.');
    $_SESSION['form_success']='Job post updated successfully.';
   }else{
    if(!$portal->createJob($uid,$company,$category,$title,$location,$description,$requirements,$status)) throw new Exception('Job post could not be created.');
    $_SESSION['form_success']='Job post created successfully.';
   }
   backTo('recruiter-manage-jobs');
  case 'recruiter-job-delete': needRoleForPost(['Recruiter']);if(!$portal->deleteJob((int)($_POST['job_id']??0),(int)$_SESSION['user']['id']))throw new Exception('Job post not found or does not belong to your account.');$_SESSION['form_success']='Your job post was deleted.';backTo('recruiter-manage-jobs');
  case 'recruiter-company': needRoleForPost(['Recruiter']);$uid=(int)$_SESSION['user']['id'];$name=trim($_POST['company_name']??'');$location=trim($_POST['company_location']??'');$info=trim($_POST['company_information']??'');if($name===''||$location==='')throw new Exception('Company name and location are required.');if(strlen($name)>150||strlen($location)>255)throw new Exception('Company name must be 150 characters or fewer and location 255 characters or fewer.');// Keep the saved logo unless the Recruiter uploads a replacement.
   $logo=null;if(!empty($_FILES['company_logo']['name'])){$f=$_FILES['company_logo'];$map=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];if($f['error']!==UPLOAD_ERR_OK||$f['size']>2*1024*1024)throw new Exception('Company logo must be JPG, PNG or WEBP and up to 2 MB.');$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);if(!isset($map[$mime]))throw new Exception('Company logo must be JPG, PNG or WEBP and up to 2 MB.');$nameFile='company_'.$uid.'_'.bin2hex(random_bytes(5)).'.'.$map[$mime];if(!is_dir(APP_ROOT.'/uploads'))mkdir(APP_ROOT.'/uploads',0775,true);if(!move_uploaded_file($f['tmp_name'],APP_ROOT.'/uploads/'.$nameFile))throw new Exception('Could not upload company logo.');$logo='uploads/'.$nameFile;}$companyId=(int)($_POST['company_id']??0);if($companyId){if(!$portal->updateCompany($companyId,$uid,$name,$location,$info,$logo))throw new Exception('Company profile not found or unchanged.');}else{if(!$portal->saveCompany($uid,$name,$location,$info,$logo))throw new Exception('Company profile could not be created.');}$_SESSION['form_success']=$companyId ? 'Company profile updated successfully.' : 'Company profile created successfully.';backTo('recruiter-company');
  case 'recruiter-company-delete': needRoleForPost(['Recruiter']);if(!$portal->deleteCompany((int)($_POST['company_id']??0),(int)$_SESSION['user']['id']))throw new Exception('Company profile not found or does not belong to your account.');$_SESSION['form_success']='Company profile deleted.';backTo('recruiter-company');
  case 'recruiter-review':
   needRoleForPost(['Recruiter']);
   $applicationId=(int)($_POST['application_id']??0);
   $reviewId=(int)($_POST['review_id']??0);
   $reviewStatus=$_POST['review_status']??'Pending';
   $shortlist=$_POST['shortlist_status']??'Pending';
   $rating=(int)($_POST['rating']??0);
   $notes=trim($_POST['remarks']??'');
   if(!$applicationId||!in_array($reviewStatus,['Pending','Reviewed'],true)||!in_array($shortlist,['Pending','Shortlisted','Not shortlisted'],true)||$rating<1||$rating>5)throw new Exception('Select an application, valid statuses and a rating from 1 to 5.');
   $db=(new DBConn())->connect();$uid=(int)$_SESSION['user']['id'];$db->begin_transaction();
   try{
    $check=$db->prepare('SELECT u.name,j.title FROM applications a JOIN users u ON u.id=a.seeker_id JOIN jobs j ON j.id=a.job_id WHERE a.id=? AND j.recruiter_id=? FOR UPDATE');
    $check->bind_param('ii',$applicationId,$uid);$check->execute();$app=$check->get_result()->fetch_assoc();$check->close();
    if(!$app)throw new Exception('Application not found for your job posts.');
    if($reviewId){
     $reviewCheck=$db->prepare('SELECT id FROM applicant_reviews WHERE id=? AND recruiter_id=?');
     $reviewCheck->bind_param('ii',$reviewId,$uid);$reviewCheck->execute();$ownedReview=$reviewCheck->get_result()->fetch_assoc();$reviewCheck->close();
     if(!$ownedReview)throw new Exception('Applicant review not found for your account.');
    }else{
     $reviewCheck=$db->prepare('SELECT id FROM applicant_reviews WHERE application_id=? AND recruiter_id=? ORDER BY id DESC LIMIT 1');
     $reviewCheck->bind_param('ii',$applicationId,$uid);$reviewCheck->execute();$existingReview=$reviewCheck->get_result()->fetch_assoc();$reviewCheck->close();
     if($existingReview)$reviewId=(int)$existingReview['id'];
    }
    $legacyStatus=$shortlist;
    if($reviewId){
     $stmt=$db->prepare('UPDATE applicant_reviews SET application_id=?,candidate=?,position=?,rating=?,status=?,review_status=?,shortlist_status=?,notes=? WHERE id=? AND recruiter_id=?');
     $stmt->bind_param('ississssii',$applicationId,$app['name'],$app['title'],$rating,$legacyStatus,$reviewStatus,$shortlist,$notes,$reviewId,$uid);
    }else{
     $stmt=$db->prepare('INSERT INTO applicant_reviews(recruiter_id,application_id,candidate,position,rating,status,review_status,shortlist_status,notes) VALUES(?,?,?,?,?,?,?,?,?)');
     $stmt->bind_param('iississss',$uid,$applicationId,$app['name'],$app['title'],$rating,$legacyStatus,$reviewStatus,$shortlist,$notes);
    }
    if(!$stmt->execute())throw new Exception('Applicant review could not be saved.');
    $stmt->close();
    $applicationStatus=$shortlist==='Shortlisted'?'Shortlisted':($shortlist==='Not shortlisted'?'Rejected':($reviewStatus==='Reviewed'?'Reviewed':'Pending'));
    $statusUpdate=$db->prepare('UPDATE applications SET status=? WHERE id=?');
    $statusUpdate->bind_param('si',$applicationStatus,$applicationId);
    if(!$statusUpdate->execute())throw new Exception('Application status could not be synchronized.');
    $statusUpdate->close();
    $db->commit();$db->close();
   }catch(Throwable $e){$db->rollback();$db->close();throw $e;}
   $_SESSION['form_success']=$reviewId ? 'Applicant review saved successfully.' : 'Applicant review created successfully.';backTo('recruiter-applicants');

  case 'hr-interview': needRoleForPost(['HR Manager']);$uid=(int)$_SESSION['user']['id'];$id=(int)($_POST['id']??0);$args=[$id,$uid,trim($_POST['candidate']??''),trim($_POST['position']??''),$_POST['date']??'',$_POST['time']??'',$_POST['mode']??'In-person',trim($_POST['location']??''),$_POST['status']??'Scheduled'];if($args[2]===''||$args[3]===''||$args[4]===''||$args[5]==='')throw new Exception('Complete candidate, position, date and time.');if($id){if(!$portal->updateInterview($id,$uid,$args[2],$args[3],$args[4],$args[5],$args[6],$args[7],$args[8]))throw new Exception('Interview not found or unchanged.');}else{$portal->saveInterview($uid,$args[2],$args[3],$args[4],$args[5],$args[6],$args[7],$args[8]);}$_SESSION['form_success']='Interview schedule saved.';backTo($return);
  case 'hr-evaluation': needRoleForPost(['HR Manager']);$uid=(int)$_SESSION['user']['id'];$id=(int)($_POST['id']??0);$candidate=trim($_POST['candidate']??'');$position=trim($_POST['position']??'');$rating=(float)($_POST['rating']??$_POST['score']??0);$feedback=trim($_POST['feedback']??'');$result=trim($_POST['result']??$_POST['status']??'Reviewed');if($candidate===''||$position===''||$feedback===''||$rating<1||$rating>5)throw new Exception('Enter candidate, position, feedback and a rating from 1 to 5.');if($id){if(!$portal->updateEvaluation($id,$uid,$candidate,$position,$rating,$feedback,$result))throw new Exception('Evaluation not found or unchanged.');}else{$portal->saveEvaluation($uid,$candidate,$position,$rating,$feedback,$result);}$_SESSION['form_success']='Candidate evaluation saved.';backTo($return);
  case 'hr-hiring': needRoleForPost(['HR Manager']);$uid=(int)$_SESSION['user']['id'];$id=(int)($_POST['id']??0);$candidate=trim($_POST['candidate']??'');$position=trim($_POST['position']??'');$decision=trim($_POST['status']??$_POST['decision']??'Under Review');$offer=trim($_POST['offer_status']??$decision);$date=trim($_POST['date']??'');$notes=trim($_POST['notes']??'');if($candidate===''||$position==='')throw new Exception('Candidate and position are required.');if($id){if(!$portal->updateHiring($id,$uid,$candidate,$position,$decision,$offer,$date,$notes))throw new Exception('Hiring record not found or unchanged.');}else{$portal->saveHiring($uid,$candidate,$position,$decision,$offer,$date,$notes);}$_SESSION['form_success']='Hiring decision saved.';backTo($return);
  case 'recruiter-application-status':
   needRoleForPost(['Recruiter']);$status=$_POST['status']??'';if(!in_array($status,['Pending','Reviewed','Shortlisted','Rejected','Hired'],true))throw new Exception('Choose a valid application status.');if(!$portal->updateReviewStatus((int)($_POST['application_id']??0),(int)$_SESSION['user']['id'],$status))throw new Exception('Application not found for your job posts.');$_SESSION['form_success']='Application status saved.';backTo('recruiter-applicants');
  case 'recruiter-review-delete':
   needRoleForPost(['Recruiter']);if(!$portal->deleteReview((int)($_POST['review_id']??0),(int)$_SESSION['user']['id']))throw new Exception('Review not found.');$_SESSION['form_success']='Applicant review deleted.';backTo('recruiter-applicants');
  case 'hr-interview-delete': case 'hr-evaluation-delete': case 'hr-hiring-delete':
   needRoleForPost(['HR Manager']);$table=['hr-interview-delete'=>'interviews','hr-evaluation-delete'=>'evaluations','hr-hiring-delete'=>'hiring_decisions'][$type];if(!$portal->deleteOwnedRecord($table,(int)($_POST['record_id']??0),(int)$_SESSION['user']['id'],'hr_manager_id'))throw new Exception('Record not found.');$_SESSION['form_success']='Record deleted.';backTo($return);
  case 'job-seeker-action':
   needRoleForPost(['Job Seeker']);$uid=(int)$_SESSION['user']['id'];$db=(new DBConn())->connect();$action=$_POST['action']??'';
   if($action==='save-job'){$job=(int)($_POST['job_id']??0);$q=$db->prepare("INSERT IGNORE INTO saved_jobs(job_id,seeker_id) SELECT id,? FROM jobs WHERE id=? AND status='Open'");$q->bind_param('ii',$uid,$job);$q->execute();$ok=$q->affected_rows>0;$q->close();if(!$ok)throw new Exception('Job is unavailable or already saved.');}
   elseif($action==='apply-job'){$job=(int)($_POST['job_id']??0);$rid=(int)($_POST['resume_id']??0);$letter=trim($_POST['cover_letter']??'');$path=null;if($rid){$q=$db->prepare('SELECT file_path FROM resumes WHERE id=? AND user_id=?');$q->bind_param('ii',$rid,$uid);$q->execute();$r=$q->get_result()->fetch_assoc();$q->close();if(!$r)throw new Exception('Select one of your resumes.');$path=$r['file_path'];}$q=$db->prepare("INSERT INTO applications(job_id,seeker_id,resume_path,cover_letter,status) SELECT id,?,?,?,'Pending' FROM jobs WHERE id=? AND status='Open' ON DUPLICATE KEY UPDATE resume_path=VALUES(resume_path),cover_letter=VALUES(cover_letter),status='Pending'");$q->bind_param('issi',$uid,$path,$letter,$job);$q->execute();if(!$q->affected_rows)throw new Exception('This job is not open for applications.');$q->close();}
   elseif($action==='withdraw-application'){$id=(int)($_POST['record_id']??0);$q=$db->prepare("UPDATE applications SET status='Withdrawn' WHERE id=? AND seeker_id=? AND status<>'Withdrawn'");$q->bind_param('ii',$id,$uid);$q->execute();if(!$q->affected_rows)throw new Exception('Application not found.');$q->close();}
   elseif($action==='save-resume'){$id=(int)($_POST['record_id']??0);$title=trim($_POST['title']??'');$info=trim($_POST['information']??'');if($title===''||$info==='')throw new Exception('Resume title and information are required.');$path=null;if(isset($_FILES['resume_file'])&&$_FILES['resume_file']['error']!==UPLOAD_ERR_NO_FILE){$f=$_FILES['resume_file'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);$allowedTypes=['pdf'=>['application/pdf'],'doc'=>['application/msword','application/x-ole-storage'],'docx'=>['application/vnd.openxmlformats-officedocument.wordprocessingml.document','application/zip'],'txt'=>['text/plain']];if($f['error']!==UPLOAD_ERR_OK||$f['size']>5*1024*1024||!isset($allowedTypes[$ext])||!in_array($mime,$allowedTypes[$ext],true))throw new Exception('Resume file must be a valid PDF, DOC, DOCX or TXT file and up to 5 MB.');$dir=APP_ROOT.'/uploads/resumes';if(!is_dir($dir))mkdir($dir,0775,true);$file='resume_'.$uid.'_'.bin2hex(random_bytes(6)).'.'.$ext;if(!move_uploaded_file($f['tmp_name'],$dir.'/'.$file))throw new Exception('Resume upload failed.');$path='uploads/resumes/'.$file;}$id=(int)($_POST['record_id']??0);if($id){if($path){$q=$db->prepare('UPDATE resumes SET title=?,information=?,file_path=? WHERE id=? AND user_id=?');$q->bind_param('sssii',$title,$info,$path,$id,$uid);}else{$q=$db->prepare('UPDATE resumes SET title=?,information=? WHERE id=? AND user_id=?');$q->bind_param('ssii',$title,$info,$id,$uid);}}else{$q=$db->prepare('INSERT INTO resumes(user_id,title,information,file_path) VALUES(?,?,?,?)');$q->bind_param('isss',$uid,$title,$info,$path);}$q->execute();if(!$q->affected_rows)throw new Exception('Resume could not be saved.');$q->close();}
   elseif($action==='delete-resume'){$id=(int)($_POST['record_id']??0);$q=$db->prepare('DELETE FROM resumes WHERE id=? AND user_id=?');$q->bind_param('ii',$id,$uid);$q->execute();if(!$q->affected_rows)throw new Exception('Resume not found.');$q->close();}
   elseif($action==='update-saved'){$id=(int)($_POST['record_id']??0);$notes=trim($_POST['notes']??'');$priority=$_POST['priority']??'Medium';if(!in_array($priority,['Low','Medium','High'],true))throw new Exception('Invalid priority.');$q=$db->prepare('UPDATE saved_jobs SET notes=?,priority=? WHERE id=? AND seeker_id=?');$q->bind_param('ssii',$notes,$priority,$id,$uid);$q->execute();if(!$q->affected_rows)throw new Exception('Saved job not found or unchanged.');$q->close();}
   elseif($action==='remove-saved'){$id=(int)($_POST['record_id']??0);$q=$db->prepare('DELETE FROM saved_jobs WHERE id=? AND seeker_id=?');$q->bind_param('ii',$id,$uid);$q->execute();if(!$q->affected_rows)throw new Exception('Saved job not found.');$q->close();}
   else throw new Exception('Unknown Job Seeker action.');$db->close();$_SESSION['form_success']='Your changes have been saved.';backTo('job-seeker-dashboard');
  default: throw new Exception('Unknown form action.');
 }
}catch(Throwable $e){error_log('Form controller: '.$e->getMessage());$_SESSION['form_error']=$e instanceof mysqli_sql_exception ? 'Database operation failed. Check duplicate values, required fields and database setup.' : $e->getMessage();backTo($return);}

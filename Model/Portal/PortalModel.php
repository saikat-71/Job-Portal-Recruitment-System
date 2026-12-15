<?php
require_once __DIR__ . '/../../db/DBConn.php';
class PortalModel
{
    private function db(){ $d=new DBConn(); return $d->connect(); }
    public function rows($sql,$types='',...$params){$c=$this->db();$s=$c->prepare($sql);if($types!=='')$s->bind_param($types,...$params);$s->execute();$r=$s->get_result()->fetch_all(MYSQLI_ASSOC);$s->close();$c->close();return $r;}
    public function execute($sql,$types='',...$params){$c=$this->db();$s=$c->prepare($sql);if($types!=='')$s->bind_param($types,...$params);$ok=$s->execute();$id=$c->insert_id;$s->close();$c->close();return $ok ? ($id ?: true) : false;}
    public function exists($sql,$types='',...$params){$rows=$this->rows($sql,$types,...$params);return !empty($rows);}
    public function categories(){return $this->rows('SELECT * FROM job_categories ORDER BY category_name');}
    public function companies($userId=null){if($userId===null)return $this->rows('SELECT c.*,u.name AS recruiter_name FROM companies c JOIN users u ON u.id=c.user_id ORDER BY c.id DESC');return $this->rows('SELECT * FROM companies WHERE user_id=? ORDER BY id DESC','i',$userId);}
    public function jobs($userId=null,$openOnly=false){
        if($userId!==null)return $this->rows('SELECT j.*,c.company_name,cat.category_name FROM jobs j LEFT JOIN companies c ON c.id=j.company_id LEFT JOIN job_categories cat ON cat.id=j.category_id WHERE j.recruiter_id=? ORDER BY j.id DESC','i',$userId);
        if($openOnly)return $this->rows("SELECT j.*,c.company_name,cat.category_name FROM jobs j LEFT JOIN companies c ON c.id=j.company_id LEFT JOIN job_categories cat ON cat.id=j.category_id WHERE j.status='Open' ORDER BY j.created_at DESC");
        return $this->rows('SELECT j.*,c.company_name,cat.category_name,u.name AS recruiter_name FROM jobs j LEFT JOIN companies c ON c.id=j.company_id LEFT JOIN job_categories cat ON cat.id=j.category_id LEFT JOIN users u ON u.id=j.recruiter_id ORDER BY j.id DESC');
    }
    public function interviews($uid){return $this->rows('SELECT * FROM interviews WHERE hr_manager_id=? ORDER BY interview_date DESC','i',$uid);}
    public function evaluations($uid){return $this->rows('SELECT * FROM evaluations WHERE hr_manager_id=? ORDER BY id DESC','i',$uid);}
    public function hiring($uid){return $this->rows('SELECT * FROM hiring_decisions WHERE hr_manager_id=? ORDER BY id DESC','i',$uid);}
    public function reviews($uid){return $this->rows('SELECT * FROM applicant_reviews WHERE recruiter_id=? ORDER BY id DESC','i',$uid);}
    public function dashboardCounts(){
        $c=$this->db();$data=[];
        foreach(['users','jobs','job_categories','applications'] as $t){$r=$c->query("SELECT COUNT(*) AS total FROM `$t`");$data[$t]=(int)$r->fetch_assoc()['total'];}
        $r=$c->query("SELECT COUNT(*) AS total FROM users WHERE role='Recruiter'");$data['recruiters']=(int)$r->fetch_assoc()['total'];
        $r=$c->query("SELECT COUNT(*) AS total FROM users WHERE role='Job Seeker'");$data['seekers']=(int)$r->fetch_assoc()['total'];
        $r=$c->query('SELECT id,name,role,status FROM users ORDER BY created_at DESC LIMIT 5');$data['recent_users']=$r?$r->fetch_all(MYSQLI_ASSOC):[];
        $c->close();return $data;
    }
    public function createCategory($name,$description,$status){return $this->execute('INSERT INTO job_categories(category_name,description,status) VALUES(?,?,?)','sss',$name,$description,$status);}
    public function updateCategory($id,$name,$description,$status){if(!$this->exists('SELECT id FROM job_categories WHERE id=?','i',$id))return false;return $this->execute('UPDATE job_categories SET category_name=?,description=?,status=? WHERE id=?','sssi',$name,$description,$status,$id);}
    public function updateCategoryStatus($id,$status){if(!$this->exists('SELECT id FROM job_categories WHERE id=?','i',$id))return false;return $this->execute('UPDATE job_categories SET status=? WHERE id=?','si',$status,$id);}
    public function deleteCategory($id){if(!$this->exists('SELECT id FROM job_categories WHERE id=?','i',$id))return false;return $this->execute('DELETE FROM job_categories WHERE id=?','i',$id);}
    public function createJob($uid,$company,$category,$title,$location,$description,$requirements,$status){return $this->execute('INSERT INTO jobs(recruiter_id,company_id,category_id,title,location,description,requirements,status) VALUES(?,?,?,?,?,?,?,?)','iiisssss',$uid,$company,$category,$title,$location,$description,$requirements,$status);}
    public function deleteJob($id,$uid=null){
        // Delete linked reviews first; the database then cascades job applications.
        $c=$this->db();
        $c->begin_transaction();
        try{
            if($uid===null){$check=$c->prepare('SELECT id FROM jobs WHERE id=? FOR UPDATE');$check->bind_param('i',$id);}
            else{$check=$c->prepare('SELECT id FROM jobs WHERE id=? AND recruiter_id=? FOR UPDATE');$check->bind_param('ii',$id,$uid);}
            $check->execute();$found=$check->get_result()->fetch_assoc();$check->close();
            if(!$found){$c->rollback();$c->close();return false;}
            $removeReviews=$c->prepare('DELETE r FROM applicant_reviews r INNER JOIN applications a ON a.id=r.application_id WHERE a.job_id=?');
            $removeReviews->bind_param('i',$id);$removeReviews->execute();$removeReviews->close();
            if($uid===null){$delete=$c->prepare('DELETE FROM jobs WHERE id=?');$delete->bind_param('i',$id);}
            else{$delete=$c->prepare('DELETE FROM jobs WHERE id=? AND recruiter_id=?');$delete->bind_param('ii',$id,$uid);}
            $ok=$delete->execute();$deleted=$delete->affected_rows;$delete->close();
            if(!$ok||$deleted!==1){$c->rollback();$c->close();return false;}
            $c->commit();$c->close();return true;
        }catch(Throwable $e){$c->rollback();$c->close();throw $e;}
    }
    public function updateJobStatus($id,$status){if(!$this->exists('SELECT id FROM jobs WHERE id=?','i',$id))return false;return $this->execute('UPDATE jobs SET status=? WHERE id=?','si',$status,$id);}
    public function recruiterDashboard($uid){
        $c=$this->db();
        $d=[];
        $q=$c->prepare('SELECT COUNT(*) AS total FROM jobs WHERE recruiter_id=?');
        $q->bind_param('i',$uid);$q->execute();
        $d['jobs']=(int)$q->get_result()->fetch_assoc()['total'];$q->close();
        $q=$c->prepare("SELECT COUNT(*) AS total FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.recruiter_id=? AND a.status<>'Withdrawn'");
        $q->bind_param('i',$uid);$q->execute();
        $d['applications']=(int)$q->get_result()->fetch_assoc()['total'];$q->close();
        $q=$c->prepare("SELECT COUNT(*) AS total FROM applications a JOIN jobs j ON j.id=a.job_id WHERE j.recruiter_id=? AND a.status='Shortlisted'");
        $q->bind_param('i',$uid);$q->execute();
        $d['shortlisted']=(int)$q->get_result()->fetch_assoc()['total'];$q->close();
        $q=$c->prepare("SELECT a.id,a.status,a.applied_at,u.name AS applicant_name,j.title AS job_title FROM applications a JOIN users u ON u.id=a.seeker_id JOIN jobs j ON j.id=a.job_id WHERE j.recruiter_id=? AND a.status<>'Withdrawn' ORDER BY a.applied_at DESC LIMIT 5");
        $q->bind_param('i',$uid);$q->execute();
        $d['recent_applications']=$q->get_result()->fetch_all(MYSQLI_ASSOC);$q->close();
        $c->close();return $d;
    }

    public function saveCompany($uid,$name,$location,$info,$logo=null){if($logo){return $this->execute('INSERT INTO companies(user_id,company_name,company_location,company_information,company_logo) VALUES(?,?,?,?,?)','issss',$uid,$name,$location,$info,$logo);}return $this->execute('INSERT INTO companies(user_id,company_name,company_location,company_information) VALUES(?,?,?,?)','isss',$uid,$name,$location,$info);}
    public function deleteCompany($id,$uid){if(!$this->exists('SELECT id FROM companies WHERE id=? AND user_id=?','ii',$id,$uid))return false;return $this->execute('DELETE FROM companies WHERE id=? AND user_id=?','ii',$id,$uid);}
    public function updateCompany($id,$uid,$name,$location,$info,$logo=null){if(!$this->exists('SELECT id FROM companies WHERE id=? AND user_id=?','ii',$id,$uid))return false;if($logo)return $this->execute('UPDATE companies SET company_name=?,company_location=?,company_information=?,company_logo=? WHERE id=? AND user_id=?','ssssii',$name,$location,$info,$logo,$id,$uid);return $this->execute('UPDATE companies SET company_name=?,company_location=?,company_information=? WHERE id=? AND user_id=?','sssii',$name,$location,$info,$id,$uid);}
    public function saveInterview($uid,$candidate,$position,$date,$time,$mode,$location,$status){return $this->execute('INSERT INTO interviews(hr_manager_id,candidate,position,interview_date,interview_time,mode,location,status) VALUES(?,?,?,?,?,?,?,?)','isssssss',$uid,$candidate,$position,$date,$time,$mode,$location,$status);}
    public function saveEvaluation($uid,$candidate,$position,$score,$feedback,$status){return $this->execute('INSERT INTO evaluations(hr_manager_id,candidate,position,score,feedback,status) VALUES(?,?,?,?,?,?)','issdss',$uid,$candidate,$position,$score,$feedback,$status);}
    public function saveHiring($uid,$candidate,$position,$decision,$offer,$date,$notes){return $this->execute('INSERT INTO hiring_decisions(hr_manager_id,candidate,position,decision,offer_status,decision_date,notes) VALUES(?,?,?,?,?,?,?)','issssss',$uid,$candidate,$position,$decision,$offer,$date?:null,$notes);}
    public function saveReview($uid,$candidate,$position,$rating,$status,$notes){return $this->execute('INSERT INTO applicant_reviews(recruiter_id,candidate,position,rating,status,notes) VALUES(?,?,?,?,?,?)','ississ',$uid,$candidate,$position,$rating,$status,$notes);}

    public function applicationsForRecruiter($uid){return $this->rows('SELECT a.id,a.status,a.resume_path,a.cover_letter,a.applied_at,u.name AS applicant_name,u.email,j.title AS job_title FROM applications a JOIN users u ON u.id=a.seeker_id JOIN jobs j ON j.id=a.job_id WHERE j.recruiter_id=? ORDER BY a.applied_at DESC','i',$uid);}
    public function resumesForUser($uid){return $this->rows('SELECT * FROM resumes WHERE user_id=? ORDER BY id DESC','i',$uid);}
    public function applicationsForUser($uid){return $this->rows('SELECT a.*,j.title FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.seeker_id=? ORDER BY a.applied_at DESC','i',$uid);}
    public function savedJobsForUser($uid){return $this->rows('SELECT s.*,j.title,j.location,j.description FROM saved_jobs s JOIN jobs j ON j.id=s.job_id WHERE s.seeker_id=? ORDER BY s.saved_at DESC','i',$uid);}
    public function reportCounts(){
        $c=$this->db();$d=[];
        $queries=['users'=>'SELECT COUNT(*) n FROM users','recruiters'=>"SELECT COUNT(*) n FROM users WHERE role='Recruiter'",'seekers'=>"SELECT COUNT(*) n FROM users WHERE role='Job Seeker'",'jobs'=>'SELECT COUNT(*) n FROM jobs','categories'=>'SELECT COUNT(*) n FROM job_categories','applications'=>'SELECT COUNT(*) n FROM applications','open_jobs'=>"SELECT COUNT(*) n FROM jobs WHERE status='Open'",'pending_jobs'=>"SELECT COUNT(*) n FROM jobs WHERE status='Pending'",'draft_jobs'=>"SELECT COUNT(*) n FROM jobs WHERE status='Draft'",'closed_jobs'=>"SELECT COUNT(*) n FROM jobs WHERE status='Closed'",'reviewed_jobs'=>"SELECT COUNT(*) n FROM jobs WHERE status='Reviewed'"];
        foreach($queries as $k=>$q){$r=$c->query($q);$d[$k]=(int)$r->fetch_assoc()['n'];}$c->close();return $d;
    }

    public function reportDetails($type){
        $map=[
            'users'=>['Users','SELECT id,name,email,role,status,created_at FROM users ORDER BY created_at DESC'],
            'recruiters'=>['Recruiters',"SELECT id,name,email,status,created_at FROM users WHERE role='Recruiter' ORDER BY created_at DESC"],
            'seekers'=>['Job Seekers',"SELECT id,name,email,status,created_at FROM users WHERE role='Job Seeker' ORDER BY created_at DESC"],
            'jobs'=>['Job Posts','SELECT j.id,j.title,c.company_name,j.location,j.status,j.created_at FROM jobs j LEFT JOIN companies c ON c.id=j.company_id ORDER BY j.created_at DESC'],
            'open_jobs'=>['Open Jobs',"SELECT j.id,j.title,c.company_name,j.location,j.status,j.created_at FROM jobs j LEFT JOIN companies c ON c.id=j.company_id WHERE j.status='Open' ORDER BY j.created_at DESC"],
            'pending_jobs'=>['Pending Jobs',"SELECT j.id,j.title,c.company_name,j.location,j.status,j.created_at FROM jobs j LEFT JOIN companies c ON c.id=j.company_id WHERE j.status='Pending' ORDER BY j.created_at DESC"],
            'draft_jobs'=>['Draft Jobs',"SELECT j.id,j.title,c.company_name,j.location,j.status,j.created_at FROM jobs j LEFT JOIN companies c ON c.id=j.company_id WHERE j.status='Draft' ORDER BY j.created_at DESC"],
            'closed_jobs'=>['Closed Jobs',"SELECT j.id,j.title,c.company_name,j.location,j.status,j.created_at FROM jobs j LEFT JOIN companies c ON c.id=j.company_id WHERE j.status='Closed' ORDER BY j.created_at DESC"],
            'reviewed_jobs'=>['Reviewed Jobs',"SELECT j.id,j.title,c.company_name,j.location,j.status,j.created_at FROM jobs j LEFT JOIN companies c ON c.id=j.company_id WHERE j.status='Reviewed' ORDER BY j.created_at DESC"],
            'categories'=>['Categories','SELECT id,category_name,description,status,created_at FROM job_categories ORDER BY category_name'],
            'applications'=>['Applications','SELECT a.id,u.name AS applicant_name,u.email,j.title AS job_title,a.status,a.applied_at FROM applications a JOIN users u ON u.id=a.seeker_id JOIN jobs j ON j.id=a.job_id ORDER BY a.applied_at DESC']
        ];
        if(!isset($map[$type]))return ['title'=>'Select a report','rows'=>[]];
        return ['title'=>$map[$type][0],'rows'=>$this->rows($map[$type][1])];
    }
    public function deleteOwnedRecord($table,$id,$uid,$ownerColumn){$allowed=['interviews'=>['hr_manager_id'],'evaluations'=>['hr_manager_id'],'hiring_decisions'=>['hr_manager_id'],'applicant_reviews'=>['recruiter_id']];if(!isset($allowed[$table])||!in_array($ownerColumn,$allowed[$table],true))return false;if(!$this->exists("SELECT id FROM `$table` WHERE id=? AND `$ownerColumn`=?",'ii',$id,$uid))return false;return $this->execute("DELETE FROM `$table` WHERE id=? AND `$ownerColumn`=?",'ii',$id,$uid);}
    public function updateInterview($id,$uid,$candidate,$position,$date,$time,$mode,$location,$status){if(!$this->exists('SELECT id FROM interviews WHERE id=? AND hr_manager_id=?','ii',$id,$uid))return false;return $this->execute('UPDATE interviews SET candidate=?,position=?,interview_date=?,interview_time=?,mode=?,location=?,status=? WHERE id=? AND hr_manager_id=?','sssssssii',$candidate,$position,$date,$time,$mode,$location,$status,$id,$uid);}
    public function updateEvaluation($id,$uid,$candidate,$position,$score,$feedback,$status){if(!$this->exists('SELECT id FROM evaluations WHERE id=? AND hr_manager_id=?','ii',$id,$uid))return false;return $this->execute('UPDATE evaluations SET candidate=?,position=?,score=?,feedback=?,status=? WHERE id=? AND hr_manager_id=?','ssdssii',$candidate,$position,$score,$feedback,$status,$id,$uid);}
    public function updateHiring($id,$uid,$candidate,$position,$decision,$offer,$date,$notes){if(!$this->exists('SELECT id FROM hiring_decisions WHERE id=? AND hr_manager_id=?','ii',$id,$uid))return false;return $this->execute('UPDATE hiring_decisions SET candidate=?,position=?,decision=?,offer_status=?,decision_date=?,notes=? WHERE id=? AND hr_manager_id=?','ssssssii',$candidate,$position,$decision,$offer,$date?:null,$notes,$id,$uid);}
    public function updateJob($id,$uid,$company,$category,$title,$location,$description,$requirements,$status){
        // Include recruiter_id in the update so another Recruiter's job cannot be changed.
        if(!$this->exists('SELECT id FROM jobs WHERE id=? AND recruiter_id=?','ii',$id,$uid))return false;return $this->execute('UPDATE jobs SET company_id=?,category_id=?,title=?,location=?,description=?,requirements=?,status=? WHERE id=? AND recruiter_id=?','iisssssii',$company,$category,$title,$location,$description,$requirements,$status,$id,$uid);}
    public function updateReviewStatus($id,$uid,$status){
        $c=$this->db();$c->begin_transaction();
        try{
            $check=$c->prepare('SELECT a.id FROM applications a JOIN jobs j ON j.id=a.job_id WHERE a.id=? AND j.recruiter_id=? FOR UPDATE');
            $check->bind_param('ii',$id,$uid);$check->execute();$found=$check->get_result()->fetch_assoc();$check->close();
            if(!$found){$c->rollback();$c->close();return false;}
            $update=$c->prepare('UPDATE applications SET status=? WHERE id=?');
            $update->bind_param('si',$status,$id);$ok=$update->execute();$update->close();
            if(!$ok){$c->rollback();$c->close();return false;}
            $review=$c->prepare("UPDATE applicant_reviews SET status=?,shortlist_status=CASE WHEN ?='Shortlisted' THEN 'Shortlisted' WHEN ?='Rejected' THEN 'Not shortlisted' ELSE 'Pending' END,review_status=CASE WHEN ? IN ('Reviewed','Shortlisted','Rejected','Hired') THEN 'Reviewed' ELSE 'Pending' END WHERE application_id=? AND recruiter_id=?");
            $review->bind_param('ssssii',$status,$status,$status,$status,$id,$uid);
            $review->execute();$review->close();
            $c->commit();$c->close();return true;
        }catch(Throwable $e){$c->rollback();$c->close();throw $e;}
    }

    public function deleteReview($id,$uid){if(!$this->exists('SELECT id FROM applicant_reviews WHERE id=? AND recruiter_id=?','ii',$id,$uid))return false;return $this->execute('DELETE FROM applicant_reviews WHERE id=? AND recruiter_id=?','ii',$id,$uid);}
}

<?php
// Model: validates submitted form data. Database saving/authentication is Part 2.
class ValidationModel
{
    private $errors = [];

    private function required($data, $field, $label)
    {
        if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
            $this->errors[] = $label . ' is required.';
            return false;
        }
        return true;
    }

    private function validEmail($data, $field = 'email')
    {
        if ($this->required($data, $field, 'Email')) {
            if (!filter_var(trim($data[$field]), FILTER_VALIDATE_EMAIL)) {
                $this->errors[] = 'Please enter a valid email address.';
            }
        }
    }

    private function validPassword($data, $field = 'password')
    {
        if ($this->required($data, $field, 'Password')) {
            if (strlen($data[$field]) < 8) {
                $this->errors[] = 'Password must contain at least 8 characters.';
            }
        }
    }

    private function matchPasswords($data, $first, $second)
    {
        if (isset($data[$first], $data[$second]) && $data[$first] !== $data[$second]) {
            $this->errors[] = 'Password and confirm password do not match.';
        }
    }

    public function validate($type, $data, $files = [])
    {
        $this->errors = [];
        switch ($type) {
            case 'login':
                $this->validEmail($data);
                $this->validPassword($data);
                if (isset($data['role']) && $data['role'] !== '' && !in_array($data['role'], ['Admin','Recruiter','Job Seeker','HR Manager'], true)) $this->errors[] = 'Please select a valid account role.';
                break;
            case 'register':
                foreach (['name'=>'Full name','contact'=>'Contact number','gender'=>'Gender','dob'=>'Date of birth','address'=>'Address','role'=>'Role'] as $field=>$label) $this->required($data,$field,$label);
                $this->validEmail($data);
                $this->validPassword($data);
                $this->matchPasswords($data, 'password', 'confirm_password');
                if (!empty($data['contact']) && !preg_match('/^[0-9+() .-]{7,20}$/', $data['contact'])) $this->errors[] = 'Contact number format is invalid.';
                if (!empty($data['dob']) && strtotime($data['dob']) > time()) $this->errors[] = 'Date of birth cannot be in the future.';
                if (!in_array($data['role'] ?? '', ['Admin','Job Seeker','Recruiter','HR Manager'], true)) $this->errors[] = 'Please select a valid registration role.';
                break;
            case 'reset-password':
                $this->validEmail($data);
                $this->validPassword($data, 'new_password');
                $this->matchPasswords($data, 'new_password', 'confirm_password');
                break;
            case 'profile-update':
                foreach (['name'=>'Name','gender'=>'Gender','dob'=>'Date of birth','contact'=>'Contact number','address'=>'Address'] as $field=>$label) $this->required($data,$field,$label);
                if (!empty($data['contact']) && !preg_match('/^[0-9+() .-]{7,20}$/', $data['contact'])) $this->errors[] = 'Contact number format is invalid.';
                if (!empty($data['dob']) && strtotime($data['dob']) > time()) $this->errors[] = 'Date of birth cannot be in the future.';
                $this->validateImage($files, 'profile_picture');
                break;
            case 'password-change':
                $this->validPassword($data, 'current_password');
                $this->validPassword($data, 'new_password');
                $this->required($data, 'confirm_password', 'Confirm password');
                $this->matchPasswords($data, 'new_password', 'confirm_password');
                if (($data['current_password'] ?? '') === ($data['new_password'] ?? '') && !empty($data['new_password'])) $this->errors[] = 'New password must be different from current password.';
                break;
            case 'account-delete':
                $this->validPassword($data, 'password');
                break;
            case 'admin-user':
                foreach (['name'=>'Name','role'=>'Role','status'=>'Status'] as $field=>$label) $this->required($data,$field,$label);
                $this->validEmail($data);
                $this->validPassword($data);
                break;
            case 'admin-category':
                $this->required($data, 'categoryname', 'Category name');
                $this->required($data, 'description', 'Description');
                $this->required($data, 'status', 'Status');
                if (strlen($data['categoryname'] ?? '') > 100) $this->errors[] = 'Category name cannot exceed 100 characters.';
                break;
            case 'hr-interview':
                foreach (['candidate'=>'Candidate name','position'=>'Job title','date'=>'Interview date','time'=>'Interview time','mode'=>'Interview type','status'=>'Status'] as $field=>$label) $this->required($data,$field,$label);
                if (!empty($data['date']) && strtotime($data['date']) < strtotime(date('Y-m-d'))) $this->errors[] = 'Interview date cannot be in the past.';
                if (!empty($data['location']) && filter_var($data['location'], FILTER_VALIDATE_URL) === false && preg_match('/^https?:/i', $data['location'])) $this->errors[] = 'Meeting link is not a valid URL.';
                break;
            case 'hr-evaluation':
                foreach (['candidate'=>'Candidate name','position'=>'Job position','rating'=>'Interview rating','feedback'=>'Interview feedback'] as $field=>$label) $this->required($data,$field,$label);
                if (isset($data['rating']) && !in_array((string)$data['rating'], ['1','2','3','4','5'], true)) $this->errors[] = 'Rating must be between 1 and 5.';
                break;
            case 'hr-hiring':
                foreach (['candidate'=>'Candidate name','position'=>'Job position','status'=>'Hiring status'] as $field=>$label) $this->required($data,$field,$label);
                break;
            case 'recruiter-job':
                foreach (['company_id'=>'Company','category_id'=>'Job category','title'=>'Job title','location'=>'Job location','status'=>'Job status','description'=>'Job description'] as $field=>$label) $this->required($data,$field,$label);
                if (strlen($data['title'] ?? '') > 120) $this->errors[] = 'Job title cannot exceed 120 characters.';
                break;
            case 'recruiter-review':
                foreach (['application_id'=>'Application','review_status'=>'Review status','shortlist_status'=>'Shortlist status'] as $field=>$label) $this->required($data,$field,$label);
                break;
            case 'recruiter-company':
                $this->required($data, 'company_name', 'Company name');
                $this->required($data, 'company_location', 'Company location');
                $this->validateImage($files, 'company_logo');
                break;
            case 'recruiter-job-delete':
            case 'recruiter-review-delete':
            case 'recruiter-company-delete':
                if ($type === 'recruiter-job-delete') $this->required($data, 'job_id', 'Job ID');
                if ($type === 'recruiter-review-delete') $this->required($data, 'review_id', 'Review ID');
                if ($type === 'recruiter-company-delete') $this->required($data, 'company_id', 'Company ID');
                break;
            default:
                // Unknown forms are not silently accepted.
                $this->errors[] = 'This form is not configured for PHP validation yet.';
        }
        return $this->errors;
    }

    private function validateImage($files, $field)
    {
        if (!isset($files[$field]) || $files[$field]['error'] === UPLOAD_ERR_NO_FILE) return;
        $file = $files[$field];
        if ($file['error'] !== UPLOAD_ERR_OK) { $this->errors[] = 'Image upload failed.'; return; }
        if ($file['size'] > 2 * 1024 * 1024) $this->errors[] = 'Image size must be 2 MB or less.';
        $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
        $mime = function_exists('mime_content_type') ? mime_content_type($file['tmp_name']) : $file['type'];
        if (!in_array($mime, $allowed, true)) $this->errors[] = 'Only JPG, PNG, GIF or WEBP images are allowed.';
    }
}

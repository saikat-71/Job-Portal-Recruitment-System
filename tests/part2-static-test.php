<?php
$root=dirname(__DIR__);$checks=['db/DBConn.php','db/setup.sql','Model/User/UserModel.php','Model/Portal/PortalModel.php','Controller/Authentication/auth.php','Controller/Forms/formController.php','Controller/Authentication/logoutController.php','Controller/Navigation/PageController.php','setup-admin.php'];
$failed=[];foreach($checks as $file){if(!is_file($root.'/'.$file))$failed[]='Missing '.$file;}
$sql=file_get_contents($root.'/db/setup.sql');foreach(['users','remember_tokens','job_categories','companies','jobs','applications','saved_jobs','interviews','evaluations','hiring_decisions','applicant_reviews','system_reports'] as $table){if(strpos($sql,'CREATE TABLE IF NOT EXISTS '.$table)===false)$failed[]='Missing table '.$table;}
if($failed){echo "FAILED\n".implode("\n",$failed)."\n";exit(1);}echo "Part 2 static checks passed: ".count($checks)." required files and 12 database tables found.\n";

<?php
// Run: php tests/validation-test.php
require_once __DIR__ . '/../Model/Validation/ValidationModel.php';
$model = new ValidationModel();
$uniqueEmail = 'validation-' . bin2hex(random_bytes(5)) . '@invalid.test';
$validRegistration = ['name'=>'Account Holder','email'=>$uniqueEmail,'contact'=>'1234567','gender'=>'Other','dob'=>'2000-01-01','address'=>'Location','role'=>'Job Seeker','password'=>'valid-pass-phrase','confirm_password'=>'valid-pass-phrase'];
$invalidRegistration = $validRegistration;
$invalidRegistration['confirm_password'] = 'different-pass-phrase';
$tests = [
    ['login rejects malformed email', 'login', ['email'=>'not-an-email','password'=>'valid-pass-phrase'], true],
    ['login accepts valid form fields', 'login', ['email'=>$uniqueEmail,'password'=>'valid-pass-phrase'], false],
    ['registration detects password mismatch', 'register', $invalidRegistration, true],
    ['registration accepts valid required fields', 'register', $validRegistration, false],
    ['HR rating must be within range', 'hr-evaluation', ['candidate'=>'Candidate','position'=>'Position','rating'=>'8','feedback'=>'Feedback'], true],
    ['category requires description', 'admin-category', ['categoryname'=>'Category','status'=>'Active'], true],
    ['job post requires title', 'recruiter-job', ['company_id'=>'1','category_id'=>'1','location'=>'Location','status'=>'Open','description'=>'Description'], true],
];
$passed = 0;
foreach ($tests as $test) {
    $errors = $model->validate($test[1], $test[2]);
    $failed = !empty($errors);
    $ok = ($failed === $test[3]);
    echo ($ok ? 'PASS' : 'FAIL') . ' - ' . $test[0] . PHP_EOL;
    if (!$ok) echo '  ' . implode('; ', $errors) . PHP_EOL;
    if ($ok) $passed++;
}
echo PHP_EOL . $passed . '/' . count($tests) . ' tests passed.' . PHP_EOL;
exit($passed === count($tests) ? 0 : 1);

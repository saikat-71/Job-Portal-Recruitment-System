<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../Authentication/auth.php';
restoreRememberedLogin();
require_once __DIR__ . '/../../db/DBConn.php';
requireRole(['Recruiter']);
$applicationId = (int)($_GET['application_id'] ?? 0);
$recruiterId = (int)$_SESSION['user']['id'];
if ($applicationId < 1) { http_response_code(400); exit('Invalid application.'); }
try {
    $db = (new DBConn())->connect();
    $stmt = $db->prepare('SELECT a.resume_path, u.name FROM applications a JOIN jobs j ON j.id=a.job_id JOIN users u ON u.id=a.seeker_id WHERE a.id=? AND j.recruiter_id=? LIMIT 1');
    $stmt->bind_param('ii', $applicationId, $recruiterId);
    $stmt->execute();
    $record = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $db->close();
    if (!$record || empty($record['resume_path'])) { http_response_code(404); exit('Resume not found.'); }
    $relative = str_replace('\\', '/', $record['resume_path']);
    if (strpos($relative, 'uploads/resumes/') !== 0 || strpos($relative, '..') !== false) { http_response_code(403); exit('Access denied.'); }
    $base = realpath(APP_ROOT . '/uploads/resumes');
    $file = realpath(APP_ROOT . '/' . $relative);
    if (!$base || !$file || strpos($file, $base . DIRECTORY_SEPARATOR) !== 0 || !is_file($file)) { http_response_code(404); exit('Resume file is unavailable.'); }
    $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mimeTypes = ['pdf'=>'application/pdf','doc'=>'application/msword','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document','txt'=>'text/plain'];
    if (!isset($mimeTypes[$extension])) { http_response_code(415); exit('Unsupported resume format.'); }
    $downloadName = 'applicant-resume-' . $applicationId . '.' . $extension;
    header('Content-Type: ' . $mimeTypes[$extension]);
    header('Content-Length: ' . filesize($file));
    header('Content-Disposition: attachment; filename="' . $downloadName . '"');
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store, max-age=0');
    header('Pragma: no-cache');
    readfile($file);
    exit;
} catch (Throwable $e) {
    error_log('Resume download: ' . $e->getMessage());
    http_response_code(500);
    exit('Could not download the resume.');
}

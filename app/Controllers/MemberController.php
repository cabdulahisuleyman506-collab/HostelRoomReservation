<?php

declare(strict_types=1);

require_once PROJECT_ROOT . '/app/Models/Member.php';
require_once PROJECT_ROOT . '/app/Core/LoginRateLimiter.php';
if (empty($_SESSION['member_csrf'])) $_SESSION['member_csrf']=bin2hex(random_bytes(32));
$memberErrors=[]; $memberFieldErrors=[]; $memberValues=['name'=>'','email'=>''];
$memberSignedIn=isset($_SESSION['member_id']) && is_int($_SESSION['member_id']) && $_SESSION['member_id']>0;
$memberFlash=$_SESSION['member_flash'] ?? null; unset($_SESSION['member_flash']);
$method=$_SERVER['REQUEST_METHOD'];
if (!in_array($method,['GET','POST'],true)) { http_response_code(405);header('Allow: GET, POST');exit('Method not allowed.'); }
if (in_array($page,['member-dashboard','member-cancel','member-logout'],true) && !$memberSignedIn) { header('Location: '.url('member-login'),true,303);exit; }
if (in_array($page,['member-cancel','member-logout'],true) && $method !== 'POST') { http_response_code(405);header('Allow: POST');exit('Method not allowed.'); }
if ($method==='POST' && !hash_equals($_SESSION['member_csrf'],input($_POST,'csrf_token'))) { http_response_code(403);$page='member-csrf-error';$title='Form expired'; }
elseif ($page==='member-logout') {
    unset($_SESSION['member_id'], $_SESSION['member_csrf'], $_SESSION['member_flash'], $_SESSION['reservation_reference']);
    if (!session_regenerate_id(true)) { http_response_code(503);exit('Sign-out is temporarily unavailable.'); }
    header('Location: '.url('home'),true,303);exit;
} elseif ($memberSignedIn && in_array($page,['member-login','member-register'],true)) { header('Location: '.url('member-dashboard'),true,303);exit; }
else {
    try {
        $memberModel=new Member(Database::connect(require PROJECT_ROOT . '/config/database.php'));
        if ($page==='member-register' && $method==='POST') {
            $memberValues['name']=input($_POST,'name');
            $memberValues['email']=strtolower(input($_POST,'email'));
            $password=isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
            $confirmation=isset($_POST['password_confirmation']) && is_string($_POST['password_confirmation']) ? $_POST['password_confirmation'] : '';
            if ($memberValues['name']==='' || mb_strlen($memberValues['name'])>120) $memberFieldErrors['name']='Enter a name of up to 120 characters.';
            if (!filter_var($memberValues['email'], FILTER_VALIDATE_EMAIL) || strlen($memberValues['email'])>190) $memberFieldErrors['email']='Enter a valid email address.';
            if (strlen($password)<12 || strlen($password)>72 || str_contains($password,"\0")) $memberFieldErrors['password']='Use a password of 12 to 72 bytes.';
            if ($password==='' || !hash_equals($password,$confirmation)) $memberFieldErrors['password_confirmation']='Passwords do not match.';
            if (!$memberFieldErrors) {
                try {
                    $memberId=$memberModel->register($memberValues['name'],$memberValues['email'],$password);
                    if (!session_regenerate_id(true)) throw new RuntimeException('Session regeneration failed.');
                    $_SESSION['member_id']=$memberId;$_SESSION['member_csrf']=bin2hex(random_bytes(32));
                    header('Location: '.url('member-dashboard'),true,303);exit;
                } catch (PDOException $error) {
                    if ((int)($error->errorInfo[1] ?? 0)===1062) $memberFieldErrors['email']='An account with that email already exists.';
                    else throw $error;
                }
            }
        }
        if ($page==='member-login' && $method==='POST') {
            $memberValues['email']=strtolower(input($_POST,'email'));
            $password=isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
            $retry=LoginRateLimiter::consume('member',$_SERVER['REMOTE_ADDR'] ?? '');
            if ($retry>0) { http_response_code(429);header('Retry-After: '.$retry);$memberErrors[]='Too many sign-in attempts. Please try again later.'; }
            else {
                $memberId=strlen($memberValues['email'])<=190 && strlen($password)<=4096 ? $memberModel->authenticate($memberValues['email'],$password) : null;
                if ($memberId===null) $memberErrors[]='Invalid email or password.';
                else {
                    if (!session_regenerate_id(true)) throw new RuntimeException('Session regeneration failed.');
                    $_SESSION['member_id']=$memberId;$_SESSION['member_csrf']=bin2hex(random_bytes(32));
                    header('Location: '.url('member-dashboard'),true,303);exit;
                }
            }
        }
        if (in_array($page,['member-dashboard','member-cancel'],true)) {
            $memberId=(int)$_SESSION['member_id'];
            $member=$memberModel->find($memberId);
            if (!$member) { unset($_SESSION['member_id']);header('Location: '.url('member-login'),true,303);exit; }
            if ($page==='member-cancel') {
                $id=filter_var(input($_POST,'id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>4294967295]]);
                if ($id===false || !$memberModel->cancelPending($memberId,$id)) $_SESSION['member_flash']='The request could not be cancelled. Only your pending requests can be cancelled.';
                else $_SESSION['member_flash']='Your pending request was cancelled.';
                header('Location: '.url('member-dashboard'),true,303);exit;
            }
            $memberReservations=$memberModel->reservations($memberId);
        }
    } catch (Throwable $error) {
        $code=$error instanceof PDOException && isset($error->errorInfo[1]) && is_numeric($error->errorInfo[1]) ? (string)$error->errorInfo[1] : 'unavailable';
        @error_log(date('c').' Member operation failed; driver code: '.$code.PHP_EOL,3,PROJECT_ROOT.'/storage/logs/database.log');
        http_response_code(503);$page='member-error';$title='Account temporarily unavailable';
    }
}
require PROJECT_ROOT . '/app/Views/layouts/main.php';

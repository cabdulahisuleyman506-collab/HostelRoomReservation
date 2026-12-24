<?php

declare(strict_types=1);

require_once PROJECT_ROOT . '/app/models/adminmanager.php';
require_once PROJECT_ROOT . '/app/core/loginratelimiter.php';
require_once PROJECT_ROOT . '/app/core/roomupload.php';
if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
$adminErrors = [];
$adminFieldErrors = [];
$flash = $_SESSION['admin_flash'] ?? null;
unset($_SESSION['admin_flash']);
$adminSignedIn = isset($_SESSION['admin_id']) && is_int($_SESSION['admin_id']) && $_SESSION['admin_id'] > 0;
$method = $_SERVER['REQUEST_METHOD'];
if ($page !== 'admin-login' && !$adminSignedIn) {
    header('Location: ' . url('admin-login'), true, 303); exit;
}
if ($method !== 'GET' && $method !== 'POST') { http_response_code(405); header('Allow: GET, POST'); exit('Method not allowed.'); }
if ($method === 'POST' && !hash_equals($_SESSION['admin_csrf'], input($_POST, 'csrf_token'))) {
    http_response_code(403); $adminErrors[] = 'Your form expired. Please try again.'; $method = 'INVALID';
}
if ($page === 'admin-logout' && $method === 'GET') { http_response_code(405); header('Allow: POST'); exit('Method not allowed.'); }
if ($page === 'admin-logout' && $method === 'POST') {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params=session_get_cookie_params();
        setcookie(session_name(), '', ['expires'=>time()-3600,'path'=>$params['path'],'domain'=>$params['domain'],'secure'=>$params['secure'],'httponly'=>$params['httponly'],'samesite'=>$params['samesite']]);
    }
    session_destroy(); header('Location: ' . url('admin-login'), true, 303); exit;
}
if ($page === 'admin-login' && $adminSignedIn) { header('Location: ' . url('admin-dashboard'), true, 303); exit; }
$admin = null;
try {
    if ($method !== 'INVALID') {
        $admin = new AdminManager(Database::connect(require PROJECT_ROOT . '/config/config.php'));
        if ($adminSignedIn && !$admin->exists($_SESSION['admin_id'])) {
            unset($_SESSION['admin_id'], $_SESSION['admin_csrf']);
            if (!session_regenerate_id(true)) throw new RuntimeException('Session regeneration failed.');
            header('Location: ' . url('admin-login'), true, 303); exit;
        }
        if ($page === 'admin-login' && $method === 'POST') {
            $username=input($_POST, 'username'); $password=isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
            $retry=LoginRateLimiter::consume('admin', $_SERVER['REMOTE_ADDR'] ?? '');
            if ($retry > 0) { http_response_code(429); header('Retry-After: '.$retry); $adminErrors[]='Too many sign-in attempts. Please try again later.'; }
            else {
                $adminId=mb_strlen($username) <= 80 && strlen($password) <= 4096 ? $admin->authenticate($username, $password) : null;
                if ($adminId === null) { $adminErrors[]='Invalid username or password.'; }
                else {
                    if (!session_regenerate_id(true)) throw new RuntimeException('Session regeneration failed.');
                    $_SESSION['admin_id']=$adminId; $_SESSION['admin_csrf']=bin2hex(random_bytes(32));
                    header('Location: ' . url('admin-dashboard'), true, 303); exit;
                }
            }
        }
        if ($page === 'admin-dashboard') $dashboard=$admin->dashboard();
        if ($page === 'admin-rooms') $adminRooms=$admin->rooms();
        if ($page === 'admin-room') {
            $idValue = $method === 'POST' ? input($_POST, 'id') : input($_GET, 'id');
            $id = $idValue === '' ? null : filter_var($idValue, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1,'max_range'=>4294967295]]);
            if ($id === false) throw new AdminNotFound('Room not found.');
            $existing = $id === null ? null : $admin->room($id);
            if ($id !== null && !$existing) throw new AdminNotFound('Room not found.');
            $roomValues = $existing ?? ['name'=>'','room_type'=>'','description'=>'','capacity'=>'1','price_per_night'=>'0.00','image_path'=>'','is_active'=>1];
            if ($method === 'POST') {
                $action=input($_POST,'action');
                if ($action === 'delete' && $id !== null) {
                    $admin->deleteRoom($id); $_SESSION['admin_flash']='Room deleted.'; header('Location: '.url('admin-rooms'),true,303); exit;
                }
                if ($action !== 'save') throw new AdminConflict('Invalid room action.');
                foreach (['name','room_type','description','capacity','price_per_night','image_path'] as $key) $roomValues[$key]=input($_POST,$key);
                $activeValue = input($_POST, 'is_active');
                $roomValues['is_active'] = $activeValue === '1' ? 1 : 0;
                if (!in_array($activeValue, ['', '1'], true)) $adminErrors[] = 'Invalid room status.';
                if ($roomValues['name']==='' || mb_strlen($roomValues['name'])>100) $adminFieldErrors['name']='Enter a name of up to 100 characters.';
                if ($roomValues['room_type']==='' || mb_strlen($roomValues['room_type'])>50) $adminFieldErrors['room_type']='Enter a type of up to 50 characters.';
                if ($roomValues['description']==='' || strlen($roomValues['description'])>65535) $adminFieldErrors['description']='Enter a description within 65,535 bytes.';
                if (!ctype_digit($roomValues['capacity']) || (int)$roomValues['capacity']<1 || (int)$roomValues['capacity']>255) $adminFieldErrors['capacity']='Enter a capacity from 1 to 255.';
                if (!preg_match('/^(?:0|[1-9][0-9]{0,7})(?:\.[0-9]{1,2})?$/D',$roomValues['price_per_night'])) $adminFieldErrors['price_per_night']='Enter a non-negative price with at most two decimal places.';
                $image=$roomValues['image_path'];
                $existingUpload = $existing && $image === ($existing['image_path'] ?? null) && preg_match('~^/photo\.php\?file=[a-f0-9]{48}\.(?:jpg|png)$~D', $image);
                if ($image!=='' && !$existingUpload && (strlen($image)>255 || !preg_match('~^/assets/images/(?:rooms/|amenities/|details/)?[A-Za-z0-9_-]+\.(?:webp|png|jpe?g)$~iD',$image) || !is_file(PROJECT_ROOT.'/public'.$image))) $adminFieldErrors['image_path']='Use the path of an existing local image.';
                if (!$adminFieldErrors && !$adminErrors) {
                    $newUpload = null;
                    try {
                        if (isset($_FILES['photo']) && ($_FILES['photo']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                            $newUpload = RoomUpload::store($_FILES['photo']);
                            $roomValues['image_path'] = $newUpload;
                        }
                        $admin->saveRoom($id,$roomValues); $_SESSION['admin_flash']='Room saved.'; header('Location: '.url('admin-rooms'),true,303); exit;
                    } catch (InvalidArgumentException $error) { $adminFieldErrors['photo']=$error->getMessage(); }
                    catch (Throwable $error) {
                        if ($newUpload !== null) @unlink(PROJECT_ROOT . '/storage/uploads/' . substr($newUpload, strlen('/photo.php?file=')));
                        if ($error instanceof PDOException && (int)($error->errorInfo[1] ?? 0)===1062) $adminFieldErrors['name']='A room with that name already exists.'; else throw $error;
                    }
                }
            }
        }
        if ($page === 'admin-requests') {
            $search=input($_GET,'q'); $status=input($_GET,'status');
            if (mb_strlen($search)>120 || !in_array($status,['','pending','approved','rejected','cancelled'],true)) { $adminErrors[]='Invalid search or status filter.'; $shownRequests=[]; }
            else $shownRequests=$admin->requests($search,$status);
        }
        if ($page === 'admin-request') {
            $idValue = $method === 'POST' ? input($_POST,'id') : input($_GET,'id');
            $id=filter_var($idValue,FILTER_VALIDATE_INT,['options'=>['min_range'=>1,'max_range'=>4294967295]]);
            if ($id===false || !($selected=$admin->request($id))) throw new AdminNotFound('Request not found.');
            if ($method === 'POST') {
                $newStatus=input($_POST,'status');
                if (!in_array($newStatus,['approved','rejected','cancelled'],true)) throw new AdminConflict('Select a valid status.');
                $admin->changeStatus($id,$newStatus); $_SESSION['admin_flash']='Reservation status updated.'; header('Location: '.url('admin-request',['id'=>$id]),true,303); exit;
            }
        }
    }
} catch (AdminConflict $error) {
    $adminErrors[]=$error->getMessage();
} catch (AdminNotFound $error) {
    http_response_code(404); $page='admin-not-found'; $title='Not found';
} catch (Throwable $error) {
    $code=$error instanceof PDOException && isset($error->errorInfo[1]) && is_numeric($error->errorInfo[1]) ? (string)$error->errorInfo[1] : 'unavailable';
    @error_log(date('c').' Admin operation failed; driver code: '.$code.PHP_EOL,3,PROJECT_ROOT.'/storage/logs/database.log');
    http_response_code(503); $page='admin-error'; $title='Admin temporarily unavailable';
}
// Invalid CSRF requests do not render forms with uninitialized data.
if ($method === 'INVALID') { $page='admin-csrf-error'; $title='Form expired'; }
require PROJECT_ROOT . '/app/views/layouts/main.php';

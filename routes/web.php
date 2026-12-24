<?php

declare(strict_types=1);

function e($value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $page, array $params = []): string { return '/index.php?' . http_build_query(['page' => $page] + $params); }
function input(array $source, string $key, string $default = ''): string { return isset($source[$key]) && is_string($source[$key]) ? trim($source[$key]) : $default; }
function fieldError(array $errors, string $key): string { return isset($errors[$key]) ? '<span class="field-error">' . e($errors[$key]) . '</span>' : ''; }
require_once PROJECT_ROOT . '/app/core/stay.php';

$rooms = json_decode((string) file_get_contents(PROJECT_ROOT . '/app/data/rooms.json'), true, 512, JSON_THROW_ON_ERROR);
$roomMap = array_column($rooms, null, 'id');
$requests = [
 ['id'=>'HV-1042', 'guest'=>'Alex Morgan', 'room'=>'Private Double', 'stay'=>'12–15 May', 'guests'=>2, 'status'=>'Pending'],
 ['id'=>'HV-1043', 'guest'=>'Sam Taylor', 'room'=>'Social Dorm', 'stay'=>'18–20 May', 'guests'=>3, 'status'=>'Pending'],
 ['id'=>'HV-1044', 'guest'=>'Jamie Lee', 'room'=>'Solo Single', 'stay'=>'21–23 May', 'guests'=>1, 'status'=>'Approved'],
];
$pages = ['home'=>'Home', 'rooms'=>'Rooms', 'room'=>'Room details', 'booking'=>'Request a stay', 'result'=>'Request confirmation', 'about'=>'About & contact', 'member-register'=>'Create account', 'member-login'=>'Member sign-in', 'member-dashboard'=>'My reservations', 'member-cancel'=>'Cancel request', 'member-logout'=>'Sign out', 'admin-login'=>'Admin sign-in', 'admin-logout'=>'Sign out', 'admin-dashboard'=>'Dashboard', 'admin-rooms'=>'Room management', 'admin-room'=>'Room editor', 'admin-requests'=>'Reservations', 'admin-request'=>'Reservation details'];
$page = input($_GET, 'page', 'home');
if (!isset($pages[$page])) { http_response_code(404); $page = 'not-found'; }
$title = $pages[$page] ?? 'Page not found';
$isAdmin = str_starts_with($page, 'admin-');
$isMemberPage = str_starts_with($page, 'member-');
ini_set('session.use_strict_mode', '1');
$sessionDir = PROJECT_ROOT . '/storage/sessions';
if ((!is_dir($sessionDir) && !@mkdir($sessionDir, 0700, true) && !is_dir($sessionDir)) || !is_writable($sessionDir)) {
    @error_log(date('c') . ' Session storage unavailable' . PHP_EOL, 3, PROJECT_ROOT . '/storage/logs/database.log');
    http_response_code(503);
    exit('The reservation service is temporarily unavailable.');
}
session_save_path($sessionDir);
// Railway terminates HTTPS before forwarding requests to Apache.
$secureCookie = strtolower(Env::get('APP_ENV')) === 'production' || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_set_cookie_params(['httponly'=>true, 'secure'=>$secureCookie, 'samesite'=>'Lax', 'path'=>'/']);
if (!@session_start()) {
    @error_log(date('c') . ' Session startup failed' . PHP_EOL, 3, PROJECT_ROOT . '/storage/logs/database.log');
    http_response_code(503);
    exit('The reservation service is temporarily unavailable.');
}
header('Cache-Control: no-store, private');
if (empty($_SESSION['booking_csrf'])) $_SESSION['booking_csrf'] = bin2hex(random_bytes(32));
if ($isAdmin) {
    require PROJECT_ROOT . '/app/controllers/admincontroller.php';
    return;
}
if ($isMemberPage) {
    require PROJECT_ROOT . '/app/controllers/membercontroller.php';
    return;
}
$roomId = $page === 'booking' && $_SERVER['REQUEST_METHOD'] === 'POST'
    ? input($_POST, 'room') : input($_GET, 'id', $isAdmin ? 'private' : '');
$room = $roomMap[$roomId] ?? null;
$type = input($_GET, 'type');
$guests = input($_GET, 'guests');
$checkin = input($_GET, 'checkin');
$checkout = input($_GET, 'checkout');
$searchError = '';
$nights = null;
if ($checkin !== '' || $checkout !== '') {
    $nights = Stay::nights($checkin, $checkout);
    if ($nights === null) $searchError = 'Choose a valid check-in date today or later and a later check-out date.';
}
$roomTypes = [];
$filtered = [];
if (in_array($page, ['home', 'rooms', 'room', 'booking'], true)) {
    try {
        require_once PROJECT_ROOT . '/app/models/room.php';
        $pdo = Database::connect(require PROJECT_ROOT . '/config/config.php');
        $repository = new Room($pdo);
        if ($page === 'home') {
            $rooms = $repository->active('', null, 3);
        } elseif ($page === 'rooms') {
            $roomTypes = $repository->types();
            $validGuests = $guests === '' || (ctype_digit($guests) && (int) $guests >= 1 && (int) $guests <= 255);
            $filtered = $validGuests && $searchError === '' ? $repository->active($type, $guests === '' ? null : (int) $guests, null, $nights === null ? null : $checkin, $nights === null ? null : $checkout) : [];
            if ($nights !== null) foreach ($filtered as &$item) { $item['nights'] = $nights; $item['total'] = Stay::total((string)$item['price'], $nights); } unset($item);
        } elseif ($page === 'room') {
            $id = filter_var($roomId, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1, 'max_range'=>4294967295]]);
            $room = $id === false ? null : $repository->findActive($id);
            if (!$room) { http_response_code(404); $page = 'not-found'; $title = 'Room not found'; }
        } else {
            $rooms = $repository->active();
            $roomMap = array_column($rooms, null, 'id');
            if ($roomId === '' && $rooms) $roomId = $rooms[0]['id'];
            $room = $roomMap[$roomId] ?? null;
            if (!$rooms) { $page = 'no-rooms'; $title = 'No rooms available'; }
            elseif (!$room && $_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(404); $page = 'not-found'; $title = 'Room not found'; }
            elseif (!$room) $room = $rooms[0];
        }
    } catch (Throwable $error) {
        $code = $error instanceof PDOException && isset($error->errorInfo[1]) && is_numeric($error->errorInfo[1]) ? (string) $error->errorInfo[1] : 'unavailable';
        @error_log(date('c') . ' Room database operation failed; driver code: ' . $code . PHP_EOL, 3, PROJECT_ROOT . '/storage/logs/database.log');
        http_response_code(503);
        $page = 'database-error';
        $title = 'Rooms temporarily unavailable';
    }
}
$fieldErrors = [];
$errors = [];
$values = ['name'=>'', 'email'=>'', 'phone'=>'', 'checkin'=>$nights !== null ? $checkin : '', 'checkout'=>$nights !== null ? $checkout : '', 'guests'=>'1', 'notes'=>''];
$confirmationReference = $page === 'result' ? ($_SESSION['reservation_reference'] ?? null) : null;
if ($page === 'booking' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) $values[$key] = input($_POST, $key, $value);
    $submittedToken = input($_POST, 'csrf_token');
    if ($submittedToken === '' || !hash_equals($_SESSION['booking_csrf'], $submittedToken)) {
        http_response_code(403);
        $errors[] = 'Your form expired. Please try again.';
    }
    if (!isset($roomMap[$roomId])) $fieldErrors['room'] = 'Please choose an available room.';
    if ($values['name'] === '' || mb_strlen($values['name']) > 120) $fieldErrors['name'] = 'Enter a name of up to 120 characters.';
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || strlen($values['email']) > 190) $fieldErrors['email'] = 'Enter a valid email address.';
    if (mb_strlen($values['phone']) > 30) $fieldErrors['phone'] = 'Enter a phone number of up to 30 characters.';
    if (mb_strlen($values['notes']) > 500) $fieldErrors['notes'] = 'Enter a special request of up to 500 characters.';
    $validDate = static function (string $date): bool { $d = DateTimeImmutable::createFromFormat('!Y-m-d', $date); return $d !== false && $d->format('Y-m-d') === $date; };
    if (!$validDate($values['checkin']) || $values['checkin'] < date('Y-m-d')) $fieldErrors['checkin'] = 'Choose a valid check-in date today or later.';
    if (!$validDate($values['checkout']) || !$validDate($values['checkin']) || $values['checkout'] <= $values['checkin']) $fieldErrors['checkout'] = 'Choose a check-out date after check-in.';
    if (!ctype_digit($values['guests']) || (int)$values['guests'] < 1 || !$room || (int)$values['guests'] > $room['capacity']) $fieldErrors['guests'] = 'Choose a guest count within the room capacity.';
    if (!$errors && !$fieldErrors) {
        try {
            require_once PROJECT_ROOT . '/app/models/reservation.php';
            $memberId = isset($_SESSION['member_id']) && is_int($_SESSION['member_id']) && $_SESSION['member_id'] > 0 ? $_SESSION['member_id'] : null;
            $reference = (new Reservation($pdo))->create((int) $roomId, $values, $memberId);
            $_SESSION['reservation_reference'] = $reference;
            $_SESSION['booking_csrf'] = bin2hex(random_bytes(32));
            header('Location: ' . url('result'), true, 303);
            exit;
        } catch (ReservationConflict $error) {
            $fieldErrors['checkin'] = 'These dates overlap another request. Please choose different dates.';
        } catch (ReservationRoomUnavailable $error) {
            $fieldErrors['room'] = 'This room is no longer available for that guest count.';
        } catch (Throwable $error) {
            $code = $error instanceof PDOException && isset($error->errorInfo[1]) && is_numeric($error->errorInfo[1]) ? (string) $error->errorInfo[1] : 'unavailable';
            @error_log(date('c') . ' Reservation database operation failed; driver code: ' . $code . PHP_EOL, 3, PROJECT_ROOT . '/storage/logs/database.log');
            http_response_code(503);
            $errors[] = 'We could not submit your request right now. Please try again.';
        }
    }
}
$stayNights = Stay::nights($values['checkin'], $values['checkout']);
$stayTotal = $stayNights !== null && $room ? Stay::total((string)$room['price'], $stayNights) : null;
require PROJECT_ROOT . '/app/views/layouts/main.php';

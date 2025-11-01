<?php


session_start();
header('Content-Type: application/json');


include __DIR__ . '/../pages/connection.php';



$SOCKET_SECRET = 'myVerySecretKey_987';


if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Not authenticated']);
    exit;
}

$username = $_SESSION['username'];
$current_user_q = mysqli_query($conn, "SELECT id FROM user_info WHERE username = '".mysqli_real_escape_string($conn, $username)."' LIMIT 1");
if (!$current_user_q || mysqli_num_rows($current_user_q) == 0) {
    echo json_encode(['success' => false, 'error' => 'User not found']);
    exit;
}
$current_user_row = mysqli_fetch_assoc($current_user_q);
$current_user_id = (int)$current_user_row['id'];

$capsule_id = isset($_POST['capsule_id']) ? intval($_POST['capsule_id']) : (isset($_GET['capsule_id']) ? intval($_GET['capsule_id']) : 0);
if ($capsule_id <= 0) {
    echo json_encode(['success' => false, 'error' => 'Invalid capsule id']);
    exit;
}


$capsule_q = mysqli_query($conn, "SELECT `username` FROM `capsules` WHERE `id` = $capsule_id LIMIT 1");
if (!$capsule_q || mysqli_num_rows($capsule_q) == 0) {
    echo json_encode(['success' => false, 'error' => 'Capsule not found']);
    exit;
}
$capsule_row = mysqli_fetch_assoc($capsule_q);
$owner_username = $capsule_row['username'];

$owner_q = mysqli_query($conn, "SELECT id FROM user_info WHERE username = '".mysqli_real_escape_string($conn, $owner_username)."' LIMIT 1");
if (!$owner_q || mysqli_num_rows($owner_q) == 0) {
    echo json_encode(['success' => false, 'error' => 'Capsule owner not found']);
    exit;
}
$owner_row = mysqli_fetch_assoc($owner_q);
$owner_id = (int)$owner_row['id'];


if ($owner_id == $current_user_id) {
    
}


$check_sql = "
SELECT r.id FROM rooms r
JOIN participants p1 ON p1.room_id = r.id AND p1.user_id = $current_user_id
JOIN participants p2 ON p2.room_id = r.id AND p2.user_id = $owner_id
LIMIT 1
";
$existing = mysqli_query($conn, $check_sql);
if ($existing && mysqli_num_rows($existing) > 0) {
    $r = mysqli_fetch_assoc($existing);
    $room_id = (int)$r['id'];
} else {
  
    $insert_room = "INSERT INTO rooms (room_type, capsule_id) VALUES ('capsule', $capsule_id)";
    if (!mysqli_query($conn, $insert_room)) {
        echo json_encode(['success' => false, 'error' => 'Could not create room: '.mysqli_error($conn)]);
        exit;
    }
    $room_id = (int)mysqli_insert_id($conn);

    
    $iq1 = "INSERT INTO participants (room_id, user_id) VALUES ($room_id, $current_user_id)";
    $iq2 = "INSERT INTO participants (room_id, user_id) VALUES ($room_id, $owner_id)";
   
    @mysqli_query($conn, $iq1);
    @mysqli_query($conn, $iq2);
}


$token = hash_hmac('sha256', $current_user_id . ':' . $room_id, $SOCKET_SECRET);

// $socket_url = 'http://localhost:3000';
$socket_url = 'http://' . $_SERVER['SERVER_NAME'] . ':3000';


echo json_encode([
    'success' => true,
    'room_id' => $room_id,
    'user_id' => $current_user_id,
    'token' => $token,
    'socket_url' => $socket_url
]);
exit;

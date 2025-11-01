<?php
session_start();
include __DIR__ . '/../pages/connection.php';
$room_id = intval($_GET['room']);
$username = $_SESSION['username'];
$res = mysqli_query($conn,"SELECT id FROM user_info WHERE username='".mysqli_real_escape_string($conn,$username)."' LIMIT 1");
$user = mysqli_fetch_assoc($res);
$user_id = (int)$user['id'];
mysqli_query($conn,"UPDATE participants SET last_read=NOW() WHERE room_id=$room_id AND user_id=$user_id");
http_response_code(204);

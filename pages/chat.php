<?php
$title = "Keepers | Emberkeep";
include 'header.php';
include 'connection.php';

$room_id = isset($_GET['room']) ? intval($_GET['room']) : 0;
$token   = isset($_GET['token']) ? $_GET['token'] : '';
$uid     = isset($_GET['uid']) ? intval($_GET['uid']) : 0;

// mark messages as read for this user
mysqli_query(
  $conn,
  "UPDATE participants 
   SET last_read = NOW()   
   WHERE room_id = $room_id AND user_id = {$row['id']}"
);

// find the other participant
$other_q = mysqli_query($conn, "
  SELECT u.id, u.username, u.profile_pic
  FROM participants p
  JOIN user_info u ON u.id = p.user_id
  WHERE p.room_id = $room_id AND p.user_id != {$row['id']}
  LIMIT 1
");
$other = mysqli_fetch_assoc($other_q);
$other_username = $other ? $other['username'] : $username; // fallback
$other_pic = $other ? $other['profile_pic'] : $row['profile_pic'];
?>

<?php include __DIR__ . '/chat.html'; ?>

<script>
window.__CHAT_INIT = {
  room_id: <?php echo json_encode($room_id); ?>,
  user_id: <?php echo json_encode($uid); ?>,
  token: <?php echo json_encode($token); ?>,
  // socket_url: "http://localhost:3000",
  
  socket_url: "http://<?php echo $_SERVER['SERVER_NAME']; ?>:3000",  // <-- comma here
  other_username: <?php echo json_encode($other_username); ?>,
  other_pic: <?php echo json_encode($other_pic); ?>
};
</script>


<script src="https://cdn.socket.io/4.6.1/socket.io.min.js"></script>
<script src="../js/chat.js"></script>

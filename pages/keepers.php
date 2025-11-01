<?php
$title = "Keepers | Emberkeep";
include 'header.php';
include 'connection.php';

$current_user_id = $row['id'];


$rooms_q = mysqli_query($conn, "
SELECT r.id AS room_id
FROM rooms r
JOIN participants p ON p.room_id = r.id
WHERE p.user_id = $current_user_id 
ORDER BY r.created_at DESC
");

$keepers = [];

while ($r = mysqli_fetch_assoc($rooms_q)) {
    $room_id = (int) $r['room_id'];


    $other = null;
    $other_q = mysqli_query($conn, "
    SELECT u.id, u.username, u.profile_pic
    FROM participants p
    JOIN user_info u ON u.id = p.user_id
    WHERE p.room_id = $room_id AND p.user_id != $current_user_id
    LIMIT 1
");
    if ($other_q && mysqli_num_rows($other_q) > 0) {
        $other = mysqli_fetch_assoc($other_q);
    } else {

        $other = [
            'id' => $current_user_id,
            'username' => $username,
            'profile_pic' => $row['profile_pic']
        ];
    }


    $last_msg = null;
    $msg_q = mysqli_query($conn, "
    SELECT content, created_at, sender_id
    FROM messages
    WHERE room_id = $room_id
    ORDER BY created_at DESC
    LIMIT 1
");
    if ($msg_q && mysqli_num_rows($msg_q) > 0) {
        $last_msg = mysqli_fetch_assoc($msg_q);
    }



    $unread = 0;
    $lr_q = mysqli_query($conn, "SELECT last_read FROM participants WHERE room_id=$room_id AND user_id=$current_user_id LIMIT 1");
    $lr = mysqli_fetch_assoc($lr_q);
    if ($lr && $lr['last_read'] != null) {
        $unread_q = mysqli_query($conn, "
            SELECT COUNT(*) AS c FROM messages
            WHERE room_id=$room_id AND sender_id!=$current_user_id AND created_at > '{$lr['last_read']}'
        ");
        $unread_row = mysqli_fetch_assoc($unread_q);
        $unread = (int) $unread_row['c'];
    }

    $keepers[] = [
        'room_id' => $room_id,
        'user_id' => $other['id'],
        'username' => $other['username'],
        'profile_pic' => $other['profile_pic'],
        'last_msg' => $last_msg ? $last_msg['content'] : '',
        'last_time' => $last_msg ? $last_msg['created_at'] : '',
        'unread' => $unread
    ];

}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Keepers</title>
    <link rel="stylesheet" href="../css/kp.css">
    <style>


    </style>
</head>

<body>
    <main>
        <div class="keepers-container">
            <h1 class="capsule mb-5 mt-5">Your Keepers</h1>
            <?php if (count($keepers) > 0): ?>
                <?php foreach ($keepers as $k):
                    $SOCKET_SECRET = 'myVerySecretKey_987';
                    $token = hash_hmac('sha256', $current_user_id . ':' . $k['room_id'], $SOCKET_SECRET);
                    $chat_url = "chat.php?room={$k['room_id']}&token=$token&uid=$current_user_id";

                    // Add class for new messages
                    $row_class = $k['unread'] > 0 ? 'new-message' : '';
                    ?>
                    <div class="keeper-row <?php echo $row_class; ?>" onclick="window.location.href='<?php echo $chat_url; ?>'">
                        <img class="keeper-pic" src="../Assets/profile-pics/<?php echo htmlspecialchars($k['profile_pic']); ?>"
                            alt="<?php echo htmlspecialchars($k['username']); ?>'s profile picture">
                        <div class="keeper-info">
                            <div class="keeper-name"><?php echo htmlspecialchars($k['username']); ?></div>
                            <div class="keeper-lastmsg">
                                <?php echo htmlspecialchars($k['last_msg'] ? $k['last_msg'] : 'Start a conversation...'); ?>
                            </div>
                        </div>
                        <?php if ($k['unread'] > 0): ?>
                            <div class="keeper-unread"><?php echo $k['unread']; ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i>💬</i>
                    <p>You don't have any conversations yet</p>
                    <p>Start chatting with other users to see your keepers here!</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
    <script>
        // Add subtle animation when page loads
        document.addEventListener('DOMContentLoaded', function () {
            const rows = document.querySelectorAll('.keeper-row');
            rows.forEach((row, index) => {
                row.style.opacity = '0';
                row.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    row.style.opacity = '1';
                    row.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>

</html>

<?php include 'footer.php'; ?>
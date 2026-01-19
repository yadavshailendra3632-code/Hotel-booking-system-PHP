<?php
require('admin/inc/db.config.php');
require('admin/inc/essentials.php');

if(isset($_GET['email']) && isset($_GET['token'])) {
    $email = $_GET['email'];
    $token = $_GET['token'];

    // Check if email and token match
    $u_exist = select("SELECT * FROM `user_cred` WHERE `email`=? AND `token`=? LIMIT 1", [$email, $token], "ss");

    if(mysqli_num_rows($u_exist) == 1) {
        $u_fetch = mysqli_fetch_assoc($u_exist);

        if($u_fetch['is_verified'] == 0) {
            // Update verification status
            $update = mysqli_query($con, "UPDATE `user_cred` SET `is_verified`=1 WHERE `id`='$u_fetch[id]'");

            if($update) {
                echo "<script>
                    alert('Email verification successful! You can now login.');
                    window.location.href='index.php';
                </script>";
            } else {
                echo "<script>
                    alert('Email verification failed! Server down.');
                    window.location.href='index.php';
                </script>";
            }
        } else {
            echo "<script>
                alert('Email already verified! You can now login.');
                window.location.href='index.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Invalid link!');
            window.location.href='index.php';
        </script>";
    }
} else {
    echo "<script>
        alert('Invalid parameters!');
        window.location.href='index.php';
    </script>";
}
?>

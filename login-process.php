<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "codelab";

    $conn = mysqli_connect($servername, $username, $password, $dbname);

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $userid = $_POST['userId'];

    $passcode = md5($_POST['passcode']);

    if(!empty($userid) && !empty($passcode)) {
        $sql = "SELECT * FROM users WHERE userid='$userid' AND passcode='$passcode'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            session_start();
            $_SESSION['userid'] = $userid;
            header("Location: list-users.php?page=1");
            exit();
        } else {
            header("Location: login.php?error=Invalid credentials");
            exit();
        }
    } else {
        header("Location: login.php");
        exit();
    }
?>
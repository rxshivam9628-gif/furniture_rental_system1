<?php
include('connection.php');
if (isset($_POST['sign_in'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM signup1 WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        
        if (password_verify($password, $row['password'])) {
                session_start();
                $_SESSION['loggedin'] = true;
                $_SESSION['email'] = $email;
                header("Location: home.php");
            exit();
        } else {
            echo '<script>
                alert("Login failed. Invalid username or password!!");
                window.location.href = "login.php";
            </script>';
        }
    } else {
        echo '<script>
            alert("Login failed. Invalid username or password!!");
            window.location.href = "login.php";
        </script>';
    }
}
?>

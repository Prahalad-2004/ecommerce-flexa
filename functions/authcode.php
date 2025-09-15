<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
// include('../config/dbcon.php');
include(__DIR__ . '/../config/dbcon.php');

include('myFunction.php');


if (isset($_POST['register_btn'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $cpassword = mysqli_real_escape_string($con, $_POST['cpassword']);

    $check_email_query = "SELECT email FROM users WHERE email='$email'";
    $check_email_query_run = mysqli_query($con, $check_email_query);

    if (mysqli_num_rows($check_email_query_run) > 0) {
        $_SESSION['message'] = "Email already registered";
        header('Location:../register.php');
        exit();
    } else {

        if ($password === $cpassword) {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $query = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$hashedPassword')";
            $query_run = mysqli_query($con, $query);

            if ($query_run) {
                redirect("../login.php","Registered successfully");
                // $_SESSION['message'] = "Registered successfully";
                // header("Location: ../login.php");
                exit();
            } else {
                redirect("../register.php","Something went wrong during registration!");
                exit();
            }
        } else {
            redirect("../register.php","Passwords do not match.");
            exit();
        }
    }
} else if (isset($_POST['login_btn'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $login_query = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $login_query_run = mysqli_query($con, $login_query);

    if (mysqli_num_rows($login_query_run) > 0) {
        $userdata = mysqli_fetch_assoc($login_query_run);


        if (password_verify($password, $userdata['password'])) {
            $_SESSION['auth'] = true;
            $role_as = $userdata['role_as'];
            // $userdata = mysqli_fetch_array($login_query_run);
            // $userid = $userdata['id'];
            // $username = $userdata['name'];
            // $useremail = $userdata['email'];
            // $role_as = $userdata['role_as'];



            $_SESSION['auth_user'] = [
                'user_id' => $userdata['id'],
                'name' => $userdata['name'],
                'email' => $userdata['email']
            ];

            $_SESSION['role_as'] = $role_as;

            if ($role_as == 1) {
                redirect("../admin/index.php","Welcome To Dashboard.");
                exit();
            } else {
                redirect("../index.php","Logged In Successfully.");
                exit();
            }
        } else {
            redirect("../login.php","Invalid Password.");
            exit();
        }
    } else {
        redirect("../login.php","Email not found.");
        exit();
    }
}

?>

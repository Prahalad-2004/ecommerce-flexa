<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
} 
include('../functions/myFunction.php')  ;

if (isset($_SESSION['auth'])) {


    if ($_SESSION['role_as'] != 1) {
        redirect('../index.php', 'You are not authorized to access this page.');
        // $_SESSION['message'] = "You are not authorized to access this page.";
        // header('Location: ../index.php');
        exit;
        
    }
} else {
    redirect('../login.php', 'Login to continue.');
    // $_SESSION['message'] = "";
    // header('Location: ../login.php');
    exit;
   
}

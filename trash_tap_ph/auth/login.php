<?php
session_start();
require_once(__DIR__ . "/../config/db.php");

$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = 'client';



    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if($user){

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];

            if($user['role'] == "admin"){
                header("Location: ../admin/dashboard.php");
                exit;
            }
            elseif($user['role'] == "business"){
                header("Location: ../business/dashboard.php");
                exit;
            }
            else{
                header("Location: ../client/dashboard.php");
                exit;
            }

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Account not found.";
    }
}
?>
<link rel="stylesheet" href="../assets/css/style.css">

<div class="app">

<div class="header-green">
    <h2>Sign In</h2>
    <img src = "../assets/images/icons/Garbage_Disposal.jpg" alt="Logo" class="logo">
</div>

<div class="content">

<div class="card">

<form method="POST" action="login.php">

<input type="email" name="email" placeholder="Email Address" required style="width:100%; padding:12px; border-radius:20px; margin-bottom:15px; border:1px solid #ddd;">

<input type="password" name="password" placeholder="Password" required style="width:100%; padding:12px; border-radius:20px; margin-bottom:15px; border:1px solid #ddd;">

<button class="btn">Sign In</button>
</form>

</div>

</div>

</div>

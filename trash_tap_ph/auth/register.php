<link rel="stylesheet" href="../assets/css/style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
session_start();
require_once(__DIR__ . "/../config/db.php");

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = 'client'; // default role

    // 1️⃣ Check if email already exists
    $checkStmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        $error = "Email already registered.";
    } else {

        // 2️⃣ HASH the password (THIS IS THE KEY 🔑)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // 3️⃣ Insert user
        $stmt = $conn->prepare(
            "INSERT INTO users (email, password, role) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $email, $hashedPassword, $role);

        if ($stmt->execute()) {
            $success = "Registration successful. You can now log in.";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<div class="app">

    <div class="header">
    </div>

    <div class="content">


        <div class="card">
            <h1>Sign Up</h1>
             <div class="arrow-back" onclick="window.location.href='login.php'">&#8592;</div>

            <form method="POST">

                <div class="input-group">
                    <input name="name" placeholder="Full Name" required>
                </div>

                <div class="input-group">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="input-group">
                    <input name="phone" placeholder="Phone Number">
                </div>

                <div class="input-group">
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <div class="input-group">
                    <select name="role">
                        <option value="client">Client</option>
                        <option value="business">Business Partnerships</option>
                    </select>
                </div>

                <button class="btn">Sign Up</button>

            </form>

            <div class="link">
                Already have an account?
                <a href="login.php">Sign In</a>
            </div>

        </div>

    </div>

</div>

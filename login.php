<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

        $error = "Please enter a valid email and password.";

    } else {

        try {

            // CREATE CUSTOMER LOGIN HISTORY TABLE
            $conn->exec("
                CREATE TABLE IF NOT EXISTS customer_login_logs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    customer_name VARCHAR(150) NOT NULL,
                    email VARCHAR(150) NOT NULL,
                    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");

            // CHECK CUSTOMER DETAILS
            $stmt = $conn->prepare(
                "SELECT id, full_name, email, password
                 FROM users
                 WHERE email = :email
                 LIMIT 1"
            );

            $stmt->execute([":email" => $email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user["password"])) {

                // SAVE LOGIN HISTORY
                $log = $conn->prepare(
                    "INSERT INTO customer_login_logs
                    (user_id, customer_name, email)
                    VALUES (:user_id, :customer_name, :email)"
                );

                $log->execute([
                    ":user_id" => $user["id"],
                    ":customer_name" => $user["full_name"],
                    ":email" => $user["email"]
                ]);

                // START CUSTOMER SESSION
                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_name"] = $user["full_name"];
                $_SESSION["user_email"] = $user["email"];

                header("Location: customer-dashboard.php");
                exit;

            } else {

                $error = "Incorrect email or password.";

            }

        } catch (PDOException $e) {

            error_log("Customer Login Error: " . $e->getMessage());
            $error = "Something went wrong. Please try again.";

        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0}

body{
    font-family:'DM Sans',sans-serif;
    background:#faf6ef;
    color:#34251e;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:30px
}

.container{
    display:grid;
    grid-template-columns:1fr 1fr;
    max-width:1000px;
    width:100%;
    background:white;
    box-shadow:0 15px 55px #34251e15
}

.visual{
    min-height:620px;
    background:
    linear-gradient(#24170a20,#24170a65),
    url('https://images.unsplash.com/photo-1721103418939-5112f0ccfac8?auto=format&fit=crop&w=1200&q=85')
    center/cover;
    display:flex;
    align-items:flex-end;
    padding:45px;
    color:white
}

.visual h1{
    font-family:'Playfair Display',serif;
    font-size:43px;
    font-weight:500;
    line-height:1.2
}

.visual p{
    font-size:13px;
    margin-top:15px;
    line-height:1.8
}

.form-area{
    padding:55px 50px;
    display:flex;
    flex-direction:column;
    justify-content:center
}

.logo{
    text-align:center;
    font-family:'Playfair Display',serif;
    font-size:29px;
    letter-spacing:4px;
    margin-bottom:35px
}

.logo span{color:#b58a50}

h2{
    text-align:center;
    font-family:'Playfair Display',serif;
    font-size:32px;
    font-weight:500
}

.sub{
    text-align:center;
    color:#8b8075;
    font-size:12px;
    margin:10px 0 30px
}

label{
    font-size:11px;
    display:block;
    margin:18px 0 8px;
    color:#55483c
}

input{
    width:100%;
    padding:14px;
    border:1px solid #e5dbcf;
    outline:none;
    font-family:inherit;
    font-size:13px;
    background:#fffdfa
}

input:focus{border-color:#b58a50}

.password-wrap{position:relative}

.password-wrap input{padding-right:65px}

.show{
    position:absolute;
    right:12px;
    top:14px;
    border:0;
    background:none;
    color:#a77b43;
    font-size:11px;
    cursor:pointer
}

.forgot{
    text-align:right;
    margin-top:12px;
    font-size:11px
}

a{
    color:#a77b43;
    text-decoration:none
}

button.login{
    width:100%;
    padding:15px;
    background:#a77b43;
    color:white;
    border:0;
    margin-top:25px;
    letter-spacing:2px;
    cursor:pointer
}

button.login:hover{background:#78532d}

.bottom{
    text-align:center;
    font-size:12px;
    margin-top:25px;
    color:#81766c
}

.back{
    text-align:center;
    margin-top:25px;
    font-size:12px
}

.error{
    background:#fff0ed;
    color:#a32c22;
    padding:12px;
    margin-bottom:15px;
    font-size:12px;
    text-align:center;
    border:1px solid #f1c5bd
}

@media(max-width:750px){
    .container{grid-template-columns:1fr}
    .visual{min-height:250px}
    .form-area{padding:40px 25px}
}
</style>
</head>

<body>

<div class="container">

    <div class="visual">
        <div>
            <h1>Welcome Back.</h1>
            <p>Your favourite designs and beautiful collections are waiting for you.</p>
        </div>
    </div>

    <div class="form-area">

        <div class="logo">TANISHQ<span>.</span></div>

        <h2>Welcome Back</h2>

        <p class="sub">Sign in to your jewellery account.</p>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <label>EMAIL ADDRESS</label>

            <input type="email"
                   name="email"
                   placeholder="Enter your email"
                   value="<?= htmlspecialchars($_POST["email"] ?? "", ENT_QUOTES, 'UTF-8') ?>"
                   autocomplete="email"
                   required>

            <label>PASSWORD</label>

            <div class="password-wrap">

                <input type="password"
                       name="password"
                       id="password"
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       required>

                <button type="button"
                        class="show"
                        onclick="togglePassword()">SHOW</button>

            </div>

            <div class="forgot">
                <a href="forgot-password.php">Forgot Password?</a>
            </div>

            <button type="submit" class="login">LOGIN</button>

        </form>

        <div class="bottom">
            New to TANISHQ?
            <a href="register.php">Create Account</a>
        </div>

        <div class="back">
            <a href="index.php">← Back to Homepage</a>
        </div>

    </div>

</div>

<script>
function togglePassword(){

    const password = document.getElementById('password');
    const button = document.querySelector('.show');

    if(password.type === 'password'){
        password.type = 'text';
        button.textContent = 'HIDE';
    }else{
        password.type = 'password';
        button.textContent = 'SHOW';
    }
}
</script>

</body>
</html>

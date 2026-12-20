<?php
session_start();
require_once "config.php";

$message = "";
$messageType = "";

$firstName = "";
$lastName = "";
$email = "";
$phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstName = trim($_POST["first_name"] ?? "");
    $lastName = trim($_POST["last_name"] ?? "");
    $email = strtolower(trim($_POST["email"] ?? ""));
    $phone = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    if (
        !isset($_POST["csrf_token"]) ||
        !hash_equals($_SESSION["csrf_token"] ?? "", $_POST["csrf_token"])
    ) {
        $message = "Invalid request. Please refresh the page.";
        $messageType = "error";

    } elseif (
        $firstName === "" ||
        $lastName === "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match('/^[0-9]{10}$/', $phone) ||
        strlen($password) < 8
    ) {
        $message = "Please enter valid details. Password must be at least 8 characters.";
        $messageType = "error";

    } elseif ($password !== $confirmPassword) {
        $message = "Passwords do not match.";
        $messageType = "error";

    } else {
        try {
            $fullName = $firstName . " " . $lastName;
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users
                    (full_name, email, phone, password)
                    VALUES (:full_name, :email, :phone, :password)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':full_name' => $fullName,
                ':email' => $email,
                ':phone' => $phone,
                ':password' => $hashedPassword
            ]);

            // Registration successful
            $_SESSION["registration_success"] =
                "Welcome to TANISHQ! Your account has been created successfully.";

            // Go to Main Homepage
            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == "23000") {
                $message = "This email is already registered.";
            } else {
                error_log($e->getMessage());
                $message = "Registration failed. Please try again.";
            }

            $messageType = "error";
        }
    }
}

$_SESSION["csrf_token"] = bin2hex(random_bytes(32));
$csrfToken = $_SESSION["csrf_token"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account | TANISHQ</title>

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
    max-width:1050px;
    width:100%;
    background:white;
    box-shadow:0 15px 55px #34251e15
}

.visual{
    min-height:680px;
    background:linear-gradient(#24170a25,#24170a50),
    url('https://images.unsplash.com/photo-1793054733110-b22c822e97b6?auto=format&fit=crop&w=1200&q=85') center/cover;
    display:flex;
    align-items:flex-end;
    padding:45px;
    color:white
}

.visual h1{
    font-family:'Playfair Display',serif;
    font-size:42px;
    font-weight:500;
    line-height:1.2
}

.visual p{
    font-size:13px;
    margin-top:15px;
    line-height:1.8
}

.form-area{padding:45px 50px}

.logo{
    text-align:center;
    font-family:'Playfair Display',serif;
    font-size:29px;
    letter-spacing:4px;
    margin-bottom:30px
}

.logo span{color:#b58a50}

h2{
    text-align:center;
    font-family:'Playfair Display',serif;
    font-size:31px;
    font-weight:500
}

.sub{
    text-align:center;
    color:#8b8075;
    font-size:12px;
    margin:10px 0 28px
}

label{
    font-size:11px;
    display:block;
    margin:15px 0 7px;
    color:#55483c
}

input{
    width:100%;
    padding:13px;
    border:1px solid #e5dbcf;
    outline:none;
    font-family:inherit;
    font-size:13px;
    background:#fffdfa
}

input:focus{border-color:#b58a50}

.row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px
}

button{
    width:100%;
    padding:15px;
    background:#a77b43;
    color:white;
    border:0;
    margin-top:23px;
    letter-spacing:2px;
    cursor:pointer
}

button:hover{background:#78532d}

.terms{
    font-size:11px;
    color:#81766c;
    line-height:1.7;
    margin-top:16px
}

.bottom{
    text-align:center;
    font-size:12px;
    margin-top:24px;
    color:#81766c
}

a{color:#a77b43;text-decoration:none}

.back{
    text-align:center;
    margin-top:22px;
    font-size:12px
}

.alert{
    padding:12px;
    margin-bottom:18px;
    text-align:center;
    font-size:12px;
    line-height:1.6
}

.success{
    background:#edf7ed;
    color:#27632c;
    border:1px solid #c5e5c7
}

.error{
    background:#fff0ed;
    color:#a33c2e;
    border:1px solid #f0c7bd
}

@media(max-width:750px){
    .container{grid-template-columns:1fr}
    .visual{min-height:260px}
    .form-area{padding:35px 25px}
}
</style>
</head>

<body>

<div class="container">

    <div class="visual">
        <div>
            <h1>A Beautiful Beginning.</h1>
            <p>Create your account and discover jewellery designed for your special moments.</p>
        </div>
    </div>

    <div class="form-area">

        <div class="logo">TANISHQ<span>.</span></div>

        <h2>Create Account</h2>
        <p class="sub">Join us and explore timeless jewellery.</p>

        <?php if ($message !== ""): ?>
            <div class="alert <?= htmlspecialchars($messageType) ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <input type="hidden" name="csrf_token"
                   value="<?= htmlspecialchars($csrfToken) ?>">

            <div class="row">
                <div>
                    <label>FIRST NAME</label>
                    <input type="text" name="first_name"
                    placeholder="First name"
                    value="<?= htmlspecialchars($firstName) ?>"
                    maxlength="50" required>
                </div>

                <div>
                    <label>LAST NAME</label>
                    <input type="text" name="last_name"
                    placeholder="Last name"
                    value="<?= htmlspecialchars($lastName) ?>"
                    maxlength="50" required>
                </div>
            </div>

            <label>EMAIL ADDRESS</label>
            <input type="email" name="email"
            placeholder="your@email.com"
            value="<?= htmlspecialchars($email) ?>"
            maxlength="150" required>

            <label>MOBILE NUMBER</label>
            <input type="tel" name="phone"
            placeholder="10 digit mobile number"
            pattern="[0-9]{10}"
            value="<?= htmlspecialchars($phone) ?>"
            required>

            <label>PASSWORD</label>
            <input type="password" name="password"
            placeholder="Create password"
            minlength="8" required>

            <label>CONFIRM PASSWORD</label>
            <input type="password" name="confirm_password"
            placeholder="Confirm password"
            minlength="8" required>

            <p class="terms">
                By creating an account, you agree to our
                Terms & Conditions and Privacy Policy.
            </p>

            <button type="submit">CREATE ACCOUNT</button>

        </form>

        <div class="bottom">
            Already have an account? <a href="login.php">Login</a>
        </div>

        <div class="back">
            <a href="index.php">← Back to Homepage</a>
        </div>

    </div>
</div>

</body>
</html>

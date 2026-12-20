
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];
$message = "";
$messageType = "";

$stmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = :id");
$stmt->execute([":id" => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid name and email address.";
        $messageType = "error";
    } elseif ($phone !== "" && !preg_match('/^[0-9]{10}$/', $phone)) {
        $message = "Please enter a valid 10-digit phone number.";
        $messageType = "error";
    } else {
        try {
            $update = $conn->prepare(
                "UPDATE users SET full_name = :name, email = :email, phone = :phone WHERE id = :id"
            );

            $update->execute([
                ":name" => $name,
                ":email" => $email,
                ":phone" => $phone ?: null,
                ":id" => $userId
            ]);

            $_SESSION["user_name"] = $name;
            $_SESSION["user_email"] = $email;

            header("Location: profile.php?updated=1");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $message = "This email address is already registered.";
            } else {
                $message = "Unable to update profile. Please try again.";
            }
            $messageType = "error";
        }
    }

    $user["full_name"] = $name;
    $user["email"] = $email;
    $user["phone"] = $phone;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{
    font-family:'DM Sans',sans-serif;
    background:#f8f4ed;
    color:#382c2b;
    min-height:100vh;
}
header{
    background:white;
    padding:22px 7%;
    border-bottom:1px solid #e8dccb;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.logo{
    font-family:'Playfair Display',serif;
    font-size:27px;
    letter-spacing:3px;
    color:#741f35;
}
header a{
    color:#741f35;
    text-decoration:none;
    font-size:14px;
}
.container{
    max-width:700px;
    margin:50px auto;
    padding:0 20px;
}
h1{
    font-family:'Playfair Display',serif;
    color:#741f35;
    font-size:36px;
    margin-bottom:10px;
}
.subtitle{color:#887b70;margin-bottom:28px}
.card{
    background:white;
    padding:35px;
    border:1px solid #eadfce;
    border-radius:8px;
    box-shadow:0 8px 25px #382c2b0d;
}
.form-group{margin-bottom:22px}
label{
    display:block;
    font-size:13px;
    font-weight:600;
    margin-bottom:9px;
    color:#59433c;
}
input{
    width:100%;
    padding:14px;
    border:1px solid #ddcdbb;
    border-radius:4px;
    outline:none;
    font-family:inherit;
    font-size:14px;
    background:#fffdf9;
}
input:focus{border-color:#741f35}
.message{
    padding:13px;
    border-radius:4px;
    margin-bottom:20px;
    font-size:14px;
}
.error{background:#fcebea;color:#a32626}
button{
    background:#741f35;
    color:white;
    border:0;
    padding:14px 25px;
    border-radius:4px;
    font-size:14px;
    cursor:pointer;
    font-family:inherit;
}
button:hover{background:#581629}
.cancel{
    display:inline-block;
    margin-left:12px;
    color:#741f35;
    text-decoration:none;
    font-size:14px;
}
@media(max-width:600px){
    .card{padding:22px}
    h1{font-size:30px}
}
</style>
</head>

<body>
<header>
    <div class="logo">TANISHQ</div>
    <a href="profile.php">← Back to Profile</a>
</header>

<main class="container">
    <h1>Edit Profile</h1>
    <p class="subtitle">Update your personal information</p>

    <section class="card">

        <?php if ($message !== ""): ?>
            <div class="message error">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>FULL NAME</label>
                <input type="text" name="full_name"
                       value="<?php echo htmlspecialchars($user["full_name"]); ?>"
                       maxlength="100" required>
            </div>

            <div class="form-group">
                <label>EMAIL ADDRESS</label>
                <input type="email" name="email"
                       value="<?php echo htmlspecialchars($user["email"]); ?>"
                       maxlength="150" required>
            </div>

            <div class="form-group">
                <label>PHONE NUMBER</label>
                <input type="tel" name="phone"
                       value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
                       pattern="[0-9]{10}" maxlength="10"
                       placeholder="Enter 10 digit mobile number">
            </div>

            <button type="submit">Save Changes</button>
            <a href="profile.php" class="cancel">Cancel</a>
        </form>

    </section>
</main>
</body>
</html>

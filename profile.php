
<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT full_name, email, phone, created_at FROM users WHERE id = :id"
);
$stmt->execute([":id" => $userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
*{
    box-sizing:border-box;
    margin:0;
    padding:0;
}

body{
    font-family:'DM Sans',sans-serif;
    background:#f8f4ed;
    color:#382c2b;
    min-height:100vh;
}

header{
    background:#fff;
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
    max-width:850px;
    margin:55px auto;
    padding:0 20px;
}

h1{
    font-family:'Playfair Display',serif;
    font-size:36px;
    color:#741f35;
    margin-bottom:10px;
}

.subtitle{
    color:#887b70;
    margin-bottom:30px;
}

.success-message{
    background:#e8f5e9;
    color:#256b35;
    padding:15px;
    border-radius:5px;
    margin-bottom:22px;
    border:1px solid #c8e6c9;
    font-size:14px;
}

.profile-card{
    background:white;
    padding:35px;
    border:1px solid #eadfce;
    border-radius:8px;
    box-shadow:0 8px 25px #382c2b0d;
}

.avatar{
    width:75px;
    height:75px;
    border-radius:50%;
    background:#741f35;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-family:'Playfair Display',serif;
    font-size:30px;
    margin-bottom:25px;
}

.info{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.field{
    padding:17px;
    background:#faf7f1;
    border:1px solid #eee4d7;
    border-radius:5px;
}

.field small{
    display:block;
    color:#927f70;
    margin-bottom:8px;
}

.field strong{
    font-size:15px;
    overflow-wrap:anywhere;
}

.actions{
    display:flex;
    gap:12px;
    margin-top:30px;
    flex-wrap:wrap;
}

.btn{
    padding:13px 24px;
    text-decoration:none;
    border-radius:4px;
    font-size:14px;
    display:inline-block;
}

.primary{
    background:#741f35;
    color:white;
}

.secondary{
    border:1px solid #741f35;
    color:#741f35;
}

.btn:hover{
    opacity:0.85;
}

@media(max-width:600px){
    .info{
        grid-template-columns:1fr;
    }

    .profile-card{
        padding:22px;
    }

    h1{
        font-size:30px;
    }
}
</style>
</head>

<body>

<header>
    <div class="logo">TANISHQ</div>
    <a href="customer-dashboard.php">← Back to Dashboard</a>
</header>

<main class="container">

    <h1>My Profile</h1>
    <p class="subtitle">Your personal account information</p>

    <?php if(isset($_GET["updated"]) && $_GET["updated"] == "1"): ?>
        <div class="success-message">
            ✓ Profile updated successfully!
        </div>
    <?php endif; ?>

    <section class="profile-card">

        <div class="avatar">
            <?php echo strtoupper(substr($user["full_name"], 0, 1)); ?>
        </div>

        <div class="info">

            <div class="field">
                <small>FULL NAME</small>
                <strong>
                    <?php echo htmlspecialchars($user["full_name"]); ?>
                </strong>
            </div>

            <div class="field">
                <small>EMAIL ADDRESS</small>
                <strong>
                    <?php echo htmlspecialchars($user["email"]); ?>
                </strong>
            </div>

            <div class="field">
                <small>PHONE NUMBER</small>
                <strong>
                    <?php echo htmlspecialchars($user["phone"] ?: "Not provided"); ?>
                </strong>
            </div>

            <div class="field">
                <small>ACCOUNT CREATED</small>
                <strong>
                    <?php echo date("d M Y", strtotime($user["created_at"])); ?>
                </strong>
            </div>

        </div>

        <div class="actions">
            <a href="edit-profile.php" class="btn primary">
                Edit Profile
            </a>

            <a href="customer-dashboard.php" class="btn secondary">
                Dashboard
            </a>
        </div>

    </section>

</main>

</body>
</html>

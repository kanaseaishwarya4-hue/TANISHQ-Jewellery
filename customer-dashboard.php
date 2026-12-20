
<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CHECK CUSTOMER LOGIN
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$name = $_SESSION["user_name"] ?? "Customer";
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Account | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#faf6ef;color:#34251e}
header{background:white;padding:22px 6%;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #eee3d5}
.logo{font-family:'Playfair Display',serif;font-size:27px;letter-spacing:4px}
.logo span{color:#b58a50}
header a{color:#a77b43;text-decoration:none;font-size:13px}
.hero{background:#eee4d5;padding:65px 7%;text-align:center}
.hero p{color:#9a7747;font-size:12px;letter-spacing:3px}
.hero h1{font-family:'Playfair Display',serif;font-size:42px;font-weight:500;margin:15px}
.hero .welcome{color:#78695b;font-size:14px}
.dashboard{max-width:1150px;margin:55px auto;padding:0 20px}
.section-title{font-family:'Playfair Display',serif;font-size:29px;margin-bottom:25px}
.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.card{background:white;padding:30px;border:1px solid #eee4d8;transition:.3s}
.card:hover{transform:translateY(-5px);box-shadow:0 10px 30px #0000000c}
.icon{font-size:27px;color:#b58a50;margin-bottom:18px}
.card h3{font-family:'Playfair Display',serif;font-size:21px;font-weight:500;margin-bottom:10px}
.card p{color:#82776c;font-size:12px;line-height:1.7;margin-bottom:20px}
.card a{display:inline-block;text-decoration:none;color:#a77b43;font-size:12px;border-bottom:1px solid #b58a50;padding-bottom:4px}
footer{text-align:center;padding:30px;color:#887b6e;font-size:12px}
@media(max-width:750px){
.grid{grid-template-columns:repeat(2,1fr)}
.hero h1{font-size:32px}
}
@media(max-width:480px){
.grid{grid-template-columns:1fr}
header{padding:18px 5%}
}
</style>
</head>

<body>

<header>
    <div class="logo">TANISHQ<span>.</span></div>
    <a href="logout.php">LOGOUT ↗</a>
</header>

<section class="hero">
    <p>MY TANISHQ ACCOUNT</p>
    <h1>Welcome, <?= $name ?></h1>
    <div class="welcome">
        Your personal jewellery experience starts here.
    </div>
</section>

<main class="dashboard">

    <h2 class="section-title">My Account</h2>

    <div class="grid">

        <div class="card">
            <div class="icon">♙</div>
            <h3>My Profile</h3>
            <p>View and manage your personal information.</p>
            <a href="profile.php">VIEW PROFILE →</a>
        </div>

        <div class="card">
            <div class="icon">♧</div>
            <h3>My Orders</h3>
            <p>View your jewellery purchases and order details.</p>
            <a href="my-orders.php">VIEW ORDERS →</a>
        </div>

        <div class="card">
            <div class="icon">♡</div>
            <h3>My Wishlist</h3>
            <p>Explore your favourite jewellery collections.</p>
            <a href="wishlist.php">VIEW WISHLIST →</a>
        </div>

        <div class="card">
            <div class="icon">♢</div>
            <h3>My Cart</h3>
            <p>Review the jewellery in your shopping cart.</p>
            <a href="cart.php">VIEW CART →</a>
        </div>

        <div class="card">
            <div class="icon">⌖</div>
            <h3>My Addresses</h3>
            <p>Manage your delivery addresses.</p>
            <a href="shipping_address.php">MANAGE ADDRESSES →</a>
        </div>

        <div class="card">
            <div class="icon">◇</div>
            <h3>Track Orders</h3>
            <p>Check the latest status of your orders.</p>
            <a href="order-tracking.php">TRACK ORDER →</a>
        </div>

    </div>
</main>

<footer>© 2026 TANISHQ. All Rights Reserved.</footer>

</body>
</html>

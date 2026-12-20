
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_name('TANISHQ_CART');
    session_start();
}

$headerCartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $headerCartCount += (int)($item['quantity'] ?? 0);
    }
}
?>

<style>
.site-header {
    width:100%;
    min-height:90px;
    padding:10px 6%;
    background:#fff;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    border-bottom:1px solid #eadfce;
    box-shadow:0 3px 15px rgba(45,20,28,.05);
    position:sticky;
    top:0;
    z-index:999;
}

.site-brand {
    display:flex;
    align-items:center;
    gap:13px;
    text-decoration:none;
}

.site-brand img {
    width:66px;
    height:66px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #bd9654;
    box-shadow:0 3px 12px rgba(80,35,45,.15);
}

.site-brand span {
    font-family:'Playfair Display',serif;
    font-size:27px;
    font-weight:700;
    letter-spacing:3px;
    color:#641c32;
}

.site-nav {
    display:flex;
    align-items:center;
    gap:25px;
}

.site-nav a {
    text-decoration:none;
    color:#39272c;
    font-family:'Poppins',sans-serif;
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:1px;
    transition:.3s;
}

.site-nav a:hover {
    color:#bd9654;
}

.site-cart {
    background:#641c32;
    color:#fff !important;
    padding:12px 19px;
    text-decoration:none;
    font-size:11px;
    letter-spacing:1px;
}

.site-cart:hover {
    background:#bd9654;
    color:#251a15 !important;
}

@media(max-width:750px) {
    .site-header {
        padding:10px 4%;
        flex-wrap:wrap;
    }

    .site-brand img {
        width:52px;
        height:52px;
    }

    .site-brand span {
        font-size:21px;
    }

    .site-nav {
        width:100%;
        justify-content:center;
        gap:15px;
        flex-wrap:wrap;
    }
}
</style>

<header class="site-header">

    <a href="index.php" class="site-brand">
        <img src="images/logo/logo.png.png" alt="Tanishq Logo">
        <span>TANISHQ</span>
    </a>

    <nav class="site-nav">
        <a href="index.php">Home</a>
        <a href="products.php">Collection</a>
        <a href="cart.php">Cart</a>
        <a href="about.php">Our Story</a>
        <a href="contact.php">Contact</a>
    </nav>

    <a href="cart.php" class="site-cart">
        MY CART (<?= $headerCartCount ?>)
    </a>

</header>

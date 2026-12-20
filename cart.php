<?php
ob_start();

/* =========================================
   TANISHQ - SHOPPING CART
========================================= */

/* SESSION */
if (session_status() === PHP_SESSION_NONE) {
    session_name('TANISHQ_CART');
    session_start();
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    die('Session could not be started. Check session settings.');
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* HELPERS */
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount) {
    return '₹' . number_format((float)$amount, 2);
}

function cartQuantity($item) {
    return max(1, min(99, (int)($item['quantity'] ?? $item['qty'] ?? 1)));
}

/* LOGO */
$logo = 'images/logo/logo.png.png';

/* REMOVE PRODUCT */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_item'])) {
    $id = (string)($_POST['product_id'] ?? '');

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    header('Location: cart.php', true, 303);
    exit;
}

/* UPDATE QUANTITY */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $id = (string)($_POST['product_id'] ?? '');
    $quantity = (int)($_POST['quantity'] ?? 1);

    if (isset($_SESSION['cart'][$id]) && is_array($_SESSION['cart'][$id])) {
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $quantity = min($quantity, 99);
            $_SESSION['cart'][$id]['quantity'] = $quantity;
            $_SESSION['cart'][$id]['qty'] = $quantity;
        }
    }

    header('Location: cart.php', true, 303);
    exit;
}

/* CLEAR CART */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];

    header('Location: cart.php', true, 303);
    exit;
}

/* CART TOTALS */
$cart = $_SESSION['cart'];
$subtotal = 0;
$totalItems = 0;

foreach ($cart as $item) {
    if (!is_array($item)) continue;

    $price = (float)($item['price'] ?? 0);
    $quantity = cartQuantity($item);

    $subtotal += $price * $quantity;
    $totalItems += $quantity;
}

$gst = round($subtotal * 0.03, 2);
$shipping = 0;
$grandTotal = $subtotal + $gst + $shipping;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | Shopping Cart</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --wine:#641c32;
    --wine-dark:#351521;
    --gold:#bd9654;
    --cream:#f8f4ed;
    --text:#302722;
    --muted:#81766e;
    --border:#e9dfd2;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    background:var(--cream);
    color:var(--text);
    font-family:'Poppins',sans-serif;
}

a {
    color:inherit;
    text-decoration:none;
}

.announcement {
    background:var(--wine-dark);
    color:#e5c994;
    text-align:center;
    padding:10px;
    font-size:10px;
    letter-spacing:3px;
}

header {
    min-height:105px;
    background:#fff;
    padding:12px 5%;
    display:grid;
    grid-template-columns:85px 1fr 1fr;
    align-items:center;
    gap:20px;
    border-bottom:1px solid var(--border);
}

.brand {
    width:78px;
    height:78px;
    display:flex;
    align-items:center;
    justify-content:center;
    overflow:hidden;
    border-radius:50%;
    border:2px solid var(--gold);
    background:var(--wine-dark);
}

.brand img {
    width:100%;
    height:100%;
    object-fit:cover;
}

.brand-title {
    display:flex;
    flex-direction:column;
    gap:5px;
}

.brand-title a {
    font-family:'Playfair Display',serif;
    font-size:28px;
    letter-spacing:4px;
    font-weight:700;
    color:var(--wine);
}

.brand-title span {
    color:var(--gold);
    font-size:8px;
    letter-spacing:2px;
}

.header-right {
    display:flex;
    align-items:center;
    justify-content:flex-end;
    gap:25px;
}

nav {
    display:flex;
    gap:24px;
    font-size:11px;
    text-transform:uppercase;
    letter-spacing:1px;
}

nav a:hover {
    color:var(--gold);
}

.header-cart {
    background:var(--wine);
    color:white;
    padding:12px 18px;
    font-size:11px;
}

.page-heading {
    text-align:center;
    padding:55px 15px 35px;
}

.page-heading small {
    color:var(--gold);
    letter-spacing:4px;
    font-size:10px;
    font-weight:600;
}

.page-heading h1 {
    font-family:'Playfair Display',serif;
    font-size:42px;
    color:var(--wine);
    margin:10px 0;
}

.page-heading p {
    color:var(--muted);
    font-size:13px;
}

.cart-container {
    width:90%;
    max-width:1250px;
    margin:0 auto 80px;
    display:grid;
    grid-template-columns:minmax(0,1fr) 360px;
    gap:28px;
    align-items:start;
}

.cart-products,.summary {
    background:#fff;
    border:1px solid var(--border);
    padding:25px;
}

.cart-top {
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
    padding-bottom:18px;
    border-bottom:1px solid var(--border);
}

.cart-top h2,.summary h2 {
    font-family:'Playfair Display',serif;
    font-size:25px;
    color:var(--wine);
}

.cart-top span {
    color:var(--muted);
    font-size:12px;
}

.product-row {
    display:grid;
    grid-template-columns:125px minmax(0,1fr) 110px;
    gap:20px;
    padding:20px 0;
    border-bottom:1px solid var(--border);
}

.product-photo {
    width:125px;
    height:135px;
    background:#f4efe7;
    overflow:hidden;
}

.product-photo img {
    width:100%;
    height:100%;
    object-fit:cover;
}

.product-info h3 {
    font-family:'Playfair Display',serif;
    font-size:19px;
    color:var(--wine);
    margin:5px 0;
}

.category {
    color:var(--muted);
    font-size:11px;
    text-transform:uppercase;
}

.unit-price {
    margin-top:12px;
    font-size:14px;
    font-weight:600;
}

.quantity-form {
    display:flex;
    align-items:center;
    gap:8px;
    margin-top:12px;
}

.quantity-form input {
    width:65px;
    padding:8px;
    border:1px solid var(--border);
    font-family:inherit;
}

.small-button {
    border:none;
    padding:9px 12px;
    background:var(--wine);
    color:white;
    cursor:pointer;
    font-family:inherit;
    font-size:11px;
}

.remove-form {
    margin-top:10px;
}

.remove-button,.clear-button {
    border:none;
    background:none;
    color:#a04444;
    cursor:pointer;
    text-decoration:underline;
    font-family:inherit;
    font-size:12px;
}

.line-total {
    text-align:right;
    font-weight:600;
    color:var(--wine);
    font-size:15px;
    padding-top:8px;
}

.summary {
    position:sticky;
    top:20px;
}

.summary h2 {
    padding-bottom:18px;
    border-bottom:1px solid var(--border);
    margin-bottom:20px;
}

.summary-line {
    display:flex;
    justify-content:space-between;
    margin:16px 0;
    font-size:13px;
    color:var(--muted);
    gap:10px;
}

.summary-line strong {
    color:var(--text);
}

.summary-total {
    border-top:1px solid var(--border);
    padding-top:18px;
    margin-top:20px;
    font-size:16px;
    color:var(--wine);
    font-weight:600;
}

.checkout-button {
    display:block;
    width:100%;
    text-align:center;
    background:var(--wine);
    color:white;
    padding:15px;
    margin-top:15px;
    font-size:11px;
    letter-spacing:2px;
}

.checkout-button:hover {
    background:var(--gold);
    color:#21170d;
}

.continue-button {
    display:block;
    text-align:center;
    border:1px solid var(--gold);
    color:var(--wine);
    padding:13px;
    margin-top:12px;
    font-size:12px;
}

.clear-form {
    margin-top:18px;
    text-align:center;
}

.empty-cart {
    background:#fff;
    border:1px solid var(--border);
    padding:65px 20px;
    text-align:center;
}

.empty-cart .icon {
    font-size:55px;
    color:var(--gold);
}

.empty-cart h2 {
    font-family:'Playfair Display',serif;
    font-size:30px;
    color:var(--wine);
    margin:15px 0;
}

.empty-cart p {
    color:var(--muted);
    font-size:13px;
}

.empty-cart a {
    display:inline-block;
    margin-top:25px;
    background:var(--wine);
    color:white;
    padding:14px 25px;
    font-size:12px;
}

footer {
    background:var(--wine-dark);
    color:#e9d9c8;
    padding:28px;
    text-align:center;
    font-size:11px;
    letter-spacing:2px;
}

@media(max-width:950px) {
    header {
        grid-template-columns:75px 1fr;
    }

    .header-right {
        grid-column:1/-1;
        justify-content:center;
        flex-wrap:wrap;
    }

    .cart-container {
        grid-template-columns:1fr;
    }

    .summary {
        position:static;
    }
}

@media(max-width:600px) {
    header {
        padding:12px 4%;
        grid-template-columns:65px 1fr;
        gap:12px;
    }

    .brand {
        width:65px;
        height:65px;
    }

    .brand-title a {
        font-size:22px;
    }

    .header-right {
        gap:12px;
    }

    nav {
        gap:14px;
        font-size:10px;
    }

    .page-heading h1 {
        font-size:34px;
    }

    .cart-container {
        width:94%;
    }

    .cart-products,.summary {
        padding:16px;
    }

    .product-row {
        grid-template-columns:90px minmax(0,1fr);
        gap:12px;
    }

    .product-photo {
        width:90px;
        height:110px;
    }

    .line-total {
        grid-column:2;
        text-align:left;
    }
}
</style>
</head>

<body>

<div class="announcement">
    ✦ THE ART OF FINE JEWELLERY | YOUR BEAUTIFUL COLLECTION ✦
</div>

<header>
    <a href="index.php" class="brand">
        <img src="<?= safe($logo) ?>" alt="TANISHQ Jewellery Logo">
    </a>

    <div class="brand-title">
        <a href="index.php">TANISHQ</a>
        <span>THE ART OF FINE JEWELLERY</span>
    </div>

    <div class="header-right">
        <nav>
            <a href="index.php">Home</a>
            <a href="products.php">Collection</a>
            <a href="about.php">Our Story</a>
        </nav>

        <a href="cart.php" class="header-cart">
            MY CART (<?= $totalItems ?>)
        </a>
    </div>
</header>

<section class="page-heading">
    <small>YOUR SELECTED TREASURES</small>
    <h1>Shopping Cart</h1>
    <p>Review your jewellery collection before checkout.</p>
</section>

<?php if (empty($cart)): ?>

<div class="cart-container" style="display:block">
    <div class="empty-cart">
        <div class="icon">♡</div>
        <h2>Your Cart is Empty</h2>
        <p>Your favourite jewellery pieces will appear here.</p>
        <a href="products.php">EXPLORE COLLECTION</a>
    </div>
</div>

<?php else: ?>

<main class="cart-container">

<section class="cart-products">

    <div class="cart-top">
        <h2>Your Products</h2>
        <span><?= $totalItems ?> Item(s)</span>
    </div>

    <?php foreach ($cart as $id => $item): ?>
        <?php
        if (!is_array($item)) continue;

        $name = $item['name'] ?? 'Jewellery Product';
        $category = $item['category'] ?? 'Jewellery';
        $image = $item['image'] ?? '';
        $price = (float)($item['price'] ?? 0);
        $quantity = cartQuantity($item);
        $lineTotal = $price * $quantity;
        ?>

        <article class="product-row">

            <div class="product-photo">
                <?php if ($image !== ''): ?>
                    <img src="<?= safe($image) ?>" alt="<?= safe($name) ?>">
                <?php endif; ?>
            </div>

            <div class="product-info">
                <h3><?= safe($name) ?></h3>
                <p class="category"><?= safe($category) ?></p>
                <p class="unit-price"><?= money($price) ?></p>

                <form method="POST" action="cart.php" class="quantity-form">
                    <input type="hidden" name="product_id" value="<?= safe($id) ?>">
                    <input type="number" name="quantity" min="1" max="99" value="<?= $quantity ?>" required>
                    <button type="submit" name="update_quantity" value="1" class="small-button">UPDATE</button>
                </form>

                <form method="POST" action="cart.php" class="remove-form">
                    <input type="hidden" name="product_id" value="<?= safe($id) ?>">
                    <button type="submit" name="remove_item" value="1" class="remove-button">Remove Product</button>
                </form>
            </div>

            <div class="line-total"><?= money($lineTotal) ?></div>

        </article>
    <?php endforeach; ?>

    <form method="POST" action="cart.php" class="clear-form"
          onsubmit="return confirm('Are you sure you want to clear your cart?');">
        <button type="submit" name="clear_cart" value="1" class="clear-button">
            Clear Entire Cart
        </button>
    </form>

</section>

<aside class="summary">

    <h2>Order Summary</h2>

    <div class="summary-line">
        <span>Total Items</span>
        <strong><?= $totalItems ?></strong>
    </div>

    <div class="summary-line">
        <span>Subtotal</span>
        <strong><?= money($subtotal) ?></strong>
    </div>

    <div class="summary-line">
        <span>GST (3% demo calculation)</span>
        <strong><?= money($gst) ?></strong>
    </div>

    <div class="summary-line">
        <span>Shipping</span>
        <strong>FREE</strong>
    </div>

    <div class="summary-line summary-total">
        <span>Grand Total</span>
        <strong><?= money($grandTotal) ?></strong>
    </div>

    <a href="shipping_address.php" class="checkout-button">
        PROCEED TO ADDRESS
    </a>

    <a href="download_bill.php" class="checkout-button">
        VIEW DEMO BILL
    </a>

    <a href="products.php" class="continue-button">
        CONTINUE SHOPPING
    </a>

</aside>

</main>

<?php endif; ?>

<footer>
    TANISHQ | STUDENT DEMONSTRATION PROJECT
</footer>

</body>
</html>

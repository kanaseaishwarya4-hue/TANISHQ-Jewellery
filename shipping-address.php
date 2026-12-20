
<?php
ob_start();

/* =========================================
   TANISHQ - SHIPPING ADDRESS
   SAME SESSION FOR ALL PAGES
========================================= */

if (session_status() === PHP_SESSION_NONE) {
    session_name('TANISHQ_CART');
    session_start();
}

/* HELPERS */
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount) {
    return '₹' . number_format((float)$amount, 2);
}

/* =========================================
   SAVE SHIPPING ADDRESS
========================================= */

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fields = [
        'fullname',
        'mobile',
        'email',
        'house',
        'street',
        'landmark',
        'city',
        'state',
        'pincode',
        'address_type'
    ];

    $address = [];

    foreach ($fields as $field) {
        $address[$field] = trim($_POST[$field] ?? '');
    }

    $address['country'] = 'India';

    $address['default_address'] =
        isset($_POST['default_address']) ? 'Yes' : 'No';

    /* SERVER SIDE VALIDATION */

    if (
        $address['fullname'] === '' ||
        !preg_match('/^[0-9]{10}$/', $address['mobile']) ||
        !filter_var($address['email'], FILTER_VALIDATE_EMAIL) ||
        $address['house'] === '' ||
        $address['street'] === '' ||
        $address['city'] === '' ||
        $address['state'] === '' ||
        !preg_match('/^[0-9]{6}$/', $address['pincode']) ||
        !in_array($address['address_type'], ['Home', 'Office'], true)
    ) {
        $error = 'Please enter valid delivery details.';
    } else {

        /* SAVE IN SESSION */
        $_SESSION['shipping_address'] = $address;

        /* REDIRECT TO DEMO INVOICE */
        header('Location: download_bill.php');
        exit;
    }
}

/* =========================================
   CART DATA
========================================= */

$cart = $_SESSION['cart'] ?? [];

if (!is_array($cart)) {
    $cart = [];
}

$subtotal = 0;
$totalItems = 0;

foreach ($cart as $item) {

    $price = (float)($item['price'] ?? 0);
    $quantity = max(1, (int)($item['quantity'] ?? 1));

    $subtotal += $price * $quantity;
    $totalItems += $quantity;
}

$gst = round($subtotal * 0.03, 2);
$shipping = 0;
$total = $subtotal + $gst + $shipping;

$logo = 'images/logo/logo.png.png';

/* EXISTING ADDRESS VALUES */
$old = $_SESSION['shipping_address'] ?? [];

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TANISHQ | Shipping Address</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    font-family:'Poppins',sans-serif;
    background:#fffaf3;
    color:#332522;
}

/* HEADER */

header {
    background:#4a1118;
    color:white;
    padding:13px 7%;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:15px;
}

.logo {
    display:flex;
    align-items:center;
    gap:13px;
    font-family:'Playfair Display',serif;
    font-size:27px;
    letter-spacing:3px;
    color:#e5bd76;
    text-decoration:none;
}

.logo img {
    width:65px;
    height:65px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid #d4ad69;
    box-shadow:0 0 12px rgba(212,173,105,.3);
}

.logo span {
    display:block;
    font-size:9px;
    letter-spacing:4px;
    color:#f5e5c7;
    margin-top:3px;
}

nav {
    display:flex;
    align-items:center;
    gap:25px;
}

nav a {
    color:white;
    text-decoration:none;
    font-size:12px;
    letter-spacing:1px;
    transition:.3s;
}

nav a:hover {
    color:#e5bd76;
}

/* MAIN */

.container {
    max-width:1150px;
    width:90%;
    margin:45px auto;
}

.heading {
    text-align:center;
    margin-bottom:35px;
}

.heading h1 {
    font-family:'Playfair Display',serif;
    font-size:38px;
    color:#4a1118;
}

.heading p {
    color:#88756d;
    font-size:13px;
    margin-top:8px;
}

/* STEPS */

.steps {
    display:flex;
    justify-content:center;
    gap:35px;
    margin:25px 0 35px;
    flex-wrap:wrap;
}

.step {
    font-size:12px;
    color:#9b8b7c;
}

.step.active {
    color:#8b6129;
    font-weight:600;
}

/* LAYOUT */

.layout {
    display:grid;
    grid-template-columns:1.6fr 1fr;
    gap:25px;
    align-items:start;
}

.card {
    background:white;
    border:1px solid #eadfd2;
    padding:30px;
    border-radius:5px;
    box-shadow:0 8px 25px rgba(74,17,24,.04);
}

.card h2 {
    font-family:'Playfair Display',serif;
    color:#4a1118;
    font-size:24px;
    margin-bottom:25px;
}

/* FORM */

.form-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

.field {
    display:flex;
    flex-direction:column;
    gap:8px;
}

.field.full {
    grid-column:1/-1;
}

label {
    font-size:12px;
    color:#5c4a43;
}

input,select {
    width:100%;
    padding:13px;
    border:1px solid #dfd2c5;
    background:#fffdf9;
    font-family:'Poppins',sans-serif;
    font-size:12px;
    outline:none;
    border-radius:2px;
}

input:focus,select:focus {
    border-color:#a67c45;
    box-shadow:0 0 0 2px rgba(166,124,69,.08);
}

.address-type {
    display:flex;
    gap:12px;
    margin-top:5px;
}

.type-option {
    border:1px solid #dfd2c5;
    padding:12px 20px;
    font-size:12px;
    cursor:pointer;
}

.type-option input {
    width:auto;
    margin-right:7px;
}

.save {
    display:flex;
    align-items:center;
    gap:9px;
    margin-top:20px;
    font-size:12px;
}

.save input {
    width:auto;
}

.submit {
    width:100%;
    border:0;
    background:#4a1118;
    color:white;
    padding:16px;
    margin-top:25px;
    cursor:pointer;
    font-family:'Poppins',sans-serif;
    letter-spacing:1.5px;
    transition:.3s;
}

.submit:hover {
    background:#8b6129;
}

/* ERROR */

.error-message {
    background:#fff0ed;
    color:#9b2424;
    border:1px solid #e9b9ae;
    padding:13px;
    margin-bottom:20px;
    font-size:12px;
}

/* ORDER SUMMARY */

.summary-product {
    display:flex;
    justify-content:space-between;
    gap:13px;
    align-items:center;
    padding-bottom:18px;
    margin-bottom:18px;
    border-bottom:1px solid #eadfd2;
}

.product-details {
    flex:1;
}

.product-details h3 {
    font-family:'Playfair Display',serif;
    font-size:15px;
    color:#4a1118;
    margin-bottom:7px;
}

.product-details p {
    font-size:11px;
    color:#88756d;
    line-height:1.8;
}

.product-price {
    font-size:13px;
    font-weight:600;
    color:#4a1118;
    white-space:nowrap;
}

.summary-line {
    display:flex;
    justify-content:space-between;
    gap:10px;
    font-size:13px;
    margin:16px 0;
    color:#76645c;
}

.total {
    border-top:1px solid #e8d9c8;
    padding-top:18px;
    color:#4a1118;
    font-weight:600;
    font-size:16px;
}

.note {
    background:#fff7e9;
    padding:15px;
    font-size:11px;
    color:#806b56;
    margin-top:20px;
    line-height:1.8;
}

.back {
    display:inline-block;
    margin-top:20px;
    color:#75452d;
    text-decoration:none;
    font-size:13px;
}

.back:hover {
    color:#a67c45;
}

.empty-cart {
    background:#fff7e9;
    padding:20px;
    text-align:center;
    color:#806b56;
    font-size:12px;
    line-height:1.8;
}

.empty-cart a {
    color:#4a1118;
    font-weight:600;
}

/* FOOTER */

footer {
    background:#4a1118;
    color:#e7d6bd;
    text-align:center;
    padding:25px;
    font-size:12px;
    margin-top:55px;
    line-height:2;
}

/* RESPONSIVE */

@media(max-width:750px) {

    .layout {
        grid-template-columns:1fr;
    }

    .form-grid {
        grid-template-columns:1fr;
    }

    .field.full {
        grid-column:auto;
    }

    header {
        justify-content:center;
    }

    nav {
        justify-content:center;
        gap:16px;
        flex-wrap:wrap;
    }

    .container {
        width:94%;
    }

    .card {
        padding:20px;
    }

    .heading h1 {
        font-size:30px;
    }
}

</style>

</head>

<body>

<header>

    <a href="index.php" class="logo">

        <img src="<?php echo safe($logo); ?>" alt="TANISHQ Logo">

        <div>
            TANISHQ
            <span>TIMELESS ELEGANCE</span>
        </div>

    </a>

    <nav>
        <a href="index.php">HOME</a>
        <a href="products.php">COLLECTION</a>
        <a href="cart.php">CART (<?php echo $totalItems; ?>)</a>
        <a href="login.php">LOGIN</a>
    </nav>

</header>

<main class="container">

    <div class="heading">
        <h1>Shipping Address</h1>
        <p>Where would you like your jewellery delivered?</p>
    </div>

    <div class="steps">
        <div class="step">01. Shopping Bag</div>
        <div class="step active">02. Delivery Address</div>
        <div class="step">03. Payment</div>
    </div>

    <div class="layout">

        <!-- DELIVERY FORM -->

        <section class="card">

            <h2>Delivery Details</h2>

            <?php if ($error !== ''): ?>
                <div class="error-message">
                    <?php echo safe($error); ?>
                </div>
            <?php endif; ?>

            <form id="addressForm"
                  method="POST"
                  action="shipping_address.php">

                <div class="form-grid">

                    <div class="field">
                        <label>Full Name *</label>

                        <input type="text"
                               name="fullname"
                               placeholder="Enter your full name"
                               value="<?php echo safe($old['fullname'] ?? ''); ?>"
                               maxlength="100"
                               required>
                    </div>

                    <div class="field">
                        <label>Mobile Number *</label>

                        <input type="tel"
                               name="mobile"
                               placeholder="10-digit mobile number"
                               value="<?php echo safe($old['mobile'] ?? ''); ?>"
                               pattern="[0-9]{10}"
                               maxlength="10"
                               required>
                    </div>

                    <div class="field full">
                        <label>Email Address *</label>

                        <input type="email"
                               name="email"
                               placeholder="Enter your email address"
                               value="<?php echo safe($old['email'] ?? ''); ?>"
                               maxlength="150"
                               required>
                    </div>

                    <div class="field">
                        <label>House / Flat / Building *</label>

                        <input type="text"
                               name="house"
                               placeholder="House or flat number"
                               value="<?php echo safe($old['house'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="field">
                        <label>Street / Area *</label>

                        <input type="text"
                               name="street"
                               placeholder="Street or area name"
                               value="<?php echo safe($old['street'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="field full">
                        <label>Landmark</label>

                        <input type="text"
                               name="landmark"
                               placeholder="Nearby landmark (optional)"
                               value="<?php echo safe($old['landmark'] ?? ''); ?>">
                    </div>

                    <div class="field">
                        <label>City *</label>

                        <input type="text"
                               name="city"
                               placeholder="Enter city"
                               value="<?php echo safe($old['city'] ?? ''); ?>"
                               required>
                    </div>

                    <div class="field">
                        <label>State *</label>

                        <select name="state" required>

                            <option value="">Select State</option>

                            <?php
                            $states = [
                                'Maharashtra',
                                'Karnataka',
                                'Goa',
                                'Gujarat',
                                'Madhya Pradesh',
                                'Rajasthan',
                                'Delhi',
                                'Telangana',
                                'Tamil Nadu',
                                'Other'
                            ];

                            foreach ($states as $state):
                            ?>

                                <option value="<?php echo safe($state); ?>"
                                    <?php echo (($old['state'] ?? '') === $state) ? 'selected' : ''; ?>>

                                    <?php echo safe($state); ?>

                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="field">
                        <label>PIN Code *</label>

                        <input type="text"
                               name="pincode"
                               placeholder="6-digit PIN code"
                               value="<?php echo safe($old['pincode'] ?? ''); ?>"
                               pattern="[0-9]{6}"
                               maxlength="6"
                               required>
                    </div>

                    <div class="field">
                        <label>Country</label>

                        <input type="text"
                               value="India"
                               readonly>
                    </div>

                    <div class="field full">

                        <label>Address Type *</label>

                        <div class="address-type">

                            <label class="type-option">

                                <input type="radio"
                                       name="address_type"
                                       value="Home"
                                       <?php echo (($old['address_type'] ?? '') === 'Home') ? 'checked' : ''; ?>
                                       required>

                                Home

                            </label>

                            <label class="type-option">

                                <input type="radio"
                                       name="address_type"
                                       value="Office"
                                       <?php echo (($old['address_type'] ?? '') === 'Office') ? 'checked' : ''; ?>>

                                Office

                            </label>

                        </div>

                    </div>

                </div>

                <label class="save">

                    <input type="checkbox"
                           name="default_address"
                           value="1"
                           <?php echo (($old['default_address'] ?? '') === 'Yes') ? 'checked' : ''; ?>>

                    Save this address for future orders

                </label>

                <button type="submit" class="submit">
                    CONTINUE TO PAYMENT →
                </button>

            </form>

            <a href="cart.php" class="back">
                ← Back to Shopping Cart
            </a>

        </section>

        <!-- ORDER SUMMARY -->

        <aside class="card">

            <h2>Order Summary</h2>

            <?php if (!empty($cart)): ?>

                <?php foreach ($cart as $item): ?>

                    <?php

                    $name = $item['name'] ?? 'Jewellery Product';

                    $price = (float)($item['price'] ?? 0);

                    $quantity = max(
                        1,
                        (int)($item['quantity'] ?? 1)
                    );

                    ?>

                    <div class="summary-product">

                        <div class="product-details">

                            <h3>
                                <?php echo safe($name); ?>
                            </h3>

                            <p>
                                Quantity: <?php echo $quantity; ?>
                            </p>

                            <p>
                                Price: <?php echo money($price); ?>
                            </p>

                        </div>

                        <div class="product-price">
                            <?php echo money($price * $quantity); ?>
                        </div>

                    </div>

                <?php endforeach; ?>

                <div class="summary-line">
                    <span>Total Items</span>
                    <span><?php echo $totalItems; ?></span>
                </div>

                <div class="summary-line">
                    <span>Subtotal</span>
                    <span><?php echo money($subtotal); ?></span>
                </div>

                <div class="summary-line">
                    <span>Estimated GST (3%)</span>
                    <span><?php echo money($gst); ?></span>
                </div>

                <div class="summary-line">
                    <span>Shipping</span>
                    <span style="color:green">FREE</span>
                </div>

                <div class="summary-line total">
                    <span>Total</span>
                    <span><?php echo money($total); ?></span>
                </div>

            <?php else: ?>

                <div class="empty-cart">

                    Your shopping cart is empty.<br>

                    <a href="products.php">
                        Explore Jewellery Collection
                    </a>

                </div>

            <?php endif; ?>

            <div class="note">

                <strong>Delivery Information</strong><br>

                Please enter your correct delivery address and mobile number.
                Delivery availability will be checked during order processing.

            </div>

        </aside>

    </div>

</main>

<footer>

    © <?php echo date('Y'); ?> TANISHQ Jewellery Shopping Website.

    All Rights Reserved.

    <br>

    Student Demonstration Project

</footer>

</body>
</html>

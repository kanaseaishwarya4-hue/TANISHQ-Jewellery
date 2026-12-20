<?php
ob_start();

/* =========================================
   TANISHQ - SHIPPING ADDRESS
========================================= */

/* SESSION */
if (session_status() === PHP_SESSION_ACTIVE) {
    session_write_close();
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('TANISHQ_CART');
    session_start();
}

/* HELPER */
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

/* CART */
$cart = $_SESSION['cart'] ?? [];

if (!is_array($cart)) {
    $cart = [];
}

/* TOTAL */
$subtotal = 0;

foreach ($cart as $item) {
    if (!is_array($item)) {
        continue;
    }

    $price = (float)($item['price'] ?? 0);
    $qty = (int)($item['quantity'] ?? $item['qty'] ?? 1);

    $subtotal += $price * max(1, $qty);
}

$gst = round($subtotal * 0.03, 2);
$total = $subtotal + $gst;

/* OLD ADDRESS */
$old = $_SESSION['shipping_address'] ?? [];

if (!is_array($old)) {
    $old = [];
}

$error = '';

/* FORM SUBMIT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $address = [
        'fullname' => trim($_POST['fullname'] ?? ''),
        'mobile' => trim($_POST['mobile'] ?? ''),
        'email' => trim($_POST['email'] ?? ''),
        'house' => trim($_POST['house'] ?? ''),
        'street' => trim($_POST['street'] ?? ''),
        'landmark' => trim($_POST['landmark'] ?? ''),
        'city' => trim($_POST['city'] ?? ''),
        'state' => trim($_POST['state'] ?? ''),
        'pincode' => trim($_POST['pincode'] ?? ''),
        'address_type' => trim($_POST['address_type'] ?? 'Home'),
        'country' => 'India',
        'default_address' => isset($_POST['default_address']) ? 'Yes' : 'No'
    ];

    $old = $address;

    if ($address['fullname'] === '') {
        $error = 'Please enter your full name.';
    } elseif (!preg_match('/^[0-9]{10}$/', $address['mobile'])) {
        $error = 'Please enter a valid 10 digit mobile number.';
    } elseif ($address['house'] === '') {
        $error = 'Please enter house or flat details.';
    } elseif ($address['street'] === '') {
        $error = 'Please enter street or area.';
    } elseif ($address['city'] === '') {
        $error = 'Please enter city.';
    } elseif ($address['state'] === '') {
        $error = 'Please enter state.';
    } elseif (!preg_match('/^[0-9]{6}$/', $address['pincode'])) {
        $error = 'Please enter a valid 6 digit PIN code.';
    } else {

        /* SAVE ADDRESS */
        $_SESSION['shipping_address'] = $address;

        session_write_close();

        /* REDIRECT TO BILL */
        header('Location: download_bill.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TANISHQ | Shipping Address</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f8f5ef;
    color: #33251f;
}

header {
    background: white;
    padding: 18px 7%;
    border-bottom: 1px solid #e9dfd2;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.logo {
    color: #6d1835;
    font-size: 27px;
    font-weight: bold;
    letter-spacing: 4px;
}

.tagline {
    color: #a17c42;
    font-size: 10px;
    letter-spacing: 3px;
    margin-top: 5px;
}

header a {
    color: #6d1835;
    text-decoration: none;
    font-size: 14px;
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 0 18px;
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 25px;
}

.card {
    background: white;
    padding: 30px;
    border: 1px solid #eadfce;
    border-radius: 5px;
}

h1 {
    font-family: Georgia, serif;
    font-size: 30px;
    color: #6d1835;
    margin-bottom: 10px;
}

.subtitle {
    color: #81746b;
    font-size: 14px;
    margin-bottom: 25px;
}

.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 17px;
}

.field {
    margin-bottom: 17px;
}

.field.full {
    grid-column: 1 / -1;
}

label {
    display: block;
    font-size: 13px;
    margin-bottom: 8px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #d9cfc1;
    border-radius: 3px;
    font-size: 14px;
    outline: none;
    background: white;
}

input:focus {
    border-color: #a17c42;
}

.types {
    display: flex;
    gap: 20px;
    margin: 10px 0 20px;
}

.types label,
.check label {
    display: inline;
    font-weight: normal;
}

.types input,
.check input {
    width: auto;
    margin-right: 6px;
}

.check {
    margin: 15px 0 22px;
    font-size: 14px;
}

.submit {
    width: 100%;
    padding: 16px;
    background: #701b38;
    color: white;
    border: none;
    font-size: 14px;
    font-weight: bold;
    letter-spacing: 1px;
    cursor: pointer;
}

.submit:hover {
    background: #501127;
}

.error {
    background: #fff0ef;
    color: #a02020;
    padding: 12px;
    margin-bottom: 18px;
    font-size: 14px;
}

.summary h2 {
    color: #6d1835;
    font-family: Georgia, serif;
    font-size: 23px;
    margin-bottom: 20px;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin: 16px 0;
    font-size: 14px;
    gap: 10px;
}

.total {
    border-top: 1px solid #e6dccf;
    padding-top: 18px;
    font-size: 18px;
    font-weight: bold;
}

.note {
    margin-top: 22px;
    color: #81746b;
    font-size: 12px;
    line-height: 1.7;
}

footer {
    text-align: center;
    padding: 25px;
    color: #897b70;
    font-size: 12px;
}

@media(max-width: 750px) {
    .container {
        grid-template-columns: 1fr;
    }

    .grid {
        grid-template-columns: 1fr;
    }

    .field.full {
        grid-column: auto;
    }
}
</style>
</head>

<body>

<header>
    <div>
        <div class="logo">TANISHQ</div>
        <div class="tagline">TIMELESS ELEGANCE</div>
    </div>

    <a href="products.php">Continue Shopping</a>
</header>

<div class="container">

    <section class="card">

        <h1>Shipping Address</h1>

        <p class="subtitle">
            Enter your details for order delivery.
        </p>

        <?php if ($error !== ''): ?>
            <div class="error">
                <?php echo safe($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="shipping_address.php">

            <div class="grid">

                <div class="field full">
                    <label>Full Name *</label>
                    <input type="text"
                           name="fullname"
                           required
                           value="<?php echo safe($old['fullname'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label>Mobile Number *</label>
                    <input type="tel"
                           name="mobile"
                           maxlength="10"
                           pattern="[0-9]{10}"
                           required
                           value="<?php echo safe($old['mobile'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label>Email Address</label>
                    <input type="email"
                           name="email"
                           value="<?php echo safe($old['email'] ?? ''); ?>">
                </div>

                <div class="field full">
                    <label>House / Flat / Building *</label>
                    <input type="text"
                           name="house"
                           required
                           value="<?php echo safe($old['house'] ?? ''); ?>">
                </div>

                <div class="field full">
                    <label>Street / Area *</label>
                    <input type="text"
                           name="street"
                           required
                           value="<?php echo safe($old['street'] ?? ''); ?>">
                </div>

                <div class="field full">
                    <label>Landmark</label>
                    <input type="text"
                           name="landmark"
                           value="<?php echo safe($old['landmark'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label>City *</label>
                    <input type="text"
                           name="city"
                           required
                           value="<?php echo safe($old['city'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label>State *</label>
                    <input type="text"
                           name="state"
                           required
                           value="<?php echo safe($old['state'] ?? ''); ?>">
                </div>

                <div class="field full">
                    <label>PIN Code *</label>
                    <input type="text"
                           name="pincode"
                           maxlength="6"
                           pattern="[0-9]{6}"
                           required
                           value="<?php echo safe($old['pincode'] ?? ''); ?>">
                </div>

            </div>

            <label>Address Type</label>

            <div class="types">

                <label>
                    <input type="radio"
                           name="address_type"
                           value="Home"
                           <?php echo (($old['address_type'] ?? 'Home') === 'Home') ? 'checked' : ''; ?>>
                    Home
                </label>

                <label>
                    <input type="radio"
                           name="address_type"
                           value="Work"
                           <?php echo (($old['address_type'] ?? '') === 'Work') ? 'checked' : ''; ?>>
                    Work
                </label>

            </div>

            <div class="check">
                <label>
                    <input type="checkbox"
                           name="default_address"
                           value="1"
                           <?php echo (($old['default_address'] ?? '') === 'Yes') ? 'checked' : ''; ?>>
                    Save as my default address
                </label>
            </div>

            <button type="submit" class="submit">
                CONTINUE & GENERATE DEMO BILL
            </button>

        </form>

    </section>

    <aside class="card summary">

        <h2>Order Summary</h2>

        <div class="summary-row">
            <span>Subtotal</span>
            <span>₹<?php echo number_format($subtotal, 2); ?></span>
        </div>

        <div class="summary-row">
            <span>Estimated GST (3%)</span>
            <span>₹<?php echo number_format($gst, 2); ?></span>
        </div>

        <div class="summary-row">
            <span>Shipping</span>
            <span>FREE</span>
        </div>

        <div class="summary-row total">
            <span>Total</span>
            <span>₹<?php echo number_format($total, 2); ?></span>
        </div>

        <p class="note">
            Student demonstration project.
            GST and amounts are estimates only.
            No real payment is collected or verified.
        </p>

    </aside>

</div>

<footer>
    © <?php echo date('Y'); ?> TANISHQ — Student Demonstration Project
</footer>

</body>
</html>

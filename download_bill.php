<?php
ob_start();

/* =========================================
   TANISHQ - BILL / INVOICE
   PDF using Browser Print - No Composer
========================================= */

if (session_status() === PHP_SESSION_NONE) {
    session_name('TANISHQ_CART');
    session_start();
}

function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($amount) {
    return '₹' . number_format((float)$amount, 2);
}

/* CART */
$cart = $_SESSION['cart'] ?? [];

if (!is_array($cart)) {
    $cart = [];
}

/* CUSTOMER ADDRESS
   Shipping page will save this in session.
*/
$address = $_SESSION['shipping_address'] ?? [];

if (!is_array($address)) {
    $address = [];
}

/* INVOICE NUMBER */
if (empty($_SESSION['invoice_number'])) {
    $_SESSION['invoice_number'] = 'TAN-' . date('Ymd') . '-' . strtoupper(substr(session_id(), 0, 6));
}

$invoiceNumber = $_SESSION['invoice_number'];
$invoiceDate = date('d-m-Y');

/* TOTALS */
$subtotal = 0;
$totalItems = 0;

foreach ($cart as $item) {
    if (!is_array($item)) {
        continue;
    }

    $price = (float)($item['price'] ?? 0);
    $quantity = max(1, (int)($item['quantity'] ?? $item['qty'] ?? 1));

    $subtotal += $price * $quantity;
    $totalItems += $quantity;
}

$gst = round($subtotal * 0.03, 2);
$shipping = 0;
$grandTotal = $subtotal + $gst + $shipping;

$customerName = $address['fullname'] ?? 'Not provided';
$mobile = $address['mobile'] ?? 'Not provided';
$email = $address['email'] ?? 'Not provided';

$house = $address['house'] ?? '';
$street = $address['street'] ?? '';
$landmark = $address['landmark'] ?? '';
$city = $address['city'] ?? '';
$state = $address['state'] ?? '';
$pincode = $address['pincode'] ?? '';
$addressType = $address['address_type'] ?? '';

$fullAddress = implode(', ', array_filter([
    $house,
    $street,
    $landmark,
    $city,
    $state,
    $pincode,
    'India'
]));

$logo = 'images/logo/logo.png.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TANISHQ | Invoice</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    background: #f5eee5;
    color: #332522;
    font-family: 'Poppins', sans-serif;
    padding: 30px 12px;
}

.invoice {
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 45px;
    border: 1px solid #e7d8c5;
    box-shadow: 0 8px 30px rgba(0,0,0,.06);
}

.top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    border-bottom: 2px solid #b38a4a;
    padding-bottom: 25px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand img {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #c49b5a;
}

.brand h1 {
    font-family: 'Playfair Display', serif;
    color: #4a1118;
    font-size: 30px;
    letter-spacing: 3px;
}

.brand p {
    color: #987345;
    font-size: 10px;
    letter-spacing: 3px;
}

.invoice-title {
    text-align: right;
}

.invoice-title h2 {
    color: #4a1118;
    font-family: 'Playfair Display', serif;
    font-size: 27px;
}

.invoice-title p {
    font-size: 12px;
    color: #76645c;
    margin-top: 5px;
}

.details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin: 30px 0;
}

.detail-box h3 {
    color: #8b6129;
    font-size: 13px;
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.detail-box p {
    font-size: 12px;
    line-height: 2;
    color: #55463e;
    overflow-wrap: anywhere;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th {
    background: #4a1118;
    color: #fff;
    padding: 13px 10px;
    text-align: left;
    font-size: 11px;
    font-weight: 500;
}

td {
    border-bottom: 1px solid #eadfd2;
    padding: 13px 10px;
    font-size: 12px;
}

.right {
    text-align: right;
}

.center {
    text-align: center;
}

.totals {
    width: 330px;
    max-width: 100%;
    margin: 25px 0 0 auto;
}

.total-line {
    display: flex;
    justify-content: space-between;
    padding: 9px 0;
    font-size: 13px;
    border-bottom: 1px solid #eee3d7;
}

.grand {
    font-size: 17px;
    color: #4a1118;
    font-weight: 600;
    border-top: 2px solid #b38a4a;
    margin-top: 8px;
    padding-top: 15px;
}

.thanks {
    text-align: center;
    margin-top: 40px;
    padding: 22px;
    background: #fff8ed;
    color: #725333;
    font-size: 12px;
    line-height: 2;
}

.footer {
    text-align: center;
    color: #8a7869;
    font-size: 10px;
    margin-top: 22px;
    line-height: 2;
}

.actions {
    max-width: 900px;
    margin: 20px auto;
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.actions button,
.actions a {
    padding: 13px 24px;
    background: #4a1118;
    color: white;
    border: 0;
    text-decoration: none;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    font-size: 12px;
    letter-spacing: 1px;
}

.actions button:hover,
.actions a:hover {
    background: #8b6129;
}

.empty {
    text-align: center;
    padding: 35px;
    color: #8b6129;
}

@media(max-width:600px) {
    .invoice {
        padding: 22px 15px;
    }

    .details {
        grid-template-columns: 1fr;
    }

    .invoice-title {
        text-align: left;
    }

    table {
        font-size: 10px;
    }

    th, td {
        padding: 9px 5px;
        font-size: 10px;
    }
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .invoice {
        max-width: 100%;
        border: 0;
        box-shadow: none;
        padding: 20px;
    }

    .actions {
        display: none !important;
    }

    @page {
        size: A4;
        margin: 12mm;
    }
}
</style>
</head>

<body>

<div class="invoice">

    <div class="top">
        <div class="brand">
            <img src="<?php echo safe($logo); ?>" alt="TANISHQ Logo">
            <div>
                <h1>TANISHQ</h1>
                <p>TIMELESS ELEGANCE</p>
            </div>
        </div>

        <div class="invoice-title">
            <h2>INVOICE</h2>
            <p>Invoice No: <?php echo safe($invoiceNumber); ?></p>
            <p>Date: <?php echo safe($invoiceDate); ?></p>
        </div>
    </div>

    <?php if (empty($cart)): ?>

        <div class="empty">
            <h2>Your Cart Is Empty</h2>
            <p>Please add jewellery products before generating a bill.</p>
            <br>
            <a href="products.php">Continue Shopping</a>
        </div>

    <?php else: ?>

        <div class="details">

            <div class="detail-box">
                <h3>Customer Details</h3>
                <p><strong>Name:</strong> <?php echo safe($customerName); ?></p>
                <p><strong>Mobile:</strong> <?php echo safe($mobile); ?></p>
                <p><strong>Email:</strong> <?php echo safe($email); ?></p>
            </div>

            <div class="detail-box">
                <h3>Delivery Address</h3>
                <p><?php echo safe($fullAddress ?: 'Address not saved yet'); ?></p>
                <p><strong>Address Type:</strong> <?php echo safe($addressType ?: 'Not provided'); ?></p>
            </div>

        </div>

        <h3 style="color:#4a1118;font-family:'Playfair Display',serif;">
            Order Details
        </h3>

        <table>
            <thead>
                <tr>
                    <th>Sr.</th>
                    <th>Product</th>
                    <th class="center">Qty</th>
                    <th class="right">Price</th>
                    <th class="right">Amount</th>
                </tr>
            </thead>

            <tbody>
                <?php $sr = 1; ?>

                <?php foreach ($cart as $item): ?>
                    <?php
                    if (!is_array($item)) {
                        continue;
                    }

                    $name = $item['name'] ?? 'Jewellery Product';
                    $price = (float)($item['price'] ?? 0);
                    $qty = max(1, (int)($item['quantity'] ?? $item['qty'] ?? 1));
                    $amount = $price * $qty;
                    ?>

                    <tr>
                        <td><?php echo $sr++; ?></td>
                        <td><?php echo safe($name); ?></td>
                        <td class="center"><?php echo $qty; ?></td>
                        <td class="right"><?php echo money($price); ?></td>
                        <td class="right"><?php echo money($amount); ?></td>
                    </tr>

                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="totals">

            <div class="total-line">
                <span>Total Items</span>
                <strong><?php echo $totalItems; ?></strong>
            </div>

            <div class="total-line">
                <span>Subtotal</span>
                <strong><?php echo money($subtotal); ?></strong>
            </div>

            <div class="total-line">
                <span>Estimated GST (3%)</span>
                <strong><?php echo money($gst); ?></strong>
            </div>

            <div class="total-line">
                <span>Shipping</span>
                <strong>FREE</strong>
            </div>

            <div class="total-line grand">
                <span>Grand Total</span>
                <strong><?php echo money($grandTotal); ?></strong>
            </div>

        </div>

        <div class="thanks">
            <h3>Thank You For Shopping With TANISHQ!</h3>
            <p>We appreciate your order.</p>
            <p>Payment Status: Demo / Not Verified</p>
        </div>

    <?php endif; ?>

    <div class="footer">
        © <?php echo date('Y'); ?> TANISHQ Jewellery Shopping Website.
        <br>
        Student Demonstration Project — Not an official TANISHQ invoice.
        <br>
        GST shown is an estimated project calculation, not a tax invoice.
    </div>

</div>

<div class="actions">
    <?php if (!empty($cart)): ?>
        <button onclick="window.print()">DOWNLOAD / SAVE BILL AS PDF</button>
    <?php endif; ?>

    <a href="products.php">CONTINUE SHOPPING</a>
    <a href="cart.php">BACK TO CART</a>
</div>

</body>
</html>

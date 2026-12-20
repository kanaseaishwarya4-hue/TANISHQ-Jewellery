
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | Checkout</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Poppins,sans-serif;background:#fffaf3;color:#332522}
header{background:#4a1118;color:white;padding:20px 7%;display:flex;justify-content:space-between;align-items:center}
.logo{font-family:'Playfair Display',serif;font-size:30px;letter-spacing:4px;color:#e5bd76}
nav a{color:white;text-decoration:none;margin-left:22px;font-size:13px}
.container{max-width:1100px;width:90%;margin:45px auto}
.heading{text-align:center;margin-bottom:30px}
.heading h1{font-family:'Playfair Display',serif;font-size:38px;color:#4a1118}
.heading p{font-size:13px;color:#88756d;margin-top:8px}
.steps{display:flex;justify-content:center;gap:35px;margin:25px 0 35px;flex-wrap:wrap}
.step{font-size:12px;color:#9b8b7c}
.step.active{color:#8b6129;font-weight:600}
.layout{display:grid;grid-template-columns:1.6fr 1fr;gap:25px}
.card{background:white;border:1px solid #eadfd2;padding:27px;border-radius:5px;margin-bottom:20px}
.card h2{font-family:'Playfair Display',serif;color:#4a1118;font-size:23px;margin-bottom:20px}
.address{background:#fffaf3;padding:18px;border:1px solid #eadfd2;font-size:13px;line-height:2;color:#65534b}
.address strong{color:#4a1118}
.edit{display:inline-block;color:#956b35;font-size:12px;margin-top:12px;text-decoration:none}
.product{display:flex;align-items:center;gap:17px;padding:15px 0;border-bottom:1px solid #eee4da}
.product:last-child{border:0}
.product img{width:90px;height:90px;object-fit:cover;background:#f5eadb}
.product h3{font-family:'Playfair Display',serif;color:#4a1118;font-size:17px}
.product p{font-size:11px;color:#88756d;margin-top:5px}
.product .price{font-size:13px;font-weight:600;margin-top:7px}
.summary-line{display:flex;justify-content:space-between;margin:16px 0;font-size:13px;color:#76645c}
.total{border-top:1px solid #e8d9c8;padding-top:18px;font-size:17px;font-weight:600;color:#4a1118}
.payment-btn{display:block;text-align:center;text-decoration:none;background:#4a1118;color:white;padding:15px;margin-top:25px;font-size:12px;letter-spacing:1px}
.note{background:#fff7e9;padding:15px;font-size:11px;color:#806b56;margin-top:18px;line-height:1.8}
.back{color:#75452d;text-decoration:none;font-size:13px}
footer{background:#4a1118;color:#e7d6bd;text-align:center;padding:22px;font-size:12px;margin-top:40px}
@media(max-width:750px){.layout{grid-template-columns:1fr}.container{width:94%}header{flex-wrap:wrap;gap:12px}}
</style>
</head>

<body>

<header>
<div class="logo">TANISHQ</div>
<nav>
<a href="index.php">HOME</a>
<a href="cart.php">CART</a>
<a href="login.php">LOGIN</a>
</nav>
</header>

<main class="container">

<div class="heading">
<h1>Order Checkout</h1>
<p>Review your order before proceeding to payment.</p>
</div>

<div class="steps">
<div class="step">01. Shopping Bag</div>
<div class="step">02. Delivery Address</div>
<div class="step active">03. Checkout</div>
<div class="step">04. Payment</div>
</div>

<div class="layout">

<section>

<div class="card">
<h2>Delivery Address</h2>
<div class="address">
<strong>Delivery Address</strong><br>
Your selected shipping address will appear here after address details are connected.<br>
<strong>Country:</strong> India
</div>
<a href="shipping-address.php" class="edit">Edit Delivery Address →</a>
</div>

<div class="card">
<h2>Order Items</h2>

<!-- Gold Necklace -->
<div class="product">
<img
src="https://images.unsplash.com/photo-1793054733110-b22c822e97b6?auto=format&fit=crop&w=700&q=85"
alt="Gold necklace jewellery"
loading="lazy"
>
<div>
<h3>Classic Gold Necklace</h3>
<p>Gold Jewellery | Quantity: 1</p>
<div class="price">₹45,999</div>
</div>
</div>

<!-- Diamond Jewellery -->
<div class="product">
<img
src="https://images.unsplash.com/photo-1721103418939-5112f0ccfac8?auto=format&fit=crop&w=700&q=85"
alt="Diamond necklace and earrings"
loading="lazy"
>
<div>
<h3>Elegant Diamond Ring</h3>
<p>Diamond Jewellery | Quantity: 1</p>
<div class="price">₹32,500</div>
</div>
</div>

<!-- Gold Earrings -->
<div class="product">
<img
src="https://images.unsplash.com/photo-1721103418236-3e314539f849?auto=format&fit=crop&w=700&q=85"
alt="Gold and diamond earrings"
loading="lazy"
>
<div>
<h3>Traditional Gold Earrings</h3>
<p>Gold Jewellery | Quantity: 1</p>
<div class="price">₹18,750</div>
</div>
</div>

</div>

<a href="cart.php" class="back">← Back to Shopping Cart</a>

</section>

<aside class="card">
<h2>Price Details</h2>

<div class="summary-line">
<span>Subtotal</span>
<span>₹97,249</span>
</div>

<div class="summary-line">
<span>Estimated GST (3%)</span>
<span>₹2,917</span>
</div>

<div class="summary-line">
<span>Shipping Charges</span>
<span style="color:green">FREE</span>
</div>

<div class="summary-line total">
<span>Grand Total</span>
<span>₹1,00,166</span>
</div>

<a href="payment.php" class="payment-btn">CONTINUE TO PAYMENT →</a>

<div class="note">
<strong>Order Information</strong><br>
Please check your products and order amount carefully before continuing. The amount shown is a sample demonstration total.
</div>

</aside>

</div>
</main>

<footer>
© 2026 TANISHQ Jewellery. All Rights Reserved.
</footer>

</body>
</html>

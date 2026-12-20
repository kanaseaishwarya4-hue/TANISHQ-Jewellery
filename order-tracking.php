
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | Track Your Order</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Poppins,sans-serif;background:#fffaf3;color:#332522}
header{background:#4a1118;color:white;padding:20px 7%;display:flex;justify-content:space-between;align-items:center}
.logo{font-family:'Playfair Display',serif;font-size:30px;letter-spacing:4px;color:#e5bd76}
nav a{color:white;text-decoration:none;margin-left:22px;font-size:13px}
.container{max-width:1050px;width:90%;margin:45px auto}
.heading{text-align:center;margin-bottom:35px}
.heading h1{font-family:'Playfair Display',serif;font-size:38px;color:#4a1118}
.heading p{font-size:13px;color:#88756d;margin-top:8px}
.card{background:white;border:1px solid #eadfd2;padding:28px;border-radius:5px;margin-bottom:25px}
.card h2{font-family:'Playfair Display',serif;color:#4a1118;font-size:23px;margin-bottom:20px}
.track-form{display:grid;grid-template-columns:1fr 1fr auto;gap:15px;align-items:end}
.field label{display:block;font-size:12px;margin-bottom:8px;color:#65534b}
.field input{width:100%;padding:14px;border:1px solid #dfd2c5;background:#fffdf9;font-family:Poppins;font-size:12px}
.track-btn{border:0;background:#4a1118;color:white;padding:15px 24px;cursor:pointer;font-family:Poppins;font-size:12px;letter-spacing:1px}
.result{display:none}
.order-info{display:flex;justify-content:space-between;gap:15px;flex-wrap:wrap;background:#fffaf3;padding:18px;margin-bottom:28px;font-size:12px}
.order-info strong{color:#4a1118}
.status{color:#8a682e;font-weight:600}
.timeline{position:relative;margin:25px 0 10px;padding-left:35px}
.timeline:before{content:"";position:absolute;left:10px;top:8px;bottom:8px;width:2px;background:#e5d9cb}
.timeline-item{position:relative;padding:0 0 30px 18px}
.timeline-item:last-child{padding-bottom:0}
.dot{position:absolute;left:-31px;top:4px;width:16px;height:16px;border-radius:50%;background:#d8c9b6;border:3px solid white;box-shadow:0 0 0 1px #d8c9b6}
.timeline-item.done .dot{background:#9b743c;box-shadow:0 0 0 1px #9b743c}
.timeline-item h3{font-family:'Playfair Display',serif;font-size:17px;color:#4a1118}
.timeline-item p{font-size:11px;color:#88756d;margin-top:5px}
.product{display:flex;align-items:center;gap:16px}
.product img{width:95px;height:95px;object-fit:cover;background:#f5eadb}
.product h3{font-family:'Playfair Display',serif;color:#4a1118;font-size:18px}
.product p{font-size:12px;color:#88756d;margin-top:7px}
.error{display:none;color:#a33b3b;font-size:12px;margin-top:15px}
.demo-note{font-size:11px;color:#806b56;background:#fff7e9;padding:14px;margin-top:20px;line-height:1.8}
footer{background:#4a1118;color:#e7d6bd;text-align:center;padding:22px;font-size:12px;margin-top:45px}
@media(max-width:750px){.track-form{grid-template-columns:1fr}.container{width:94%}header{flex-wrap:wrap;gap:12px}}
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
<h1>Track Your Order</h1>
<p>Stay updated on the journey of your beautiful jewellery.</p>
</div>

<section class="card">
<h2>Find Your Order</h2>

<form id="trackForm" class="track-form">
<div class="field">
<label>Order ID *</label>
<input type="text" id="orderId" placeholder="Example: TQ1001" required>
</div>

<div class="field">
<label>Mobile Number *</label>
<input type="tel" id="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
</div>

<button type="submit" class="track-btn">TRACK ORDER →</button>
</form>

<p class="error" id="error">Please enter a valid Order ID and 10-digit mobile number.</p>

<div class="demo-note">
<strong>Demo:</strong> Try Order ID <strong>TQ1001</strong> and mobile number <strong>9876543210</strong> to preview the sample tracking timeline. This is not a real shipment.
</div>
</section>

<section class="card result" id="result">
<h2>Order Tracking Details</h2>

<div class="order-info">
<div>Order ID: <strong id="displayId">TQ1001</strong></div>
<div>Order Date: <strong>14 December 2026</strong></div>
<div>Current Status: <span class="status">Shipped</span></div>
</div>

<div class="product">
<img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=300" alt="Gold necklace">
<div>
<h3>Classic Gold Necklace</h3>
<p>Quantity: 1 | Sample Order</p>
<p style="font-weight:600;color:#8b6129">₹45,999</p>
</div>
</div>

<h2 style="margin-top:35px">Delivery Progress</h2>

<div class="timeline">
<div class="timeline-item done">
<span class="dot"></span>
<h3>Order Placed</h3>
<p>Your order has been received.</p>
</div>

<div class="timeline-item done">
<span class="dot"></span>
<h3>Order Confirmed</h3>
<p>Your sample order has been confirmed.</p>
</div>

<div class="timeline-item done">
<span class="dot"></span>
<h3>Processing</h3>
<p>Your jewellery is being prepared.</p>
</div>

<div class="timeline-item done">
<span class="dot"></span>
<h3>Shipped</h3>
<p>Your sample order has been shipped.</p>
</div>

<div class="timeline-item">
<span class="dot"></span>
<h3>Out for Delivery</h3>
<p>Waiting for delivery update.</p>
</div>

<div class="timeline-item">
<span class="dot"></span>
<h3>Delivered</h3>
<p>Your order will be marked delivered after delivery.</p>
</div>
</div>

</section>

</main>

<footer>
© 2026 TANISHQ Jewellery. All Rights Reserved.
</footer>

<script>
document.getElementById("trackForm").addEventListener("submit",function(event){
    event.preventDefault();

    const orderId = document.getElementById("orderId").value.trim().toUpperCase();
    const mobile = document.getElementById("mobile").value.trim();
    const result = document.getElementById("result");
    const error = document.getElementById("error");

    if(orderId === "TQ1001" && mobile === "9876543210"){
        error.style.display = "none";
        result.style.display = "block";
        document.getElementById("displayId").textContent = orderId;
        result.scrollIntoView({behavior:"smooth"});
    }else{
        result.style.display = "none";
        error.style.display = "block";
    }
});
</script>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | Secure Payment</title>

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
.steps{display:flex;justify-content:center;gap:30px;margin:25px 0 35px;flex-wrap:wrap}
.step{font-size:12px;color:#9b8b7c}
.step.active{color:#8b6129;font-weight:600}
.layout{display:grid;grid-template-columns:1.5fr 1fr;gap:25px}
.card{background:white;border:1px solid #eadfd2;padding:27px;border-radius:5px}
.card h2{font-family:'Playfair Display',serif;color:#4a1118;font-size:23px;margin-bottom:20px}
.method{border:1px solid #e5d9cb;padding:16px;margin-bottom:13px;display:flex;gap:13px;align-items:flex-start;cursor:pointer;transition:.2s}
.method:hover{border-color:#a67c45;background:#fffdf9}
.method input{margin-top:5px;accent-color:#6b2028}
.method strong{display:block;color:#4a1118;font-size:13px}
.method small{display:block;color:#88756d;font-size:11px;margin-top:5px}
.method-content{flex:1}
.extra{display:none;margin-top:13px;padding:15px;background:#fffaf3;border:1px solid #eadfd2}
.extra.active{display:block}
.extra input,.extra select{width:100%;padding:12px;border:1px solid #dfd2c5;background:white;font-family:Poppins;font-size:12px;margin-top:8px}
.qr{display:block;width:150px;height:150px;object-fit:contain;margin:12px auto;background:white}
.upi-apps{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px}
.upi-apps span{background:white;border:1px solid #eadfd2;padding:8px 12px;font-size:11px;color:#4a1118}
.summary-line{display:flex;justify-content:space-between;margin:16px 0;font-size:13px;color:#76645c}
.total{border-top:1px solid #e8d9c8;padding-top:18px;font-size:17px;font-weight:600;color:#4a1118}
.pay-btn{width:100%;border:0;background:#4a1118;color:white;padding:15px;margin-top:25px;cursor:pointer;font-family:Poppins;font-size:12px;letter-spacing:1px}
.note{background:#fff7e9;padding:15px;font-size:11px;color:#806b56;margin-top:18px;line-height:1.8}
.back{display:inline-block;margin-top:20px;color:#75452d;text-decoration:none;font-size:13px}
footer{background:#4a1118;color:#e7d6bd;text-align:center;padding:22px;font-size:12px;margin-top:45px}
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
<h1>Payment Options</h1>
<p>Choose your preferred payment method.</p>
</div>

<div class="steps">
<div class="step">01. Shopping Bag</div>
<div class="step">02. Address</div>
<div class="step">03. Checkout</div>
<div class="step active">04. Payment</div>
</div>

<div class="layout">

<section class="card">
<h2>Select Payment Method</h2>

<form id="paymentForm">

<label class="method">
<input type="radio" name="payment" value="upi" required>
<div class="method-content">
<strong>UPI Payment</strong>
<small>Pay using your UPI ID</small>
<div class="extra" id="upiBox">
<label for="upiId">Enter UPI ID</label>
<input type="text" id="upiId" placeholder="example@upi">
</div>
</div>
</label>

<label class="method">
<input type="radio" name="payment" value="qr">
<div class="method-content">
<strong>Scan & Pay QR</strong>
<small>Scan QR using your UPI application</small>
<div class="extra" id="qrBox">
<p style="font-size:12px;text-align:center">Demo QR placeholder – no real payment can be made.</p>
<svg class="qr" viewBox="0 0 150 150" role="img" aria-label="Decorative demo QR placeholder">
<rect width="150" height="150" fill="white"/>
<g fill="#4a1118">
<path d="M8 8h42v42H8zM16 16v26h26V16zM22 22h14v14H22z"/>
<path d="M100 8h42v42h-42zM108 16v26h26V16zM114 22h14v14h-14z"/>
<path d="M8 100h42v42H8zM16 108v26h26v-26zM22 114h14v14H22z"/>
<path d="M62 8h8v8h-8zM78 8h8v16h-8zM62 30h16v8H62zM86 30h8v16h-8zM62 46h8v8h-8zM78 54h8v8h-8zM94 62h8v8h-8zM110 62h8v8h-8zM126 62h8v8h-8zM62 70h8v8h-8zM78 78h16v8H78zM102 78h8v16h-8zM118 78h8v8h-8zM134 78h8v8h-8zM62 94h8v8h-8zM78 94h8v16h-8zM94 102h8v8h-8zM110 94h8v8h-8zM126 102h16v8h-16zM62 118h8v8h-8zM78 126h8v8h-8zM94 118h16v8H94zM118 126h8v8h-8zM134 118h8v16h-8z"/>
</g>
</svg>
<div class="upi-apps">
<span>Google Pay</span><span>PhonePe</span><span>Paytm</span>
</div>
</div>
</div>
</label>

<label class="method">
<input type="radio" name="payment" value="card">
<div class="method-content">
<strong>Debit / Credit Card</strong>
<small>Visa, Mastercard and RuPay – demo selection only</small>
<div class="extra" id="cardBox">
<p style="font-size:11px;color:#806b56">Card payment is not connected. Do not enter real card details here.</p>
</div>
</div>
</label>

<label class="method">
<input type="radio" name="payment" value="netbanking">
<div class="method-content">
<strong>Net Banking</strong>
<small>Choose your bank – demo selection only</small>
<div class="extra" id="bankBox">
<select id="bankName">
<option value="">Select Bank</option>
<option>State Bank of India</option>
<option>HDFC Bank</option>
<option>ICICI Bank</option>
<option>Axis Bank</option>
<option>Bank of Baroda</option>
</select>
</div>
</div>
</label>

<label class="method">
<input type="radio" name="payment" value="cod">
<div class="method-content">
<strong>Cash on Delivery (COD)</strong>
<small>Pay when your order is delivered</small>
</div>
</label>

<button type="submit" class="pay-btn">CONTINUE →</button>

</form>

<a href="checkout.php" class="back">← Back to Checkout</a>
</section>

<aside class="card">
<h2>Payment Summary</h2>

<div class="summary-line">
<span>Subtotal</span><span>₹97,249</span>
</div>

<div class="summary-line">
<span>Estimated GST (3%)</span><span>₹2,917</span>
</div>

<div class="summary-line">
<span>Shipping</span><span style="color:green">FREE</span>
</div>

<div class="summary-line total">
<span>Payable Amount</span><span>₹1,00,166</span>
</div>

<div class="note">
<strong>Payment Safety</strong><br>
This is a frontend demonstration. No money will be collected, and no real payment will be processed. A real payment gateway must be integrated before accepting payments.
</div>

</aside>

</div>
</main>

<footer>
© 2026 TANISHQ Jewellery. All Rights Reserved.
</footer>

<script>
const radios = document.querySelectorAll('input[name="payment"]');
const boxes = {
    upi: document.getElementById("upiBox"),
    qr: document.getElementById("qrBox"),
    card: document.getElementById("cardBox"),
    netbanking: document.getElementById("bankBox")
};

function updatePaymentOptions(){
    Object.values(boxes).forEach(box => box.classList.remove("active"));

    const selected = document.querySelector('input[name="payment"]:checked');
    if(selected && boxes[selected.value]){
        boxes[selected.value].classList.add("active");
    }
}

radios.forEach(radio => radio.addEventListener("change", updatePaymentOptions));

document.getElementById("paymentForm").addEventListener("submit",function(event){
    event.preventDefault();

    const selected = document.querySelector('input[name="payment"]:checked');
    if(!selected){
        alert("Please select a payment method.");
        return;
    }

    if(selected.value === "upi"){
        const upi = document.getElementById("upiId").value.trim();
        if(!/^[\w.-]+@[\w.-]+$/.test(upi)){
            alert("Please enter a valid demo UPI ID.");
            return;
        }
    }

    if(selected.value === "netbanking" && !document.getElementById("bankName").value){
        alert("Please select a bank.");
        return;
    }

    alert("Demo payment method selected: " + selected.value.toUpperCase() +
          ". No payment has been made. Payment confirmation will be connected later.");
});
</script>

</body>
</html>

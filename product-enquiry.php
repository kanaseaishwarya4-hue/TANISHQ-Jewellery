
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | Product Enquiry</title>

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
.layout{display:grid;grid-template-columns:1fr 1.5fr;gap:25px}
.card{background:white;border:1px solid #eadfd2;padding:28px;border-radius:5px}
.card h2{font-family:'Playfair Display',serif;color:#4a1118;font-size:23px;margin-bottom:20px}
.info-panel{background:#4a1118;color:#fff;padding:30px;border-radius:4px}
.info-panel h2{font-family:'Playfair Display',serif;color:#e5bd76;font-size:27px}
.info-panel p{font-size:12px;line-height:2;color:#ead9c6;margin-top:15px}
.info-item{border-top:1px solid #75434a;padding-top:16px;margin-top:20px;font-size:12px;color:#f3e7d9}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:17px}
.field{display:flex;flex-direction:column;gap:8px}
.field.full{grid-column:1/-1}
label{font-size:12px;color:#65534b}
input,select,textarea{width:100%;padding:13px;border:1px solid #dfd2c5;background:#fffdf9;font-family:Poppins;font-size:12px;outline:none}
input:focus,select:focus,textarea:focus{border-color:#a67c45}
textarea{resize:vertical;min-height:110px}
.submit{width:100%;border:0;background:#4a1118;color:white;padding:15px;margin-top:22px;cursor:pointer;font-family:Poppins;font-size:12px;letter-spacing:1px}
.note{font-size:11px;color:#806b56;background:#fff7e9;padding:14px;margin-top:18px;line-height:1.8}
footer{background:#4a1118;color:#e7d6bd;text-align:center;padding:22px;font-size:12px;margin-top:45px}
@media(max-width:750px){.layout{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.container{width:94%}header{flex-wrap:wrap;gap:12px}}
</style>
</head>

<body>

<header>
<div class="logo">TANISHQ</div>
<nav>
<a href="index.php">HOME</a>
<a href="wishlist.php">WISHLIST</a>
<a href="contact.php">CONTACT</a>
</nav>
</header>

<main class="container">

<div class="heading">
<h1>Product Enquiry</h1>
<p>Have questions about a jewellery piece? Send us your enquiry.</p>
</div>

<div class="layout">

<aside class="info-panel">
<h2>Discover Your Perfect Jewellery</h2>
<p>Need more details about a design, material, size or availability? Share your questions with us using the enquiry form.</p>

<div class="info-item">
<strong>PRODUCT GUIDANCE</strong><br>
Get information about jewellery designs and collections.
</div>

<div class="info-item">
<strong>SIZE & DETAILS</strong><br>
Ask about available sizes, weight and product specifications.
</div>

<div class="info-item">
<strong>ORDER SUPPORT</strong><br>
Get help with product availability and order-related questions.
</div>
</aside>

<section class="card">
<h2>Send Your Enquiry</h2>

<form id="enquiryForm">

<div class="form-grid">

<div class="field">
<label>Full Name *</label>
<input type="text" name="name" placeholder="Enter your name" required>
</div>

<div class="field">
<label>Mobile Number *</label>
<input type="tel" name="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
</div>

<div class="field full">
<label>Email Address *</label>
<input type="email" name="email" placeholder="Enter your email" required>
</div>

<div class="field">
<label>Jewellery Category *</label>
<select name="category" required>
<option value="">Select Category</option>
<option>Gold</option>
<option>Diamond</option>
<option>Rings</option>
<option>Earrings</option>
<option>Necklace & Chains</option>
<option>Mangalsutra</option>
<option>Bangles & Bracelets</option>
<option>Wedding Jewellery</option>
<option>Silver</option>
<option>Other</option>
</select>
</div>

<div class="field">
<label>Product Name / ID</label>
<input type="text" name="product" placeholder="Enter product name or ID">
</div>

<div class="field full">
<label>Enquiry Subject *</label>
<select name="subject" required>
<option value="">Select Subject</option>
<option>Product Price</option>
<option>Gold Purity and Weight</option>
<option>Diamond Details</option>
<option>Product Availability</option>
<option>Size and Customisation</option>
<option>Delivery Information</option>
<option>Other</option>
</select>
</div>

<div class="field full">
<label>Your Message *</label>
<textarea name="message" placeholder="Write your product question here..." required></textarea>
</div>

</div>

<button type="submit" class="submit">SUBMIT ENQUIRY →</button>

<div class="note">
Our enquiry form is currently a frontend demonstration. Your information will not be sent or stored.
</div>

</form>
</section>

</div>
</main>

<footer>
© 2026 TANISHQ Jewellery. All Rights Reserved.
</footer>

<script>
document.getElementById("enquiryForm").addEventListener("submit",function(event){
    event.preventDefault();

    if(!this.reportValidity()) return;

    alert("Your demo enquiry form is validated successfully. No enquiry has been sent.");
});
</script>

</body>
</html>

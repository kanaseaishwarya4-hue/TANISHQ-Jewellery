
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | Return & Exchange</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Poppins,sans-serif;background:#fffaf3;color:#332522}
header{background:#4a1118;color:white;padding:20px 7%;display:flex;justify-content:space-between;align-items:center}
.logo{font-family:'Playfair Display',serif;font-size:30px;letter-spacing:4px;color:#e5bd76}
nav a{color:white;text-decoration:none;margin-left:22px;font-size:13px}
.container{max-width:1050px;width:90%;margin:45px auto}
.heading{text-align:center;margin-bottom:35px}
.heading h1{font-family:'Playfair Display',serif;font-size:37px;color:#4a1118}
.heading p{font-size:13px;color:#88756d;margin-top:8px}
.card{background:white;border:1px solid #eadfd2;padding:28px;border-radius:5px}
.card h2{font-family:'Playfair Display',serif;color:#4a1118;font-size:23px;margin-bottom:22px}
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
.field{display:flex;flex-direction:column;gap:8px}
.field.full{grid-column:1/-1}
label{font-size:12px;color:#65534b}
input,select,textarea{width:100%;padding:13px;border:1px solid #dfd2c5;background:#fffdf9;font-family:Poppins;font-size:12px;outline:none}
input:focus,select:focus,textarea:focus{border-color:#a67c45}
textarea{resize:vertical;min-height:100px}
.choice{display:flex;gap:12px;flex-wrap:wrap}
.choice label{border:1px solid #dfd2c5;padding:13px 18px;cursor:pointer}
.choice input{width:auto;margin-right:7px;accent-color:#6b2028}
.upload{border:1px dashed #c9ad86;padding:20px;background:#fffaf3}
.upload input{border:0;padding:8px 0}
.submit{width:100%;border:0;background:#4a1118;color:white;padding:15px;margin-top:25px;cursor:pointer;font-family:Poppins;font-size:12px;letter-spacing:1px}
.note{background:#fff7e9;padding:15px;font-size:11px;color:#806b56;margin-top:20px;line-height:1.8}
.back{display:inline-block;margin-top:20px;color:#75452d;text-decoration:none;font-size:13px}
footer{background:#4a1118;color:#e7d6bd;text-align:center;padding:22px;font-size:12px;margin-top:45px}
@media(max-width:700px){.form-grid{grid-template-columns:1fr}.field.full{grid-column:auto}.container{width:94%}header{flex-wrap:wrap;gap:12px}}
</style>
</head>

<body>

<header>
<div class="logo">TANISHQ</div>
<nav>
<a href="index.php">HOME</a>
<a href="order-tracking.php">TRACK ORDER</a>
<a href="contact.php">CONTACT</a>
</nav>
</header>

<main class="container">

<div class="heading">
<h1>Return & Exchange</h1>
<p>We are here to help with your jewellery purchase.</p>
</div>

<section class="card">
<h2>Submit Your Request</h2>

<form id="returnForm">

<div class="form-grid">

<div class="field">
<label>Order ID *</label>
<input type="text" name="order_id" placeholder="Example: TQ1001" required>
</div>

<div class="field">
<label>Customer Name *</label>
<input type="text" name="customer_name" placeholder="Enter full name" required>
</div>

<div class="field">
<label>Mobile Number *</label>
<input type="tel" name="mobile" placeholder="10-digit mobile number" pattern="[0-9]{10}" maxlength="10" required>
</div>

<div class="field">
<label>Email Address *</label>
<input type="email" name="email" placeholder="Enter email address" required>
</div>

<div class="field full">
<label>Product Name *</label>
<input type="text" name="product" placeholder="Enter purchased jewellery name" required>
</div>

<div class="field full">
<label>Request Type *</label>
<div class="choice">
<label><input type="radio" name="request_type" value="Return" required> Return</label>
<label><input type="radio" name="request_type" value="Exchange"> Exchange</label>
</div>
</div>

<div class="field">
<label>Reason for Return / Exchange *</label>
<select name="reason" required>
<option value="">Select Reason</option>
<option>Wrong Product Received</option>
<option>Damaged Product</option>
<option>Product Different from Description</option>
<option>Size Issue</option>
<option>Design / Style Issue</option>
<option>Other</option>
</select>
</div>

<div class="field">
<label>Product Condition *</label>
<select name="condition" required>
<option value="">Select Condition</option>
<option>Unused and Original Packaging</option>
<option>Packaging Damaged</option>
<option>Product Issue</option>
<option>Other</option>
</select>
</div>

<div class="field full">
<label>Additional Details</label>
<textarea name="details" placeholder="Please explain your request..."></textarea>
</div>

<div class="field full">
<label>Upload Product Image (Optional)</label>
<div class="upload">
<input type="file" name="product_image" accept="image/png,image/jpeg,image/webp">
<small style="font-size:10px;color:#88756d">Allowed formats: JPG, PNG, WebP.</small>
</div>
</div>

</div>

<button type="submit" class="submit">SUBMIT REQUEST →</button>

</form>

<div class="note">
<strong>Important Information</strong><br>
Return and exchange eligibility depends on the applicable jewellery product policy, order details and inspection. This demonstration form does not submit a real request.
</div>

<a href="index.php" class="back">← Back to Home</a>
</section>

</main>

<footer>
© 2026 TANISHQ Jewellery. All Rights Reserved.
</footer>

<script>
document.getElementById("returnForm").addEventListener("submit",function(event){
    event.preventDefault();

    if(!this.reportValidity()) return;

    alert("Your demo return / exchange form is validated. No real request has been submitted.");
});
</script>

</body>
</html>

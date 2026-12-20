
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | TANISHQ</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#faf6ef;color:#34251e}
a{text-decoration:none;color:#a77b43}
.top{text-align:center;padding:12px;background:#34251e;color:#f8e8cf;font-size:11px;letter-spacing:2px}
header{background:white;padding:20px 6%;display:flex;justify-content:space-between;align-items:center}
.logo{font:30px 'Playfair Display',serif;letter-spacing:4px;color:#34251e}
.logo span{color:#b58a50}
header a{font-size:12px;margin-left:20px}
.hero{height:300px;background:linear-gradient(#24170a50,#24170a70),url('https://images.unsplash.com/photo-1758995115867-4ef47c98824e?auto=format&fit=crop&w=1600&q=85') center/cover;display:grid;place-items:center;text-align:center;color:white}
.hero h1{font:48px 'Playfair Display',serif}
.hero p{font-size:12px;letter-spacing:2px;margin-top:15px}
.wrapper{max-width:1150px;margin:65px auto;padding:0 25px;display:grid;grid-template-columns:.8fr 1.2fr;gap:40px}
.info h2,.form h2{font:32px 'Playfair Display',serif;margin-bottom:15px}
.info>p{font-size:13px;color:#81766c;line-height:1.9;margin-bottom:25px}
.info-card{background:white;border:1px solid #e9dfd2;padding:20px;margin-bottom:15px}
.info-card h3{font:19px 'Playfair Display',serif;margin-bottom:8px}
.info-card p{font-size:12px;color:#81766c;line-height:1.8}
.form{background:white;padding:35px;border:1px solid #e9dfd2}
.form>p{font-size:12px;color:#81766c;margin-bottom:20px}
label{display:block;font-size:11px;margin:16px 0 7px}
input,select,textarea{width:100%;padding:13px;border:1px solid #e5dbcf;background:#fffdfa;font:13px 'DM Sans',sans-serif;outline:none}
input:focus,select:focus,textarea:focus{border-color:#b58a50}
textarea{height:120px;resize:vertical}
.row{display:grid;grid-template-columns:1fr 1fr;gap:15px}
button{background:#a77b43;color:white;border:0;padding:15px 25px;margin-top:22px;letter-spacing:2px;cursor:pointer;width:100%}
button:hover{background:#78532d}
footer{background:#34251e;color:#d4c5b5;text-align:center;padding:28px;font-size:12px}
@media(max-width:750px){.wrapper{grid-template-columns:1fr}.row{grid-template-columns:1fr}header{flex-direction:column;gap:15px}.hero h1{font-size:37px}}
</style>
</head>
<body>

<div class="top">WE ARE HERE TO HELP YOU DISCOVER THE PERFECT JEWELLERY</div>

<header>
    <div class="logo">TANISHQ<span>.</span></div>
    <div>
        <a href="index.php">HOME</a>
        <a href="login.php">LOGIN</a>
        <a href="register.php">REGISTER</a>
    </div>
</header>

<section class="hero">
    <div>
        <h1>Let's Connect</h1>
        <p>WE WOULD LOVE TO HEAR FROM YOU</p>
    </div>
</section>

<main class="wrapper">

    <section class="info">
        <h2>Get In Touch</h2>
        <p>
            Have a question about our jewellery collections?
            Need assistance with an order? Send us a message.
        </p>

        <div class="info-card">
            <h3>✉ Email Support</h3>
            <p>Use the contact form to send your enquiry.</p>
        </div>

        <div class="info-card">
            <h3>☎ Phone Support</h3>
            <p>Contact details will be updated by the website administrator.</p>
        </div>

        <div class="info-card">
            <h3>◇ Shopping Assistance</h3>
            <p>Get help with products, orders, payments and exchanges.</p>
        </div>
    </section>

    <section class="form">
        <h2>Send Us A Message</h2>
        <p>Fill in the details below and submit your enquiry.</p>

        <form onsubmit="event.preventDefault();alert('Thank you! This is a demo form. Message storage and email service are not connected yet.');">
            <div class="row">
                <div>
                    <label>YOUR NAME</label>
                    <input type="text" placeholder="Enter your name" required>
                </div>
                <div>
                    <label>EMAIL ADDRESS</label>
                    <input type="email" placeholder="Enter your email" required>
                </div>
            </div>

            <div class="row">
                <div>
                    <label>MOBILE NUMBER</label>
                    <input type="tel" pattern="[0-9]{10}" placeholder="10 digit number" required>
                </div>
                <div>
                    <label>ENQUIRY TYPE</label>
                    <select required>
                        <option value="">Select enquiry</option>
                        <option>Product Information</option>
                        <option>Order Status</option>
                        <option>Payment Related</option>
                        <option>Return / Exchange</option>
                        <option>Other</option>
                    </select>
                </div>
            </div>

            <label>SUBJECT</label>
            <input type="text" placeholder="Enter subject" required>

            <label>YOUR MESSAGE</label>
            <textarea placeholder="Write your message here..." required></textarea>

            <button type="submit">SEND MESSAGE</button>
        </form>
    </section>

</main>

<footer>
    © 2026 TANISHQ Jewellery Website | BCA Project Demo
    <p style="margin-top:10px"><a href="index.php">Back to Homepage</a></p>
</footer>

</body>
</html>

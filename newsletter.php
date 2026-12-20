
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Newsletter | TANISHQ</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'DM Sans',sans-serif;background:#faf6ef;color:#34251e}
a{text-decoration:none;color:#a77b43}
.top{background:#34251e;color:#f8e8cf;text-align:center;padding:11px;font-size:11px;letter-spacing:2px}
header{background:white;padding:20px 6%;display:flex;justify-content:space-between;align-items:center}
.logo{font:30px 'Playfair Display',serif;letter-spacing:4px}
.logo span{color:#b58a50}
header a{font-size:12px;margin-left:20px}
.hero{height:320px;background:linear-gradient(#24170a35,#24170a75),url('https://images.unsplash.com/photo-1727404602610-a62b430e285c?auto=format&fit=crop&w=1600&q=85') center/cover;display:grid;place-items:center;text-align:center;color:white;padding:20px}
.hero small{letter-spacing:4px;color:#f1d6a9;font-size:11px}
.hero h1{font:48px 'Playfair Display',serif;margin-top:15px}
.hero p{font-size:13px;margin-top:12px;letter-spacing:1px}
.wrapper{max-width:950px;margin:65px auto;padding:0 25px}
.card{background:white;display:grid;grid-template-columns:1fr 1fr;box-shadow:0 12px 40px #34251e12}
.image{min-height:500px;background:url('https://images.unsplash.com/photo-1793054733110-b22c822e97b6?auto=format&fit=crop&w=1000&q=85') center/cover}
.form{padding:45px 38px}
.form h2{font:32px 'Playfair Display',serif;margin-bottom:12px}
.form>p{font-size:12px;color:#81766c;line-height:1.8;margin-bottom:24px}
label{display:block;font-size:11px;margin:16px 0 8px}
input[type=text],input[type=email]{width:100%;padding:14px;border:1px solid #e5dbcf;outline:none;font-family:inherit}
input:focus{border-color:#b58a50}
.options{display:grid;grid-template-columns:1fr 1fr;gap:13px;margin-top:12px}
.options label{display:flex;align-items:center;gap:8px;margin:0;font-size:12px;color:#65594d}
.options input{accent-color:#a77b43}
.consent{display:flex;gap:9px;margin-top:22px;font-size:11px;line-height:1.6;color:#81766c}
.consent input{accent-color:#a77b43;margin-top:3px}
button{width:100%;padding:15px;background:#a77b43;color:white;border:0;margin-top:22px;letter-spacing:2px;cursor:pointer}
button:hover{background:#78532d}
.note{text-align:center;font-size:10px;color:#9a8e81;margin-top:15px;line-height:1.7}
footer{background:#34251e;color:#d4c5b5;text-align:center;padding:28px;font-size:12px}
@media(max-width:700px){header{flex-direction:column;gap:15px}.card{grid-template-columns:1fr}.image{min-height:260px}.form{padding:32px 23px}.hero h1{font-size:36px}}
</style>
</head>
<body>

<div class="top">A LITTLE MORE BEAUTY IN YOUR INBOX</div>

<header>
    <div class="logo">TANISHQ<span>.</span></div>
    <div>
        <a href="index.php">HOME</a>
        <a href="login.php">LOGIN</a>
        <a href="contact.php">CONTACT</a>
    </div>
</header>

<section class="hero">
    <div>
        <small>THE TANISHQ LETTER</small>
        <h1>Stay In The Shine</h1>
        <p>DISCOVER NEW COLLECTIONS, STORIES AND SPECIAL UPDATES</p>
    </div>
</section>

<main class="wrapper">
    <div class="card">
        <div class="image"></div>

        <section class="form">
            <h2>Join Our Newsletter</h2>
            <p>
                Be among the first to discover new jewellery collections,
                styling inspiration and updates from our world.
            </p>

            <form onsubmit="event.preventDefault();alert('Thank you for subscribing! This is a demo form. Newsletter storage and email service are not connected yet.');">
                <label>YOUR NAME</label>
                <input type="text" placeholder="Enter your name" required>

                <label>EMAIL ADDRESS</label>
                <input type="email" placeholder="Enter your email address" required>

                <label>WHAT WOULD YOU LIKE TO RECEIVE?</label>
                <div class="options">
                    <label><input type="checkbox" name="updates[]" value="New Collections"> New Collections</label>
                    <label><input type="checkbox" name="updates[]" value="Offers"> Special Offers</label>
                    <label><input type="checkbox" name="updates[]" value="Gold Jewellery"> Gold Jewellery</label>
                    <label><input type="checkbox" name="updates[]" value="Diamond Jewellery"> Diamond Jewellery</label>
                </div>

                <label class="consent">
                    <input type="checkbox" required>
                    <span>I agree to receive newsletter updates and understand that I can unsubscribe anytime.</span>
                </label>

                <button type="submit">SUBSCRIBE NOW</button>
            </form>

            <div class="note">
                Your information is for this project demo only.
                No email subscription is stored yet.
            </div>
        </section>
    </div>
</main>

<footer>
    © 2026 TANISHQ Jewellery Website | BCA Project Demo
    <p style="margin-top:10px"><a href="index.php">Back to Homepage</a></p>
</footer>

</body>
</html>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Review | TANISHQ</title>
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
.hero{height:290px;background:linear-gradient(#24170a40,#24170a75),url('https://images.unsplash.com/photo-1721103418236-3e314539f849?auto=format&fit=crop&w=1600&q=85') center/cover;display:grid;place-items:center;text-align:center;color:white}
.hero h1{font:47px 'Playfair Display',serif}
.hero p{font-size:12px;letter-spacing:2px;margin-top:14px}
.wrapper{max-width:900px;margin:60px auto;padding:0 25px}
.card{background:white;padding:42px;border:1px solid #e9dfd2;box-shadow:0 12px 35px #34251e10}
.card h2{font:32px 'Playfair Display',serif}
.intro{font-size:12px;color:#81766c;margin:10px 0 25px;line-height:1.8}
label{display:block;font-size:11px;margin:17px 0 8px}
input,select,textarea{width:100%;padding:13px;border:1px solid #e5dbcf;background:#fffdfa;outline:none;font:13px 'DM Sans',sans-serif}
input:focus,select:focus,textarea:focus{border-color:#b58a50}
textarea{height:125px;resize:vertical}
.row{display:grid;grid-template-columns:1fr 1fr;gap:17px}
.stars{display:flex;flex-direction:row-reverse;justify-content:flex-end;gap:8px;margin:12px 0}
.stars input{display:none}
.stars label{font-size:32px;color:#d8cec1;cursor:pointer;margin:0;width:auto}
.stars label:hover,.stars label:hover~label,.stars input:checked~label{color:#c49442}
.file{padding:12px;background:#fffdfa}
button{width:100%;padding:15px;background:#a77b43;color:white;border:0;margin-top:25px;letter-spacing:2px;cursor:pointer}
button:hover{background:#78532d}
.hint{font-size:10px;color:#96897c;margin-top:8px;line-height:1.6}
footer{background:#34251e;color:#d4c5b5;text-align:center;padding:28px;font-size:12px}
@media(max-width:700px){header{flex-direction:column;gap:15px}.row{grid-template-columns:1fr}.card{padding:27px 20px}.hero h1{font-size:36px}}
</style>
</head>
<body>

<div class="top">YOUR EXPERIENCE MAKES US BETTER</div>

<header>
    <div class="logo">TANISHQ<span>.</span></div>
    <div>
        <a href="index.php">HOME</a>
        <a href="cart.php">CART</a>
        <a href="contact.php">CONTACT</a>
    </div>
</header>

<section class="hero">
    <div>
        <h1>Share Your Experience</h1>
        <p>YOUR WORDS HELP US SHINE BRIGHTER</p>
    </div>
</section>

<main class="wrapper">
    <section class="card">
        <h2>Write a Product Review</h2>
        <p class="intro">Tell us about your jewellery experience. Share your feedback and rating.</p>

        <form onsubmit="event.preventDefault();alert('Thank you for your review! This is a demo form. Reviews are not stored yet.');">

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
                    <label>PRODUCT CATEGORY</label>
                    <select required>
                        <option value="">Select category</option>
                        <option>Gold Jewellery</option>
                        <option>Diamond Jewellery</option>
                        <option>Necklaces</option>
                        <option>Earrings</option>
                        <option>Rings</option>
                        <option>Bracelets</option>
                        <option>Bangles</option>
                    </select>
                </div>
                <div>
                    <label>PRODUCT NAME / ID</label>
                    <input type="text" placeholder="Enter product name or ID" required>
                </div>
            </div>

            <label>YOUR RATING</label>
            <div class="stars">
                <input type="radio" name="rating" id="star5" value="5" required>
                <label for="star5" title="5 stars">★</label>

                <input type="radio" name="rating" id="star4" value="4">
                <label for="star4" title="4 stars">★</label>

                <input type="radio" name="rating" id="star3" value="3">
                <label for="star3" title="3 stars">★</label>

                <input type="radio" name="rating" id="star2" value="2">
                <label for="star2" title="2 stars">★</label>

                <input type="radio" name="rating" id="star1" value="1">
                <label for="star1" title="1 star">★</label>
            </div>

            <label>REVIEW TITLE</label>
            <input type="text" placeholder="Give your review a title" required>

            <label>YOUR REVIEW</label>
            <textarea placeholder="Share your experience with this product..." required></textarea>

            <label>UPLOAD PRODUCT IMAGE (OPTIONAL)</label>
            <input class="file" type="file" accept="image/*">
            <p class="hint">Optional: Choose a jewellery product image from your device. This demo does not upload or store the file.</p>

            <button type="submit">SUBMIT REVIEW</button>
        </form>
    </section>
</main>

<footer>
    © 2026 TANISHQ Jewellery Website | BCA Project Demo
    <p style="margin-top:10px"><a href="index.php">Back to Homepage</a></p>
</footer>

</body>
</html>

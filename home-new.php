
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TANISHQ | The Art of Jewellery</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

<style>
:root{
    --ivory:#f8f4ec;
    --cream:#eee5d7;
    --gold:#c7a66a;
    --dark:#29211d;
    --brown:#594239;
    --white:#fffdf8;
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'DM Sans',sans-serif;background:var(--ivory);color:var(--dark)}
a{text-decoration:none;color:inherit}
.announcement{background:var(--dark);color:#ead8b8;text-align:center;padding:10px;font-size:10px;letter-spacing:2px}
header{padding:22px 6%;display:flex;align-items:center;justify-content:space-between;background:var(--ivory);position:sticky;top:0;z-index:10;border-bottom:1px solid #e5dac8}
.logo{font-family:'Playfair Display',serif;font-size:31px;letter-spacing:5px;color:#59412d}
nav{display:flex;gap:25px;align-items:center}
nav a,.header-actions a{font-size:11px;letter-spacing:1px}
nav a:hover,.header-actions a:hover{color:#ad8547}
.header-actions{display:flex;gap:17px}
.menu-btn{display:none;padding:9px 12px;border:1px solid var(--gold);background:none}
.hero{display:grid;grid-template-columns:45% 55%;min-height:570px;background:#e9dfd0}
.hero-copy{display:flex;flex-direction:column;justify-content:center;padding:65px 12%}
.eyebrow{font-size:10px;letter-spacing:4px;color:#947346}
.hero h1{font-family:'Playfair Display',serif;font-size:55px;line-height:1.16;margin:22px 0;color:#3d3028}
.hero p{font-size:13px;line-height:2;color:#76665b;margin-bottom:28px}
.btn{display:inline-block;background:var(--dark);color:white;padding:15px 25px;font-size:10px;letter-spacing:2px;width:max-content}
.btn:hover{background:#8c693c}
.hero-image{min-height:570px;background:url('https://images.unsplash.com/photo-1617038220319-276d3cfab638?auto=format&fit=crop&w=1200&q=85') center/cover}
.section{padding:75px 7%}
.heading{text-align:center;margin-bottom:38px}
.heading small{color:#a17d48;letter-spacing:3px;font-size:10px}
.heading h2{font-family:'Playfair Display',serif;font-size:38px;margin-top:12px;color:#47372d}
.heading p{font-size:12px;color:#897a6d;margin-top:9px}
.categories{display:grid;grid-template-columns:repeat(5,1fr);gap:17px}
.cat{background:#eee4d5;text-align:center;padding:27px 10px;border:1px solid #e4d5c0;transition:.3s}
.cat:hover{background:#dfcfb6;transform:translateY(-5px)}
.cat b{font-family:'Playfair Display',serif;font-size:18px;font-weight:500;display:block}
.cat span{font-size:10px;color:#92754e;display:block;margin-top:8px}
.featured{background:#fffdf8}
.products{display:grid;grid-template-columns:repeat(3,1fr);gap:23px}
.product{background:#f8f3eb;text-align:center;padding-bottom:22px}
.product img{width:100%;height:320px;object-fit:cover;display:block}
.product h3{font-family:'Playfair Display',serif;font-size:21px;margin:19px 0 7px}
.product p{font-size:11px;color:#92754e;margin-bottom:15px}
.product a{display:inline-block;border:1px solid #aa8958;padding:10px 20px;font-size:10px;letter-spacing:1px}
.product a:hover{background:#59412d;color:white}
.story{display:grid;grid-template-columns:1fr 1fr;align-items:center;background:#e9dfd0}
.story-image{height:400px;background:url('https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1000&q=85') center/cover}
.story-copy{padding:50px 12%}
.story-copy h2{font-family:'Playfair Display',serif;font-size:38px;margin:17px 0}
.story-copy p{font-size:13px;line-height:2;color:#76665b;margin-bottom:25px}
.service-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.service{background:#fffdf8;padding:25px 13px;text-align:center;border:1px solid #e9dfd1}
.service h3{font-family:'Playfair Display',serif;font-size:17px;margin-bottom:9px}
.service p{font-size:10px;color:#897a6d}
footer{background:#29211d;color:#eee0ca;padding:55px 7% 20px}
.footer-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:30px}
footer h3{font-family:'Playfair Display',serif;color:#d4b77f;font-size:20px;margin-bottom:17px}
footer a{display:block;color:#d9cbb8;font-size:11px;margin:11px 0}
footer a:hover{color:#fff}
.footer-bottom{text-align:center;border-top:1px solid #55463b;margin-top:35px;padding-top:20px;font-size:10px;color:#b8a994}
@media(max-width:900px){
 .categories{grid-template-columns:repeat(3,1fr)}
 nav{gap:12px}
 .hero h1{font-size:43px}
}
@media(max-width:650px){
 header{flex-wrap:wrap}
 .menu-btn{display:block}
 nav{display:none;width:100%;flex-direction:column;align-items:flex-start;padding:15px 0}
 nav.show{display:flex}
 .header-actions{margin-left:auto}
 .hero{grid-template-columns:1fr}
 .hero-copy{padding:55px 8%}
 .hero-image{min-height:350px}
 .categories{grid-template-columns:repeat(2,1fr)}
 .products{grid-template-columns:1fr}
 .story{grid-template-columns:1fr}
 .story-copy{padding:40px 8%}
 .service-grid{grid-template-columns:repeat(2,1fr)}
 .footer-grid{grid-template-columns:repeat(2,1fr)}
 .section{padding:50px 5%}
}
@media(max-width:400px){.footer-grid{grid-template-columns:1fr}}
</style>
</head>

<body>

<div class="announcement">
A WORLD OF BEAUTIFUL JEWELLERY • DISCOVER YOUR SIGNATURE STYLE
</div>

<header>
<a href="home-new.php" class="logo">TANISHQ</a>

<button class="menu-btn" onclick="document.querySelector('nav').classList.toggle('show')">☰ MENU</button>

<nav>
<a href="home-new.php">HOME</a>
<a href="#categories">CATEGORIES</a>
<a href="#collections">COLLECTIONS</a>
<a href="#story">OUR STORY</a>
<a href="contact.php">CONTACT</a>
</nav>

<div class="header-actions">
<a href="wishlist.php">♡ WISHLIST</a>
<a href="cart.php">CART</a>
<a href="login.php">LOGIN</a>
</div>
</header>

<section class="hero">
<div class="hero-copy">
<div class="eyebrow">CRAFTED TO BE CHERISHED</div>
<h1>Jewellery That Speaks Your Story</h1>
<p>Discover the beauty of timeless craftsmanship. Explore elegant jewellery designs created for your most precious moments.</p>
<a href="#collections" class="btn">DISCOVER COLLECTION</a>
</div>
<div class="hero-image"></div>
</section>

<section class="section" id="categories">
<div class="heading">
<small>EXPLORE THE WORLD OF TANISHQ</small>
<h2>Find Your Favourite</h2>
<p>Beautiful designs for every style and occasion</p>
</div>

<div class="categories">
<a class="cat" href="product-enquiry.php"><b>Gold Jewellery</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Diamond</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Earrings</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Rings</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Mangalsutra</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Bangles</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Necklaces</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Wedding</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Daily Wear</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Gemstones</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Men's Jewellery</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Gifting</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Gold Coins</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>Silver</b><span>DISCOVER</span></a>
<a class="cat" href="product-enquiry.php"><b>New Arrivals</b><span>DISCOVER</span></a>
</div>
</section>

<section class="section featured" id="collections">
<div class="heading">
<small>THE SIGNATURE EDIT</small>
<h2>Curated For You</h2>
<p>Explore our handpicked jewellery inspirations</p>
</div>

<div class="products">
<div class="product">
<img src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=750&q=85" alt="Jewellery necklace">
<h3>Timeless Necklaces</h3>
<p>Grace in every detail</p>
<a href="product-enquiry.php">EXPLORE</a>
</div>

<div class="product">
<img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=750&q=85" alt="Diamond ring">
<h3>Elegant Rings</h3>
<p>Made for special moments</p>
<a href="product-enquiry.php">EXPLORE</a>
</div>

<div class="product">
<img src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?auto=format&fit=crop&w=750&q=85" alt="Jewellery earrings">
<h3>Beautiful Earrings</h3>
<p>Everyday sophistication</p>
<a href="product-enquiry.php">EXPLORE</a>
</div>
</div>
</section>

<section class="story" id="story">
<div class="story-image"></div>
<div class="story-copy">
<div class="eyebrow">BEAUTY IN EVERY DETAIL</div>
<h2>A Celebration of Craftsmanship</h2>
<p>Jewellery is more than an accessory. It celebrates memories, traditions and the moments that make life special. Discover designs that reflect your individuality.</p>
<a href="register.php" class="btn">JOIN OUR WORLD</a>
</div>
</section>

<section class="section">
<div class="heading">
<small>HERE TO HELP</small>
<h2>Your Shopping Services</h2>
<p>Simple access to your jewellery shopping needs</p>
</div>

<div class="service-grid">
<a class="service" href="order-tracking.php"><h3>Track Order</h3><p>Follow your order</p></a>
<a class="service" href="return-exchange.php"><h3>Returns</h3><p>Return or exchange</p></a>
<a class="service" href="contact.php"><h3>Contact Us</h3><p>We are here to help</p></a>
<a class="service" href="product-enquiry.php"><h3>Product Enquiry</h3><p>Ask about a design</p></a>
<a class="service" href="shipping-address.php"><h3>Shipping Address</h3><p>Delivery information</p></a>
<a class="service" href="checkout.php"><h3>Checkout</h3><p>Review your order</p></a>
<a class="service" href="payment.php"><h3>Payment</h3><p>Payment options demo</p></a>
<a class="service" href="review.php"><h3>Write a Review</h3><p>Share your feedback</p></a>
</div>
</section>

<section class="section" style="background:#eee5d7">
<div class="heading">
<small>STAY CONNECTED</small>
<h2>Be Part of Our World</h2>
<p>Get updates about new collections and jewellery inspiration</p>
<a href="newsletter.php" class="btn" style="margin-top:22px">SUBSCRIBE NOW</a>
</div>
</section>

<footer>
<div class="footer-grid">

<div>
<h3>TANISHQ</h3>
<p style="font-size:11px;line-height:1.9;color:#d9cbb8">An elegant jewellery shopping website project. Discover beautiful designs and collections.</p>
</div>

<div>
<h3>MY ACCOUNT</h3>
<a href="login.php">Login</a>
<a href="register.php">Create Account</a>
<a href="forgot-password.php">Forgot Password</a>
<a href="wishlist.php">My Wishlist</a>
<a href="cart.php">Shopping Cart</a>
</div>

<div>
<h3>CUSTOMER CARE</h3>
<a href="contact.php">Contact Us</a>
<a href="order-tracking.php">Order Tracking</a>
<a href="return-exchange.php">Return & Exchange</a>
<a href="review.php">Product Review</a>
<a href="newsletter.php">Newsletter</a>
</div>

<div>
<h3>ADMIN PANEL</h3>
<a href="admin-login.php">Admin Login</a>
<a href="add-product.php">Add Product</a>
<a href="add-category.php">Add Category</a>
</div>

</div>

<div class="footer-bottom">
© 2026 TANISHQ | Jewellery Shopping Website Academic Project
</div>
</footer>

</body>
</html>

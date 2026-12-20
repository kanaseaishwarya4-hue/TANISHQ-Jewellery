<?php
ob_start();

if (session_status() === PHP_SESSION_NONE) {
    session_name('TANISHQ_CART');
    session_start();
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function jewelleryImage($path) {
    return 'images/' . implode('/', array_map('rawurlencode', explode('/', $path)));
}

/* LOGO */
$logo = jewelleryImage('logo/logo.png.png');

/* CART COUNT */
$cartCount = 0;

foreach ($_SESSION['cart'] as $item) {
    $cartCount += (int)($item['quantity'] ?? $item['qty'] ?? 1);
}

/* CATEGORIES */
$categories = [
    ["Necklaces", "necklaces/necklace1.jpg.jpg"],
    ["Earrings", "earings/e1.jpg.jpg"],
    ["Diamond Rings", "diamond-rings/diamond-rings/ring1.jpg.jpg"],
    ["Bangles", "Bangles/b.1jpg.jpg"],
    ["Bracelets", "Bracelets/ba1.jpg.jpeg"],
    ["Mangalsutra", "Mangalsutra/m1.jpg.jpeg"],
    ["Chains", "Chains/c1.jpg.jpeg"],
    ["Pendants", "Pendants/p1.jpg.jpeg"],
    ["Nose Pins", "Nose Pins/n1.jpg.jpeg"],
    ["Payal", "payal/pa1.jpg.jpeg"],
    ["Bridal Jewellery Sets", "Bridal Jewellery Sets/set1.jpg.jpeg"],
    ["Maang Tikka", "Maang Tikka/ma1.jpg.jpeg"],
    ["Bajuband", "Bajuband/11.jpg.jpeg"],
    ["Hathphool", "Hathphool/ha1.jpg.jpeg"],
    ["Men's Rings", "Men's Rings/ma1.jpg.jpeg"],
    ["Hair Accessories", "Hair Accessories/1.jpg.jpeg"],
    ["Toe Rings", "Toe/to1.jpg.jpeg"],
    ["Waist Belt", "Waist Belt/wa1.jpg.jpeg"]
];

/* FEATURED PRODUCTS */
$featured = [
    [
        "name" => "Royal Necklace",
        "category" => "Necklaces",
        "image" => "necklaces/necklace2.jpg.jpg",
        "tag" => "SIGNATURE COLLECTION",
        "price" => "₹28,500"
    ],
    [
        "name" => "Elegant Earrings",
        "category" => "Earrings",
        "image" => "earings/e2.jpg.jpg",
        "tag" => "CUSTOMER FAVOURITE",
        "price" => "₹12,500"
    ],
    [
        "name" => "Diamond Ring",
        "category" => "Diamond Rings",
        "image" => "diamond-rings/diamond-rings/ring2.jpg.jpg",
        "tag" => "TIMELESS BEAUTY",
        "price" => "₹18,900"
    ],
    [
        "name" => "Classic Mangalsutra",
        "category" => "Mangalsutra",
        "image" => "Mangalsutra/m2.jpg.jpeg",
        "tag" => "SPECIAL COLLECTION",
        "price" => "₹22,500"
    ]
];

$heroImage = jewelleryImage("Bridal Jewellery Sets/set1.jpg.jpeg");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TANISHQ | Fine Jewellery Collection</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --wine:#642334;
    --wine-dark:#35151f;
    --gold:#b28b52;
    --gold-light:#e5c994;
    --cream:#f8f4ed;
    --white:#fffdf9;
    --text:#302522;
    --muted:#897b70;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html {
    scroll-behavior:smooth;
}

body {
    font-family:'DM Sans',sans-serif;
    background:var(--white);
    color:var(--text);
}

a {
    text-decoration:none;
    color:inherit;
}

/* ANNOUNCEMENT */

.announcement {
    background:var(--wine-dark);
    color:var(--gold-light);
    text-align:center;
    padding:11px;
    font-size:10px;
    letter-spacing:3px;
}

/* HEADER */

.header {
    min-height:110px;
    padding:15px 5%;
    display:grid;
    grid-template-columns:85px 1fr 1.4fr 1fr;
    align-items:center;
    gap:18px;
    background:var(--white);
}

/* LOGO */

.brand {
    display:flex;
    align-items:center;
    justify-content:center;
    width:78px;
    height:78px;
    border-radius:50%;
    overflow:hidden;
    border:2px solid var(--gold);
    background:var(--wine-dark);
    box-shadow:0 4px 15px rgba(53,21,31,.18);
    transition:.3s;
}

.brand img {
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    display:block;
}

.brand:hover {
    transform:scale(1.05);
}

/* BRAND NAME */

.brand-title {
    display:flex;
    flex-direction:column;
    gap:5px;
}

.brand-title a {
    font-family:'Playfair Display',serif;
    color:var(--wine);
    font-size:27px;
    font-weight:700;
    letter-spacing:4px;
}

.brand-title span {
    color:var(--gold);
    font-size:8px;
    letter-spacing:2px;
    font-weight:700;
}

/* SEARCH */

.search {
    display:flex;
    width:100%;
    border-bottom:1px solid #cdbda8;
    padding:9px 0;
}

.search input {
    width:100%;
    border:0;
    outline:none;
    background:transparent;
    font-size:12px;
}

.search button {
    border:0;
    background:none;
    color:var(--wine);
    font-size:20px;
    cursor:pointer;
}

/* HEADER ACTIONS */

.header-actions {
    display:flex;
    justify-content:flex-end;
    align-items:center;
    gap:15px;
    font-size:11px;
    white-space:nowrap;
}

.header-actions a:hover {
    color:var(--gold);
}

.cart-link {
    display:flex;
    align-items:center;
    gap:6px;
}

.cart-count {
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:21px;
    height:21px;
    padding:0 5px;
    border-radius:50%;
    background:var(--wine);
    color:white;
    font-size:10px;
    font-weight:700;
}

/* NAVIGATION */

.navigation {
    position:sticky;
    top:0;
    z-index:100;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-wrap:wrap;
    gap:32px;
    padding:17px 15px;
    border-top:1px solid #eee8df;
    border-bottom:1px solid #eee8df;
    background:white;
    box-shadow:0 4px 15px rgba(0,0,0,.035);
}

.navigation a {
    position:relative;
    font-size:10px;
    letter-spacing:1.5px;
    font-weight:700;
    padding:5px 0;
    transition:.3s;
}

.navigation a::after {
    content:"";
    position:absolute;
    left:0;
    bottom:0;
    width:0;
    height:2px;
    background:var(--gold);
    transition:.3s;
}

.navigation a:hover {
    color:var(--gold);
}

.navigation a:hover::after {
    width:100%;
}

/* HERO */

.hero {
    min-height:590px;
    position:relative;
    display:flex;
    align-items:center;
    overflow:hidden;
    background:
    linear-gradient(
        90deg,
        rgba(36,13,21,.88),
        rgba(48,19,28,.58),
        rgba(48,19,28,.10)
    ),
    url('<?php echo e($heroImage); ?>') center 45%/cover no-repeat;
}

.hero-content {
    max-width:700px;
    padding:75px 8%;
    color:white;
    animation:appear 1s ease;
}

.eyebrow {
    display:inline-block;
    color:var(--gold-light);
    font-size:11px;
    letter-spacing:5px;
    font-weight:700;
    border-left:2px solid var(--gold-light);
    padding-left:13px;
}

.hero h1 {
    font-family:'Playfair Display',serif;
    font-size:clamp(45px,6vw,76px);
    line-height:1.12;
    font-weight:500;
    margin:25px 0;
    text-shadow:0 4px 20px rgba(0,0,0,.2);
}

.hero p {
    color:#f2e6df;
    line-height:1.9;
    font-size:14px;
    max-width:420px;
}

.hero-buttons {
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-top:32px;
}

.btn-gold,
.btn-outline {
    display:inline-block;
    padding:15px 26px;
    font-size:10px;
    font-weight:700;
    letter-spacing:2px;
    transition:.3s;
}

.btn-gold {
    background:var(--gold);
    color:white;
}

.btn-gold:hover {
    background:#96713c;
    transform:translateY(-3px);
}

.btn-outline {
    border:1px solid white;
    color:white;
}

.btn-outline:hover {
    background:white;
    color:var(--wine);
}

.hero-caption {
    position:absolute;
    right:5%;
    bottom:35px;
    color:white;
    font-size:10px;
    letter-spacing:3px;
}

/* GOLD STRIP */

.gold-strip {
    background:var(--wine);
    color:var(--gold-light);
    padding:17px;
    text-align:center;
    font-size:10px;
    letter-spacing:4px;
}

/* COMMON SECTION */

.section {
    padding:85px 6%;
}

.heading {
    text-align:center;
    margin-bottom:45px;
}

.heading span {
    color:var(--gold);
    letter-spacing:4px;
    font-size:10px;
    font-weight:700;
}

.heading h2 {
    font-family:'Playfair Display',serif;
    color:var(--wine);
    font-size:clamp(31px,4vw,43px);
    font-weight:500;
    margin:13px 0;
}

.heading p {
    color:var(--muted);
    font-size:13px;
}

/* CATEGORIES */

.category-grid {
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:27px 18px;
}

.category-item {
    text-align:center;
    transition:.3s;
}

.category-image {
    width:100%;
    aspect-ratio:1;
    border-radius:50%;
    overflow:hidden;
    border:1px solid var(--gold-light);
    padding:6px;
    background:var(--cream);
    box-shadow:0 5px 18px rgba(53,21,31,.05);
    transition:.35s;
}

.category-image img {
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    transition:.5s;
}

.category-item:hover img {
    transform:scale(1.12);
}

.category-item:hover .category-image {
    border-color:var(--gold);
    box-shadow:0 10px 25px rgba(178,139,82,.2);
    transform:translateY(-5px);
}

.category-item h3 {
    font-family:'Playfair Display',serif;
    color:var(--wine);
    font-size:15px;
    font-weight:500;
    margin-top:14px;
}

/* EDITORIAL */

.editorial {
    display:grid;
    grid-template-columns:1fr 1fr;
    min-height:480px;
    background:var(--cream);
}

.editorial-image {
    min-height:420px;
    overflow:hidden;
}

.editorial-image img {
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:.6s;
}

.editorial:hover img {
    transform:scale(1.035);
}

.editorial-content {
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:65px 12%;
}

.editorial-content span {
    color:var(--gold);
    font-size:10px;
    letter-spacing:4px;
    font-weight:700;
}

.editorial-content h2 {
    font-family:'Playfair Display',serif;
    color:var(--wine);
    font-size:clamp(36px,4vw,53px);
    font-weight:500;
    line-height:1.2;
    margin:20px 0;
}

.editorial-content p {
    font-size:13px;
    color:var(--muted);
    line-height:2;
    margin-bottom:28px;
}

.editorial-content .btn-gold {
    width:fit-content;
}

/* FEATURED PRODUCTS */

.product-grid {
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:22px;
}

.product-card {
    position:relative;
    background:white;
    border:1px solid #e8ddce;
    padding-bottom:22px;
    overflow:hidden;
    transition:.3s;
}

.product-card:hover {
    transform:translateY(-6px);
    box-shadow:0 15px 35px rgba(58,30,24,.10);
}

.product-image {
    height:300px;
    overflow:hidden;
    background:var(--cream);
}

.product-image img {
    width:100%;
    height:100%;
    object-fit:cover;
    transition:.5s;
}

.product-card:hover img {
    transform:scale(1.06);
}

.product-tag {
    position:absolute;
    top:14px;
    left:12px;
    background:var(--wine);
    color:white;
    font-size:8px;
    letter-spacing:1px;
    padding:8px 10px;
    z-index:1;
}

.product-info {
    padding:17px 14px 0;
    text-align:center;
}

.product-info h3 {
    font-family:'Playfair Display',serif;
    color:var(--wine);
    font-size:18px;
    font-weight:500;
}

.product-info p {
    color:var(--gold);
    font-size:13px;
    font-weight:700;
    margin:9px 0 15px;
}

.product-info a {
    display:inline-block;
    border-bottom:1px solid var(--wine);
    padding-bottom:5px;
    font-size:10px;
    letter-spacing:1.5px;
    font-weight:700;
    color:var(--wine);
    transition:.3s;
}

.product-info a:hover {
    color:var(--gold);
    border-color:var(--gold);
}

/* MEN AND WOMEN */

.gender-section {
    background:var(--cream);
}

.gender-grid {
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:25px;
}

.gender-card {
    min-height:330px;
    position:relative;
    overflow:hidden;
    display:flex;
    align-items:flex-end;
    background:var(--wine-dark);
}

.gender-card img {
    position:absolute;
    width:100%;
    height:100%;
    object-fit:cover;
    opacity:.65;
    transition:.6s;
}

.gender-card:hover img {
    transform:scale(1.07);
    opacity:.8;
}

.gender-text {
    position:relative;
    z-index:1;
    padding:35px;
    color:white;
}

.gender-text h3 {
    font-family:'Playfair Display',serif;
    font-size:35px;
    margin-bottom:12px;
}

.gender-text a {
    font-size:10px;
    letter-spacing:2px;
    color:var(--gold-light);
    border-bottom:1px solid var(--gold-light);
    padding-bottom:6px;
}

/* PROMISE */

.promise-grid {
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:20px;
}

.promise-card {
    text-align:center;
    padding:35px 20px;
    border:1px solid #e9dfd2;
    background:white;
    transition:.3s;
}

.promise-card:hover {
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(53,21,31,.07);
}

.promise-icon {
    color:var(--gold);
    font-size:31px;
    margin-bottom:15px;
}

.promise-card h3 {
    font-family:'Playfair Display',serif;
    color:var(--wine);
    font-size:19px;
    margin-bottom:10px;
}

.promise-card p {
    color:var(--muted);
    font-size:12px;
    line-height:1.8;
}

/* NEWSLETTER */

.newsletter {
    background:var(--wine-dark);
    text-align:center;
    color:white;
    padding:70px 20px;
}

.newsletter h2 {
    font-family:'Playfair Display',serif;
    font-size:35px;
    font-weight:500;
    margin-bottom:12px;
}

.newsletter p {
    color:#d9c5bb;
    font-size:13px;
    margin-bottom:23px;
}

.newsletter a {
    display:inline-block;
    background:var(--gold);
    color:white;
    padding:14px 25px;
    font-size:10px;
    letter-spacing:2px;
    transition:.3s;
}

.newsletter a:hover {
    background:#96713c;
    transform:translateY(-3px);
}

/* FOOTER */

footer {
    background:#24191b;
    color:#d9ccc3;
    padding:60px 7% 20px;
}

.footer-grid {
    display:grid;
    grid-template-columns:2fr 1fr 1fr 1fr;
    gap:35px;
}

.footer-brand {
    display:inline-block;
    color:var(--gold-light);
    font-family:'Playfair Display',serif;
    font-size:29px;
    letter-spacing:4px;
    margin-bottom:15px;
    border-bottom:1px solid var(--gold);
    padding-bottom:10px;
}

footer h3 {
    color:var(--gold-light);
    font-size:12px;
    letter-spacing:2px;
    margin-bottom:18px;
}

footer p,
footer a {
    display:block;
    font-size:12px;
    line-height:2.2;
    color:#c5b5ac;
}

footer a:hover {
    color:var(--gold-light);
}

.copyright {
    border-top:1px solid #49393a;
    margin-top:40px;
    padding-top:20px;
    text-align:center;
    font-size:11px;
    color:#a99890;
}

/* ANIMATION */

@keyframes appear {
    from {
        opacity:0;
        transform:translateY(25px);
    }
    to {
        opacity:1;
        transform:translateY(0);
    }
}

/* RESPONSIVE */

@media(max-width:1000px) {
    .header {
        grid-template-columns:80px 1fr 1fr;
    }

    .brand-title {
        grid-column:2;
    }

    .search {
        grid-column:1/-1;
        grid-row:2;
    }

    .header-actions {
        grid-column:3;
        grid-row:1;
    }

    .category-grid {
        grid-template-columns:repeat(4,1fr);
    }

    .product-grid {
        grid-template-columns:repeat(2,1fr);
    }

    .footer-grid {
        grid-template-columns:repeat(2,1fr);
    }
}

@media(max-width:650px) {
    .header {
        grid-template-columns:65px 1fr;
        gap:10px;
    }

    .brand {
        width:65px;
        height:65px;
    }

    .brand-title {
        grid-column:2;
        grid-row:1;
    }

    .brand-title a {
        font-size:21px;
    }

    .brand-title span {
        font-size:7px;
        letter-spacing:1px;
    }

    .search {
        grid-column:1/-1;
        grid-row:2;
        width:100%;
    }

    .header-actions {
        grid-column:1/-1;
        grid-row:3;
        justify-content:center;
        gap:18px;
        padding:8px 0;
        font-size:10px;
    }

    .navigation {
        gap:15px;
        padding:14px 8px;
    }

    .navigation a {
        font-size:9px;
    }

    .hero {
        min-height:480px;
    }

    .hero-content {
        padding:55px 7%;
    }

    .hero-caption {
        display:none;
    }

    .section {
        padding:55px 5%;
    }

    .category-grid {
        grid-template-columns:repeat(3,1fr);
        gap:23px 12px;
    }

    .category-item h3 {
        font-size:12px;
    }

    .editorial {
        grid-template-columns:1fr;
    }

    .editorial-image {
        min-height:300px;
    }

    .editorial-content {
        padding:45px 8%;
    }

    .product-grid {
        gap:12px;
    }

    .product-image {
        height:210px;
    }

    .product-info h3 {
        font-size:15px;
    }

    .gender-grid,
    .promise-grid,
    .footer-grid {
        grid-template-columns:1fr;
    }

    .gender-card {
        min-height:270px;
    }

    .newsletter h2 {
        font-size:28px;
    }
}
</style>
</head>

<body>

<!-- ANNOUNCEMENT -->
<div class="announcement">
    ✦ THE ART OF FINE JEWELLERY | CELEBRATE YOUR BEAUTIFUL MOMENTS ✦
</div>

<!-- HEADER -->
<header class="header">

    <a href="index.php" class="brand">
        <img src="<?php echo e($logo); ?>" alt="Jewellery Logo">
    </a>

    <div class="brand-title">
        <a href="index.php">TANISHQ</a>
        <span>THE ART OF FINE JEWELLERY</span>
    </div>

    <form action="products.php" method="GET" class="search">
        <input type="text" name="search"
               placeholder="Search your favourite jewellery...">
        <button type="submit">⌕</button>
    </form>

    <div class="header-actions">
        <a href="login.php">♙ Account</a>
        <a href="wishlist.php">♡ Wishlist</a>
        <a href="cart.php" class="cart-link">
            ♧ Cart
            <span class="cart-count"><?php echo $cartCount; ?></span>
        </a>
    </div>

</header>

<!-- NAVIGATION -->
<nav class="navigation">
    <a href="index.php">HOME</a>
    <a href="products.php">ALL JEWELLERY</a>
    <a href="#collections">COLLECTIONS</a>
    <a href="#featured">TRENDING</a>
    <a href="#gender">MEN & WOMEN</a>
    <a href="contact.php">CONTACT</a>
</nav>

<!-- HERO -->
<section class="hero">

    <div class="hero-content">

        <span class="eyebrow">THE SIGNATURE COLLECTION</span>

        <h1>Elegance That<br>Lives Forever.</h1>

        <p>
            More than jewellery, a reflection of your individuality.
            Discover timeless designs made for your most precious moments.
        </p>

        <div class="hero-buttons">
            <a href="products.php" class="btn-gold">
                DISCOVER COLLECTION
            </a>

            <a href="#collections" class="btn-outline">
                EXPLORE MORE
            </a>
        </div>

    </div>

    <div class="hero-caption">
        CRAFTED FOR YOUR SPECIAL MOMENTS
    </div>

</section>

<!-- GOLD STRIP -->
<div class="gold-strip">
    TIMELESS DESIGN ✦ BEAUTIFUL DETAILS ✦ EVERYDAY LUXURY ✦ SPECIAL CELEBRATIONS ✦
</div>

<!-- CATEGORIES -->
<section class="section" id="collections">

    <div class="heading">
        <span>FIND YOUR SIGNATURE STYLE</span>
        <h2>Explore Our Collections</h2>
        <p>A beautiful collection for every personality and occasion.</p>
    </div>

    <div class="category-grid">

        <?php foreach ($categories as $category): ?>

        <a class="category-item"
           href="products.php?category=<?php echo urlencode($category[0]); ?>">

            <div class="category-image">
                <img
                    src="<?php echo e(jewelleryImage($category[1])); ?>"
                    alt="<?php echo e($category[0]); ?>"
                    loading="lazy">
            </div>

            <h3><?php echo e($category[0]); ?></h3>

        </a>

        <?php endforeach; ?>

    </div>

</section>

<!-- BRIDAL EDITORIAL -->
<section class="editorial">

    <div class="editorial-image">
        <img
            src="<?php echo e(jewelleryImage('Bridal Jewellery Sets/set2.jpg.jpeg')); ?>"
            alt="Bridal Jewellery Collection"
            loading="lazy">
    </div>

    <div class="editorial-content">

        <span>THE WEDDING EDIT</span>

        <h2>For Moments That Become Memories.</h2>

        <p>
            Celebrate your special occasions with beautiful bridal
            jewellery designs and timeless traditional collections.
        </p>

        <a href="products.php?category=<?php echo urlencode('Bridal Jewellery Sets'); ?>"
           class="btn-gold">
            EXPLORE BRIDAL
        </a>

    </div>

</section>

<!-- FEATURED PRODUCTS -->
<section class="section" id="featured">

    <div class="heading">
        <span>CURATED WITH LOVE</span>
        <h2>The Signature Edit</h2>
        <p>Discover designs that make every moment special.</p>
    </div>

    <div class="product-grid">

        <?php foreach ($featured as $product): ?>

        <article class="product-card">

            <span class="product-tag">
                <?php echo e($product['tag']); ?>
            </span>

            <a href="products.php?category=<?php echo urlencode($product['category']); ?>">

                <div class="product-image">
                    <img
                        src="<?php echo e(jewelleryImage($product['image'])); ?>"
                        alt="<?php echo e($product['name']); ?>"
                        loading="lazy">
                </div>

            </a>

            <div class="product-info">

                <h3><?php echo e($product['name']); ?></h3>

                <p><?php echo e($product['price']); ?></p>

                <a href="products.php?category=<?php echo urlencode($product['category']); ?>">
                    DISCOVER MORE →
                </a>

            </div>

        </article>

        <?php endforeach; ?>

    </div>

</section>

<!-- MEN AND WOMEN -->
<section class="gender-section section" id="gender">

    <div class="heading">
        <span>DESIGNS FOR EVERYONE</span>
        <h2>Find Your Expression</h2>
        <p>Explore jewellery collections for men and women.</p>
    </div>

    <div class="gender-grid">

        <div class="gender-card">

            <img
                src="<?php echo e(jewelleryImage('necklaces/necklace3.jpg.jpg')); ?>"
                alt="Women's jewellery collection"
                loading="lazy">

            <div class="gender-text">
                <h3>For Her</h3>

                <a href="products.php?category=<?php echo urlencode('Necklaces'); ?>">
                    EXPLORE WOMEN'S COLLECTION →
                </a>
            </div>

        </div>

        <div class="gender-card">

            <img
                src="<?php echo e(jewelleryImage("Men's Rings/ma2.jpg.jpeg")); ?>"
                alt="Men's rings collection"
                loading="lazy">

            <div class="gender-text">
                <h3>For Him</h3>

                <a href="products.php?category=<?php echo urlencode("Men's Rings"); ?>">
                    EXPLORE MEN'S COLLECTION →
                </a>
            </div>

        </div>

    </div>

</section>

<!-- BRAND PROMISE -->
<section class="section">

    <div class="heading">
        <span>THE JEWELLERY EXPERIENCE</span>
        <h2>Every Detail Matters</h2>
    </div>

    <div class="promise-grid">

        <div class="promise-card">
            <div class="promise-icon">✧</div>
            <h3>Beautiful Craftsmanship</h3>
            <p>
                Explore thoughtfully presented jewellery designs
                for every occasion.
            </p>
        </div>

        <div class="promise-card">
            <div class="promise-icon">◇</div>
            <h3>Elegant Collections</h3>
            <p>
                Discover traditional and contemporary jewellery styles.
            </p>
        </div>

        <div class="promise-card">
            <div class="promise-icon">♡</div>
            <h3>Customer Care</h3>
            <p>
                Find help and support throughout your shopping journey.
            </p>
        </div>

    </div>

</section>

<!-- NEWSLETTER -->
<section class="newsletter">

    <h2>A Little Luxury, Just For You.</h2>

    <p>
        Explore our latest jewellery collections and discover something beautiful.
    </p>

    <a href="products.php">EXPLORE MORE</a>

</section>

<!-- FOOTER -->
<footer>

    <div class="footer-grid">

        <div>
            <div class="footer-brand">TANISHQ</div>

            <p>
                A world of beautiful jewellery, timeless designs
                and memorable celebrations.
            </p>
        </div>

        <div>
            <h3>EXPLORE</h3>
            <a href="index.php">Home</a>
            <a href="products.php">All Jewellery</a>
            <a href="products.php?category=Necklaces">Necklaces</a>
            <a href="products.php?category=<?php echo urlencode('Diamond Rings'); ?>">Diamond Rings</a>
        </div>

        <div>
            <h3>MY ACCOUNT</h3>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Shopping Cart</a>
        </div>

        <div>
            <h3>HELP & SUPPORT</h3>
            <a href="contact.php">Contact Us</a>
            <a href="order-tracking.php">Track Order</a>
            <a href="return-exchange.php">Returns</a>
            <a href="product-enquiry.php">Product Enquiry</a>
        </div>

    </div>

    <div class="copyright">
        © <?php echo date('Y'); ?> Jewellery Shopping Website. All Rights Reserved.
        <br>
        Student Demonstration Project
    </div>

</footer>

</body>
</html>

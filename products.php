<?php
ob_start();

/* ==========================================
   TANISHQ - PRODUCTS PAGE
   PHP SESSION + ADD TO CART
========================================== */

/* SESSION SETUP */
if (session_status() === PHP_SESSION_NONE) {

    if (headers_sent($sentFile, $sentLine)) {
        die(
            'Session Error: Output started in ' .
            htmlspecialchars($sentFile) .
            ' at line ' . (int)$sentLine .
            '. Remove blank lines/BOM before PHP.'
        );
    }

    session_name('TANISHQ_CART');

    if (!session_start()) {
        die('Session could not be started.');
    }
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    die('Session is not active. Please check PHP session settings.');
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/* HELPERS */
function safe($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function money($value) {
    return '₹' . number_format((float)$value, 0);
}

function productImage($folder, $file) {
    $parts = explode('/', $folder . '/' . $file);
    return 'images/' . implode('/', array_map('rawurlencode', $parts));
}

/* ==========================================
   JEWELLERY CATEGORIES
========================================== */

$categories = [

    'Bajuband' => [
        'folder' => 'Bajuband',
        'files' => ['11.jpg.jpeg','12.jpg.jpeg','13.jpg.jpeg','14.jpg.jpeg','15.jpg.jpeg','16.jpg.jpeg','17.jpg.jpeg','18.jpg.jpeg'],
        'price' => 12500
    ],

    'Bangles' => [
        'folder' => 'Bangles',
        'files' => ['b.1jpg.jpg','b2.jpg.jpg','b3.jpg.jpg','b4.jpg.jpeg','b5.jpg.jpg','b6.jpg.jpg','b7.jpg.jpg','b8.jpg.jpeg'],
        'price' => 18500
    ],

    'Bracelets' => [
        'folder' => 'Bracelets',
        'files' => ['ba1.jpg.jpeg','ba2.jpg.jpeg','ba3.jpg.jpeg','ba4.jpg.jpeg','ba5.jpg.jpeg','ba6.jpg.jpeg','ba7.jpg.jpeg','ba8.jpg.jpeg'],
        'price' => 9500
    ],

    'Bridal Jewellery Sets' => [
        'folder' => 'Bridal Jewellery Sets',
        'files' => ['set1.jpg.jpeg','set2.jpg.jpeg','set3.jpg.jpeg','set4.jpg.jpeg','set5.jpg.jpeg','set6.jpg.jpeg','set7.jpg.jpeg','set8.jpg.jpeg'],
        'price' => 85000
    ],

    'Chains' => [
        'folder' => 'Chains',
        'files' => ['c1.jpg.jpeg','c2.jpg.jpeg','c3.jpg.jpeg','c4.jpg.jpeg','c5.jpg.jpeg','c6.jpg.jpeg','c7.jpg.jpeg','c8.jpg.jpeg'],
        'price' => 22000
    ],

    'Diamond Rings' => [
        'folder' => 'diamond-rings/diamond-rings',
        'files' => ['ring1.jpg.jpg','ring2.jpg.jpg','ring3.jpg.jpg','ring4.jpg.jpg','ring5.jpg.jpg','ring6.jpg.jpg','ring7.jpg.jpg','ring8.jpg.jpg'],
        'price' => 32000
    ],

    'Earrings' => [
        'folder' => 'earings',
        'files' => ['e1.jpg.jpg','e2.jpg.jpg','e3.jpg.jpg','e4.jpg.jpg','e5.jpg.jpg','e6.jpg.jpg','e7.jpg.jpg','e8.jpg.jpg'],
        'price' => 11500
    ],

    'Hair Accessories' => [
        'folder' => 'Hair Accessories',
        'files' => ['1.jpg.jpeg','2.jpg.jpeg','3.jpg.jpeg','4.jpg.jpeg','5.jpg.jpeg','6.jpg.jpeg','7.jpg.jpeg','8.jpg.jpeg'],
        'price' => 6500
    ],

    'Hathphool' => [
        'folder' => 'Hathphool',
        'files' => ['ha1.jpg.jpeg','ha3.jpg.jpeg','h4.jpg.jpeg','ha5.jpg.jpeg','ha6.jpg.jpeg','ha7.jpg.jpeg'],
        'price' => 14500
    ],

    'Maang Tikka' => [
        'folder' => 'Maang Tikka',
        'files' => ['ma1.jpg.jpeg','ma2.jpg.jpeg','ma3.jpg.jpeg','ma4.jpg.jpeg','ma5.jpg.jpeg','ma6.jpg.jpeg','ma7.jpg.jpeg','ma8.jpg.jpeg'],
        'price' => 8500
    ],

    'Mangalsutra' => [
        'folder' => 'Mangalsutra',
        'files' => ['m1.jpg.jpeg','m2.jpg.jpeg','m3.jpg.jpeg','m4.jpg.jpeg','m5.jpg.jpeg','m6.jpg.jpeg','m7.jpg.jpeg','m8.jpg.jpeg'],
        'price' => 24500
    ],

    "Men's Rings" => [
        'folder' => "Men's Rings",
        'files' => ['ma1.jpg.jpeg','ma2.jpg.jpeg','ma3.jpg.jpeg','ma4.jpg.jpeg','ma5.jpg.jpeg','ma6.jpg.jpeg','ma7.jpg.jpeg','ma8.jpg.jpeg'],
        'price' => 18500
    ],

    'Necklaces' => [
        'folder' => 'necklaces',
        'files' => ['necklace1.jpg.jpg','necklace2.jpg.jpg','necklace3.jpg.jpg','necklace4.jpg.jpg','necklace5.jpg.jpg','necklace6.jpg.jpg','necklace7.jpg.jpg','necklace8.jpg.jpg'],
        'price' => 45000
    ],

    'Nose Pins' => [
        'folder' => 'Nose Pins',
        'files' => ['n1.jpg.jpeg','n2.jpg.jpeg','n3.jpg.jpeg','n4.jpg.jpeg','n5.jpg.jpeg','n6.jpg.jpeg','n7.jpg.jpeg','n8.jpg.jpeg'],
        'price' => 4500
    ],

    'Payal' => [
        'folder' => 'payal',
        'files' => ['pa1.jpg.jpeg','pa2.jpg.jpeg','pa3.jpg.jpeg','pa4.jpg.jpeg','pa5.jpg.jpeg','pa6.jpg.jpeg','pa7.jpg.jpeg','pa8.jpg.jpeg'],
        'price' => 12500
    ],

    'Pendants' => [
        'folder' => 'Pendants',
        'files' => ['p1.jpg.jpeg','p2.jpg.jpeg','p3.jpg.jpeg','p4.jpg.jpeg','p5.jpg.jpeg','p6.jpg.jpeg','p7.jpg.jpeg','p8.jpg.jpeg'],
        'price' => 9500
    ],

    'Toe Rings' => [
        'folder' => 'Toe',
        'files' => ['to1.jpg.jpeg','to2.jpg.jpeg','to3.jpg.jpeg','to4.jpg.jpeg','to5.jpg.jpeg','to6.jpg.jpeg','to7.jpg.jpeg','to8.jpg.jpeg'],
        'price' => 3500
    ],

    'Waist Belt' => [
        'folder' => 'Waist Belt',
        'files' => ['wa1.jpg.jpeg','wa2.jpg.jpeg','wa3.jpg.jpeg','wa4.jpg.jpeg','wa5.jpg.jpeg','wa6.jpg.jpeg','wa7.jpg.jpeg','wa8.jpg.jpeg'],
        'price' => 28500
    ]
];

/* ==========================================
   CREATE PRODUCTS
========================================== */

$products = [];

foreach ($categories as $category => $data) {

    foreach ($data['files'] as $index => $file) {

        $id = strtolower(str_replace(' ', '-', $category)) . '-' . ($index + 1);

        $products[$id] = [
            'id' => $id,
            'name' => $category . ' Design ' . ($index + 1),
            'category' => $category,
            'price' => $data['price'] + ($index * 1000),
            'image' => productImage($data['folder'], $file),
            'quantity' => 1,
            'qty' => 1
        ];
    }
}

/* ==========================================
   ADD TO CART
========================================== */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {

    $id = trim((string)($_POST['product_id'] ?? ''));

    if ($id === '' || !isset($products[$id])) {
        $_SESSION['cart_message'] = 'Product not found.';
        session_write_close();
        header('Location: products.php', true, 303);
        exit;
    }

    if (!isset($_SESSION['cart'][$id]) || !is_array($_SESSION['cart'][$id])) {

        $_SESSION['cart'][$id] = $products[$id];
        $_SESSION['cart'][$id]['quantity'] = 1;
        $_SESSION['cart'][$id]['qty'] = 1;

    } else {

        $oldQuantity = (int)(
            $_SESSION['cart'][$id]['quantity']
            ?? $_SESSION['cart'][$id]['qty']
            ?? 0
        );

        $newQuantity = min(99, max(0, $oldQuantity) + 1);

        $_SESSION['cart'][$id]['quantity'] = $newQuantity;
        $_SESSION['cart'][$id]['qty'] = $newQuantity;
    }

    $_SESSION['cart_message'] = 'Product successfully added to cart!';

    /* SAVE SESSION BEFORE REDIRECT */
    session_write_close();

    /* OPEN CART PAGE */
    header('Location: cart.php', true, 303);
    exit;
}

/* ==========================================
   SEARCH AND CATEGORY FILTER
========================================== */

$search = trim((string)($_GET['search'] ?? ''));
$selectedCategory = (string)($_GET['category'] ?? 'All');

if ($selectedCategory !== 'All' && !isset($categories[$selectedCategory])) {
    $selectedCategory = 'All';
}

$filteredProducts = [];

foreach ($products as $product) {

    $searchMatch = (
        $search === '' ||
        stripos($product['name'], $search) !== false ||
        stripos($product['category'], $search) !== false
    );

    $categoryMatch = (
        $selectedCategory === 'All' ||
        $selectedCategory === $product['category']
    );

    if ($searchMatch && $categoryMatch) {
        $filteredProducts[] = $product;
    }
}

/* ==========================================
   CART COUNT
========================================== */

$cartCount = 0;

foreach ($_SESSION['cart'] as $item) {

    if (is_array($item)) {
        $cartCount += (int)($item['quantity'] ?? $item['qty'] ?? 0);
    }
}

$cartMessage = (string)($_SESSION['cart_message'] ?? '');
unset($_SESSION['cart_message']);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TANISHQ | Luxury Jewellery Collection</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --wine:#641c32;
    --wine-dark:#351521;
    --gold:#bd9654;
    --cream:#f8f4ed;
    --dark:#29221f;
    --muted:#81766e;
    --border:#e9dfd2;
}

* {
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body {
    background:var(--cream);
    color:var(--dark);
    font-family:'Poppins',sans-serif;
}

a {
    text-decoration:none;
    color:inherit;
}

header {
    min-height:88px;
    background:#fff;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:10px 6%;
    border-bottom:1px solid var(--border);
    position:sticky;
    top:0;
    z-index:100;
    gap:20px;
}

.logo {
    display:flex;
    align-items:center;
    gap:12px;
    font-family:'Playfair Display',serif;
    font-size:27px;
    font-weight:700;
    letter-spacing:3px;
    color:var(--wine);
    white-space:nowrap;
}

.logo img {
    width:62px;
    height:62px;
    border-radius:50%;
    object-fit:cover;
    border:2px solid var(--gold);
}

.logo-text small {
    display:block;
    font-family:'Poppins',sans-serif;
    font-size:8px;
    letter-spacing:3px;
    color:var(--gold);
    margin-top:3px;
}

nav {
    display:flex;
    gap:30px;
    font-size:12px;
    letter-spacing:1px;
    text-transform:uppercase;
}

nav a:hover {
    color:var(--gold);
}

.cart-button {
    background:var(--wine);
    color:white;
    padding:12px 20px;
    font-size:12px;
    letter-spacing:1px;
}

.cart-button:hover {
    background:var(--gold);
    color:#21170d;
}

.hero {
    width:90%;
    margin:30px auto;
    min-height:310px;
    background:linear-gradient(110deg,#321321,#702c43 65%,#a47b52);
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:45px 8%;
    color:white;
    overflow:hidden;
}

.hero small {
    color:#e6c58b;
    letter-spacing:4px;
}

.hero h1 {
    font-family:'Playfair Display',serif;
    font-size:clamp(35px,5vw,58px);
    margin:15px 0;
}

.hero p {
    color:#eadbd2;
    line-height:1.8;
    max-width:520px;
    font-size:14px;
}

.hero-letter {
    font-family:'Playfair Display',serif;
    font-size:140px;
    color:#d6b77d;
    opacity:.7;
}

.container {
    width:90%;
    margin:auto;
}

.section-title {
    text-align:center;
    margin:50px 0 30px;
}

.section-title small {
    color:var(--gold);
    letter-spacing:4px;
}

.section-title h2 {
    font-family:'Playfair Display',serif;
    font-size:38px;
    margin-top:8px;
    color:var(--wine);
}

.search-area {
    margin:25px 0;
}

.search-form {
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.search-form input,
.search-form select {
    padding:13px;
    border:1px solid #dfd3c4;
    background:white;
    font-family:inherit;
    min-width:190px;
    flex:1;
    outline:none;
}

.search-form input:focus,
.search-form select:focus {
    border-color:var(--gold);
}

.search-form button {
    background:var(--wine);
    color:white;
    border:none;
    padding:13px 25px;
    cursor:pointer;
    letter-spacing:1px;
}

.search-form button:hover {
    background:var(--gold);
    color:#21170d;
}

.success {
    text-align:center;
    padding:13px;
    color:#386b42;
    background:#edf5eb;
    margin-bottom:20px;
    border:1px solid #d4e8d1;
}

.product-grid {
    display:grid;
    grid-template-columns:repeat(4,minmax(0,1fr));
    gap:25px;
    margin-bottom:70px;
}

.product-card {
    background:white;
    border:1px solid var(--border);
    padding:12px;
    transition:.3s ease;
    overflow:hidden;
}

.product-card:hover {
    transform:translateY(-6px);
    box-shadow:0 15px 35px #4a263018;
    border-color:var(--gold);
}

.product-image {
    height:245px;
    background:#f1ece4;
    overflow:hidden;
    clip-path:polygon(8% 0,92% 0,100% 8%,100% 92%,92% 100%,8% 100%,0 92%,0 8%);
}

.product-image img {
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
    transition:.4s;
}

.product-card:hover .product-image img {
    transform:scale(1.07);
}

.product-card h3 {
    font-family:'Playfair Display',serif;
    font-size:19px;
    margin:15px 4px 5px;
    color:var(--wine);
}

.category-name {
    font-size:11px;
    letter-spacing:1.5px;
    text-transform:uppercase;
    color:var(--muted);
    margin:0 4px;
}

.price {
    color:var(--wine);
    font-weight:600;
    margin:12px 4px;
    font-size:16px;
}

.add-button {
    width:100%;
    background:var(--wine);
    color:white;
    border:none;
    padding:14px;
    font-family:inherit;
    font-size:11px;
    letter-spacing:2px;
    cursor:pointer;
    transition:.3s;
}

.add-button:hover {
    background:var(--gold);
    color:#21170d;
}

.empty-result {
    background:white;
    padding:50px;
    text-align:center;
    margin-bottom:60px;
}

.empty-result h2 {
    color:var(--wine);
    font-family:'Playfair Display',serif;
    margin-bottom:10px;
}

footer {
    background:var(--wine-dark);
    color:#e9d9c8;
    padding:30px;
    text-align:center;
    font-size:12px;
    letter-spacing:2px;
}

@media(max-width:1000px) {
    .product-grid {
        grid-template-columns:repeat(3,1fr);
    }
}

@media(max-width:700px) {
    header {
        padding:12px 4%;
        flex-wrap:wrap;
    }

    nav {
        display:none;
    }

    .logo {
        font-size:22px;
    }

    .logo img {
        width:53px;
        height:53px;
    }

    .hero {
        width:92%;
        padding:35px 7%;
    }

    .hero-letter {
        display:none;
    }

    .container {
        width:92%;
    }

    .product-grid {
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:12px;
    }

    .product-image {
        height:180px;
    }

    .product-card h3 {
        font-size:16px;
    }

    .section-title h2 {
        font-size:30px;
    }

    .search-form input,
    .search-form select {
        width:100%;
    }
}
</style>
</head>

<body>

<header>

    <a href="index.php" class="logo">
        <img src="images/logo/logo.png.png" alt="TANISHQ Logo">

        <div class="logo-text">
            TANISHQ
            <small>TIMELESS ELEGANCE</small>
        </div>
    </a>

    <nav>
        <a href="index.php">Home</a>
        <a href="products.php">Collection</a>
        <a href="about.php">Our Story</a>
    </nav>

    <a href="cart.php" class="cart-button">
        MY CART (<?= $cartCount ?>)
    </a>

</header>

<section class="hero">
    <div>
        <small>THE ART OF FINE JEWELLERY</small>
        <h1>Elegance, Made Eternal.</h1>
        <p>
            Discover timeless jewellery designs created
            to celebrate your special moments.
        </p>
    </div>

    <div class="hero-letter">T</div>
</section>

<main class="container">

    <div class="section-title">
        <small>THE TANISHQ COLLECTION</small>
        <h2>Discover Your Elegance</h2>
    </div>

    <?php if ($cartMessage !== ''): ?>
        <div class="success">
            <?= safe($cartMessage) ?>
        </div>
    <?php endif; ?>

    <div class="search-area">
        <form method="GET" action="products.php" class="search-form">

            <input
                type="text"
                name="search"
                placeholder="Search jewellery..."
                value="<?= safe($search) ?>"
            >

            <select name="category">
                <option value="All">All Categories</option>

                <?php foreach ($categories as $category => $data): ?>
                    <option
                        value="<?= safe($category) ?>"
                        <?= $selectedCategory === $category ? 'selected' : '' ?>
                    >
                        <?= safe($category) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit">SEARCH</button>
        </form>
    </div>

    <?php if (empty($filteredProducts)): ?>

        <div class="empty-result">
            <h2>No Products Found</h2>
            <p>Try another category or search keyword.</p>
        </div>

    <?php else: ?>

        <section class="product-grid">

            <?php foreach ($filteredProducts as $product): ?>

                <article class="product-card">

                    <div class="product-image">
                        <img
                            src="<?= safe($product['image']) ?>"
                            alt="<?= safe($product['name']) ?>"
                            loading="lazy"
                        >
                    </div>

                    <h3><?= safe($product['name']) ?></h3>

                    <p class="category-name">
                        <?= safe($product['category']) ?>
                    </p>

                    <div class="price">
                        <?= money($product['price']) ?>
                    </div>

                    <form method="POST" action="products.php">

                        <input
                            type="hidden"
                            name="product_id"
                            value="<?= safe($product['id']) ?>"
                        >

                        <button
                            type="submit"
                            name="add_to_cart"
                            value="1"
                            class="add-button"
                        >
                            ADD TO CART
                        </button>

                    </form>

                </article>

            <?php endforeach; ?>

        </section>

    <?php endif; ?>

</main>

<footer>
    TANISHQ | STUDENT DEMONSTRATION PROJECT
</footer>

</body>
</html>

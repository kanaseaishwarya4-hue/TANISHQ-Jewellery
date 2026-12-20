
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Wishlist | TANISHQ</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #fffaf3;
    color: #3b2023;
}

.header {
    background: #4a1118;
    color: white;
    text-align: center;
    padding: 23px;
    font-family: 'Playfair Display', serif;
    font-size: 30px;
    letter-spacing: 5px;
}

.nav {
    background: white;
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ead9c5;
}

.nav a {
    color: #4a1118;
    text-decoration: none;
    margin: 0 15px;
    font-size: 13px;
}

.hero {
    text-align: center;
    padding: 40px 15px 25px;
}

.hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: 38px;
}

.hero p {
    color: #887878;
    font-size: 13px;
    margin-top: 10px;
}

.container {
    max-width: 1200px;
    margin: auto;
    padding: 20px 25px 60px;
}

.wishlist-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    flex-wrap: wrap;
    gap: 10px;
}

.wishlist-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 23px;
}

.count {
    color: #9b702f;
    font-size: 13px;
}

.products {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.product {
    background: white;
    border: 1px solid #ead9c5;
    border-radius: 9px;
    overflow: hidden;
    position: relative;
    transition: 0.3s;
}

.product:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(74,17,24,0.10);
}

.product img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    background: #f5eadc;
}

.remove {
    position: absolute;
    right: 13px;
    top: 13px;
    width: 35px;
    height: 35px;
    border: none;
    border-radius: 50%;
    background: white;
    color: #9a2634;
    font-size: 19px;
    cursor: pointer;
}

.details {
    padding: 20px;
}

.details h3 {
    font-family: 'Playfair Display', serif;
    font-size: 19px;
    margin-bottom: 7px;
}

.details p {
    color: #887878;
    font-size: 12px;
    margin-bottom: 12px;
}

.price {
    color: #4a1118;
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 15px;
}

.actions {
    display: flex;
    gap: 10px;
}

.actions button {
    flex: 1;
    padding: 11px 7px;
    border: none;
    cursor: pointer;
    border-radius: 4px;
    font-family: inherit;
    font-size: 11px;
}

.cart-btn {
    background: #4a1118;
    color: white;
}

.view-btn {
    background: #f3e8d8;
    color: #4a1118;
}

.empty {
    display: none;
    text-align: center;
    padding: 70px 20px;
    background: white;
    border: 1px solid #ead9c5;
    border-radius: 10px;
}

.empty h2 {
    font-family: 'Playfair Display', serif;
    margin-bottom: 12px;
}

.empty p {
    color: #887878;
    font-size: 13px;
    margin-bottom: 20px;
}

.empty a {
    display: inline-block;
    padding: 12px 22px;
    background: #4a1118;
    color: white;
    text-decoration: none;
    border-radius: 4px;
}

.footer {
    background: #4a1118;
    color: #f0ded5;
    text-align: center;
    padding: 22px;
    font-size: 12px;
}

@media(max-width: 850px) {
    .products {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 550px) {
    .products {
        grid-template-columns: 1fr;
    }

    .product img {
        height: 280px;
    }
}
</style>
</head>

<body>

<header class="header">TANISHQ</header>

<nav class="nav">
    <a href="index.php">HOME</a>
    <a href="products.php">SHOP</a>
    <a href="cart.php">MY CART</a>
    <a href="login.php">ACCOUNT</a>
</nav>

<section class="hero">
    <h1>My Wishlist ♡</h1>
    <p>Your favourite jewellery, all in one beautiful place.</p>
</section>

<main class="container">

    <div class="wishlist-header">
        <h2>Saved Jewellery</h2>
        <span class="count" id="count">3 Products</span>
    </div>

    <section class="products" id="products">

        <!-- Product 1: Gold Necklace -->
        <article class="product">
            <button class="remove" onclick="removeProduct(this)">×</button>

            <img
                src="https://images.unsplash.com/photo-1793054733110-b22c822e97b6?auto=format&fit=crop&w=900&q=85"
                alt="Gold necklace and jewellery set"
                loading="lazy"
            >

            <div class="details">
                <h3>Classic Gold Necklace</h3>
                <p>22K Yellow Gold Jewellery</p>
                <div class="price">₹45,999</div>

                <div class="actions">
                    <button class="cart-btn" onclick="addToCart('Classic Gold Necklace')">ADD TO CART</button>
                    <button class="view-btn" onclick="viewProduct('Classic Gold Necklace')">VIEW</button>
                </div>
            </div>
        </article>

        <!-- Product 2: Diamond Jewellery -->
        <article class="product">
            <button class="remove" onclick="removeProduct(this)">×</button>

            <img
                src="https://images.unsplash.com/photo-1721103418939-5112f0ccfac8?auto=format&fit=crop&w=900&q=85"
                alt="Diamond necklace and earrings"
                loading="lazy"
            >

            <div class="details">
                <h3>Elegant Diamond Ring</h3>
                <p>Premium Diamond Jewellery</p>
                <div class="price">₹32,500</div>

                <div class="actions">
                    <button class="cart-btn" onclick="addToCart('Elegant Diamond Ring')">ADD TO CART</button>
                    <button class="view-btn" onclick="viewProduct('Elegant Diamond Ring')">VIEW</button>
                </div>
            </div>
        </article>

        <!-- Product 3: Gold Earrings -->
        <article class="product">
            <button class="remove" onclick="removeProduct(this)">×</button>

            <img
                src="https://images.unsplash.com/photo-1721103418236-3e314539f849?auto=format&fit=crop&w=900&q=85"
                alt="Gold and diamond earrings"
                loading="lazy"
            >

            <div class="details">
                <h3>Traditional Gold Earrings</h3>
                <p>22K Gold Earrings</p>
                <div class="price">₹18,750</div>

                <div class="actions">
                    <button class="cart-btn" onclick="addToCart('Traditional Gold Earrings')">ADD TO CART</button>
                    <button class="view-btn" onclick="viewProduct('Traditional Gold Earrings')">VIEW</button>
                </div>
            </div>
        </article>

    </section>

    <section class="empty" id="empty">
        <h2>Your Wishlist is Empty</h2>
        <p>You haven't saved any jewellery yet.</p>
        <a href="index.php">EXPLORE COLLECTION</a>
    </section>

</main>

<footer class="footer">
    © 2026 TANISHQ FINE JEWELLERY. All Rights Reserved.
</footer>

<script>
function updateCount() {
    const products = document.querySelectorAll('.product');
    const count = products.length;

    document.getElementById('count').textContent =
        count + (count === 1 ? ' Product' : ' Products');

    if (count === 0) {
        document.getElementById('products').style.display = 'none';
        document.getElementById('empty').style.display = 'block';
    }
}

function removeProduct(button) {
    if (confirm('Remove this product from your wishlist?')) {
        button.closest('.product').remove();
        updateCount();
    }
}

function addToCart(productName) {
    alert(productName + ' selected for cart. Cart integration will be added later.');
}

function viewProduct(productName) {
    alert('Selected Product: ' + productName);
}

updateCount();
</script>

</body>
</html>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WOMEN AURA</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="header">
    <h1 class="logo">
    WOMEN AURA 
    </h1>
        <nav class="navigation">
            <a href="#home">Home</a>
            <a href="#products">Shop</a>
            <a href="#about">About</a>
            <a href="#contact">Contact</a>
             
        </nav>
        <button class="cart-button"onclick="openCart()">
             🛍️Cart (<span id="cart-button">0</span>)
        </button>
</header>

<section class="hero"id="home">
    <div class="hero-content">
    <p class="subtitle">
    New Collection 2026 
    </p>
    <h2>
        Discover Your Own Style 
    </h2>
    <p>
        Elegent fashion for every women . <br>
        Find your perfect look with WOMEN AURA .
    </p>
    <a href="#products"class="shop-button">
        Shop Now 
    </a>
     
    </div>
</section>

<section class="products" id="products">
    <h2> Our Collection </h2>
 <p> Discover our latest pieces </p>
 <input
    type="text"
    id="search"
    placeholder="Search for a product..."
 
 >


<div class="filters">
    <button>All</button>
    <button>Dresses</button>
    <button> Sets</button>
    <button>Tops</button>
    <button>Pants</button>
    <button>Accessories</button>

</div>

    <div class="product-container" id="product-container">

    <?php foreach ($produits as $produit): ?>

        <div class="product-card">
            <img
            src="<?=htmlspecialchars($produit['image'])?>"
            alt="<?=htmlspecialchars($produit['nom'])?>"
            
            >
            <h3>
                <?=htmlspecialchars($produit['nom'])?>
            </h3>
            <p>
                <?=htmlspecialchars($produit['prix'])?> DH
            </p>
        <div class="product-actions">
            <button class="add-button">Add to Cart</button>
            <button class="favorite-button">  ♡</button>

        </div>
        </div>
        <?php endforeach ;?>
    </div>
    </section>

    <section class="about"id="about">
        <h2> About WOMEN AURA </h2>

        <p>
            Fashion , elegence and confidence.<br>
            We help every women discover her own style.
        </p>
    </section>

    <section class="contact"id="contact">
        <h2> Contact Us </h2>
        <p> We are happy to help you!</p>
        <p>
            Email :"contact@womenaura.com".
        </p>

    </section>
    <div class="cart-overlay" id="cart-overlay">
        <div class="cart-box">
        <button class="close-button"onclick="closeCart()">
            X
        </button>
        <h2> My Shopping Cart </h2>
        <div id="cart-item"></div>
        <h3>
            Total: <span id="cart-total">
        0
            </span>DH
        </h3>
        <button class="checkout-button"onclick="checkout()">Checkout</button>
        </div>

    </div>

    <footer>
        <p>
        © 2026
        WOMEN AURA <br>
        -- All Rights Reserved 
        </p>
    </footer>

</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dog Store</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <!-- Header Top -->
    <div class="header-top">
        Walk in style with our walking gear!
    </div>

    <!-- Header Main -->
    <header class="header-main">
        <div class="logo">
            <!-- Replace with your logo image -->
            <img src="logo.png" alt="Dog Store Logo">
            <div>
                <div class="logo-text">Dog Store</div>
                <div class="logo-subtext">FOR FAMILY</div>
            </div>
        </div>
        <div class="search-bar">
            <input type="text">
            <span class="placeholder-text"></span>
        </div>
        <div class="header-right">
            <button class="login-btn">Login/Sign Up</button>
            <div class="cart-location">
                <img src="images/cart.png" alt="Cart">
                <img src="images/location.gif" alt="Location">
                <span>110001</span>
            </div>
        </div>
    </header>

    <!-- Navigation Bar with Dropdown -->
    <nav class="nav-bar">
        <ul>
            <?php
            $categories = ["Dogs", "Cats", "Small Animals", "Fresh Meals"];
            foreach ($categories as $category) {
                echo "<li><a>$category ▼</a>";
                // Dropdown for Dogs and Cats
                if ($category === "Dogs" || $category === "Cats") {
                    echo '<div class="dropdown">';
                    echo '<div class="dropdown-content">';
                    echo '<h2>Shop For</h2>';
                    echo '<div class="category-grid">';
                    echo '<div class="category-item"><img src="dog-food.jpg" alt="Food"><p>Food</p></div>';
                    echo '<div class="category-item"><img src="dog-treats.jpg" alt="Treats"><p>Treats</p></div>';
                    echo '<div class="category-item"><img src="dog-essentials.jpg" alt="Walk Essentials"><p>Walk Essentials</p></div>';
                    echo '<div class="category-item"><img src="dog-grooming.jpg" alt="Grooming"><p>Grooming</p></div>';
                    echo '<div class="category-item"><img src="dog-bedding.jpg" alt="Bedding & More"><p>Bedding & More</p></div>';
                    echo '<div class="category-item"><img src="dog-bowls.jpg" alt="Bowls & Diners"><p>Bowls & Diners</p></div>';
                    echo '<div class="category-item"><img src="dog-toys.jpg" alt="Toys"><p>Toys</p></div>';
                    echo '<div class="category-item"><img src="dog-hygiene.jpg" alt="Health & Hygiene"><p>Health & Hygiene</p></div>';
                    echo '<div class="category-item"><img src="dog-clothing.jpg" alt="Clothing & Accessories"><p>Clothing & Accessories</p></div>';
                    echo '<div class="category-item"><img src="dog-travel.jpg" alt="Travel & Supplies"><p>Travel & Supplies</p></div>';
                    echo '<div class="category-item"><img src="dog-personalised.jpg" alt="Personalised Products"><p>Personalised Products</p></div>';
                    echo '<div class="category-item"><img src="dog-training.jpg" alt="Training Essentials"><p>Training Essentials</p></div>';
                    echo '<div class="category-item"><img src="dog-pet-lovers.jpg" alt="Pet Lovers"><p>Pet Lovers</p></div>';
                    echo '</div>';
                    echo '<div class="brands">';
                    echo '<h2>Top Brands</h2>';
                    echo '<div class="brands-grid">';
                    echo '<div class="brand-item"><img src="royal-canin.jpg" alt="Royal Canin"><p>FLAT 15% OFF</p></div>';
                    echo '<div class="brand-item"><img src="farmina.jpg" alt="Farmina"><p>EXTRA 5% OFF</p></div>';
                    echo '<div class="brand-item"><img src="hearty.jpg" alt="Hearty"><p>UP TO 20% OFF</p></div>';
                    echo '<div class="brand-item"><img src="saras.jpg" alt="Sara\'s"><p>UP TO 15% OFF</p></div>';
                    echo '<div class="brand-item"><img src="orijen.jpg" alt="Orijen"><p>BACK IN STOCK</p></div>';
                    echo '<div class="brand-item"><img src="pedigree.jpg" alt="Pedigree"><p>+Extra ₹500* OFF</p></div>';
                    echo '<div class="brand-item"><img src="acana.jpg" alt="Acana"><p>BACK IN STOCK</p></div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                echo "</li>";
            }
            ?>
            <li><a href="#">New Arrivals</a></li>
        </ul>
    </nav>

    <!-- Banner Section -->
    <section class="banner">
        <div class="banner-overlay">
            <div class="banner-text">
                <h1 id="banner-heading"></h1>
                <p id="banner-subheading"></p>
                <button id="banner-button" class="explore-btn"></button>
            </div>
        </div>
        <div id="banner-logo" class="banner-logo"></div>
        <div class="slider-dots">
            <div class="dot active"></div>
            <div class="dot"></div>
            <div class="dot"></div>
        </div>
    </section>

    <!-- Popular Brands Section -->
    <section class="popular-brands">
        <h2>Popular Brands We Trust</h2>
        <div class="popular-brands-grid">
            <div class="popular-brand-item">
                <img src="images/rc.jpg" alt="Royal Canin">
                <h3>Royal Canin</h3>
                <p>Premium Nutrition</p>
            </div>
            <div class="popular-brand-item">
                <img src="images/Farmina.jpg" alt="Farmina">
                <h3>Farmina</h3>
                <p>Natural Ingredients</p>
            </div>
            <div class="popular-brand-item">
                <img src="orijen.jpg" alt="Orijen">
                <h3>Orijen</h3>
                <p>Biologically Appropriate</p>
            </div>
            <div class="popular-brand-item">
                <img src="pedigree.jpg" alt="Pedigree">
                <h3>Pedigree</h3>
                <p>Trusted Quality</p>
            </div>
            <div class="popular-brand-item">
                <img src="acana.jpg" alt="Acana">
                <h3>Acana</h3>
                <p>Fresh & Regional</p>
            </div>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="best-sellers">
        <h2>Explore Our Summer Collections</h2>
        <div class="best-sellers-grid">
            <div class="best-seller-item">
                <img src="images/dogicecream.jpg" alt="Dog Ice Cream">
                <h3>Dog Ice Cream</h3>
                <p>Starts from ₹199</p>
                <button class="shop-now-btn">Shop Now</button>
            </div>
            <div class="best-seller-item">
                <img src="images/cattoys.jpg" alt="cat toys">
                <h3>Cat Toys</h3>
                <p>Starts from ₹99</p>
                <button class="shop-now-btn">Shop Now</button>
            </div>
            <div class="best-seller-item">
                <img src="images/dogtreats.jpg" alt="Dog Treats">
                <h3>Premium Dog Treats</h3>
                <p>Starts from ₹299</p>
                <button class="shop-now-btn">Shop Now</button>
            </div>
            <div class="best-seller-item">
                <img src="dog-bed.jpg" alt="Cat Bowls">
                <h3>Cat Bowls</h3>
                <p>Starts from ₹499</p>
                <button class="shop-now-btn">Shop Now</button>
            </div>
            <div class="best-seller-item">
                <img src="dog-bed.jpg" alt="Dog Bed">
                <h3>Cozy Dog Bed</h3>
                <p>₹2,499</p>
                <button class="shop-now-btn">Shop Now</button>
            </div>
            <div class="best-seller-item">
                <img src="dog-bed.jpg" alt="Teak">
                <h3>Tick Preventions</h3>
                <p>Starts from ₹399</p>
                <button class="shop-now-btn">Shop Now</button>
            </div>
        </div>
    </section>

    <script src="script.js"></script>
</body>
</html>
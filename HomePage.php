<?php
session_start();

// --- Database Connection ---
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'artisancraft';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// --- Helper function for prices ---
function format_price($price) {
    return "₹" . number_format($price, 2);
}

// --- Fetch Featured Products (latest approved ones) ---
$featured_products = [];
$result = $conn->query("SELECT * FROM products WHERE status='approved' ORDER BY created_at DESC LIMIT 7");
if ($result) {
    $featured_products = $result->fetch_all(MYSQLI_ASSOC);
}

// --- Fetch Categories ---
$result = $conn->query("
    SELECT DISTINCT c.name AS category
    FROM products p
    JOIN crafts c ON p.craft_id = c.id
    WHERE p.status = 'approved'
");
$categories = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row['category'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtisanCraft - Handcrafted Excellence</title>
    <link rel="stylesheet" href="homestyles.css">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Crimson+Text:wght@400;600&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Carousel Styles */
        .carousel {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .carousel-container {
            display: flex;
            transition: transform 0.5s ease;
        }
        
        .carousel-item {
            min-width: 100%;
            box-sizing: border-box;
            padding: 0 15px;
            text-align: center;
        }
        
       .carousel-item img {
    width: auto;          /* natural width */
    max-width: 100%;      /* don’t overflow container */
    height: 300px;        /* fixed height for uniform carousel */
    object-fit: cover;    /* crop if needed, keeps aspect ratio */
    border-radius: 8px;
    display: block;
    margin: 0 auto;       /* center image horizontally */
}


        
        .carousel-controls {
            position: absolute;
            top: 50%;
            width: 100%;
            display: flex;
            justify-content: space-between;
            transform: translateY(-50%);
        }
        
        .carousel-btn {
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 18px;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .carousel-indicators {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .carousel-indicator {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            margin: 0 5px;
            cursor: pointer;
        }
        
        .carousel-indicator.active {
            background: #ff6600;
        }
        
        .show-more-btn {
            display: block;
            margin: 30px auto;
            padding: 12px 30px;
            background: #ff6600;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .show-more-btn:hover {
            background: #e65c00;
        }
        
        .featured {
            padding: 80px 20px;
            background: #f9f9f9;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="#home">
                    <img src="transparentlogoblack.png" alt="ArtisanCraft Logo" class="logo-img">
                    <span class="logo-text">ArtisanCraft</span>
                </a>
            </div>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="products.php" class="nav-link">Products</a></li>
                <li><a href="#featured" class="nav-link">Featured</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <li>
                        <a href="cart.php" class="nav-link">
                            <i class="fas fa-shopping-cart"></i> Cart
                            <?php if (!empty($_SESSION['cart'])): ?>
                                <span style="background: #e74c3c; color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.8em;">
                                    <?php echo array_sum($_SESSION['cart']); ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li><a href="logout.php" class="nav-link">Logout</a></li>
                <?php else: ?>
                    <li><a href="Login2.html" class="nav-link">Login</a></li>
                <?php endif; ?>
            </ul>
            <div class="hamburger">
                <span class="bar"></span><span class="bar"></span><span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Handcrafted Excellence</h1>
            <p class="hero-subtitle">Discover unique, artisanal creations crafted with passion and precision</p>
            <div class="hero-buttons">
                <a href="products.php" class="btn btn-primary">Explore Collection</a>
                <a href="#about" class="btn btn-secondary">Learn More</a>
            </div>
        </div>
        <div class="hero-image">
            <div class="hero-photo">
                <img src="ArtisanCraft.jpg" alt="Artisan Crafting" class="floating-image">
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="section-header">
                <h2>Our Story</h2>
                <p>Passion meets craftsmanship in every piece we create</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Traditional Techniques, Modern Design</h3>
                    <p>At ArtisanCraft, we believe in preserving traditional craftsmanship while embracing contemporary design principles. Our artisans bring decades of experience and a deep understanding of materials to create pieces that are both beautiful and functional.</p>
                    <p>Each creation tells a story - from the careful selection of materials to the final finishing touches.</p>
                    <div class="stats">
                        <div class="stat"><h4>25+</h4><p>Years Experience</p></div>
                        <div class="stat"><h4>500+</h4><p>Happy Customers</p></div>
                        <div class="stat"><h4>100%</h4><p>Handcrafted</p></div>
                    </div>
                </div>
                <div class="hero-image">
                    <div class="hero-photo">
                        <img src="logoonly.jpg" alt="Artisan Craft" class="floating-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section (Replaces Gallery) -->
    <section id="featured" class="featured">
        <div class="container">
            <div class="section-header">
                <h2>Featured Products</h2>
                <p>Discover our handpicked selection of exquisite artisan creations</p>
            </div>
            
            <div class="carousel">
                <div class="carousel-container" id="carouselContainer">
                    <!-- Product 1 -->
                    <div class="carousel-item">
                        <img src="bowl1.jpg" alt="Handcrafted Wooden Bowl">
                        <h3>Handcrafted Wooden Bowl</h3>
                        <p>₹1,850.00</p>
                    </div>
                    
                    <!-- Product 2 -->
                    <div class="carousel-item">
                        <img src="glasswork2.jpg" alt="Ceramic Vase with Floral Patterns">
                        <h3>Ceramic Floral Vase</h3>
                        <p>₹2,200.00</p>
                    </div>
                    
                    <!-- Product 3 -->
                    <div class="carousel-item">
                        <img src="knitting4.jpg" alt="Handwoven Silk Scarf">
                        <h3>Handwoven Silk Scarf</h3>
                        <p>₹1,500.00</p>
                    </div>
                    
                    <!-- Product 4 -->
                    <div class="carousel-item">
                        <img src="candle1.jpg" alt="Brass Decorative Elephant">
                        <h3>Candle</h3>
                        <p>₹3,400.00</p>
                    </div>
                    
                    <!-- Product 5 -->
                    <div class="carousel-item">
                        <img src="embroided2.jpg" alt="Hand-Embroidered Cushion Cover">
                        <h3>Embroidered Cushion Cover</h3>
                        <p>₹950.00</p>
                    </div>
                    
                    <!-- Product 6 -->
                    <div class="carousel-item">
                        <img src="pottery4.jpg" alt="Terracotta Pottery Set">
                        <h3>Terracotta Pottery Set</h3>
                        <p>₹2,800.00</p>
                    </div>
                    
                    <!-- Product 7 -->
                    <div class="carousel-item">
                        <img src="leather2.jpg" alt="Handmade Leather Journal">
                        <h3>Handmade Leather Journal</h3>
                        <p>₹1,200.00</p>
                    </div>
                </div>
                
                <div class="carousel-controls">
                    <button class="carousel-btn" id="prevBtn">&#10094;</button>
                    <button class="carousel-btn" id="nextBtn">&#10095;</button>
                </div>
                
                <div class="carousel-indicators" id="carouselIndicators">
                    <div class="carousel-indicator active" data-index="0"></div>
                    <div class="carousel-indicator" data-index="1"></div>
                    <div class="carousel-indicator" data-index="2"></div>
                    <div class="carousel-indicator" data-index="3"></div>
                    <div class="carousel-indicator" data-index="4"></div>
                    <div class="carousel-indicator" data-index="5"></div>
                    <div class="carousel-indicator" data-index="6"></div>
                </div>
            </div>
            
            <button class="show-more-btn" id="showMoreBtn">Show More Products</button>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact" style="padding: 60px 20px; background: #f9f9f9;">
        <div class="container" style="max-width: 1000px; margin: 0 auto;">
            <!-- Section Header -->
            <div class="section-header" style="text-align: center; margin-bottom: 40px;">
                <h2 style="font-size: 2rem; margin-bottom: 10px;">Get In Touch</h2>
                <p style="color: #555; font-size: 1rem; max-width: 600px; margin: 0 auto;">
                    We'd love to hear from you! Whether you have a question, feedback, or just want to say hello, feel free to reach out.
                </p>
            </div>
            
            <!-- Contact Content -->
            <div class="contact-content" style="display: flex; flex-wrap: wrap; gap: 40px; align-items: flex-start; justify-content: center;">
                
                <!-- Contact Details -->
                <div style="flex: 1; min-width: 300px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                    <h3 style="margin-bottom: 20px;">Contact Details</h3>
                    <p style="margin: 10px 0;"><i class="fas fa-envelope" style="color:#ff6600; margin-right:8px;"></i> <strong>Email:</strong> support@artisancraft.com</p>
                    <p style="margin: 10px 0;"><i class="fas fa-phone" style="color:#ff6600; margin-right:8px;"></i> <strong>Phone:</strong> +91 9207364303</p>
                    <p style="margin: 10px 0;"><i class="fas fa-map-marker-alt" style="color:#ff6600; margin-right:8px;"></i> <strong>Address:</strong> 21-B Baker Street, London</p>
                </div>
                
                <!-- Contact Form -->
                <div style="flex: 1; min-width: 300px; background: white; padding: 24px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
                    <h3 style="margin-bottom: 20px;">Send Us a Message</h3>
                    <form id="contactForm">
                        <input type="text" placeholder="Your Name" required style="width:100%; padding:12px; margin-bottom:16px; border:1px solid #ddd; border-radius:8px;">
                        <input type="email" placeholder="Your Email" required style="width:100%; padding:12px; margin-bottom:16px; border:1px solid #ddd; border-radius:8px;">
                        <textarea placeholder="Your Message" rows="5" required style="width:100%; padding:12px; margin-bottom:16px; border:1px solid #ddd; border-radius:8px;"></textarea>
                        <button type="submit" style="background:#ff6600; color:white; padding:12px 20px; border:none; border-radius:8px; cursor:pointer; font-size:1rem;">Send Message</button>
                    </form>
                    <p id="contactMessage" style="margin-top: 10px;"></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" style="background: #222; color: #fff !important; padding: 16px 0; text-align: center;">
        <div class="container">
            <p style="color: #fff;">&copy; 2025 ArtisanCraft. All rights reserved.</p>
        </div>
    </footer>

    <script>
        // Carousel functionality
        document.addEventListener('DOMContentLoaded', function() {
            const carouselContainer = document.getElementById('carouselContainer');
            const indicators = document.querySelectorAll('.carousel-indicator');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const showMoreBtn = document.getElementById('showMoreBtn');
            let currentIndex = 0;
            
            // Update carousel position
            function updateCarousel() {
                carouselContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
                
                // Update indicators
                indicators.forEach((indicator, index) => {
                    if (index === currentIndex) {
                        indicator.classList.add('active');
                    } else {
                        indicator.classList.remove('active');
                    }
                });
            }
            
            // Next slide
            nextBtn.addEventListener('click', function() {
                currentIndex = (currentIndex + 1) % indicators.length;
                updateCarousel();
            });
            
            // Previous slide
            prevBtn.addEventListener('click', function() {
                currentIndex = (currentIndex - 1 + indicators.length) % indicators.length;
                updateCarousel();
            });
            
            // Click on indicator
            indicators.forEach(indicator => {
                indicator.addEventListener('click', function() {
                    currentIndex = parseInt(this.getAttribute('data-index'));
                    updateCarousel();
                });
            });
            
            // Auto slide every 5 seconds
            setInterval(() => {
                currentIndex = (currentIndex + 1) % indicators.length;
                updateCarousel();
            }, 5000);
            
            // Show more products button
            showMoreBtn.addEventListener('click', function() {
                    window.location.href = 'products.php';
            });
        });

        // Contact form submission
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();

    // Show toast
    showToast("Message sent successfully!");

    // Reset the form
    this.reset();
});

// Toast function
function showToast(message) {
    // Create toast div
    const toast = document.createElement("div");
    toast.textContent = message;
    toast.style.position = "fixed";
    toast.style.bottom = "20px";
    toast.style.right = "20px";
    toast.style.background = "#4BB543"; // green
    toast.style.color = "#fff";
    toast.style.padding = "12px 20px";
    toast.style.borderRadius = "8px";
    toast.style.boxShadow = "0 4px 12px rgba(0,0,0,0.2)";
    toast.style.zIndex = "9999";
    toast.style.fontWeight = "600";
    toast.style.opacity = "0";
    toast.style.transition = "opacity 0.5s ease";

    document.body.appendChild(toast);

    // Fade in
    setTimeout(() => { toast.style.opacity = "1"; }, 10);

    // Fade out and remove after 3 seconds
    setTimeout(() => {
        toast.style.opacity = "0";
        setTimeout(() => { toast.remove(); }, 500);
    }, 3000);
}


        // Add to cart function
        function addToCart(productId, quantity = 1) {
            fetch('add-to-cart.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'product_id=' + productId + '&quantity=' + quantity
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert("Added to cart!");
                    location.reload();
                } else if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    alert("Error: " + data.message);
                }
            })
            .catch(() => alert("Error adding to cart"));
        }
    </script>
</body>
</html>
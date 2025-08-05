<?php
// Sample product data
$products = [
    [
        'id' => 1,
        'name' => 'Wireless Headphones',
        'price' => 129.99,
        'old_price' => 159.99,
        'image' => 'https://placehold.co/300x300/EEE/31343C?text=Wireless+Headphones',
        'description' => 'Premium noise-canceling wireless headphones with 30-hour battery life',
        'rating' => 4.5,
        'tag' => 'Bestseller'
    ],
    [
        'id' => 2,
        'name' => 'Smart Watch',
        'price' => 199.99,
        'old_price' => 249.99,
        'image' => 'https://placehold.co/300x300/EEE/31343C?text=Smart+Watch',
        'description' => 'Fitness tracker with heart rate monitor and GPS',
        'rating' => 4.2,
        'tag' => 'New'
    ],
    [
        'id' => 3,
        'name' => 'Bluetooth Speaker',
        'price' => 79.99,
        'image' => 'https://placehold.co/300x300/EEE/31343C?text=Bluetooth+Speaker',
        'description' => 'Portable waterproof speaker with 20W output',
        'rating' => 4.7,
        'tag' => 'Sale'
    ],
    [
        'id' => 4,
        'name' => 'Gaming Keyboard',
        'price' => 89.99,
        'old_price' => 109.99,
        'image' => 'https://placehold.co/300x300/EEE/31343C?text=Gaming+Keyboard',
        'description' => 'Mechanical RGB keyboard with customizable lighting',
        'rating' => 4.3,
        'tag' => 'Trending'
    ],
];

// Featured categories
$categories = [
    ['name' => 'Electronics', 'image' => 'https://placehold.co/300x200/3b82f6/FFFFFF?text=Electronics'],
    ['name' => 'Clothing', 'image' => 'https://placehold.co/300x200/f59e0b/FFFFFF?text=Clothing'],
    ['name' => 'Home & Kitchen', 'image' => 'https://placehold.co/300x200/10b981/FFFFFF?text=Home+%26+Kitchen'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechShop - Modern E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="./asseets/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="#" class="text-2xl font-bold text-blue-500">TechShop</a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-700 hover:text-blue-500 font-medium">Home</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500 font-medium">Products</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500 font-medium">Categories</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500 font-medium">About</a>
                    <a href="#" class="text-gray-700 hover:text-blue-500 font-medium">Contact</a>
                </div>
                
                <!-- Icons -->
                <div class="hidden md:flex items-center space-x-4">
                    <a href="#" class="text-gray-700 hover:text-blue-500">
                        <i class="fas fa-search"></i>
                    </a>
                    <a href="#" class="text-gray-700 hover:text-blue-500">
                        <i class="fas fa-heart"></i>
                    </a>
                    <a href="#" class="text-gray-700 hover:text-blue-500 relative">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                    </a>
                    <a href="#" class="text-gray-700 hover:text-blue-500">
                        <i class="fas fa-user"></i>
                    </a>
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-500 hover:text-blue-500">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="mobile-menu hidden md:hidden bg-white pb-4 px-4">
            <a href="#" class="block py-2 text-gray-700 hover:text-blue-500">Home</a>
            <a href="#" class="block py-2 text-gray-700 hover:text-blue-500">Products</a>
            <a href="#" class="block py-2 text-gray-700 hover:text-blue-500">Categories</a>
            <a href="#" class="block py-2 text-gray-700 hover:text-blue-500">About</a>
            <a href="#" class="block py-2 text-gray-700 hover:text-blue-500">Contact</a>
            <div class="flex space-x-4 pt-2">
                <a href="#" class="text-gray-700 hover:text-blue-500">
                    <i class="fas fa-search"></i>
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-500">
                    <i class="fas fa-heart"></i>
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-500 relative">
                    <i class="fas fa-shopping-cart"></i>
                    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                </a>
                <a href="#" class="text-gray-700 hover:text-blue-500">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero-section py-16">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 mb-8 md:mb-0">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">Summer Sale Up To 50% Off</h1>
                    <p class="text-lg mb-6">Discover amazing deals on the latest tech gadgets and accessories</p>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-white text-blue-500 px-6 py-3 rounded-lg font-medium hover:bg-gray-100 transition duration-300">Shop Now</a>
                        <a href="#" class="border-2 border-white text-white px-6 py-3 rounded-lg font-medium hover:bg-white hover:text-blue-500 transition duration-300">Learn More</a>
                    </div>
                </div>
                <div class="md:w-1/2">
                    <img src="https://placehold.co/600x400/3b82f6/FFFFFF?text=Summer+Sale" alt="Summer sale advertisement showing various electronic products" class="rounded-lg shadow-xl">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Category Section -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Shop By Category</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <?php foreach ($categories as $category): ?>
                <div class="category-card bg-white rounded-lg overflow-hidden shadow-md">
                    <img src="<?= $category['image'] ?>" alt="<?= $category['name'] ?>" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-semibold mb-2"><?= $category['name'] ?></h3>
                        <a href="#" class="text-blue-500 hover:text-blue-700 font-medium">View Products →</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Featured Products -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-3xl font-bold">Featured Products</h2>
                <a href="#" class="text-blue-500 hover:text-blue-700 font-medium">View All →</a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($products as $product): ?>
                <div class="product-card bg-white rounded-lg overflow-hidden shadow-md relative">
                    <?php if (isset($product['tag'])): ?>
                        <span class="tag tag-<?= strtolower($product['tag']) ?>"><?= $product['tag'] ?></span>
                    <?php endif; ?>
                    
                    <?php if (isset($product['old_price'])): ?>
                        <span class="discount-badge absolute top-10 right-2 px-2 py-1 rounded text-xs font-bold">
                            <?= round(100 - ($product['price'] / $product['old_price'] * 100)) ?>% OFF
                        </span>
                    <?php endif; ?>
                    
                    <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>" class="w-full h-48 object-contain p-4">
                    
                    <div class="p-4">
                        <h3 class="text-lg font-semibold mb-2"><?= $product['name'] ?></h3>
                        <p class="text-gray-600 text-sm mb-3"><?= $product['description'] ?></p>
                        
                        <div class="flex items-center mb-3">
                            <div class="rating-stars mr-2">
                                <?php 
                                $fullStars = floor($product['rating']);
                                $halfStar = ($product['rating'] - $fullStars) >= 0.5;
                                $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                
                                for ($i = 0; $i < $fullStars; $i++) {
                                    echo '<i class="fas fa-star"></i>';
                                }
                                if ($halfStar) {
                                    echo '<i class="fas fa-star-half-alt"></i>';
                                }
                                for ($i = 0; $i < $emptyStars; $i++) {
                                    echo '<i class="far fa-star"></i>';
                                }
                                ?>
                            </div>
                            <span class="text-gray-600 text-sm">(<?= rand(50, 200) ?>)</span>
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xl font-bold text-gray-900">$<?= number_format($product['price'], 2) ?></span>
                                <?php if (isset($product['old_price'])): ?>
                                    <span class="text-sm text-gray-500 line-through ml-2">$<?= number_format($product['old_price'], 2) ?></span>
                                <?php endif; ?>
                            </div>
                            <button class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition duration-300">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Newsletter -->
    <section class="py-12 bg-blue-50">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Subscribe to Our Newsletter</h2>
            <p class="text-gray-600 mb-6">Get the latest updates on new products and upcoming sales</p>
            <div class="flex flex-col sm:flex-row gap-2 max-w-md mx-auto">
                <input type="email" placeholder="Your email address" class="flex-grow px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-medium transition duration-300">Subscribe</button>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">TechShop</h3>
                    <p class="text-gray-400 mb-4">Your one-stop shop for all tech gadgets and accessories.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Shop</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">All Products</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Featured</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">New Arrivals</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Sale Items</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Contact Us</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">FAQs</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Shipping Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Returns & Exchanges</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="text-lg font-semibold mb-4">About</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">Our Story</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Careers</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-6 flex flex-col md:flex-row justify-between">
                <p class="text-gray-400">&copy; <?= date('Y') ?> TechShop. All rights reserved.</p>
                <div class="flex space-x-6">
                    <img src="https://placehold.co/100x60/1f2937/FFFFFF?text=Visa" alt="Visa payment method">
                    <img src="https://placehold.co/100x60/1f2937/FFFFFF?text=Mastercard" alt="Mastercard payment method">
                    <img src="https://placehold.co/100x60/1f2937/FFFFFF?text=PayPal" alt="PayPal payment method">
                </div>
            </div>
        </div>
    </footer>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('active');
        });
        
        // Add to cart animation
        document.querySelectorAll('.product-card button').forEach(button => {
            button.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-check"></i> Added';
                this.classList.remove('bg-blue-500', 'hover:bg-blue-600');
                this.classList.add('bg-green-500', 'hover:bg-green-600');
                
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-cart-plus"></i>';
                    this.classList.remove('bg-green-500', 'hover:bg-green-600');
                    this.classList.add('bg-blue-500', 'hover:bg-blue-600');
                }, 2000);
            });
        });
        
        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>

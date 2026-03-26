<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = getCurrentUser();

// جلب عدد المنتجات في السلة
require_once __DIR__ . '/backend/config/database.php';
$database = new Database();
$db = $database->getConnection();

$cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
$cart_count_stmt = $db->prepare($cart_count_query);
$cart_count_stmt->bindParam(':user_id', $_SESSION['user_id']);
$cart_count_stmt->execute();
$cart_count_result = $cart_count_stmt->fetch(PDO::FETCH_ASSOC);
$cart_count = $cart_count_result['total'] ?? 0;

// جلب المنتجات المميزة
$featured_query = "SELECT * FROM products ORDER BY id LIMIT 4";
$featured_stmt = $db->prepare($featured_query);
$featured_stmt->execute();
$featured_products = $featured_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veloura | Luxury Perfumes</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { accent: '#c4a27a', 'accent-dark': '#a5835a', 'accent-light': '#e8d9cc' },
                    fontFamily: { 'sans': ['Inter', 'sans-serif'], 'serif': ['Playfair Display', 'serif'] },
                    animation: { 'fade-up': 'fadeUp 0.6s ease forwards' }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/png" href="./backend/assets/images/v.png">

    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fadeUp { animation: fadeUp 0.6s ease forwards; }
        .gradient-text {
            background: linear-gradient(135deg, #c4a27a 0%, #a5835a 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white">

    <!-- Loading Screen -->
    <div class="loading-screen fixed inset-0 bg-white dark:bg-gray-900 flex items-center justify-center z-50" id="loadingScreen">
        <div class="loader w-12 h-12 border-3 border-gray-200 dark:border-gray-700 border-t-accent rounded-full animate-spin"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="font-serif text-2xl font-bold gradient-text">VELOURA</a>
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-accent font-medium relative after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-0.5 after:bg-accent">Home</a>
                    <a href="products.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Products</a>
                    <a href="cart.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition relative">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count absolute -top-2 -right-3 bg-accent text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="about.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">About</a>
                    <a href="contact.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Contact</a>
                    <div class="relative group">
                        <button class="flex items-center gap-2 text-gray-600 dark:text-gray-400 hover:text-accent">
                            <i class="fas fa-user-circle text-xl"></i>
                            <span><?php echo htmlspecialchars($user['name']); ?></span>
                        </button>
                        <div class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                            <a href="profile.php" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fas fa-user mr-2"></i> Profile</a>
                            <?php if ($user['role'] === 'admin'): ?>
                                <a href="admin.php" class="block px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700"><i class="fas fa-crown mr-2"></i> Admin</a>
                            <?php endif; ?>
                            <hr class="my-1 border-gray-200 dark:border-gray-700">
                            <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    <!-- Scroll Progress Bar -->
<div class="scroll-progress" id="scrollProgress"></div>

    <!-- Hero Section with Animated Text -->
<section class="min-h-[85vh] flex items-center justify-center text-center relative overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="./backend/assets//images/hero-bg.jpg"
             alt="Luxury Perfume"
             class="w-full h-full object-cover"
             onerror="this.src='https://placehold.co/1920x1080?text=Veloura+Luxury'">
        <div class="absolute inset-0 bg-black/50 dark:bg-black/70"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-4xl mx-auto px-4">
        <span class="inline-block bg-accent-light text-accent-dark px-4 py-2 rounded-full text-sm font-semibold tracking-wide mb-6 animate-fadeUp">EST. 2026</span>

        <!-- Animated Heading -->
        <h1 class="font-serif text-4xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight text-white">
            <span class="inline-block animate-characters">Discover</span>
            <span class="inline-block animate-characters delay-100">the</span>
            <span class="inline-block relative">
                <span class="gradient-text animate-gradient">Art</span>
            </span>
            <span class="inline-block animate-characters delay-200">of</span>
            <span class="inline-block relative">
                <span class="gradient-text animate-gradient delay-300">Fragrance</span>
            </span>
        </h1>

        <p class="text-lg md:text-xl text-gray-200 mb-8 max-w-2xl mx-auto animate-fadeUp delay-200">
            Experience luxury in every drop. Handcrafted perfumes that tell your story.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fadeUp delay-300">
            <a href="products.php" class="inline-flex items-center justify-center gap-2 bg-accent hover:bg-accent-dark text-white px-8 py-3 rounded-full font-semibold transition-all duration-300 hover:shadow-lg hover:scale-105">
                Shop Now <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </a>
            <a href="about.php" class="inline-flex items-center justify-center gap-2 border border-white hover:border-accent text-white hover:text-accent px-8 py-3 rounded-full font-semibold transition-all duration-300 hover:scale-105">
                Learn More <i class="fas fa-play"></i>
            </a>
        </div>
    </div>
</section>

    <!-- Features Section -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800/50">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-leaf text-2xl text-accent"></i>
                    </div>
                    <h3 class="font-semibold text-xl mb-2">Natural Ingredients</h3>
                    <p class="text-gray-600 dark:text-gray-400">Crafted with the finest natural ingredients from around the world</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-truck text-2xl text-accent"></i>
                    </div>
                    <h3 class="font-semibold text-xl mb-2">Free Shipping</h3>
                    <p class="text-gray-600 dark:text-gray-400">Complimentary shipping on all orders worldwide</p>
                </div>
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-gem text-2xl text-accent"></i>
                    </div>
                    <h3 class="font-semibold text-xl mb-2">Premium Quality</h3>
                    <p class="text-gray-600 dark:text-gray-400">100% authentic luxury fragrances guaranteed</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <span class="text-accent text-sm uppercase tracking-wider font-semibold">Our Selection</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold mt-2 mb-4">Featured Fragrances</h2>
                <div class="w-16 h-0.5 bg-accent mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($featured_products as $product): ?>
                <div class="product-card group bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl border border-gray-100 dark:border-gray-700 transition-all duration-300">
                    <div class="product-image relative overflow-hidden aspect-square">
                        <img src="./backend/<?php echo htmlspecialchars($product['image'] ?: 'assets/images/placeholder.jpg'); ?>"
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                             onerror="this.src='https://placehold.co/400x400?text=Veloura'">
                        <div class="absolute top-3 right-3 bg-accent text-white text-xs font-semibold px-2 py-1 rounded-full">New</div>
                    </div>
                    <div class="p-5">
                        <h3 class="font-semibold text-lg mb-1"><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="text-accent font-bold text-xl mb-3">$<?php echo number_format($product['price'], 2); ?></p>
                        <div class="flex gap-2">
                            <button onclick="addToCart(<?php echo $product['id']; ?>)" class="flex-1 bg-accent hover:bg-accent-dark text-white px-4 py-2 rounded-full text-sm font-semibold transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fas fa-shopping-bag"></i> Add
                            </button>
                            <a href="product-details.php?id=<?php echo $product['id']; ?>" class="flex-1 border border-gray-300 dark:border-gray-600 hover:border-accent text-gray-700 dark:text-gray-300 hover:text-accent px-4 py-2 rounded-full text-sm font-semibold transition-all duration-300 flex items-center justify-center gap-2">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-12">
                <a href="products.php" class="inline-flex items-center gap-2 border border-gray-300 dark:border-gray-600 hover:border-accent text-gray-700 dark:text-gray-300 hover:text-accent px-8 py-3 rounded-full font-semibold transition-all duration-300">
                    View All Products <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div><h3 class="font-serif text-2xl font-bold gradient-text mb-4">VELOURA</h3><p class="text-gray-400 text-sm">Luxury perfumes crafted for those who appreciate the finest things in life.</p></div>
                <div><h4 class="font-semibold mb-4">Quick Links</h4><ul class="space-y-2 text-gray-400"><li><a href="index.php" class="hover:text-accent">Home</a></li><li><a href="products.php" class="hover:text-accent">Products</a></li><li><a href="about.php" class="hover:text-accent">About Us</a></li><li><a href="contact.php" class="hover:text-accent">Contact</a></li></ul></div>
                <div><h4 class="font-semibold mb-4">Contact</h4><ul class="space-y-2 text-gray-400"><li><i class="fas fa-envelope mr-2"></i> info@veloura.com</li><li><i class="fas fa-phone mr-2"></i> +201010860595</li></ul></div>
                <div><h4 class="font-semibold mb-4">Follow Us</h4><div class="flex gap-4"><a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent"><i class="fab fa-facebook-f"></i></a><a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent"><i class="fab fa-instagram"></i></a><a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent"><i class="fab fa-twitter"></i></a></div></div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm"><p>© 2026 Veloura. Made by <span class="text-accent">Mahmoud Wael</span></p></div>
        </div>
    </footer>

    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 shadow-md hover:shadow-lg transition-all duration-300 hover:scale-105" id="themeToggle">
        <i class="fas fa-moon text-gray-700 dark:text-gray-300" id="themeIcon"></i>
    </div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 shadow-md hover:shadow-lg transition-all duration-300 opacity-0 invisible hover:scale-105" id="scrollTop">
        <i class="fas fa-arrow-up text-gray-700 dark:text-gray-300"></i>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Loading Screen
        window.addEventListener('load', function() {
            const loading = document.getElementById('loadingScreen');
            if (loading) {
                setTimeout(() => {
                    loading.style.opacity = '0';
                    setTimeout(() => {
                        loading.style.display = 'none';
                    }, 300);
                }, 500);
            }
        });

        async function addToCart(productId) {
            try {
                const response = await fetch('backend/api/add_to_cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_id: productId, quantity: 1 })
                });
                const result = await response.json();
                if (result.success) {
                    location.reload();
                } else if (result.message === 'Please login first') {
                    window.location.href = 'login.php';
                } else {
                    alert(result.message);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }
    </script>
</body>
</html>
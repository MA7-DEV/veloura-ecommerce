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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Veloura</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { accent: '#c4a27a', 'accent-dark': '#a5835a', 'accent-light': '#e8d9cc' },
                    fontFamily: { 'sans': ['Inter', 'sans-serif'], 'serif': ['Playfair Display', 'serif'] },
                    animation: {
                        'fade-up': 'fadeUp 0.6s ease forwards',
                    }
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
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
    </style>
</head>
<body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">

    <div class="loading-screen fixed inset-0 bg-white dark:bg-gray-900 flex items-center justify-center z-50" id="loadingScreen">
        <div class="loader w-12 h-12 border-3 border-gray-200 dark:border-gray-700 border-t-accent rounded-full animate-spin"></div>
    </div>

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-800 z-50">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <a href="index.php" class="font-serif text-2xl font-bold gradient-text">VELOURA</a>
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Home</a>
                    <a href="products.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Products</a>
                    <a href="cart.php" class="cart-link text-gray-600 dark:text-gray-400 hover:text-accent transition relative">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count absolute -top-2 -right-3 bg-accent text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
                    </a>
                    <a href="about.php" class="text-accent font-medium relative after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-0.5 after:bg-accent">About</a>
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

    <!-- Hero Section -->
    <section class="pt-32 pb-20 text-center bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto px-4">
            <span class="inline-block bg-accent-light text-accent-dark px-4 py-2 rounded-full text-sm font-semibold tracking-wide mb-4 animate-fadeUp">Our Story</span>
            <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fadeUp delay-100">The Art of <span class="gradient-text">Luxury Perfumery</span></h1>
            <p class="text-gray-600 dark:text-gray-400 text-lg max-w-2xl mx-auto animate-fadeUp delay-200">Discover the passion, craftsmanship, and heritage behind every Veloura fragrance.</p>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="py-20 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <span class="text-accent text-sm uppercase tracking-wider font-semibold">Est. 2026</span>
                    <h2 class="font-serif text-3xl md:text-4xl font-bold mt-2 mb-6">A Legacy of Elegance</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-4 leading-relaxed">
                        In the heart of Egypt, the land of ancient civilizations and timeless heritage,
Veloura was born from a dream to create fragrances that transcend time.
Our master perfumers blend centuries-old Egyptian traditions with modern
innovation to craft scents that tell stories.
                    <p class="text-gray-600 dark:text-gray-400 mb-6 leading-relaxed">
                        Each bottle is a masterpiece, carefully composed with the finest ingredients
sourced from across Egypt. From the musk of the oases to the essence of
the Nile, we bring you the true spirit of Egyptian luxury.
                    </p>
                    <div class="flex gap-6">
                        <div>
                            <div class="text-2xl font-bold text-accent">6+</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Signature Scents</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-accent">15+</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Countries Sourced</div>
                        </div>
                        <div>
                            <div class="text-2xl font-bold text-accent">100%</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Natural Ingredients</div>
                        </div>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <div class="relative">
                        <div class="absolute -top-4 -left-4 w-32 h-32 bg-accent/10 rounded-full blur-2xl"></div>
                        <img src="./backend/assets/images/about-story.jpg" alt="Perfume Making" class="rounded-2xl shadow-xl w-full object-cover h-[400px] relative z-10" onerror="this.src='https://placehold.co/600x400?text=Veloura+Craftsmanship'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800/50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-accent text-sm uppercase tracking-wider font-semibold">Our Philosophy</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold mt-2">Mission & Vision</h2>
                <div class="w-16 h-0.5 bg-accent mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-gem text-2xl text-accent"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold mb-4">Our Mission</h3>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                        To create exceptional fragrances that inspire confidence and leave a lasting impression, while maintaining the highest standards of quality, sustainability, and craftsmanship in every bottle we create.
                    </p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300">
                    <div class="w-16 h-16 bg-accent/10 rounded-2xl flex items-center justify-center mb-6">
                        <i class="fas fa-eye text-2xl text-accent"></i>
                    </div>
                    <h3 class="font-serif text-2xl font-bold mb-4">Our Vision</h3>
                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                        To become the world's most beloved luxury perfume house, known for innovation, elegance, and uncompromising quality that connects people through the art of fragrance.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-20 px-4">
        <div class="container mx-auto">
            <div class="text-center mb-12">
                <span class="text-accent text-sm uppercase tracking-wider font-semibold">What We Stand For</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold mt-2">Our Core Values</h2>
                <div class="w-16 h-0.5 bg-accent mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-2xl transition-all duration-300">
                    <div class="w-20 h-20 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-leaf text-3xl text-accent"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Authenticity</h3>
                    <p class="text-gray-600 dark:text-gray-400">We use only the finest natural ingredients, sourced ethically from around the world.</p>
                </div>
                <div class="text-center p-6 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-2xl transition-all duration-300">
                    <div class="w-20 h-20 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-heart text-3xl text-accent"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Passion</h3>
                    <p class="text-gray-600 dark:text-gray-400">Every fragrance is crafted with love, dedication, and a deep respect for the art of perfumery.</p>
                </div>
                <div class="text-center p-6 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-2xl transition-all duration-300">
                    <div class="w-20 h-20 bg-accent/10 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-star text-3xl text-accent"></i>
                    </div>
                    <h3 class="font-serif text-xl font-bold mb-3">Excellence</h3>
                    <p class="text-gray-600 dark:text-gray-400">We strive for perfection in every detail, from ingredients to packaging.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-20 bg-gray-50 dark:bg-gray-800/50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-accent text-sm uppercase tracking-wider font-semibold">The Artisans</span>
                <h2 class="font-serif text-3xl md:text-4xl font-bold mt-2">Meet Our Perfumers</h2>
                <div class="w-16 h-0.5 bg-accent mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                    <img src="./backend/assets/images/perfumer1.jpg" alt="Perfumer" class="w-full h-64 object-cover rounded-t-2xl hover:scale-105 transition-transform duration-500" onerror="this.src='https://placehold.co/400x300?text=Master+Perfumer'">
                    <div class="p-6 text-center">
                        <h3 class="font-serif text-xl font-bold">Sophie Delacroix</h3>
                        <p class="text-accent text-sm mb-3">Master Perfumer</p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">30 years of experience, creator of Midnight Velvet</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                    <img src="./backend/assets/images/perfumer2.jpg" alt="Perfumer"class="w-full h-64 object-cover rounded-t-2xl hover:scale-105 transition-transform duration-500" onerror="this.src='https://placehold.co/400x300?text=Master+Perfumer'">
                    <div class="p-6 text-center">
                        <h3 class="font-serif text-xl font-bold">Jean-Pierre Martin</h3>
                        <p class="text-accent text-sm mb-3">Creative Director</p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">25 years crafting iconic fragrances</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300">
                    <img src="./backend/assets/images/perfumer3.jpg" alt="Perfumer" class="w-full h-64 object-cover rounded-t-2xl hover:scale-105 transition-transform duration-500"  object-cover">
                    <div class="p-6 text-center">
                        <h3 class="font-serif text-xl font-bold">Elena Rossi</h3>
                        <p class="text-accent text-sm mb-3">Senior Perfumer</p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Specialist in floral and oriental notes</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="font-serif text-2xl font-bold gradient-text mb-4">VELOURA</h3>
                    <p class="text-gray-400 text-sm">Luxury perfumes crafted for those who appreciate the finest things in life.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="index.php" class="hover:text-accent transition">Home</a></li>
                        <li><a href="products.php" class="hover:text-accent transition">Products</a></li>
                        <li><a href="about.php" class="hover:text-accent transition">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-accent transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-envelope mr-2"></i> info@veloura.com</li>
                        <li><i class="fas fa-phone mr-2"></i> +201010860595</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Minya, EGYPT</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Follow Us</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-accent transition"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 text-sm">
                <p>© 2026 Veloura. Made by <span class="text-accent">Mahmoud Wael</span></p>
            </div>
        </div>
    </footer>

    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50" id="themeToggle">
        <i class="fas fa-moon" id="themeIcon"></i>
    </div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 opacity-0 invisible" id="scrollTop">
        <i class="fas fa-arrow-up"></i>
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
    </script>
</body>
</html>
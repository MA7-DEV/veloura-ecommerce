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

// جلب المنتج من قاعدة البيانات
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$query = "SELECT * FROM products WHERE id = :id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $product_id);
$stmt->execute();
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: products.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> | Veloura</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: { accent: '#c4a27a', 'accent-dark': '#a5835a', 'accent-light': '#e8d9cc' },
                    fontFamily: { 'sans': ['Inter', 'sans-serif'], 'serif': ['Playfair Display', 'serif'] }
                }
            }
        }
    </script>
    <link rel="icon" type="image/png" href="./backend/assets/images/v.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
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
                    <a href="index.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Home</a>
                    <a href="products.php" class="text-gray-600 dark:text-gray-400 hover:text-accent transition">Products</a>
                    <a href="cart.php" class="cart-link text-gray-600 dark:text-gray-400 hover:text-accent transition relative">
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

    <!-- Product Details -->
    <section class="pt-32 pb-16 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Product Image -->
                <div class="bg-gray-100 dark:bg-gray-800 rounded-2xl overflow-hidden shadow-lg">
                    <img src="./backend/<?php echo htmlspecialchars($product['image'] ?: 'assets/images/placeholder.jpg'); ?>"
                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                         class="w-full h-auto object-cover"
                         onerror="this.src='https://placehold.co/600x600?text=Veloura'">
                </div>

                <!-- Product Info -->
                <div>
                    <span class="inline-block bg-accent-light text-accent-dark px-3 py-1 rounded-full text-xs font-semibold tracking-wide mb-4">New Arrival</span>
                    <h1 class="font-serif text-3xl md:text-4xl font-bold mb-4"><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="text-3xl font-bold text-accent mb-6">$<?php echo number_format($product['price'], 2); ?></p>

                    <div class="prose prose-gray dark:prose-invert max-w-none mb-8">
                        <p class="text-gray-600 dark:text-gray-400 leading-relaxed"><?php echo htmlspecialchars($product['description']); ?></p>
                        <?php if (!empty($product['story'])): ?>
                            <p class="text-gray-600 dark:text-gray-400 leading-relaxed mt-4"><?php echo htmlspecialchars($product['story']); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="border-t border-gray-200 dark:border-gray-700 pt-6 mt-6">
                        <div class="flex items-center gap-4 mb-6">
                            <span class="font-medium">Quantity:</span>
                            <div class="flex items-center gap-3">
                                <button onclick="updateQuantity(-1)" class="w-10 h-10 rounded-full border border-gray-300 dark:border-gray-600 hover:border-accent hover:text-accent transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-minus text-sm"></i>
                                </button>
                                <input type="number" id="product-quantity" value="1" min="1" class="w-16 text-center py-2 border border-gray-300 dark:border-gray-600 rounded-xl bg-gray-50 dark:bg-gray-700 focus:ring-2 focus:ring-accent">
                                <button onclick="updateQuantity(1)" class="w-10 h-10 rounded-full border border-gray-300 dark:border-gray-600 hover:border-accent hover:text-accent transition-all duration-300 flex items-center justify-center">
                                    <i class="fas fa-plus text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <button onclick="addToCartFromDetails()" class="w-full bg-accent hover:bg-accent-dark text-white font-semibold py-4 rounded-xl transition-all duration-300 hover:shadow-lg flex items-center justify-center gap-2">
                            <i class="fas fa-shopping-bag"></i> Add to Cart
                        </button>

                        <div class="flex gap-6 mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-truck"></i> Free Shipping
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-undo-alt"></i> 30-Day Returns
                            </div>
                            <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                                <i class="fas fa-shield-alt"></i> Authentic Guarantee
                            </div>
                        </div>
                    </div>
                </div>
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

    <div class="theme-toggle fixed bottom-20 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50" id="themeToggle"><i class="fas fa-moon" id="themeIcon"></i></div>
    <div class="scroll-top fixed bottom-6 right-6 w-11 h-11 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full flex items-center justify-center cursor-pointer z-50 opacity-0 invisible" id="scrollTop"><i class="fas fa-arrow-up"></i></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        let currentProductId = <?php echo $product['id']; ?>;
        let currentQuantity = 1;

        function updateQuantity(change) {
            currentQuantity += change;
            if (currentQuantity < 1) currentQuantity = 1;
            document.getElementById('product-quantity').value = currentQuantity;
        }

        async function addToCart(productId, quantity = 1) {
            try {
                const response = await fetch('backend/api/add_to_cart.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_id: productId, quantity: quantity })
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

        function addToCartFromDetails() {
            if (currentProductId) {
                addToCart(currentProductId, currentQuantity);
            }
        }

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
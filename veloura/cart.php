<?php
require_once __DIR__ . '/includes/auth.php';
requireLogin();

$user = getCurrentUser();

require_once __DIR__ . '/backend/config/database.php';
$database = new Database();
$db = $database->getConnection();

// جلب عدد المنتجات في السلة
$cart_count_query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
$cart_count_stmt = $db->prepare($cart_count_query);
$cart_count_stmt->bindParam(':user_id', $_SESSION['user_id']);
$cart_count_stmt->execute();
$cart_count_result = $cart_count_stmt->fetch(PDO::FETCH_ASSOC);
$cart_count = $cart_count_result['total'] ?? 0;

// جلب محتويات السلة
$cart_query = "SELECT c.id as cart_id, c.product_id, c.quantity, p.name, p.price, p.image
               FROM cart c
               JOIN products p ON c.product_id = p.id
               WHERE c.user_id = :user_id";
$cart_stmt = $db->prepare($cart_query);
$cart_stmt->bindParam(':user_id', $_SESSION['user_id']);
$cart_stmt->execute();
$cart_items = $cart_stmt->fetchAll(PDO::FETCH_ASSOC);

$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Veloura</title>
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
                    <a href="cart.php" class="text-accent font-medium relative after:absolute after:bottom-[-4px] after:left-0 after:w-full after:h-0.5 after:bg-accent">
                        <i class="fas fa-shopping-bag"></i> Cart
                        <span class="cart-count absolute -top-2 -right-4 bg-accent text-white text-xs font-bold w-5 h-5 rounded-full flex items-center justify-center"><?php echo $cart_count; ?></span>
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
    <!-- Page Header -->
    <section class="pt-32 pb-16 text-center bg-gradient-to-br from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
        <div class="container mx-auto px-4">
            <h1 class="font-serif text-4xl md:text-5xl font-bold mb-4">Shopping Cart</h1>
            <p class="text-gray-600 dark:text-gray-400 text-lg max-w-2xl mx-auto">Review your selected items</p>
        </div>
    </section>

    <!-- Cart Section -->
    <section class="py-16 px-4">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <?php if (count($cart_items) > 0): ?>
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="cart-item p-5 border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-all duration-300">
                                    <div class="flex flex-col sm:flex-row gap-5">
                                        <div class="w-full sm:w-24 h-24 bg-gray-100 dark:bg-gray-700 rounded-xl overflow-hidden flex-shrink-0">
                                            <img src="./backend/<?php echo htmlspecialchars($item['image'] ?: 'assets/images/placeholder.jpg'); ?>"
                                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                                 class="w-full h-full object-cover"
                                                 onerror="this.src='https://placehold.co/100x100?text=Veloura'">
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                                <div>
                                                    <h4 class="font-semibold text-lg mb-1"><?php echo htmlspecialchars($item['name']); ?></h4>
                                                    <p class="text-accent font-bold text-xl">$<?php echo number_format($item['price'], 2); ?></p>
                                                </div>
                                                <div class="flex items-center gap-4">
                                                    <div class="flex items-center gap-2">
                                                        <button onclick="updateCartQuantity(<?php echo $item['product_id']; ?>, <?php echo $item['quantity'] - 1; ?>)"
                                                                class="w-8 h-8 rounded-full border border-gray-300 dark:border-gray-600 hover:border-accent hover:text-accent transition-all flex items-center justify-center">
                                                            <i class="fas fa-minus text-xs"></i>
                                                        </button>
                                                        <span class="w-10 text-center font-medium"><?php echo $item['quantity']; ?></span>
                                                        <button onclick="updateCartQuantity(<?php echo $item['product_id']; ?>, <?php echo $item['quantity'] + 1; ?>)"
                                                                class="w-8 h-8 rounded-full border border-gray-300 dark:border-gray-600 hover:border-accent hover:text-accent transition-all flex items-center justify-center">
                                                            <i class="fas fa-plus text-xs"></i>
                                                        </button>
                                                    </div>
                                                    <button onclick="removeFromCart(<?php echo $item['product_id']; ?>)"
                                                            class="text-red-500 hover:text-red-600 transition-colors">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-right">
                                                <p class="font-semibold">Total: <span class="text-accent">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 text-center py-16">
                            <i class="fas fa-shopping-bag text-5xl text-gray-400 mb-4"></i>
                            <h3 class="text-xl font-semibold mb-2">Your cart is empty</h3>
                            <p class="text-gray-500 mb-6">Browse our collection and add some luxury fragrances</p>
                            <a href="products.php" class="inline-block bg-accent hover:bg-accent-dark text-white px-6 py-3 rounded-full font-semibold transition-all">Shop Now</a>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 sticky top-24">
                        <h3 class="font-serif text-xl font-semibold mb-5 pb-3 border-b border-gray-200 dark:border-gray-700">Order Summary</h3>
                        <div class="space-y-3">
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Subtotal</span>
                                <span class="font-medium">$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600 dark:text-gray-400">
                                <span>Shipping</span>
                                <span class="text-green-600">Free</span>
                            </div>
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-3 mt-3">
                                <div class="flex justify-between font-bold text-lg">
                                    <span>Total</span>
                                    <span class="text-accent">$<?php echo number_format($subtotal, 2); ?></span>
                                </div>
                            </div>
                        </div>
                        <a href="checkout.php" class="block w-full bg-accent hover:bg-accent-dark text-white text-center font-semibold py-3 rounded-full mt-6 transition-all <?php echo count($cart_items) == 0 ? 'opacity-50 pointer-events-none' : ''; ?>">
                            Proceed to Checkout
                        </a>
                        <a href="products.php" class="block w-full text-center text-gray-500 dark:text-gray-400 hover:text-accent text-sm mt-4 transition-colors">
                            Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-12">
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

        async function updateCartQuantity(productId, quantity) {
            if (quantity <= 0) {
                removeFromCart(productId);
                return;
            }
            try {
                const response = await fetch('backend/api/update_cart.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_id: productId, quantity: quantity })
                });
                const result = await response.json();
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.message);
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        async function removeFromCart(productId) {
            try {
                const response = await fetch('backend/api/update_cart.php', {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_id: productId, quantity: 0 })
                });
                const result = await response.json();
                if (result.success) {
                    location.reload();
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